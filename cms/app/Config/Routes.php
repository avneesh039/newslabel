<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('news/(:segment)', 'Home::article/$1');
$routes->get('page/(:segment)', 'Home::page/$1');
$routes->post('api/article/like/(:num)', 'Home::likeArticle/$1');
$routes->post('api/poll/vote', 'Home::votePoll');
$routes->post('api/newsletter/subscribe', 'Home::subscribeNewsletter');

// Admin Auth
$routes->get('admin/login', 'Admin\AuthController::login');
$routes->post('admin/login', 'Admin\AuthController::attemptLogin');
$routes->get('admin/logout', 'Admin\AuthController::logout');

// Protected Admin CMS Panel
$routes->group('admin', ['filter' => 'adminAuth'], static function (RouteCollection $routes) {
    $routes->get('/', 'Admin\DashboardController::index');

    // Master Panel (Logo, Primary/Secondary Colors, Header, Footer)
    $routes->get('master', 'Admin\MasterController::index');
    $routes->post('master/save', 'Admin\MasterController::save');
    $routes->post('master/reset', 'Admin\MasterController::resetDefaults');

    // Header & Footer Menus
    $routes->get('menus', 'Admin\MenuController::index');
    $routes->post('menus/store', 'Admin\MenuController::store');
    $routes->post('menus/update/(:num)', 'Admin\MenuController::update/$1');
    $routes->post('menus/delete/(:num)', 'Admin\MenuController::delete/$1');

    // Articles & Breaking News
    $routes->get('articles', 'Admin\ArticleController::index');
    $routes->post('articles/store', 'Admin\ArticleController::store');
    $routes->post('articles/update/(:num)', 'Admin\ArticleController::update/$1');
    $routes->post('articles/toggle/(:num)/(:segment)', 'Admin\ArticleController::toggle/$1/$2');
    $routes->post('articles/delete/(:num)', 'Admin\ArticleController::delete/$1');

    // Categories
    $routes->get('categories', 'Admin\CategoryController::index');
    $routes->post('categories/store', 'Admin\CategoryController::store');
    $routes->post('categories/update/(:num)', 'Admin\CategoryController::update/$1');
    $routes->post('categories/move/(:num)/(:segment)', 'Admin\CategoryController::move/$1/$2');
    $routes->post('categories/shuffle', 'Admin\CategoryController::shuffle');
    $routes->post('categories/delete/(:num)', 'Admin\CategoryController::delete/$1');

    // Homepage Sections & Sequence Shuffle
    $routes->get('sections', 'Admin\SectionController::index');
    $routes->post('sections/store', 'Admin\SectionController::store');
    $routes->post('sections/update/(:num)', 'Admin\SectionController::update/$1');
    $routes->post('sections/move/(:num)/(:segment)', 'Admin\SectionController::move/$1/$2');
    $routes->post('sections/shuffle', 'Admin\SectionController::shuffle');
    $routes->post('sections/toggle/(:num)', 'Admin\SectionController::toggle/$1');
    $routes->post('sections/delete/(:num)', 'Admin\SectionController::delete/$1');

    // Videos
    $routes->get('videos', 'Admin\VideoController::index');
    $routes->post('videos/store', 'Admin\VideoController::store');
    $routes->post('videos/update/(:num)', 'Admin\VideoController::update/$1');
    $routes->post('videos/fetch-youtube', 'Admin\VideoController::fetchYoutube');
    $routes->post('videos/delete/(:num)', 'Admin\VideoController::delete/$1');

    // Polls, Live Updates, Subscribers
    $routes->get('engagement', 'Admin\EngagementController::index');
    $routes->post('engagement/live/store', 'Admin\EngagementController::storeLiveUpdate');
    $routes->post('engagement/live/update/(:num)', 'Admin\EngagementController::updateLiveUpdate/$1');
    $routes->post('engagement/live/delete/(:num)', 'Admin\EngagementController::deleteLiveUpdate/$1');
    $routes->post('engagement/poll/save', 'Admin\EngagementController::savePoll');
    $routes->post('engagement/subscriber/store', 'Admin\EngagementController::storeSubscriber');
    $routes->post('engagement/subscriber/update/(:num)', 'Admin\EngagementController::updateSubscriber/$1');
    $routes->post('engagement/subscriber/delete/(:num)', 'Admin\EngagementController::deleteSubscriber/$1');

    // Admin Users Management
    $routes->get('users', 'Admin\UserController::index');
    $routes->post('users/store', 'Admin\UserController::store');
    $routes->post('users/update/(:num)', 'Admin\UserController::update/$1');
    $routes->post('users/delete/(:num)', 'Admin\UserController::delete/$1');

    // Static / Footer Pages Management
    $routes->get('pages', 'Admin\PageController::index');
    $routes->post('pages/store', 'Admin\PageController::store');
    $routes->post('pages/update/(:num)', 'Admin\PageController::update/$1');
    $routes->post('pages/delete/(:num)', 'Admin\PageController::delete/$1');
});
