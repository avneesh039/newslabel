<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PageModel;

class PageController extends BaseController
{
    public function index(): string
    {
        $model = new PageModel();
        $editId = (int) $this->request->getGet('edit');

        return view('admin/pages', [
            'pageTitle'   => 'पेज प्रबंधन (CMS Pages)',
            'activeNav'   => 'pages',
            'pages'       => $model->orderBy('id', 'ASC')->findAll(),
            'editingPage' => $editId > 0 ? $model->find($editId) : null,
        ]);
    }

    private function sanitizeBody(string $html): string
    {
        $clean = strip_tags($html, '<p><br><strong><b><em><i><u><s><h1><h2><h3><h4><ul><ol><li><blockquote><a>');
        $clean = preg_replace('/\son\w+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean);
        $clean = preg_replace('/href\s*=\s*(["\'])\s*javascript:[^"\']*\1/i', 'href="#"', $clean);
        return trim((string) $clean);
    }

    public function store()
    {
        $title = trim((string) $this->request->getPost('title'));
        $slug = trim((string) $this->request->getPost('slug')) ?: (url_title($title, '-', true) ?: 'page-' . time());

        (new PageModel())->insert([
            'title'     => $title,
            'slug'      => $slug,
            'subtitle'  => trim((string) $this->request->getPost('subtitle')),
            'body'      => $this->sanitizeBody((string) $this->request->getPost('body')),
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
        ]);
        return redirect()->to('/admin/pages')->with('success', 'नया पेज बनाया गया।');
    }

    public function update(int $id)
    {
        $model = new PageModel();
        if (! $model->find($id)) {
            return redirect()->to('/admin/pages')->with('error', 'पेज नहीं मिला।');
        }
        $model->update($id, [
            'title'     => trim((string) $this->request->getPost('title')),
            'slug'      => trim((string) $this->request->getPost('slug')),
            'subtitle'  => trim((string) $this->request->getPost('subtitle')),
            'body'      => $this->sanitizeBody((string) $this->request->getPost('body')),
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
        ]);
        return redirect()->to('/admin/pages')->with('success', 'पेज सफलतापूर्वक अपडेट किया गया।');
    }

    public function delete(int $id)
    {
        (new PageModel())->delete($id);
        return redirect()->to('/admin/pages')->with('success', 'पेज हटाया गया।');
    }
}
