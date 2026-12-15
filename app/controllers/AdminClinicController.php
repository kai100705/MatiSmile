<?php
class AdminClinicController extends AdminController {
    public function index(): void { $this->view('admin/clinics', ['rows' => Clinic::allWithServiceCount()]); }

    // Shows the add/edit form (GET) and saves it (POST).
    public function form(): void {
        $id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
        $c = ['name' => '', 'address' => '', 'phone' => '', 'opening_time' => '09:00', 'closing_time' => '17:00', 'latitude' => '6.9553000', 'longitude' => '126.2169000', 'photo' => null];
        if ($id && !($c = Clinic::find($id))) $this->notFound('Clinic');
        $currentPhoto = $c['photo'] ?? null;
        $pageLink = $id ? (Clinic::pageLink($id) ?? ['display_name' => '', 'url' => '']) : ['display_name' => '', 'url' => ''];
        $errors = [];
        if ($this->isPost()) {
            $this->guardPost();
            [$c, $errors] = Clinic::validate($_POST);
            [$pageLink, $linkErrors] = Clinic::validatePageLink($_POST);
            $errors = array_merge($errors, $linkErrors);
            $c['photo'] = $currentPhoto;
            $photo = null;
            if (!$errors) {
                [$photo, $photoError] = $this->uploadPhoto();
                if ($photoError !== null) $errors['photo'] = $photoError;
            }
            if (!$errors) {
                $newId = Clinic::save($c, $id, $photo);
                Clinic::savePageLink($newId, $pageLink);
                $this->flash('Clinic saved.');
                if ($id) $this->redirect('adminclinic/index');
                $this->redirect('adminservice/index', ['clinic' => $newId]);
            }
            $errors = array_values($errors);
        }
        $this->view('admin/clinic_form', compact('c', 'id', 'errors', 'pageLink'));
    }

    private function uploadPhoto(): array {
        $upload = $_FILES['photo'] ?? null;
        if (!$upload || ($upload['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return [null, null];
        if (($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) return [null, 'The photo upload failed. Try again with a smaller image.'];
        if ((int)($upload['size'] ?? 0) < 1 || (int)$upload['size'] > 5 * 1024 * 1024) {
            return [null, 'Choose an image smaller than 5 MB.'];
        }

        $tmp = $upload['tmp_name'] ?? '';
        if (!is_string($tmp) || !is_uploaded_file($tmp)) return [null, 'The uploaded photo could not be verified.'];
        $image = getimagesize($tmp);
        $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $mime = is_array($image) ? ($image['mime'] ?? '') : '';
        if (!isset($extensions[$mime])) return [null, 'Use a JPG, PNG, or WebP image.'];

        $directory = BASE_PATH . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'clinics';
        if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
            return [null, 'The photo could not be saved. Check the uploads folder permissions.'];
        }
        $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
        if (!move_uploaded_file($tmp, $directory . DIRECTORY_SEPARATOR . $filename)) {
            return [null, 'The photo could not be saved. Check the uploads folder permissions.'];
        }
        return ['uploads/clinics/' . $filename, null];
    }

    public function delete(): void {
        $this->guardPost();
        Clinic::delete((int)($_POST['id'] ?? 0));
        $this->flash('Clinic deleted.');
        $this->redirect('adminclinic/index');
    }
}
