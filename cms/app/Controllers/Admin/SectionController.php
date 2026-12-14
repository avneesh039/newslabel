<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\HomeSectionModel;

class SectionController extends BaseController
{
    public function index(): string
    {
        $model = new HomeSectionModel();
        $editId = (int) $this->request->getGet('edit');

        return view('admin/sections', [
            'pageTitle'      => 'होमपेज सेक्शंस और अनुक्रम (Sections & Shuffle)',
            'activeNav'      => 'sections',
            'sections'       => $model->getAllOrdered(),
            'categories'     => (new CategoryModel())->orderBy('sort_order', 'ASC')->findAll(),
            'editingSection' => $editId > 0 ? $model->find($editId) : null,
        ]);
    }

    public function store()
    {
        $model = new HomeSectionModel();
        $catId = (int) $this->request->getPost('category_id');
        $model->insert([
            'title'        => trim((string) $this->request->getPost('title')),
            'section_type' => (string) $this->request->getPost('section_type'),
            'category_id'  => $catId > 0 ? $catId : null,
            'layout_style' => (string) ($this->request->getPost('layout_style') ?: 'grid-3'),
            'max_items'    => max(1, (int) ($this->request->getPost('max_items') ?: 3)),
            'sort_order'   => (int) ($this->request->getPost('sort_order') ?: 1),
            'is_active'    => $this->request->getPost('is_active') ? 1 : 0,
        ]);
        return redirect()->to('/admin/sections')->with('success', 'नया होमपेज सेक्शन जोड़ा गया।');
    }

    public function update(int $id)
    {
        $model = new HomeSectionModel();
        if (! $model->find($id)) {
            return redirect()->to('/admin/sections')->with('error', 'सेक्शन नहीं मिला।');
        }
        $catId = (int) $this->request->getPost('category_id');
        $model->update($id, [
            'title'        => trim((string) $this->request->getPost('title')),
            'section_type' => (string) $this->request->getPost('section_type'),
            'category_id'  => $catId > 0 ? $catId : null,
            'layout_style' => (string) ($this->request->getPost('layout_style') ?: 'grid-3'),
            'max_items'    => max(1, (int) ($this->request->getPost('max_items') ?: 3)),
            'sort_order'   => (int) ($this->request->getPost('sort_order') ?: 1),
            'is_active'    => $this->request->getPost('is_active') ? 1 : 0,
        ]);
        return redirect()->to('/admin/sections')->with('success', 'सेक्शन अपडेट किया गया।');
    }

    public function move(int $id, string $dir)
    {
        $model = new HomeSectionModel();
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
        return redirect()->to('/admin/sections')->with('success', 'सेक्शन अनुक्रम (Sequence) अपडेट किया गया।');
    }

    public function shuffle()
    {
        $model = new HomeSectionModel();
        $all = $model->findAll();
        $orders = range(1, count($all));
        shuffle($orders);
        foreach ($all as $i => $row) {
            $model->update($row['id'], ['sort_order' => $orders[$i]]);
        }
        return redirect()->to('/admin/sections')->with('success', 'सभी सेक्शंस की पोजीशन शफ़ल (Shuffle) कर दी गई!');
    }

    public function toggle(int $id)
    {
        $model = new HomeSectionModel();
        $row = $model->find($id);
        if ($row) {
            $model->update($id, ['is_active' => (int) $row['is_active'] === 1 ? 0 : 1]);
        }
        return redirect()->to('/admin/sections')->with('success', 'सेक्शन स्थिति बदली गई।');
    }

    public function delete(int $id)
    {
        (new HomeSectionModel())->delete($id);
        return redirect()->to('/admin/sections')->with('success', 'सेक्शन हटाया गया।');
    }
}
