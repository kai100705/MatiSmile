<?php
// SESSION AND COOKIE DEMO: shows what is stored in the session and in cookies, lets you set a
// preference cookie, and lets you clear everything. Useful for showing how setting, storing and
// retrieving data works in PHP.
class AccountController extends Controller {
    public function session(): void {
        $this->requireLogin();
        $this->view('account/session', [
            'sessionInfo' => [
                'Session name' => session_name(),
                'Session ID (shortened)' => substr(session_id(), 0, 8) . '...',
                'Logged in as' => Auth::user()['name'] . ' (' . Auth::user()['role'] . ')',
                'Logged in at' => date('M j, Y g:i:s A', (int)Session::get('login_at', time())),
                'Last activity' => date('g:i:s A', (int)Session::get('last_seen')),
                'Idle timeout' => (Session::IDLE_SECONDS / 60) . ' minutes',
                'CSRF token stored' => Session::get('csrf') ? 'Yes' : 'No',
            ],
            'cookies' => [
                ['MATISMILE_SID', 'Session ID', 'Until you close the browser', 'HttpOnly, SameSite=Lax' . (Cookie::isHttps() ? ', Secure' : '')],
                ['ms_remember', 'Remember me token', '30 days', 'HttpOnly, hashed in database'],
                ['ms_recent', 'Recently viewed clinic IDs', '30 days', 'SameSite=Lax'],
                ['ms_pref_time', 'Preferred time of day', '1 year', 'SameSite=Lax'],
            ],
            'present' => array_keys($_COOKIE),
            'pref' => Cookie::get('ms_pref_time', 'any'),
            'recent' => Cookie::get('ms_recent', ''),
            'remember' => Cookie::get('ms_remember') !== null,
        ]);
    }

    // SET data: store the preferred time of day in a cookie and in the session.
    public function preference(): void {
        $this->requireLogin();
        $this->guardPost();
        $pref = in_array($_POST['pref'] ?? '', ['morning', 'afternoon', 'any'], true) ? $_POST['pref'] : 'any';
        Cookie::set('ms_pref_time', $pref, 365, false);
        Session::set('pref_time', $pref);
        $this->flash('Preference saved in a cookie. New bookings will start on a ' . ($pref === 'any' ? 'first available' : $pref) . ' time.');
        $this->redirect('account/session');
    }

    public function clear(): void {
        $this->requireLogin();
        $this->guardPost();
        Cookie::forget('ms_recent'); Cookie::forget('ms_pref_time'); Session::forget('pref_time');
        $this->flash('Recently viewed clinics and your preference were cleared.');
        $this->redirect('account/session');
    }
}
