<?php

use App\Http\Controllers\PatientBookingController;
use App\Http\Controllers\PharmIntelController;
use Illuminate\Support\Facades\Route;

// Preview shell: Web shows the pharmacy / Group Owner portal, App shows the
// patient app in a phone frame — the same format as the Pharmdel preview —
// and Patient opens the pharmacy's public website in the same tab.
Route::view('/', 'welcome')->name('preview');

// The pharmacy's public website (the preview's Patient tab opens it);
// its Book Appointment buttons lead to the booking page.
Route::get('/website', [PatientBookingController::class, 'website'])->name('website');
Route::get('/website/{slug}', [PatientBookingController::class, 'websitePage'])->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*(?:/[a-z0-9]+(?:-[a-z0-9]+)*)*')->name('website.page');

// PharmIntel, the website-growth dashboard the preview's Website tab shows.
Route::controller(PharmIntelController::class)->prefix('pharmintel')->name('pharmintel.')->group(function () {
    Route::get('/', 'seoHealth')->name('seo-health');
    Route::get('/service', 'service')->name('service');
    Route::get('/social', 'social')->name('social');
    Route::get('/bookings', 'bookings')->name('bookings');
    Route::get('/blog', 'blog')->name('blog');
    Route::get('/campaigns', 'campaigns')->name('campaigns');
    Route::get('/compliance', 'compliance')->name('compliance');
    Route::get('/listings', 'listings')->name('listings');
    Route::get('/group', 'group')->name('group');
});

// The pharmacy's public "Book an Appointment" page (pharmacy-service upstream).
Route::controller(PatientBookingController::class)->prefix('patient')->name('patient-booking.')->group(function () {
    Route::get('/', 'show')->name('show');
    Route::post('/send-otp', 'sendOtp')->name('send-otp');
    Route::post('/verify-otp', 'verifyOtp')->name('verify-otp');
    Route::post('/book', 'book')->name('book');
});

require __DIR__.'/demo.php';
require __DIR__.'/pharmacy-portal.php';
