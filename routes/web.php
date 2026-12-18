<?php

use Illuminate\Support\Facades\Route;

// Public Frontend Pages
Route::view('/', 'frontend.pages.index')->name('home');
Route::view('/jobs', 'frontend.pages.jobs')->name('jobs.index');
Route::view('/doctors', 'frontend.pages.doctors')->name('doctors.index');
Route::view('/hospitals', 'frontend.pages.hospitals')->name('hospitals.index');
Route::view('/plans', 'frontend.pages.plans')->name('plans.index');
Route::view('/about-us', 'frontend.pages.about')->name('about');
Route::view('/contact-us', 'frontend.pages.contact')->name('contact');
Route::view('/privacy-policy', 'frontend.pages.privacy')->name('privacy');
Route::view('/terms-and-conditions', 'frontend.pages.terms')->name('terms');

// Role-Specific Frontend Auth & Recovery Views
Route::view('/doctor/login', 'frontend.pages.auth.doctor-login')->name('doctor.login');
Route::view('/doctor/register', 'frontend.pages.auth.doctor-register')->name('doctor.register');
Route::view('/hospital/login', 'frontend.pages.auth.hospital-login')->name('hospital.login');
Route::view('/hospital/register', 'frontend.pages.auth.hospital-register')->name('hospital.register');
Route::view('/account/forgot-password', 'frontend.pages.auth.forgot-password')->name('portal.forgot-password');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
