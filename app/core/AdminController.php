<?php
// Base for every admin controller: only admins get in, and the admin menu is shown.
abstract class AdminController extends Controller {
    protected array $admin;
    public function __construct() { $this->admin = $this->requireLogin('admin'); }
    protected function view(string $view, array $data = []): void { $data['adminNav'] = true; parent::view($view, $data); }
}
