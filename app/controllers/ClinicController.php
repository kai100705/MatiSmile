<?php
class ClinicController extends Controller {
    public function index(): void {
        $recent = [];                                  // COOKIE: show clinics from the ms_recent cookie
        foreach (Cookie::recentClinics() as $id) { if ($c = Clinic::find($id)) $recent[] = $c; }
        $this->view('clinics/index', compact('recent'));
    }
    public function api(): void { $this->json(Clinic::forMap()); }
}
