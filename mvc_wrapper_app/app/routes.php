<?php
return [
    // default dashboard
    'dashboard'           => ['DashboardController','index'],
    'admin-dashboard'     => ['DashboardController','admin'],
    'student-dashboard'   => ['DashboardController','student'],
    'faculty-dashboard'   => ['DashboardController','faculty'],

    // auth & profile
    'login'               => ['AuthController','login'],
    'process-login'       => ['AuthController','processLogin'],
    'logout'              => ['AuthController','logout'],
    'forgot'              => ['AuthController','forgot'],
    'reset'               => ['AuthController','reset'],
    'signup'              => ['AuthController','signup'],
    'signup-student'      => ['AuthController','signupStudent'],
    'signup-faculty'      => ['AuthController','signupFaculty'],
    'send-otp'            => ['AuthController','sendOtp'],
    'profile'             => ['AuthController','profile'],
    'router'              => ['AuthController','router'],

    // admin
    'manage-users'        => ['AdminController','manageUsers'],
    'verify-faculty'      => ['AdminController','verifyFaculty'],

    // faculty
    'faculty-create-quiz' => ['FacultyController','createQuiz'],
    'faculty-grade-quiz'  => ['FacultyController','gradeQuiz'],
    'faculty-results'     => ['FacultyController','results'],
    'faculty-save-quiz'   => ['FacultyController','saveQuiz'],
    'faculty-home'        => ['FacultyController','dashboard'],

    // student
    'available-quizzes'   => ['StudentController','available'],
    'student-results'     => ['StudentController','results'],
    'take-quiz'           => ['StudentController','take'],
    'submit-quiz'         => ['StudentController','submit'],
    'view-attempt'        => ['StudentController','viewAttempt'],
    'student-home'        => ['StudentController','dashboard'],

    // system / setup
    'test-db'             => ['SystemController','testDb'],
    'seed-admin'          => ['SystemController','seedAdmin'],
    'email'               => ['SystemController','email'],
    'smtp-gmail'          => ['SystemController','smtpGmail'],
];
