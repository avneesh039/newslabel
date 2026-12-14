<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SiteSettingModel;

class MasterController extends BaseController
{
    public function index(): string
    {
        $settings = (new SiteSettingModel())->getAllSettings();
        return view('admin/master', [
            'pageTitle' => 'मास्टर पैनल — लोगो, हेडर, कलर और फ़ुटर',
            'activeNav' => 'master',
            'settings'  => $settings,
        ]);
    }

    public function save()
    {
        $model = new SiteSettingModel();
        $fields = [
            'site_title', 'meta_description', 'topbar_date',
            'logo_type', 'logo_mark', 'logo_sub', 'logo_height',
            'primary_color', 'secondary_color',
            'header_bg_color', 'header_text_color',
            'topbar_bg_color', 'topbar_text_color',
            'footer_bg_color', 'footer_text_color', 'footer_copyright',
            'live_tv_label', 'live_tv_caption', 'breaking_label',
            'newsletter_title', 'newsletter_subtitle',
            'daily_game_date', 'daily_game_title', 'daily_game_desc', 'daily_game_words',
        ];

        $payload = [];
        foreach ($fields as $key) {
            $val = $this->request->getPost($key);
            if ($val !== null) {
                $payload[$key] = trim((string) $val);
            }
        }

        // Handle optional Logo Image Upload
        $file = $this->request->getFile('logo_image_file');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $ext = strtolower($file->getExtension());
            if (in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'svg'], true)) {
                $newName = 'logo_' . time() . '.' . $ext;
                $file->move(FCPATH . 'uploads', $newName);
                $payload['logo_image'] = '/uploads/' . $newName;
                $payload['logo_type'] = 'image';
            }
        } elseif ($this->request->getPost('remove_logo_image') === '1') {
            $payload['logo_image'] = '';
            $payload['logo_type'] = 'text';
        }

        // Handle optional Favicon Upload
        $favFile = $this->request->getFile('favicon_file');
        if ($favFile && $favFile->isValid() && ! $favFile->hasMoved()) {
            $ext = strtolower($favFile->getExtension());
            if (in_array($ext, ['png', 'ico', 'svg', 'jpg', 'jpeg', 'webp'], true)) {
                $favName = 'favicon_' . time() . '.' . $ext;
                $favFile->move(FCPATH . 'uploads', $favName);
                $payload['favicon_image'] = '/uploads/' . $favName;
            }
        } elseif ($this->request->getPost('remove_favicon_image') === '1') {
            $payload['favicon_image'] = '';
        }

        $model->upsertSettings($payload);
        return redirect()->to('/admin/master')->with('success', 'मास्टर सेटिंग्स सफलतापूर्वक सेव हो गईं!');
    }

    public function resetDefaults()
    {
        (new SiteSettingModel())->upsertSettings([
            'logo_type'         => 'text',
            'logo_mark'         => 'abp',
            'logo_sub'          => 'न्यूज़',
            'logo_image'        => '',
            'primary_color'     => '#F00000',
            'secondary_color'   => '#4B0505',
            'header_bg_color'   => '#FFFFFF',
            'header_text_color' => '#2D2D2D',
            'topbar_bg_color'   => '#4B0505',
            'topbar_text_color' => '#FFFFFF',
            'footer_bg_color'   => '#0F0F0F',
            'footer_text_color' => '#FFFFFF',
        ]);
        return redirect()->to('/admin/master')->with('success', 'डिफ़ॉल्ट ABP थीम रंग और लोगो बहाल कर दिए गए हैं।');
    }
}
