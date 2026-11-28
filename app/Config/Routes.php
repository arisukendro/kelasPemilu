<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Public landing & catalog
$routes->get('/', 'Home::index');
$routes->get('classes', 'Classes::index');
$routes->get('classes/detail/(:segment)', 'Classes::detail/$1');
$routes->get('instructors/detail/(:num)', 'Classes::instructorDetail/$1');
$routes->get('narasumber/(:num)', 'Classes::instructorDetail/$1');

// Public verification
$routes->get('verifikasi', 'Certificates::verify');
$routes->get('verifikasi/(:any)', 'Certificates::verify/$1');
$routes->get('certificate/regenerate-all', 'Certificates::regenerateAll');

// Authentication
$routes->get('auth/login', 'Auth::login');
$routes->post('auth/login', 'Auth::login');
$routes->get('auth/captcha', 'Auth::captcha');
$routes->get('auth/register', 'Auth::register');
$routes->post('auth/register', 'Auth::register');
$routes->get('auth/logout', 'Auth::logout');

// Protected routes (Requires Login)
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    // User Account & Profile
    $routes->match(['GET', 'POST'], 'auth/profile', 'Auth::profile');
    $routes->match(['GET', 'POST'], 'auth/change-password', 'Auth::changePassword');

    // Dashboard & Material Management
    $routes->get('dashboard', 'Dashboard::index');
    $routes->get('dashboard/classes', 'Dashboard::classes');
    $routes->match(['GET', 'POST'], 'dashboard/add-class', 'Dashboard::addClass');
    $routes->match(['GET', 'POST'], 'dashboard/edit-class/(:num)', 'Dashboard::editClass/$1');
    $routes->get('dashboard/delete-class/(:num)', 'Dashboard::deleteClass/$1');
    $routes->match(['GET', 'POST'], 'dashboard/add-material', 'Dashboard::addMaterial');
    $routes->match(['GET', 'POST'], 'dashboard/add-material/(:num)', 'Dashboard::addMaterial/$1');
    $routes->match(['GET', 'POST'], 'dashboard/edit-material/(:num)', 'Dashboard::editMaterial/$1');
    $routes->get('dashboard/delete-material/(:num)', 'Dashboard::deleteMaterial/$1');

    // Participant Management (Daftar Peserta)
    $routes->get('dashboard/participants', 'Dashboard::participants');
    $routes->get('dashboard/participant-detail/(:num)', 'Dashboard::participantDetail/$1');
    $routes->get('dashboard/participants/(:num)', 'Dashboard::participantDetail/$1');
    $routes->get('dashboard/class-participants/(:num)', 'Dashboard::classParticipants/$1');

    // Instructors Management (Data Pengajar / Narasumber)
    $routes->match(['GET', 'POST'], 'dashboard/instructors', 'Dashboard::instructors');
    $routes->match(['GET', 'POST'], 'dashboard/instructor', 'Dashboard::instructors');
    $routes->get('dashboard/instructor-classes/(:num)', 'Dashboard::instructorClasses/$1');
    $routes->get('dashboard/instructor/(:num)/classes', 'Dashboard::instructorClasses/$1');
    $routes->get('dashboard/instructors/(:num)/classes', 'Dashboard::instructorClasses/$1');
    $routes->post('dashboard/edit-instructor/(:num)', 'Dashboard::editInstructor/$1');
    $routes->get('dashboard/delete-instructor/(:num)', 'Dashboard::deleteInstructor/$1');
    $routes->post('dashboard/update-instructor-signature/(:num)', 'Dashboard::updateInstructorSignature/$1');

    // Certificate Settings (Nomenklatur & Penomoran Sertifikat)
    $routes->match(['GET', 'POST'], 'dashboard/certificate-settings', 'Dashboard::certificateSettings');
    $routes->post('dashboard/update-class-cert-setting/(:num)', 'Dashboard::updateClassCertSetting/$1');

    // Modules Management (Modul 1, Modul 2, dst)
    $routes->post('dashboard/add-module', 'Dashboard::addModule');
    $routes->post('dashboard/edit-module/(:num)', 'Dashboard::editModule/$1');
    $routes->get('dashboard/delete-module/(:num)', 'Dashboard::deleteModule/$1');

    // Tests & Question Bank Management (Pre-Test, Kuis, Post-Test)
    $routes->get('dashboard/tests', 'Dashboard::tests');
    $routes->post('dashboard/add-test', 'Dashboard::addTest');
    $routes->get('dashboard/delete-test/(:num)', 'Dashboard::deleteTest/$1');
    $routes->match(['GET', 'POST'], 'dashboard/test-questions/(:num)', 'Dashboard::testQuestions/$1');
    $routes->post('dashboard/import-questions/(:num)', 'Dashboard::importQuestions/$1');
    $routes->post('dashboard/update-test-settings/(:num)', 'Dashboard::updateTestSettings/$1');
    $routes->get('dashboard/delete-question/(:num)', 'Dashboard::deleteQuestion/$1');

    // Enrollment & Learning
    $routes->get('classes/enroll/(:num)', 'Classes::enroll/$1');
    $routes->get('classroom/(:num)', 'Learning::classroom/$1');
    $routes->get('learning/material/(:num)', 'Learning::material/$1');
    $routes->get('learning/complete/(:num)', 'Learning::completeMaterial/$1');

    // Exams & Tests (Pre-test, Kuis, Post-test)
    $routes->get('exam/start/(:num)', 'Exam::start/$1');
    $routes->post('exam/submit/(:num)', 'Exam::submit/$1');
    $routes->get('exam/result/(:num)', 'Exam::result/$1');

    // Attendance
    $routes->post('attendance/checkin/(:num)', 'AttendanceController::checkin/$1');

    // Certificates
    $routes->get('certificate/view/(:num)', 'Certificates::view/$1');
    $routes->get('certificate/download/(:num)', 'Certificates::download/$1');
    $routes->get('certificate/instructor/(:num)', 'Certificates::claimInstructor/$1');
    $routes->get('certificate/instructor/(:num)/(:num)', 'Certificates::claimInstructor/$1/$2');
    $routes->get('certificate/regenerate-all', 'Certificates::regenerateAll');
});
