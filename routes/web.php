<?php

use App\Http\Controllers\AgreementFormController;
use App\Http\Controllers\AppMountController;
use App\Http\Controllers\ConsentFormController;
use App\Http\Controllers\FacultyWillingnessController;
use App\Http\Controllers\MentorshipClassController;
use App\Http\Controllers\MentorshipProgramController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'nocache'])->group(function () {
    Route::resource('api/mentorship-programs', MentorshipProgramController::class)
        ->only(['index', 'store', 'show', 'update', 'destroy']);

    Route::get('api/mentorship-classes/options', [MentorshipClassController::class, 'options']);
    Route::get('api/mentorship-classes/students', [MentorshipClassController::class, 'students']);
    Route::resource('api/mentorship-classes', MentorshipClassController::class)
        ->only(['index', 'store', 'show', 'update', 'destroy']);

    Route::resource('api/consent-forms', ConsentFormController::class)
        ->only(['index', 'store', 'show', 'update', 'destroy']);

    Route::get('api/faculty-willingness/designations', [FacultyWillingnessController::class, 'designations']);
    Route::get('api/faculty-willingness/employees', [FacultyWillingnessController::class, 'employees']);
    Route::resource('api/faculty-willingness', FacultyWillingnessController::class)
        ->only(['index', 'store', 'show', 'update', 'destroy']);

    Route::get('api/agreement-forms/willingness-options', [AgreementFormController::class, 'willingnessOptions']);
    Route::get('api/agreement-forms/programs', [AgreementFormController::class, 'programs']);
    Route::get('api/agreement-forms/employees', [AgreementFormController::class, 'employees']);
    Route::get('api/agreement-forms/classes', [AgreementFormController::class, 'classes']);
    Route::get('api/agreement-forms/students', [AgreementFormController::class, 'students']);
    Route::get('api/agreement-forms/sample', [AgreementFormController::class, 'sample']);
    Route::get('api/agreement-forms/email-sample', [AgreementFormController::class, 'emailSample']);
    Route::post('api/agreement-forms/upload-xlsx', [AgreementFormController::class, 'uploadXlsx']);
    Route::post('api/agreement-forms/upload-email-csv', [AgreementFormController::class, 'uploadEmailCsv']);
    Route::resource('api/agreement-forms', AgreementFormController::class)
        ->only(['index', 'store', 'show', 'update', 'destroy']);

    Route::get('{view}', AppMountController::class)->where('view', '(.*)');
});
