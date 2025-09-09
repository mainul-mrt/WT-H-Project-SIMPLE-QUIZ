<?php
namespace App\Controllers;
use App\Core\Controller;

class AdminController extends Controller {
    public function manageUsers(): void   { $this->legacy('admin/manage_users.php'); }
    public function verifyFaculty(): void { $this->legacy('admin/verify_faculty.php'); }
}
