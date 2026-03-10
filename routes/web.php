<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

Route::controller(HomeController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/contact', 'contact')->name('contact');
    Route::get('/ads', 'ads')->name('ads');
    Route::get('/payment', 'payment')->name('payment');
    Route::get('/about', 'about')->name('about');
    Route::get('/privacy', 'privacy')->name('privacy');
    Route::get('/disclaimer', 'disclaimer')->name('disclaimer');
    Route::get('/join', 'join')->name('join');
    Route::get('/speciality/list/{id}', 'speciality_list')->name('speciality_list');
    Route::get('/hospital/list/{id}', 'hospital_list')->name('hospital_list');
    Route::get('/doctor/speciality/list/{id}', 'doctor_list_by_speciality')->name('doctor_list_by_speciality');
    Route::get('/doctor/hospital/list/{id}', 'doctor_list_by_hospital')->name('doctor_list_by_hospital');
    Route::get('/doctor/{id}', 'doctor')->name('doctor');
    Route::post('/doctor/store', 'doctor_store')->name('doctor_store');
    Route::get('/sitemap.xml', 'sitemap')->name('sitemap');

});


Route::middleware('guest')->prefix('admin')->controller(AuthController::class)->group(function () {
    Route::get('/login', 'login')->name('login');
    Route::post('/login/submit', 'login_submit')->name('login_submit');
});

Route::prefix('admin')->get('/logout', [AuthController::class,'logout'])->middleware('auth')->name('admin_logout');

Route::middleware('auth')->prefix('admin')->controller(AdminController::class)->group(function () {
    Route::get('/doctor', 'doctor')->name('admin_doctor');
    Route::post('/doctor/store', 'doctor_store')->name('admin_doctor_store');
    Route::put('/doctor/update/{id}', 'doctor_update')->name('admin_doctor_update');
    Route::delete('/doctor/destroy/{id}', 'doctor_destroy')->name('admin_doctor_destroy');

    Route::get('/hospital', 'hospital')->name('admin_hospital');
    Route::post('/hospital/store', 'hospital_store')->name('admin_hospital_store');
    Route::put('/hospital/update/{id}', 'hospital_update')->name('admin_hospital_update');
    Route::delete('/hospital/destroy/{id}', 'hospital_destroy')->name('admin_hospital_destroy');

    Route::get('/speciality', 'speciality')->name('admin_speciality');
    Route::post('/speciality/store', 'speciality_store')->name('admin_speciality_store');
    Route::put('/speciality/update/{id}', 'speciality_update')->name('admin_speciality_update');
    Route::delete('/speciality/destroy/{id}', 'speciality_destroy')->name('admin_speciality_destroy');

    Route::get('/doctor/hospital', 'doctor_hospital')->name('admin_doctor_hospital');
    Route::post('/doctor/hospital/store', 'doctor_hospital_store')->name('admin_doctor_hospital_store');
    Route::delete('/doctor/hospital/destroy/{id}', 'doctor_hospital_destroy')->name('admin_doctor_hospital_destroy');

    Route::get('/doctor/speciality', 'doctor_speciality')->name('admin_doctor_speciality');
    Route::post('/doctor/speciality/store', 'doctor_speciality_store')->name('admin_doctor_speciality_store');
    Route::delete('/doctor/speciality/destroy/{id}', 'doctor_speciality_destroy')->name('admin_doctor_speciality_destroy');

    Route::get('/doctor/chamber', 'doctor_chamber')->name('admin_doctor_chamber');
    Route::post('/doctor/chamber/store', 'doctor_chamber_store')->name('admin_doctor_chamber_store');
    Route::put('/doctor/chamber/update/{id}', 'doctor_chamber_update')->name('admin_doctor_chamber_update');
    Route::delete('/doctor/chamber/destroy/{id}', 'doctor_chamber_destroy')->name('admin_doctor_chamber_destroy');
    




});
