<?php

use App\Http\Controllers\PharmacyPortalController;
use App\Http\Controllers\WebsiteManagerController;
use App\Support\Portal;
use Illuminate\Support\Facades\Route;

Route::redirect('/pharmacy', '/pharmacy/dashboard');

Route::prefix('pharmacy')->name('pharmacy-portal.')->controller(PharmacyPortalController::class)->group(function () {
    Route::get('/portal/{portal}/{pharmacy?}', 'switchPortal')
        ->whereIn('portal', Portal::all())
        ->whereNumber('pharmacy')
        ->name('switch');

    Route::get('/dashboard', 'dashboard')->name('dashboard');
    Route::get('/patients', 'patients')->name('patients');
    Route::post('/patients', 'patientStore')->name('patients.store');
    Route::get('/new-patients', 'newPatients')->name('new-patients');
    Route::get('/patients/{id}', 'patientDetail')->whereNumber('id')->name('patient-detail');
    Route::get('/appointments', 'appointments')->name('appointments');
    Route::get('/orders', 'orders')->name('orders');
    Route::get('/new-orders', 'newOrders')->name('new-orders');
    Route::get('/repeat-orders', 'repeatOrders')->name('repeat-orders');
    Route::get('/repeat-orders/{id}', 'repeatOrderMedicine')->whereNumber('id')->name('repeat-order-medicine');
    Route::get('/broadcast', 'broadcast')->name('broadcast');
    Route::get('/broadcast/create', 'broadcastCreate')->name('broadcast-create');
    Route::get('/info', 'info')->name('info');
    Route::get('/services', 'services')->name('services');
    Route::get('/services/create', 'serviceCreate')->name('services.create');
    Route::post('/services', 'serviceStore')->name('services.store');
    Route::get('/services/{id}/edit', 'serviceEdit')->whereNumber('id')->name('services.edit');
    Route::patch('/services/{id}', 'serviceUpdate')->whereNumber('id')->name('services.update');
    Route::get('/settings', 'settings')->name('settings');
    Route::get('/notifications', 'notifications')->name('notifications');
    Route::get('/pharmacy-first-queries', 'pharmacyFirstQueries')->name('pharmacy-first-queries');
    Route::get('/pharmacy-first-queries/{id}', 'pharmacyFirstQuery')->whereNumber('id')->name('pharmacy-first-query');
    Route::get('/categorise-options', 'categoriseOptions')->name('categorise-options');
    Route::get('/dispensed-consultations', 'dispensedConsultations')->name('dispensed-consultations');

    // PGD (the group has allow_pgd): pgd-clinician, groupowner-pgd and pgd-consultation upstream.
    Route::get('/pgd-clinician', 'pgdClinicians')->name('pgd-clinician');
    Route::get('/groupowner-pgd', 'groupOwnerPgds')->name('groupowner-pgd');
    Route::get('/pgd-consultation', 'pgdConsultation')->name('pgd-consultation');
    Route::post('/pgd-consultation', 'pgdConsultationStore')->name('pgd-consultation.store');
    Route::post('/pgd-consultation/{id}/request', 'pgdConsultationRequest')->whereNumber('id')->name('pgd-consultation.request');

    // IP pharmacy (Independent Prescriber): its medicine list and the IP consultations its patients book.
    Route::get('/ip-medicine', 'ipMedicine')->name('ip-medicine');
    Route::post('/ip-medicine', 'ipMedicineStore')->name('ip-medicine.store');
    Route::post('/validate-ip-service', 'validateIpService')->name('ip-service.validate');
    Route::get('/ip-service-consultation', 'ipServiceConsultation')->name('ip-service-consultation');
    Route::prefix('/ip-service-consultation/{id}')->whereNumber('id')->name('ip-service-consultation.')->group(function () {
        Route::post('/answers', 'ipConsultationAnswers')->name('answers');
        Route::post('/notes', 'ipConsultationNotes')->name('notes');
        Route::post('/categorise', 'ipConsultationCategorise')->name('categorise');
        Route::post('/prescription', 'ipConsultationPrescription')->name('prescription');
        Route::post('/cancel', 'ipConsultationCancel')->name('cancel');
    });
});

// Group Owner > Manage Website: Website Pages (page builder) and SEO Management.
Route::prefix('pharmacy/website')->name('pharmacy-portal.website.')->controller(WebsiteManagerController::class)->group(function () {
    Route::get('/pages', 'pages')->name('pages');
    Route::get('/pages/create', 'create')->name('create');
    Route::post('/pages', 'store')->name('store');
    Route::post('/pages/preview', 'previewDraft')->name('preview-draft');
    Route::get('/pages/{id}/edit', 'edit')->whereNumber('id')->name('edit');
    Route::put('/pages/{id}', 'update')->whereNumber('id')->name('update');
    Route::delete('/pages/{id}', 'destroy')->whereNumber('id')->name('destroy');
    Route::get('/pages/{id}/preview', 'preview')->whereNumber('id')->name('preview');
    Route::get('/seo', 'seo')->name('seo');
    Route::get('/seo/{id}', 'seoEdit')->whereNumber('id')->name('seo-edit');
    Route::post('/seo/{id}/analyse', 'seoAnalyse')->whereNumber('id')->name('seo-analyse');
});
