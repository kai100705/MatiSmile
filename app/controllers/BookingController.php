<?php
class BookingController extends Controller {
    public function create(): void {
        $this->requireLogin('user');
        $clinic = Clinic::find((int)($_GET['clinic'] ?? 0));
        if (!$clinic) $this->redirect('clinic/index');
        Cookie::addRecentClinic((int)$clinic['id']);                    // COOKIE: remember recently viewed clinics
        $pref = Cookie::get('ms_pref_time', 'any');                      // COOKIE: read the saved preferred time of day
        $services = Service::forClinic((int)$clinic['id']);
        $this->view('booking/create', compact('clinic', 'services', 'pref'));
    }

    public function store(): void {
        $u = $this->requireLogin('user');
        $this->guardPost();
        $cid = (int)($_POST['clinic'] ?? 0);
        $r = BookingFacade::book($u['id'], $cid, (int)($_POST['service'] ?? 0), (string)($_POST['date'] ?? ''), (string)($_POST['time'] ?? ''));
        if (!$r['ok']) {
            $this->flash($r['error']);
            $this->redirect('booking/create', ['clinic' => $cid]);
        }
        $this->redirect('payment/pay', ['appt' => $r['id']]);
    }

    // JSON used by public/js/book.js
    public function slots(): void {
        $this->requireLogin('user');
        $this->json(Appointment::availableSlots((int)($_GET['clinic'] ?? 0), (int)($_GET['service'] ?? 0), (string)($_GET['date'] ?? '')));
    }
}
