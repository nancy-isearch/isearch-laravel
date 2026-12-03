<?php

use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\IconController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\SectionController;
use App\Http\Controllers\Admin\ServiceCategoryController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnquiryController;
// Frontend Controllers
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\StaticEnquiryController;
use Illuminate\Support\Facades\Route;


Auth::routes();

Route::get('/testimonials', [FrontendController::class, 'getTestimonials'])->name('frontend.testimonials');
Route::get('/clients', [FrontendController::class, 'getClients'])->name('frontend.clients');
Route::get('/', [FrontendController::class, 'getHomeContent'])->name('home');

// Single generic endpoint every enquiry form on the site (hero forms, the
// contact popup, section forms, etc.) posts to — see EnquiryService.
Route::post('/enquiry', [EnquiryController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('enquiry.store');

// Plain HTML enquiry forms of the old static pages (replaces isearchenquiry.aspx):
// saves the lead, emails it (config/enquiry.php) and redirects to the thank-you page.
Route::post('/enquiry/static', [StaticEnquiryController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('enquiry.static');
Route::post('/isearchenquiry.aspx', [StaticEnquiryController::class, 'store'])
    ->middleware('throttle:10,1');

// "Request a call back" form of the WordPress blog sidebar (replaces callback.aspx)
Route::post('/enquiry/callback', [StaticEnquiryController::class, 'callback'])
    ->middleware('throttle:10,1')
    ->name('enquiry.callback');
Route::post('/callback.aspx', [StaticEnquiryController::class, 'callback'])
    ->middleware('throttle:10,1');

Route::middleware(['auth', \App\Http\Middleware\SyncUploadsToCdn::class])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);


    // Icons
    Route::resource('icons', IconController::class);
    // Service Categories
    Route::resource('service-categories', ServiceCategoryController::class);

    Route::post('pages/{page}/copy', [AdminPageController::class, 'copy'])->name('pages.copy');
    Route::resource('pages', AdminPageController::class);
    Route::resource('services', ServiceController::class);
    Route::resource('cities', CityController::class);
    Route::resource('templates', App\Http\Controllers\Admin\TemplateController::class);
    Route::resource('section-categories', App\Http\Controllers\Admin\SectionCategoryController::class)->except('show');
    Route::get('section-templates/{sectionTemplate}/preview', [App\Http\Controllers\Admin\SectionTemplateController::class, 'preview'])->name('section-templates.preview');
    Route::resource('section-templates', App\Http\Controllers\Admin\SectionTemplateController::class);
    Route::resource('section-fields', App\Http\Controllers\Admin\SectionFieldController::class);
    Route::resource('testimonials', App\Http\Controllers\TestimonialController::class);
    Route::resource('clients', App\Http\Controllers\ClientController::class);

    // Editable header / footer content (see config/site_layout.php)
    Route::get('site-layout/{group?}', [App\Http\Controllers\Admin\SiteLayoutController::class, 'edit'])->name('site-layout.edit');
    Route::put('site-layout/{group}', [App\Http\Controllers\Admin\SiteLayoutController::class, 'update'])->name('site-layout.update');
    Route::post('site-layout/{group}/reset', [App\Http\Controllers\Admin\SiteLayoutController::class, 'reset'])->name('site-layout.reset');

    // Enquiries (leads captured from every frontend form)
    Route::get('enquiries', [EnquiryController::class, 'index'])->name('enquiries.index');
    Route::get('enquiries/{id}', [EnquiryController::class, 'show'])->name('enquiries.show');
    Route::get('enquiries/{id}/resume', [EnquiryController::class, 'resume'])->name('enquiries.resume');
    Route::post('enquiry/{id}/status', [EnquiryController::class, 'updateStatus'])->name('enquiries.status');
    
    Route::any('{any}', function () {
        return response()->view('admin.errors.404', [], 404);
    })->where('any', '.*')->name('admin.fallback');
});

// Catch-all: page from the `pages` table if one matches, otherwise the
// legacy static HTML site (public/static-site), otherwise 404.
Route::fallback([SiteController::class, 'handle']);


