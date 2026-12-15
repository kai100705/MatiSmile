<?php
class DashboardController extends Controller {
    public function index(): void {
        $u = $this->requireLogin();
        if ($u['role'] === 'admin') {
            $stats = [
                'Users' => User::countPatients(),
                'Clinics' => Clinic::count(),
                'Pending appointments' => Appointment::countPending(),
                'Paid payments' => Payment::countPaid(),
                'Fees collected (PHP)' => number_format(Payment::revenue(), 2),
            ];
            $this->view('dashboard/admin', ['stats' => $stats, 'adminNav' => true]);
        } else {
            $this->view('dashboard/user', [
                'next' => Appointment::upcoming($u['id']),
                'clinics' => Clinic::all(),
            ]);
        }
    }
}
