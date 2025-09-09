<?php
namespace App\Controllers;
use App\Core\Controller;

class AuthController extends Controller {
    public function login(): void         { $this->legacy('index.php'); }
    public function processLogin(): void  { $this->legacy('process_login.php'); }
    public function logout(): void        { $this->legacy('logout.php'); }
    public function forgot(): void        { $this->legacy('forgot.php'); }
    public function reset(): void         { $this->legacy('reset.php'); }
    public function signup(): void        { $this->legacy('signup.php'); }
    public function signupStudent(): void { $this->legacy('signup_student.php'); }
    public function signupFaculty(): void { $this->legacy('signup_faculty.php'); }
    public function sendOtp(): void       { $this->legacy('send_otp.php'); }
    public function profile(): void       { $this->legacy('profile.php'); }
    public function router(): void        { $this->legacy('router.php'); }
}
