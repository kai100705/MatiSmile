<?php
class AdminUserController extends AdminController {
    public function index(): void { $this->view('admin/users', ['rows' => User::patients()]); }
    public function toggle(): void {
        $this->guardPost();
        User::toggle((int)($_POST['id'] ?? 0));
        $this->redirect('adminuser/index');
    }
}
