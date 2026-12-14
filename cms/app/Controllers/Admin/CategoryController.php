<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;

class CategoryController extends BaseController
{
    public function index(): string
    {
        $model = new CategoryModel();
        $editId = (int) $this->request->getGet('edit');
        $editingCategory = $editId > 0 ? $model->find($editId) : null;

        return view('admin/categories', [
            'pageTitle'       => 'श्रेणियाँ (Categories) प्रबंधन',
            'activeNav'       => 'categories',
            'categories'      => $model->orderBy('sort_order', 'ASC')->findAll(),
            'editingCategory' => $editingCategory,
        ]);
    }

    public function store()
    {
        $name = trim((string) $this->request->getPost('name'));
        $slug = trim((string) $this->request->getPost('slug')) ?: url_title($name, '-', true);
        if (! $slug) {
            $slug = 'cat-' . time();
        }
        (new CategoryModel())->insert([
            'name'        => $name,
            'slug'        => $slug,
            'badge_color' => trim((string) $this->request->getPost('badge_color')) ?: '#F00000',
            'sort_order'  => (int) $this->request->getPost('sort_order'),
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
        ]);
        return redirect()->to('/admin/categories')->with('success', 'नई श्रेणी जोड़ी गई।');
    }

    public function update(int $id)
    {
        $model = new CategoryModel();
        if (! $model->find($id)) {
            return redirect()->to('/admin/categories')->with('error', 'श्रेणी नहीं मिली।');
        }
        $model->update($id, [
            'name'        => trim((string) $this->request->getPost('name')),
            'slug'        => trim((string) $this->request->getPost('slug')),
            'badge_color' => trim((string) $this->request->getPost('badge_color')) ?: '#F00000',
            'sort_order'  => (int) $this->request->getPost('sort_order'),
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
        ]);
        return redirect()->to('/admin/categories')->with('success', 'श्रेणी अपडेट की गई।');
    }

    public function delete(int $id)
    {
        (new CategoryModel())->delete($id);
        return redirect()->to('/admin/categories')->with('success', 'श्रेणी हटाई गई।');
    }

    public function move(int $id, string $dir)
    {
        $model = new CategoryModel();
        $all = $model->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->findAll();
        foreach ($all as $i => $row) {
            $all[$i]['sort_order'] = $i + 1;
        }
        $idx = null;
        foreach ($all as $i => $row) {
            if ((int) $row['id'] === $id) {
                $idx = $i;
                break;
            }
        }
        if ($idx !== null) {
            $swap = $dir === 'up' ? $idx - 1 : $idx + 1;
            if (isset($all[$swap])) {
                $tmp = $all[$idx]['sort_order'];
                $all[$idx]['sort_order'] = $all[$swap]['sort_order'];
                $all[$swap]['sort_order'] = $tmp;
            }
            foreach ($all as $row) {
                $model->update($row['id'], ['sort_order' => $row['sort_order']]);
            }
        }
        return redirect()->to('/admin/categories')->with('success', 'श्रेणी का क्रम अपडेट किया गया।');
    }

    public function shuffle()
    {
        $model = new CategoryModel();
        $all = $model->findAll();
        $orders = range(1, count($all));
        shuffle($orders);
        foreach ($all as $i => $row) {
            $model->update($row['id'], ['sort_order' => $orders[$i]]);
        }
        return redirect()->to('/admin/categories')->with('success', 'सभी श्रेणियों की पोजीशन शफ़ल (Shuffle) कर दी गई!');
    }
}
