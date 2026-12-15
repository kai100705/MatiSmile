<?php
// Lets a logged-in user create and revoke the API keys used by the REST API (api.php).
class ApikeyController extends Controller {
    public function index(): void {
        $u = $this->requireLogin();
        $newKey = Session::get('new_api_key');          // SESSION: the plain key is kept for one page view only
        Session::forget('new_api_key');
        $this->view('apikeys/index', ['keys' => ApiKey::forUser($u['id']), 'newKey' => $newKey]);
    }

    public function create(): void {
        $u = $this->requireLogin();
        $this->guardPost();
        $label = mb_substr(trim($_POST['label'] ?? ''), 0, 80);
        if ($label === '') { $this->flash('Give the key a name so you can recognise it later.'); $this->redirect('apikey/index'); }
        if (count(array_filter(ApiKey::forUser($u['id']), fn($k) => !$k['revoked'])) >= 5) {
            $this->flash('You can have up to 5 active keys. Revoke one first.'); $this->redirect('apikey/index');
        }
        Session::set('new_api_key', ApiKey::create($u['id'], $label));
        EventDispatcher::dispatch('apikey.created', ['label' => $label]);
        $this->redirect('apikey/index');
    }

    public function revoke(): void {
        $u = $this->requireLogin();
        $this->guardPost();
        if (ApiKey::revoke((int)($_POST['id'] ?? 0), $u['id'])) { EventDispatcher::dispatch('apikey.revoked', ['id' => (int)$_POST['id']]); $this->flash('Key revoked.'); }
        $this->redirect('apikey/index');
    }
}
