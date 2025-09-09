<?php
namespace App\Controllers;
use App\Core\Controller;

class SystemController extends Controller {
    // config / setup / diagnostics
    public function testDb(): void   { $this->legacy('test_db.php'); }
    public function seedAdmin(): void{ $this->legacy('setup/seed_admin.php'); }

    // email pages (if they are standalone)
    public function email(): void     { $this->legacy('config/email.php'); }
    public function smtpGmail(): void { $this->legacy('lib/smtp_gmail.php'); }
}
