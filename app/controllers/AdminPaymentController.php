<?php
class AdminPaymentController extends AdminController {
    public function index(): void { $this->view('admin/payments', ['rows' => Payment::all()]); }
}
