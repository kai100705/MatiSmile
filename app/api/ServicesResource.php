<?php
// /api.php/services : read with any key (filter with ?clinic_id=); admin keys create, update, delete.
class ServicesResource extends ApiResource {
    private function shape(array $s): array {
        return ['id' => (int)$s['id'], 'clinic_id' => (int)$s['clinic_id'], 'name' => $s['name'], 'price' => (float)$s['price'], 'duration_minutes' => (int)$s['duration_minutes']];
    }
    private function find(int $id): array { $s = Service::findById($id); if (!$s) ApiKernel::error(404, 'not_found', 'Service not found.'); return $s; }

    public function index(): void {
        $cid = (int)($_GET['clinic_id'] ?? 0);
        $rows = $cid ? Service::forClinic($cid) : Database::get()->query('SELECT * FROM services ORDER BY clinic_id, name')->fetchAll();
        ApiKernel::send(200, array_map([$this, 'shape'], $rows));
    }
    public function show(int $id): void { ApiKernel::send(200, $this->shape($this->find($id))); }

    public function store(): void {
        $this->requireAdmin();
        $cid = (int)($this->body['clinic_id'] ?? 0);
        if (!Clinic::find($cid)) ApiKernel::error(422, 'validation_failed', 'Some fields are not valid.', ['clinic_id' => 'Choose an existing clinic.']);
        [$v, $errors] = Service::validate($this->body);
        if ($errors) ApiKernel::error(422, 'validation_failed', 'Some fields are not valid.', $errors);
        Service::save($cid, $v['name'], $v['price'], $v['duration_minutes']);
        $id = (int)Database::get()->lastInsertId();
        header('Location: api.php/services/' . $id);
        EventDispatcher::dispatch('api.service_created', ['user_id' => $this->user['id'], 'service' => $id]);
        ApiKernel::send(201, $this->shape($this->find($id)));
    }

    public function update(int $id): void {
        $this->requireAdmin();
        $old = $this->find($id);
        [$v, $errors] = Service::validate(array_merge($old, $this->body));
        if ($errors) ApiKernel::error(422, 'validation_failed', 'Some fields are not valid.', $errors);
        Service::save((int)$old['clinic_id'], $v['name'], $v['price'], $v['duration_minutes'], $id);
        ApiKernel::send(200, $this->shape($this->find($id)));
    }

    public function destroy(int $id): void {
        $this->requireAdmin();
        $s = $this->find($id);
        Service::delete($id, (int)$s['clinic_id']);
        EventDispatcher::dispatch('api.service_deleted', ['user_id' => $this->user['id'], 'service' => $id]);
        ApiKernel::send(204);
    }
}
