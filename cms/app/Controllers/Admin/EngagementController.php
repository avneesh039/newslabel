<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LiveUpdateModel;
use App\Models\PollModel;
use App\Models\SubscriberModel;

class EngagementController extends BaseController
{
    public function index(): string
    {
        $liveModel = new LiveUpdateModel();
        $subModel = new SubscriberModel();

        $editLiveId = (int) $this->request->getGet('edit_live');
        $editSubId = (int) $this->request->getGet('edit_sub');

        return view('admin/engagement', [
            'pageTitle'   => 'पोल, लाइव अपडेट्स और सब्सक्राइबर्स',
            'activeNav'   => 'engagement',
            'poll'        => (new PollModel())->getActiveWithOptions(),
            'liveUpdates' => $liveModel->orderBy('sort_order', 'ASC')->findAll(),
            'subscribers' => $subModel->orderBy('id', 'DESC')->findAll(),
            'editingLive' => $editLiveId > 0 ? $liveModel->find($editLiveId) : null,
            'editingSub'  => $editSubId > 0 ? $subModel->find($editSubId) : null,
        ]);
    }

    public function storeLiveUpdate()
    {
        (new LiveUpdateModel())->insert([
            'time_label' => trim((string) $this->request->getPost('time_label')) ?: date('H:i') . ' IST',
            'content'    => trim((string) $this->request->getPost('content')),
            'sort_order' => (int) $this->request->getPost('sort_order'),
            'is_active'  => $this->request->getPost('is_active') ? 1 : 0,
        ]);
        return redirect()->to('/admin/engagement')->with('success', 'लाइव अपडेट जोड़ा गया।');
    }

    public function updateLiveUpdate(int $id)
    {
        (new LiveUpdateModel())->update($id, [
            'time_label' => trim((string) $this->request->getPost('time_label')),
            'content'    => trim((string) $this->request->getPost('content')),
            'sort_order' => (int) $this->request->getPost('sort_order'),
            'is_active'  => $this->request->getPost('is_active') ? 1 : 0,
        ]);
        return redirect()->to('/admin/engagement')->with('success', 'लाइव अपडेट संशोधित किया गया।');
    }

    public function deleteLiveUpdate(int $id)
    {
        (new LiveUpdateModel())->delete($id);
        return redirect()->to('/admin/engagement')->with('success', 'लाइव अपडेट हटाया गया।');
    }

    public function savePoll()
    {
        $question = trim((string) $this->request->getPost('question'));
        $optionsRaw = trim((string) $this->request->getPost('options_text'));
        $lines = array_values(array_filter(array_map('trim', explode("\n", $optionsRaw))));

        if ($question !== '' && count($lines) >= 2) {
            $pollModel = new PollModel();
            $pollModel->where('is_active', 1)->set(['is_active' => 0])->update();
            $pollId = $pollModel->insert(['question' => $question, 'is_active' => 1], true);

            $db = \Config\Database::connect();
            foreach ($lines as $idx => $label) {
                $db->table('poll_options')->insert([
                    'poll_id'    => $pollId,
                    'label'      => $label,
                    'votes'      => 0,
                    'sort_order' => $idx + 1,
                ]);
            }
        }
        return redirect()->to('/admin/engagement')->with('success', 'नया जनमत पोल सक्रिय किया गया।');
    }

    public function storeSubscriber()
    {
        $email = trim((string) $this->request->getPost('email'));
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $model = new SubscriberModel();
            if (! $model->where('email', $email)->first()) {
                $model->insert(['email' => $email]);
            }
        }
        return redirect()->to('/admin/engagement')->with('success', 'सब्सक्राइबर जोड़ा गया।');
    }

    public function updateSubscriber(int $id)
    {
        $email = trim((string) $this->request->getPost('email'));
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            (new SubscriberModel())->update($id, ['email' => $email]);
        }
        return redirect()->to('/admin/engagement')->with('success', 'सब्सक्राइबर ईमेल अपडेट किया गया।');
    }

    public function deleteSubscriber(int $id)
    {
        (new SubscriberModel())->delete($id);
        return redirect()->to('/admin/engagement')->with('success', 'सब्सक्राइबर हटाया गया।');
    }
}
