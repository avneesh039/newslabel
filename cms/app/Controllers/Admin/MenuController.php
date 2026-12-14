<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\MenuModel;

class MenuController extends BaseController
{
    public function index(): string
    {
        $menus = (new MenuModel())->orderBy('location', 'ASC')->orderBy('sort_order', 'ASC')->findAll();
        return view('admin/menus', [
            'pageTitle'  => 'हेडर और फ़ुटर मेन्यू प्रबंधन',
            'activeNav'  => 'menus',
            'menus'      => $menus,
            'categories' => (new CategoryModel())->getActive(),
        ]);
    }

    public function store()
    {
        (new MenuModel())->insert([
            'label'         => trim((string) $this->request->getPost('label')),
            'category_slug' => trim((string) $this->request->getPost('category_slug')),
            'url'           => trim((string) $this->request->getPost('url')) ?: '#category-news',
            'location'      => (string) $this->request->getPost('location'),
            'sort_order'    => (int) $this->request->getPost('sort_order'),
            'is_active'     => $this->request->getPost('is_active') ? 1 : 0,
        ]);
        return redirect()->to('/admin/menus')->with('success', 'नया मेन्यू आइटम जोड़ा गया।');
    }

    public function update(int $id)
    {
        (new MenuModel())->update($id, [
            'label'         => trim((string) $this->request->getPost('label')),
            'category_slug' => trim((string) $this->request->getPost('category_slug')),
            'url'           => trim((string) $this->request->getPost('url')),
            'location'      => (string) $this->request->getPost('location'),
            'sort_order'    => (int) $this->request->getPost('sort_order'),
            'is_active'     => $this->request->getPost('is_active') ? 1 : 0,
        ]);
        return redirect()->to('/admin/menus')->with('success', 'मेन्यू अपडेट किया गया।');
    }

    public function delete(int $id)
    {
        (new MenuModel())->delete($id);
        return redirect()->to('/admin/menus')->with('success', 'मेन्यू आइटम हटाया गया।');
    }
}
