<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArticleModel;
use App\Models\CategoryModel;

class ArticleController extends BaseController
{
    public function index(): string
    {
        $model = new ArticleModel();
        $editId = (int) $this->request->getGet('edit');
        $editingArticle = $editId > 0 ? $model->find($editId) : null;

        return view('admin/articles', [
            'pageTitle'      => 'समाचार (Articles) प्रबंधन',
            'activeNav'      => 'articles',
            'articles'       => $model->getAllWithCategory(),
            'categories'     => (new CategoryModel())->getActive(),
            'editingArticle' => $editingArticle,
        ]);
    }

    private function sanitizeBody(string $html): string
    {
        $clean = strip_tags($html, '<p><br><strong><b><em><i><u><s><h1><h2><h3><h4><ul><ol><li><blockquote><a>');
        $clean = preg_replace('/\son\w+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean);
        $clean = preg_replace('/href\s*=\s*(["\'])\s*javascript:[^"\']*\1/i', 'href="#"', $clean);
        return trim((string) $clean);
    }

    private function handleImageUpload(): ?string
    {
        $file = $this->request->getFile('article_image_file');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $ext = strtolower($file->getExtension());
            if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp'], true)) {
                $newName = 'art_' . time() . '_' . random_int(100, 999) . '.' . $ext;
                $file->move(FCPATH . 'uploads/articles', $newName);
                return '/uploads/articles/' . $newName;
            }
        }
        return null;
    }

    public function store()
    {
        $title = trim((string) $this->request->getPost('title'));
        $slug = url_title($title, '-', true) ?: 'news-' . time();
        $model = new ArticleModel();

        $isLead = $this->request->getPost('is_lead') ? 1 : 0;
        if ($isLead === 1) {
            $model->where('is_lead', 1)->set(['is_lead' => 0])->update();
        }

        $imagePath = $this->handleImageUpload();

        $model->insert([
            'category_id'   => (int) $this->request->getPost('category_id'),
            'title'         => $title,
            'slug'          => $slug . '-' . random_int(100, 999),
            'summary'       => trim((string) $this->request->getPost('summary')),
            'body'          => $this->sanitizeBody((string) $this->request->getPost('body')),
            'author'        => trim((string) $this->request->getPost('author')) ?: 'ABP न्यूज़ ब्यूरो',
            'location_name' => trim((string) $this->request->getPost('location_name')) ?: 'नई दिल्ली',
            'gradient_css'  => trim((string) $this->request->getPost('gradient_css')) ?: 'linear-gradient(135deg, #3E6472, #12134c)',
            'image_path'    => $imagePath,
            'is_lead'       => $isLead,
            'is_breaking'   => $this->request->getPost('is_breaking') ? 1 : 0,
            'is_published'  => $this->request->getPost('is_published') ? 1 : 0,
        ]);

        return redirect()->to('/admin/articles')->with('success', 'नया समाचार प्रकाशित किया गया।');
    }

    public function update(int $id)
    {
        $model = new ArticleModel();
        $article = $model->find($id);
        if (! $article) {
            return redirect()->to('/admin/articles')->with('error', 'समाचार नहीं मिला।');
        }

        $isLead = $this->request->getPost('is_lead') ? 1 : 0;
        if ($isLead === 1) {
            $model->where('is_lead', 1)->where('id !=', $id)->set(['is_lead' => 0])->update();
        }

        $imagePath = $article['image_path'];
        $uploaded = $this->handleImageUpload();
        if ($uploaded !== null) {
            $imagePath = $uploaded;
        } elseif ($this->request->getPost('remove_article_image') === '1') {
            $imagePath = null;
        }

        $model->update($id, [
            'category_id'   => (int) $this->request->getPost('category_id'),
            'title'         => trim((string) $this->request->getPost('title')),
            'summary'       => trim((string) $this->request->getPost('summary')),
            'body'          => $this->sanitizeBody((string) $this->request->getPost('body')),
            'author'        => trim((string) $this->request->getPost('author')) ?: 'ABP न्यूज़ ब्यूरो',
            'location_name' => trim((string) $this->request->getPost('location_name')) ?: 'नई दिल्ली',
            'gradient_css'  => trim((string) $this->request->getPost('gradient_css')) ?: $article['gradient_css'],
            'image_path'    => $imagePath,
            'is_lead'       => $isLead,
            'is_breaking'   => $this->request->getPost('is_breaking') ? 1 : 0,
            'is_published'  => $this->request->getPost('is_published') ? 1 : 0,
        ]);

        return redirect()->to('/admin/articles')->with('success', 'समाचार सफलतापूर्वक अपडेट किया गया।');
    }

    public function toggle(int $id, string $field)
    {
        if (! in_array($field, ['is_lead', 'is_breaking', 'is_published'], true)) {
            return redirect()->to('/admin/articles');
        }
        $model = new ArticleModel();
        $article = $model->find($id);
        if ($article) {
            $newVal = (int) $article[$field] === 1 ? 0 : 1;
            if ($field === 'is_lead' && $newVal === 1) {
                $model->where('is_lead', 1)->set(['is_lead' => 0])->update();
            }
            $model->update($id, [$field => $newVal]);
        }
        return redirect()->to('/admin/articles')->with('success', 'समाचार स्थिति अपडेट हो गई।');
    }

    public function delete(int $id)
    {
        (new ArticleModel())->delete($id);
        return redirect()->to('/admin/articles')->with('success', 'समाचार हटाया गया।');
    }
}
