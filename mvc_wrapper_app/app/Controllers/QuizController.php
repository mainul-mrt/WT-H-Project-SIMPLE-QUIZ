<?php
namespace App\Controllers;
use App\Core\Controller;

class QuizController extends Controller
{
    public function create(): void      { $this->legacy('create_quiz.php'); }
    public function save(): void        { $this->legacy('save_quiz.php'); }
    public function available(): void   { $this->legacy('available_quizzes.php'); }
    public function take(): void        { $this->legacy('take_quiz.php'); }
    public function submit(): void      { $this->legacy('submit_quiz.php'); }
    public function grade(): void       { $this->legacy('grade_quiz.php'); }
    public function results(): void     { $this->legacy('results.php'); }
    public function viewAttempt(): void { $this->legacy('view_attempt.php'); }
}
