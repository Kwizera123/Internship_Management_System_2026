<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\InternshipOpportunityController;
use App\Http\Controllers\InternshipApplicationController;
use App\Http\Controllers\Admin\InternshipApplicationController as AdminInternshipApplicationController;
use App\Http\Controllers\Admin\InternshipController;


Route::get('/', [HomeController::class, 'index']);
Route::get('/hello', [HomeController::class, 'hello']);
Route::get('/student', [HomeController::class, 'student']);
//Route::get('/student/{id}', [HomeController::class, 'student']);

Route::get('/login', [LoginController::class, 'showLoginForm'])
          ->middleware('guest')
          ->name('login');

Route::post('/login', [LoginController::class, 'login']);

Route::get('/dashboard', [DashboardController::class, 'index'])
          ->middleware('auth');

Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
          ->middleware(['auth', 'role:admin'])
          ->name('admin.dashboard');

Route::get('/admin/students', [DashboardController::class, 'students'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.students');

Route::get('/admin/students/create', [DashboardController::class, 'createStudent'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.students.create');

Route::post('/admin/students', [DashboardController::class, 'storeStudent'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.students.store');

Route::get('/admin/students/{student}/edit', [DashboardController::class, 'editStudent'])
    ->middleware(['auth','role:admin'])
    ->name('admin.students.edit');

Route::put('/admin/students/{student}', [DashboardController::class, 'updateStudent'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.students.update');

Route::get('/admin/institutions', [DashboardController::class, 'institutions'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.institutions');

Route::get('/admin/institutions/{institution}/edit', [DashboardController::class, 'editInstitution'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.institutions.edit');

Route::get('/admin/institutions/create', [DashboardController::class, 'createInstitution'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.institutions.create');

Route::post('/admin/institutions', [DashboardController::class, 'storeInstitution'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.institutions.store');

Route::put('/admin/institutions/{institution}', [DashboardController::class, 'updateInstitution'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.institutions.update');

Route::delete('/admin/institutions/{institution}', [DashboardController::class, 'destroyInstitution'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.institutions.destroy');



Route::get('/admin/organizations', [OrganizationController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.organizations');
    
Route::get('/admin/organizations/create', [OrganizationController::class, 'create'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.organizations.create');

Route::post('/admin/organizations', [OrganizationController::class, 'store'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.organizations.store');

Route::get('/admin/organizations/{organization}/edit', [OrganizationController::class, 'edit'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.organizations.edit');

Route::put('/admin/organizations/{organization}', [OrganizationController::class, 'update'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.organizations.update');

Route::delete('/admin/organizations/{organization}', [OrganizationController::class, 'destroy'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.organizations.destroy');

Route::get('/admin/internship-opportunities', [InternshipOpportunityController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.internship-opportunities');

Route::get('/admin/internship-opportunities/create', [InternshipOpportunityController::class, 'create'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.internship-opportunities.create');
    
Route::post('/admin/internship-opportunities', [InternshipOpportunityController::class, 'store'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.internship-opportunities.store');

Route::patch('/admin/internship-opportunities/{opportunity}/approve', [InternshipOpportunityController::class, 'approve'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.internship-opportunities.approve');

Route::patch('/admin/internship-opportunities/{opportunity}/reject', [InternshipOpportunityController::class, 'reject'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.internship-opportunities.reject');

Route::patch('/admin/internship-opportunities/{opportunity}/publish', [InternshipOpportunityController::class, 'publish'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.internship-opportunities.publish');

Route::patch('/admin/internship-opportunities/{opportunity}/close', [InternshipOpportunityController::class, 'close'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.internship-opportunities.close');



Route::get('/student/internship-opportunities', [InternshipApplicationController::class, 'index'])
    ->middleware(['auth', 'role:student'])
    ->name('student.internship-opportunities');


Route::get('/admin/internship-applications', [InternshipApplicationController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.internship-applications');

Route::get('/admin/internship-applications/{application}', [AdminInternshipApplicationController::class, 'show'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.internship-applications.show');

Route::patch('/admin/internship-applications/{application}/status', [AdminInternshipApplicationController::class, 'updateStatus'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.internship-applications.update-status');


Route::get('/student/my-applications', [InternshipApplicationController::class, 'myApplications'])
    ->middleware(['auth', 'role:student'])
    ->name('student.my-applications');
    



Route::get('/admin/internship-applications', [AdminInternshipApplicationController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.internship-applications');

Route::get('/admin/internships', [InternshipController::class, 'index'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.internships');

Route::get('/admin/internships/applications', [InternshipController::class, 'applications'])
    ->middleware(['auth', 'role:admin'])
    ->name('admin.internships.applications');
    


Route::get('/student/internship-opportunities/{opportunity}/apply', [InternshipApplicationController::class, 'create'])
    ->middleware(['auth', 'role:student'])
    ->name('student.internship-applications.create');

Route::post('/student/internship-opportunities/{opportunity}/apply', [InternshipApplicationController::class, 'store'])
    ->middleware(['auth', 'role:student'])
    ->name('student.internship-applications.store');




Route::get('/student/dashboard', [DashboardController::class, 'student'])
          ->middleware(['auth', 'role:student'])
          ->name('student.dashboard');

Route::post('/logout', [LoginController::class, 'logout'])
          ->middleware('auth')
          ->name('logout');