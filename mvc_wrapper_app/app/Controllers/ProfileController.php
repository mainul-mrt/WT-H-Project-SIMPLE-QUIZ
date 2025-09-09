<?php
namespace App\Controllers;
use App\Core\Controller;

class ProfileController extends Controller
{
    public function index(): void
    {
        $this->legacy('profile.php');
    }
}
