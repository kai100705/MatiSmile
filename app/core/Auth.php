<?php
// Who is logged in. Uses the PHP session, plus an optional "remember me" cookie.
class Auth {
    public static function user(): ?array { return $_SESSION['user'] ?? null; }

    public static function login(array $u, bool $remember = false): void {
        session_regenerate_id(true);   // new session id after log-in (stops session fixation)
        $_SESSION['user'] = ['id' => (int)$u['id'], 'name' => $u['name'], 'role' => $u['role']];
        $_SESSION['login_at'] = time();
        if ($remember) Cookie::set('ms_remember', AuthToken::issue((int)$u['id']), AuthToken::DAYS);
    }

    // If the session is empty but a valid "remember me" cookie exists, log the person back in and rotate the token.
    public static function restore(): void {
        $c = Cookie::get('ms_remember');
        if ($c === null || self::user()) return;
        $u = AuthToken::consume($c);
        if ($u) { self::login($u, true); EventDispatcher::dispatch('user.login_remembered', ['user_id' => (int)$u['id']]); }
        else Cookie::forget('ms_remember');
    }

    public static function logout(): void {
        if ($c = Cookie::get('ms_remember')) { AuthToken::forget($c); Cookie::forget('ms_remember'); }
        Session::destroy();
    }
}
