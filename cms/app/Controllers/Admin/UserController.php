<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminModel;

class UserController extends BaseController
{
    public function index(): string
    {
        $model = new AdminModel();
        $editId = (int) $this->request->getGet('edit');

        return view('admin/users', [
            'pageTitle'   => 'एडमिन यूज़र्स (Admin Users) प्रबंधन',
            'activeNav'   => 'users',
            'users'       => $model->orderBy('id', 'ASC')->findAll(),
            'editingUser' => $editId > 0 ? $model->find($editId) : null,
        ]);
    }

    public function store()
    {
        $name = trim((string) $this->request->getPost('name'));
        $email = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');
        $role = trim((string) $this->request->getPost('role')) ?: 'editor';

        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            return redirect()->to('/admin/users')->with('error', 'मान्य ईमेल और पासवर्ड आवश्यक है।');
        }

        $model = new AdminModel();
        if ($model->where('email', $email)->first()) {
            return redirect()->to('/admin/users')->with('error', 'यह ईमेल पहले से पंजीकृत है।');
        }

        $model->insert([
            'name'          => $name,
            'email'         => $email,
            'password_hash' => password_hash($password, PASSWORD_BCRYPT),
            'role'          => $role,
        ]);

        return redirect()->to('/admin/users')->with('success', 'नया एडमिन यूज़र जोड़ा गया।');
    }

    public function update(int $id)
    {
        $model = new AdminModel();
        $user = $model->find($id);
        if (! $user) {
            return redirect()->to('/admin/users')->with('error', 'यूज़र नहीं मिला।');
        }

        $data = [
            'name'  => trim((string) $this->request->getPost('name')),
            'email' => trim((string) $this->request->getPost('email')),
            'role'  => trim((string) $this->request->getPost('role')) ?: 'editor',
        ];
        $newPassword = (string) $this->request->getPost('password');
        if ($newPassword !== '') {
            $data['password_hash'] = password_hash($newPassword, PASSWORD_BCRYPT);
        }

        $model->update($id, $data);
        return redirect()->to('/admin/users')->with('success', 'यूज़र विवरण अपडेट किया गया।');
    }

    public function delete(int $id)
    {
        if ((int) session()->get('admin_id') === $id) {
            return redirect()->to('/admin/users')->with('error', 'आप अपने स्वयं के लॉगिन खाते को नहीं हटा सकते।');
        }
        (new AdminModel())->delete($id);
        return redirect()->to('/admin/users')->with('success', 'एडमिन यूज़र हटाया गया।');
    }
}
