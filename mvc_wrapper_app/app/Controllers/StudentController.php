<?php
namespace App\Controllers;
use App\Core\Controller;

class StudentController extends Controller {
    public function available(): void   { $this->legacy('student/available_quizzes.php'); }
    public function dashboard(): void   { $this->legacy('student/dashboard.php'); }
    public function results(): void     { $this->legacy('student/results.php'); }
    public function submit(): void      { $this->legacy('student/submit_quiz.php'); }
    public function take(): void        { $this->legacy('student/take_quiz.php'); }
    public function viewAttempt(): void { $this->legacy('student/view_attempt.php'); }
}
