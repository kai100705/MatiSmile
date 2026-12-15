<?php
class ClinicController extends Controller {
    public function index(): void {
        $recent = [];                                  // COOKIE: show clinics from the ms_recent cookie
        foreach (Cookie::recentClinics() as $id) { if ($c = Clinic::find($id)) $recent[] = $c; }
        $this->view('clinics/index', compact('recent'));
    }
    public function show(): void {
        $clinic = Clinic::find((int)($_GET['id'] ?? 0));
        if (!$clinic) $this->notFound('Clinic');
        $services = Service::forClinic((int)$clinic['id']);
        $pageLink = Clinic::pageLink((int)$clinic['id']);
        $this->view('clinics/show', compact('clinic', 'services', 'pageLink'));
    }
    public function api(): void { $this->json(Clinic::forMap()); }
}
