<?php
namespace App\Controllers;
use App\Core\Controller;

class DashboardController extends Controller {
    // choose which dashboard you want as default:
    public function index(): void { $this->legacy('admin/dashboard.php'); }
    public function admin(): void { $this->legacy('admin/dashboard.php'); }
    public function student(): void { $this->legacy('student/dashboard.php'); }
    public function faculty(): void { $this->legacy('faculty/dashboard.php'); }
}
