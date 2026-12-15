<?php
// Shows what the Observer pattern recorded.
class AdminActivityController extends AdminController {
    public function index(): void { $this->view('admin/activity', ['rows' => ActivityLog::recent(150)]); }
}
