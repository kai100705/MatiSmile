<?php
class AuthController extends Controller {
    public function login(): void {
        if (Auth::user()) $this->redirect('dashboard/index');
        $error = ''; $email = '';
        if ($this->isPost()) {
            $email = strtolower(trim($_POST['email'] ?? ''));
            $ip = Security::ip();
            if (!csrf_ok()) {
                $error = 'Your session expired. Please try again.';
            } elseif (LoginAttempt::locked($email, $ip)) {
                $error = 'Too many failed attempts. Please wait ' . LOGIN_LOCK_MINUTES . ' minutes and try again.';
            } else {
                $u = User::findByEmail($email);
                // password_verify runs even for unknown emails so response time does not reveal which emails exist
                $hash = $u['password'] ?? '$2y$10$y.4S0ihvUTQcXUt/7QdIJeUOE1WhwBvHwkpYjE6aJg2ZojBYBNxPW';
                if (password_verify($_POST['password'] ?? '', $hash) && $u && $u['is_active']) {
                    LoginAttempt::clear($email, $ip);
                    Auth::login($u, !empty($_POST['remember']));
                    EventDispatcher::dispatch('user.login', ['user_id' => (int)$u['id'], 'remember' => !empty($_POST['remember'])]);
                    $this->redirect('dashboard/index');
                }
                LoginAttempt::fail($email, $ip);
                EventDispatcher::dispatch('user.login_failed', ['email' => $email]);
                $error = 'Email or password is incorrect.';
            }
        }
        $this->view('auth/login', compact('error', 'email'));
    }

    public function register(): void {
        if (Auth::user()) $this->redirect('dashboard/index');
        $errors = []; $v = ['name' => '', 'email' => '', 'phone' => ''];
        if ($this->isPost()) {
            foreach ($v as $k => $_) $v[$k] = trim($_POST[$k] ?? '');
            $v['email'] = strtolower($v['email']);
            $pass = $_POST['password'] ?? '';
            if (!csrf_ok()) $errors[] = 'Your session expired. Please try again.';
            if (mb_strlen($v['name']) < 2) $errors[] = 'Enter your full name.';
            if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
            if ($v['phone'] !== '' && !preg_match('/^[0-9+\-\s]{7,20}$/', $v['phone'])) $errors[] = 'Enter a valid phone number, or leave it blank.';
            if ($p = Security::passwordProblem($pass)) $errors[] = $p;
            if ($pass !== ($_POST['confirm'] ?? '')) $errors[] = 'The passwords do not match.';
            if (!$errors && User::findByEmail($v['email'])) $errors[] = 'That email is already registered. Try logging in.';
            if (!$errors) {
                $id = User::create($v['name'], $v['email'], $v['phone'], $pass);
                Auth::login(['id' => $id, 'name' => $v['name'], 'role' => 'user']);
                EventDispatcher::dispatch('user.registered', ['user_id' => $id]);
                $this->redirect('dashboard/index');
            }
        }
        $this->view('auth/register', compact('errors', 'v'));
    }

    public function logout(): void {
        // Log-out is a POST with a CSRF token, so another website cannot log people out by embedding a link.
        if ($this->isPost() && csrf_ok()) { EventDispatcher::dispatch('user.logout'); Auth::logout(); }
        $this->redirect('home/index');
    }

    // One-time setup: creates the first admin, then locks itself.
    public function setup(): void {
        $exists = User::adminExists(); $msg = '';
        if (!$exists && $this->isPost() && csrf_ok()) {
            $name = trim($_POST['name'] ?? ''); $email = strtolower(trim($_POST['email'] ?? '')); $pass = $_POST['password'] ?? '';
            if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && !Security::passwordProblem($pass) && !User::findByEmail($email)) {
                User::create($name, $email, '', $pass, 'admin');
                $exists = true; $msg = 'Admin created. You can now log in.';
            } else {
                $msg = 'Enter a name, an unused email, and a password of at least 8 characters with a letter and a number.';
            }
        }
        $this->view('auth/setup', compact('exists', 'msg'));
    }
}
