<?php
class AdminServiceController extends AdminController {
    // Lists a clinic's services and handles add/edit (POST).
    public function index(): void {
        $cid = (int)($_GET['clinic'] ?? $_POST['clinic'] ?? 0);
        $clinic = Clinic::find($cid);
        if (!$clinic) $this->notFound('Clinic');
        $err = '';
        if ($this->isPost()) {
            $this->guardPost();
            [$v, $errs] = Service::validate($_POST);
            if ($errs) {
                $err = implode(' ', $errs);
            } else {
                Service::save($cid, $v['name'], $v['price'], $v['duration_minutes'], (int)($_POST['id'] ?? 0));
                $this->flash('Service saved.');
                $this->redirect('adminservice/index', ['clinic' => $cid]);
            }
        }
        $edit = isset($_GET['edit']) ? Service::find((int)$_GET['edit'], $cid) : null;
        $this->view('admin/services', ['clinic' => $clinic, 'cid' => $cid, 'rows' => Service::forClinic($cid), 'edit' => $edit, 'err' => $err]);
    }

    public function delete(): void {
        $this->guardPost();
        $cid = (int)($_POST['clinic'] ?? 0);
        Service::delete((int)($_POST['id'] ?? 0), $cid);
        $this->flash('Service deleted.');
        $this->redirect('adminservice/index', ['clinic' => $cid]);
    }
}
