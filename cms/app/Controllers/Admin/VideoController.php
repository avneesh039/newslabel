<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\VideoModel;

class VideoController extends BaseController
{
    public function index(): string
    {
        $model = new VideoModel();
        $editId = (int) $this->request->getGet('edit');
        $editingVideo = $editId > 0 ? $model->find($editId) : null;

        return view('admin/videos', [
            'pageTitle'    => 'वीडियो न्यूज़ प्रबंधन',
            'activeNav'    => 'videos',
            'videos'       => $model->orderBy('sort_order', 'ASC')->orderBy('id', 'DESC')->findAll(),
            'editingVideo' => $editingVideo,
        ]);
    }

    private function httpGet(string $url): ?string
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_USERAGENT      => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
        ]);
        $body = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return ($body !== false && $code >= 200 && $code < 400) ? $body : null;
    }

    private function extractYoutubeVideoId(?string $url): ?string
    {
        if (! $url) {
            return null;
        }
        if (preg_match('~(?:youtube\.com/watch\?v=|youtu\.be/|youtube\.com/embed/|youtube\.com/shorts/)([A-Za-z0-9_-]{11})~', $url, $m)) {
            return $m[1];
        }
        return null;
    }

    private function resolveChannelId(string $input): ?string
    {
        $input = trim($input);
        if (preg_match('~^(UC[A-Za-z0-9_-]{22})$~', $input, $m)) {
            return $m[1];
        }
        if (preg_match('~youtube\.com/channel/(UC[A-Za-z0-9_-]{22})~', $input, $m)) {
            return $m[1];
        }

        $pageUrl = str_starts_with($input, 'http')
            ? $input
            : 'https://www.youtube.com/' . ltrim($input, '/');

        $html = $this->httpGet($pageUrl);
        if ($html && preg_match('~"externalId":"(UC[A-Za-z0-9_-]{22})"~', $html, $m)) {
            return $m[1];
        }
        if ($html && preg_match('~itemprop="identifier"\s+content="(UC[A-Za-z0-9_-]{22})"~', $html, $m)) {
            return $m[1];
        }
        return null;
    }

    public function fetchYoutube()
    {
        $channelInput = trim((string) $this->request->getPost('channel_input'));
        $limit = max(1, min(15, (int) ($this->request->getPost('limit') ?: 6)));

        if ($channelInput === '') {
            return redirect()->to('/admin/videos')->with('error', 'कृपया YouTube चैनल ID, @handle या URL दर्ज करें।');
        }

        $channelId = $this->resolveChannelId($channelInput);
        if (! $channelId) {
            return redirect()->to('/admin/videos')->with('error', 'चैनल ID नहीं मिल सका। कृपया सही Channel ID (UC...) या @handle दर्ज करें।');
        }

        $feedXml = $this->httpGet('https://www.youtube.com/feeds/videos.xml?channel_id=' . urlencode($channelId));
        if (! $feedXml) {
            return redirect()->to('/admin/videos')->with('error', 'YouTube चैनल फ़ीड लोड नहीं हो सका।');
        }

        libxml_use_internal_errors(true);
        $xml = simplexml_load_string($feedXml);
        if (! $xml || ! isset($xml->entry)) {
            return redirect()->to('/admin/videos')->with('error', 'चैनल में कोई वीडियो नहीं मिला।');
        }

        $model = new VideoModel();
        $imported = 0;
        $count = 0;

        foreach ($xml->entry as $entry) {
            if ($count >= $limit) {
                break;
            }
            $ytNs = $entry->children('http://www.youtube.com/xml/schemas/2015');
            $videoId = trim((string) ($ytNs->videoId ?? ''));
            if ($videoId === '') {
                continue;
            }
            $count++;

            if ($model->where('youtube_id', $videoId)->first()) {
                continue;
            }

            $title = trim((string) $entry->title);
            $model->insert([
                'title'           => $title,
                'duration'        => 'YouTube',
                'source_type'     => 'youtube',
                'youtube_id'      => $videoId,
                'video_url'       => 'https://www.youtube.com/watch?v=' . $videoId,
                'thumbnail_url'   => 'https://i.ytimg.com/vi/' . $videoId . '/hqdefault.jpg',
                'poster_gradient' => 'linear-gradient(180deg, rgba(0,0,0,0.1), rgba(0,0,0,0.4)), #1E1E1E',
                'sort_order'      => $imported + 1,
                'is_active'       => 1,
            ]);
            $imported++;
        }

        return redirect()->to('/admin/videos')->with('success', "YouTube चैनल से {$imported} नए वीडियो सफलतापूर्वक इम्पोर्ट किए गए!");
    }

    private function handleUpload(string $field, array $allowedExt, string $prefix): ?string
    {
        $file = $this->request->getFile($field);
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $ext = strtolower($file->getExtension());
            if (in_array($ext, $allowedExt, true)) {
                $newName = $prefix . '_' . time() . '_' . random_int(100, 999) . '.' . $ext;
                $file->move(FCPATH . 'uploads/videos', $newName);
                return '/uploads/videos/' . $newName;
            }
        }
        return null;
    }

    public function store()
    {
        $videoUrl = trim((string) $this->request->getPost('video_url'));
        $uploadedVideo = $this->handleUpload('video_file', ['mp4', 'webm', 'ogg', 'mov'], 'vid');
        $uploadedThumb = $this->handleUpload('thumbnail_file', ['jpg', 'jpeg', 'png', 'webp'], 'thumb');

        $youtubeId = $this->extractYoutubeVideoId($videoUrl);
        $sourceType = $youtubeId ? 'youtube' : 'manual';
        $finalUrl = $uploadedVideo ?: ($videoUrl ?: null);
        $finalThumb = $uploadedThumb ?: ($youtubeId ? 'https://i.ytimg.com/vi/' . $youtubeId . '/hqdefault.jpg' : null);

        (new VideoModel())->insert([
            'title'           => trim((string) $this->request->getPost('title')),
            'duration'        => trim((string) $this->request->getPost('duration')) ?: ($youtubeId ? 'YouTube' : '03:00'),
            'source_type'     => $sourceType,
            'youtube_id'      => $youtubeId,
            'video_url'       => $finalUrl,
            'thumbnail_url'   => $finalThumb,
            'poster_gradient' => trim((string) $this->request->getPost('poster_gradient')) ?: 'linear-gradient(180deg, rgba(0,0,0,0.1), rgba(0,0,0,0.4)), #4B0505',
            'sort_order'      => (int) $this->request->getPost('sort_order'),
            'is_active'       => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('/admin/videos')->with('success', 'नया वीडियो सफलतापूर्वक जोड़ा गया।');
    }

    public function update(int $id)
    {
        $model = new VideoModel();
        $video = $model->find($id);
        if (! $video) {
            return redirect()->to('/admin/videos')->with('error', 'वीडियो नहीं मिला।');
        }

        $videoUrl = trim((string) $this->request->getPost('video_url'));
        $uploadedVideo = $this->handleUpload('video_file', ['mp4', 'webm', 'ogg', 'mov'], 'vid');
        $uploadedThumb = $this->handleUpload('thumbnail_file', ['jpg', 'jpeg', 'png', 'webp'], 'thumb');

        $finalUrl = $uploadedVideo ?: ($videoUrl !== '' ? $videoUrl : $video['video_url']);
        $youtubeId = $this->extractYoutubeVideoId($finalUrl);
        $sourceType = $youtubeId ? 'youtube' : 'manual';
        $finalThumb = $uploadedThumb ?: ($youtubeId ? 'https://i.ytimg.com/vi/' . $youtubeId . '/hqdefault.jpg' : $video['thumbnail_url']);

        $model->update($id, [
            'title'           => trim((string) $this->request->getPost('title')),
            'duration'        => trim((string) $this->request->getPost('duration')) ?: '03:00',
            'source_type'     => $sourceType,
            'youtube_id'      => $youtubeId,
            'video_url'       => $finalUrl,
            'thumbnail_url'   => $finalThumb,
            'poster_gradient' => trim((string) $this->request->getPost('poster_gradient')) ?: $video['poster_gradient'],
            'sort_order'      => (int) $this->request->getPost('sort_order'),
            'is_active'       => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        return redirect()->to('/admin/videos')->with('success', 'वीडियो अपडेट किया गया।');
    }

    public function delete(int $id)
    {
        (new VideoModel())->delete($id);
        return redirect()->to('/admin/videos')->with('success', 'वीडियो हटाया गया।');
    }
}
