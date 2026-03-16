<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuarterlyAccomplishmentController;
use App\Http\Controllers\ProjectProposalController;
use App\Http\Controllers\ProjectWorkPlanController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\IntellectualPropertyController;
use App\Http\Controllers\DocumentController;

use App\Models\QuarterlyReport;
use App\Models\ProjectProposal;
use App\Models\ProjectWorkPlan;
use App\Models\IntellectualProperty;


// Public Route
Route::get('/', function () {
    return view('welcome');
})->name('home');


// Dashboard
Route::get('/dashboard', function () {

    $totalReports =
        QuarterlyReport::count() +
        ProjectProposal::count() +
        ProjectWorkPlan::count() +
        IntellectualProperty::count(); // added IP count

    return view('dashboard', compact('totalReports'));

})->middleware(['auth','verified'])->name('dashboard');

// DOCUMENTS MODULE
    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index'); // list all documents
    Route::get('/documents/create', [DocumentController::class, 'create'])->name('documents.create'); // show upload form
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store'); // save uploaded document
    Route::get('/documents/{document}', [DocumentController::class, 'show'])->name('documents.show'); // download
    Route::get('/documents/{document}/edit', [DocumentController::class, 'edit'])->name('documents.edit'); // edit form
    Route::put('/documents/{document}', [DocumentController::class, 'update'])->name('documents.update'); // update document
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy'); // delete document

// Protected Routes
Route::middleware(['auth'])->group(function () {

    

    // Categories
    Route::get('/categories', [CategoryController::class,'index'])->name('categories');
    Route::post('/categories/store', [CategoryController::class,'store'])->name('categories.store');

    Route::view('/users','users')->name('users');
    Route::view('/upload','upload')->name('upload');
    Route::view('/approvals','approvals')->name('approvals');
    Route::view('/reports','reports')->name('reports');
    Route::view('/audit-trail','audit-trail')->name('audit.trail');
    Route::view('/admin','admin')->name('admin');


    // PROJECT REPORT FORMS

    // Quarterly Accomplishment
    Route::get('/quarterly-accomplishment',
        [QuarterlyAccomplishmentController::class,'create']
    )->name('quarterly.form');

    Route::post('/quarterly-accomplishment',
        [QuarterlyAccomplishmentController::class,'store']
    )->name('quarterly.store');


    // Project Proposal
    Route::get('/project-proposal',
        [ProjectProposalController::class,'create']
    )->name('proposal.form');

    Route::post('/project-proposal',
        [ProjectProposalController::class,'store']
    )->name('proposal.store');


    // Project Work Plan
    Route::get('/project-work-plan',
        [ProjectWorkPlanController::class,'create']
    )->name('workplan.form');

    Route::post('/project-work-plan',
        [ProjectWorkPlanController::class,'store']
    )->name('workplan.store');


    //  INTELLECTUAL PROPERTY

    // Main Intellectual Property Page
    Route::get('/intellectual-property',
        [IntellectualPropertyController::class,'index']
    )->name('ip.index');


    // Patent
    Route::get('/intellectual-property/patent',
        [IntellectualPropertyController::class,'patent']
    )->name('ip.patent');

    Route::post('/intellectual-property/patent/store',
        [IntellectualPropertyController::class,'storePatent']
    )->name('ip.patent.store');


    // Utility Model
    Route::get('/intellectual-property/utility-model',
        [IntellectualPropertyController::class,'utilityModel']
    )->name('ip.um');

    Route::post('/intellectual-property/utility-model/store',
        [IntellectualPropertyController::class,'storeUtilityModel']
    )->name('ip.um.store');


    // Trademark
    Route::get('/intellectual-property/trademark',
        [IntellectualPropertyController::class,'trademark']
    )->name('ip.tm');

    Route::post('/intellectual-property/trademark/store',
        [IntellectualPropertyController::class,'storeTrademark']
    )->name('ip.tm.store');


    // Industrial Design
    Route::get('/intellectual-property/industrial-design',
        [IntellectualPropertyController::class,'industrialDesign']
    )->name('ip.id');

    Route::post('/intellectual-property/industrial-design/store',
        [IntellectualPropertyController::class,'storeIndustrialDesign']
    )->name('ip.id.store');


    // Copyright
    Route::get('/intellectual-property/copyright',
        [IntellectualPropertyController::class,'copyright']
    )->name('ip.copyright');

    Route::post('/intellectual-property/copyright/store',
        [IntellectualPropertyController::class,'storeCopyright']
    )->name('ip.copyright.store');

    Route::get('/documents', [DocumentController::class, 'index'])->name('documents');
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.upload');


//    PROFILE

    Route::get('/profile', [ProfileController::class,'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class,'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class,'destroy'])->name('profile.destroy');

});

require __DIR__.'/auth.php';                                                