<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ArticleModel;
use App\Models\CategoryModel;
use App\Models\MenuModel;
use App\Models\SiteSettingModel;
use App\Models\SubscriberModel;
use App\Models\VideoModel;

class DashboardController extends BaseController
{
    public function index(): string
    {
        $settings = (new SiteSettingModel())->getAllSettings();
        return view('admin/dashboard', [
            'pageTitle'   => 'डैशबोर्ड',
            'activeNav'   => 'dashboard',
            'settings'    => $settings,
            'stats'       => [
                'articles'    => (new ArticleModel())->countAll(),
                'categories'  => (new CategoryModel())->countAll(),
                'videos'      => (new VideoModel())->countAll(),
                'menus'       => (new MenuModel())->countAll(),
                'subscribers' => (new SubscriberModel())->countAll(),
            ],
            'recentArticles' => (new ArticleModel())->getAllWithCategory(),
        ]);
    }
}
