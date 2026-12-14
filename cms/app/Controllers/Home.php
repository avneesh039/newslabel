<?php

namespace App\Controllers;

use App\Models\ArticleModel;
use App\Models\CategoryModel;
use App\Models\HomeSectionModel;
use App\Models\LiveUpdateModel;
use App\Models\MenuModel;
use App\Models\PageModel;
use App\Models\PollModel;
use App\Models\SiteSettingModel;
use App\Models\SubscriberModel;
use App\Models\VideoModel;

class Home extends BaseController
{
    public function index(): string
    {
        $settings = (new SiteSettingModel())->getAllSettings();
        $menuModel = new MenuModel();
        $categories = (new CategoryModel())->getActive();
        $articles = (new ArticleModel())->getPublishedWithCategory();
        $videos = (new VideoModel())->getActive();
        $poll = (new PollModel())->getActiveWithOptions();
        $liveUpdates = (new LiveUpdateModel())->getActive();
        $sections = (new HomeSectionModel())->getActiveOrdered();

        $leadArticle = null;
        $otherArticles = [];
        foreach ($articles as $article) {
            if ($leadArticle === null && (int) $article['is_lead'] === 1) {
                $leadArticle = $article;
            } else {
                $otherArticles[] = $article;
            }
        }
        if ($leadArticle === null && ! empty($otherArticles)) {
            $leadArticle = array_shift($otherArticles);
        }

        $breakingArticles = array_values(array_filter($articles, static fn ($a) => (int) $a['is_breaking'] === 1));
        if (empty($breakingArticles) && ! empty($articles)) {
            $breakingArticles = array_slice($articles, 0, 3);
        }

        return view('frontend/home', [
            'settings'         => $settings,
            'primaryMenus'     => $menuModel->getActiveByLocation('primary'),
            'moreMenus'        => $menuModel->getActiveByLocation('more'),
            'footerMenus'      => $menuModel->getActiveByLocation('footer'),
            'categories'       => $categories,
            'leadArticle'      => $leadArticle,
            'articles'         => $otherArticles,
            'allArticles'      => $articles,
            'breakingArticles' => $breakingArticles,
            'videos'           => $videos,
            'poll'             => $poll,
            'liveUpdates'      => $liveUpdates,
            'sections'         => $sections,
        ]);
    }

    public function article(string $slug)
    {
        $settings = (new SiteSettingModel())->getAllSettings();
        $menuModel = new MenuModel();
        $articleModel = new ArticleModel();
        $allArticles = $articleModel->getPublishedWithCategory();

        $article = null;
        foreach ($allArticles as $item) {
            if ($item['slug'] === $slug) {
                $article = $item;
                break;
            }
        }

        if (! $article) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('समाचार नहीं मिला।');
        }

        $related = array_values(array_filter(
            $allArticles,
            static fn ($a) => $a['slug'] !== $slug
        ));

        return view('frontend/article', [
            'settings'     => $settings,
            'primaryMenus' => $menuModel->getActiveByLocation('primary'),
            'moreMenus'    => $menuModel->getActiveByLocation('more'),
            'footerMenus'  => $menuModel->getActiveByLocation('footer'),
            'article'      => $article,
            'related'      => array_slice($related, 0, 5),
        ]);
    }

    public function page(string $slug)
    {
        $settings = (new SiteSettingModel())->getAllSettings();
        $menuModel = new MenuModel();
        $page = (new PageModel())->getActiveBySlug($slug);
        if (! $page) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('पेज नहीं मिला।');
        }

        $videos = $slug === 'live-tv' ? (new VideoModel())->getActive() : [];

        return view('frontend/page', [
            'settings'     => $settings,
            'primaryMenus' => $menuModel->getActiveByLocation('primary'),
            'moreMenus'    => $menuModel->getActiveByLocation('more'),
            'footerMenus'  => $menuModel->getActiveByLocation('footer'),
            'page'         => $page,
            'videos'       => $videos,
        ]);
    }

    public function likeArticle(int $id)
    {
        $model = new ArticleModel();
        $article = $model->find($id);
        if (! $article) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Not found']);
        }
        $likes = (int) $article['likes'] + 1;
        $model->update($id, ['likes' => $likes]);
        return $this->response->setJSON(['likes' => $likes]);
    }

    public function votePoll()
    {
        $optionId = (int) $this->request->getPost('option_id');
        if ($optionId <= 0) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Invalid option']);
        }
        $db = \Config\Database::connect();
        $option = $db->table('poll_options')->where('id', $optionId)->get()->getRowArray();
        if (! $option) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Option not found']);
        }
        $db->table('poll_options')->where('id', $optionId)->set('votes', 'votes + 1', false)->update();
        $options = $db->table('poll_options')->where('poll_id', $option['poll_id'])->orderBy('sort_order', 'ASC')->get()->getResultArray();
        return $this->response->setJSON(['options' => $options]);
    }

    public function subscribeNewsletter()
    {
        $email = trim((string) $this->request->getPost('email'));
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->response->setStatusCode(422)->setJSON(['error' => 'कृपया मान्य ईमेल दर्ज करें।']);
        }
        $model = new SubscriberModel();
        $exists = $model->where('email', $email)->first();
        if (! $exists) {
            $model->insert(['email' => $email]);
        }
        return $this->response->setJSON(['message' => $email . ' पर ABP डेली ब्रीफिंग सक्रिय कर दी गई है!']);
    }
}
