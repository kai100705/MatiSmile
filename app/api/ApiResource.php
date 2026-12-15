<?php
// Base class for one REST resource. A resource overrides only the verbs it supports;
// everything else automatically answers "405 Method Not Allowed".
//   index   = GET /resource           (Read, list)
//   show    = GET /resource/{id}      (Read, one)
//   store   = POST /resource          (Create)
//   update  = PUT or PATCH /resource/{id}   (Update)
//   destroy = DELETE /resource/{id}   (Delete)
abstract class ApiResource {
    /** @var array{id:int,name:string,role:string,key_id:int} */
    protected array $user;
    protected array $body = [];

    public function __construct(array $user, array $body) { $this->user = $user; $this->body = $body; }

    public function index(): void   { ApiKernel::methodNotAllowed(['GET']); }
    public function show(int $id): void    { ApiKernel::methodNotAllowed(['GET']); }
    public function store(): void   { ApiKernel::methodNotAllowed(['GET']); }
    public function update(int $id): void  { ApiKernel::methodNotAllowed(['GET']); }
    public function destroy(int $id): void { ApiKernel::methodNotAllowed(['GET']); }

    protected function isAdmin(): bool { return $this->user['role'] === 'admin'; }
    protected function requireAdmin(): void { if (!$this->isAdmin()) ApiKernel::error(403, 'forbidden', 'Only an admin key can do this.'); }
}
