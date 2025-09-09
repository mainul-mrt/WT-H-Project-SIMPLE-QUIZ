<?php
namespace App\Controllers;
use App\Core\Controller;

class FacultyController extends Controller {
    public function createQuiz(): void { $this->legacy('faculty/create_quiz.php'); }
    public function gradeQuiz(): void  { $this->legacy('faculty/grade_quiz.php'); }
    public function results(): void    { $this->legacy('faculty/results.php'); }
    public function saveQuiz(): void   { $this->legacy('faculty/save_quiz.php'); }
    public function dashboard(): void  { $this->legacy('faculty/dashboard.php'); }
}
