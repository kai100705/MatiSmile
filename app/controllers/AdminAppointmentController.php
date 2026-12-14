<?php
class AdminAppointmentController extends AdminController {
    public function index(): void { $this->view('admin/appointments', ['rows' => Appointment::all()]); }
    public function status(): void {
        $this->guardPost();
        $ok = Appointment::transition((int)($_POST['id'] ?? 0), (string)($_POST['status'] ?? ''));
        $this->flash($ok ? 'Appointment updated.' : 'That status change is not allowed.');
        $this->redirect('adminappointment/index');
    }
}
