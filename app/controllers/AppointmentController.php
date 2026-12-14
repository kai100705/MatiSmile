<?php
class AppointmentController extends Controller {
    public function index(): void {
        $u = $this->requireLogin('user');
        $rows = Appointment::forUser($u['id']);
        $this->view('appointments/index', compact('rows'));
    }

    public function cancel(): void {
        $u = $this->requireLogin('user');
        $this->guardPost();
        $a = Appointment::owned((int)($_POST['id'] ?? 0), $u['id']);
        if ($a && Appointment::transition((int)$a['id'], 'cancelled')) {
            $this->flash('Appointment cancelled. Contact the clinic about your reservation fee.');
        }
        $this->redirect('appointment/index');
    }

    public function review(): void {
        $u = $this->requireLogin('user');
        $this->guardPost();
        $a = Appointment::owned((int)($_POST['id'] ?? 0), $u['id']);
        if ($a && $a['status'] === 'completed' && !Review::exists($u['id'], (int)$a['clinic_id'])) {
            Review::add($u['id'], (int)$a['clinic_id'], (int)($_POST['rating'] ?? 5), trim($_POST['comment'] ?? ''));
            $this->flash('Thanks for your review.');
        }
        $this->redirect('appointment/index');
    }
}
