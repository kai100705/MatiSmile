<?php
// Uses the PaymentGateway interface only. Whether it is the demo or PayMongo is decided by PaymentGatewayFactory.
class PaymentController extends Controller {
    public function pay(): void {
        $u = $this->requireLogin('user');
        $id = (int)($_GET['appt'] ?? $_POST['appt'] ?? 0);
        $a = Payment::detail($id, $u['id']);
        if (!$a) $this->notFound('Appointment');
        if ($a['pstatus'] === 'paid') $this->redirect('appointment/index');
        $gateway = PaymentGatewayFactory::make();
        $error = '';
        if (!$gateway->isLive()) {
            if ($this->isPost()) {
                $this->guardPost();
                $co = $gateway->createCheckout($a, '', '');
                Payment::markPaid((int)$a['pid'], 'demo', $co['reference']);
                EventDispatcher::dispatch('payment.paid', ['appointment' => (int)$a['id'], 'amount' => $a['amount'], 'method' => 'demo']);
                $this->flash('Payment received (demo). The clinic will confirm your appointment.');
                $this->redirect('appointment/index');
            }
        } else {
            $base = (Cookie::isHttps() ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
            try {
                $co = $gateway->createCheckout($a, $base . '/' . url('payment/callback', ['appt' => $a['id']]), $base . '/' . url('appointment/index'));
                Payment::setReference((int)$a['pid'], $co['reference']);
                header('Location: ' . $co['url']); exit;
            } catch (RuntimeException $e) { $error = $e->getMessage(); }
        }
        $this->view('payment/pay', compact('a', 'error'));
    }

    // The gateway sends the customer back here after checkout; we ask the gateway to confirm before marking paid.
    public function callback(): void {
        $u = $this->requireLogin('user');
        $a = Payment::detail((int)($_GET['appt'] ?? 0), $u['id']);
        $ok = false;
        if ($a && $a['reference_no'] && $a['pstatus'] !== 'paid') {
            try { $method = PaymentGatewayFactory::make()->verify($a['reference_no']); } catch (RuntimeException $e) { $method = null; }
            if ($method && $method !== 'demo') {
                $ok = true;
                Payment::markPaid((int)$a['pid'], $method);
                EventDispatcher::dispatch('payment.paid', ['appointment' => (int)$a['id'], 'amount' => $a['amount'], 'method' => $method]);
            }
        }
        $this->flash($ok ? 'Payment received. The clinic will confirm your appointment.' : 'We could not confirm your payment yet. If you were charged, contact the clinic.');
        $this->redirect('appointment/index');
    }
}
