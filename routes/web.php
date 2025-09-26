<?php

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EmailTemplateController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProviderController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CronController;

use App\Http\Controllers\WebhookController;

// front
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController as FrontUserController;

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/* Route::get('/', function () {
    return view('welcome');
}); */

Route::get('/', [HomeController::class, 'index'])->name('/');
Route::get('/login', [AuthController::class, 'login'])->name('front.login');
Route::get('/contact-us', [HomeController::class, 'contactUs'])->name('front.contact');

// after login pages
Route::get('/dashboard', [FrontUserController::class, 'index'])->name('front.dashboard');
/* Route::get('/fetch-bill', [FrontUserController::class, 'fetch_bill'])->name('front.fetch-bill');
Route::get('/complaint', [FrontUserController::class, 'complaint'])->name('front.complaint'); */
Route::any('/electricity-bill-payment', [FrontUserController::class, 'electricityBill'])->name('front.electricity-bill-payment');
Route::any('/broadband-bill-payment', [FrontUserController::class, 'broadbandBill'])->name('front.broadband-bill-payment');
Route::any('/gas-bill-payment', [FrontUserController::class, 'gasBill'])->name('front.gas-bill-payment');
Route::any('/creditCard-bill-payment', [FrontUserController::class, 'creditCardBill'])->name('front.creditCard-bill-payment');
Route::any('/raise-complaint', [FrontUserController::class, 'raiseComplaint'])->name('front.raise-complaint');
Route::get('/complaint-list', [FrontUserController::class, 'complaintList'])->name('front.complaint-list');
Route::get('/refunds', [FrontUserController::class, 'refund'])->name('front.refund');
Route::get('/transactions', [FrontUserController::class, 'transaction'])->name('front.transaction');
Route::get('/notifications', [FrontUserController::class, 'notifications'])->name('front.notifications');
Route::any('/rent-payment', [FrontUserController::class, 'rentPayment'])->name('front.rent-payment');

// webhooks
Route::group(['prefix' => 'webhook'], function () {

});

// cron
Route::group(['prefix' => 'cron'], function () {

});

Route::group(['prefix' => 'admin'], function () {

    Route::get('login', [LoginController::class, 'index'])->name('admin.login');
    Route::post('login', [LoginController::class, 'loginSubmit'])->name('admin.login.submit');

    Route::any('forgot-password', [LoginController::class, 'forgot_password'])->name('admin.forgot_password');

    Route::any('verify-otp/{token}', [LoginController::class, 'verify_otp'])->name('admin.verify-otp');

    Route::any('resend-otp/{token}', [LoginController::class, 'resend_otp'])->name('admin.resend-otp');

    Route::any('confirm-password/{token}', [LoginController::class, 'confirm_password'])->name('admin.login.confirm-password');

    Route::middleware(['auth:admin', 'prevent-back-button'])->group(function () {
        Route::get('logout', [LoginController::class, 'logout'])->name('admin.logout');
        Route::get('dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

        Route::any('profile', [DashboardController::class, 'profile'])->name('admin.profile');
        Route::any('edit-password', [DashboardController::class, 'edit_password'])->name('admin.edit-password');
        Route::any('update-password', [DashboardController::class, 'update_password'])->name('admin.update-password');

        // settings
        Route::any('/setting/all', [SettingController::class, 'add'])
            ->name('admin.setting');

        // faq
        Route::get('/faq/all', [FaqController::class, 'index'])
            ->name('admin.faq.list');
        Route::any('/faq', [FaqController::class, 'index'])
            ->name('admin.faq.search');
        Route::get('/faq/add', [FaqController::class, 'create'])
            ->name('admin.faq.add');
        Route::post('/faq/add', [FaqController::class, 'store'])
            ->name('admin.faq.store');
        Route::get('/faq/view/{faq_id}', [FaqController::class, 'show'])
            ->name('admin.faq.show');
        Route::get('/faq/edit/{faq_id}', [FaqController::class, 'edit'])
            ->name('admin.faq.edit');
        Route::put('/faq/edit/{faq_id}', [FaqController::class, 'update'])
            ->name('admin.faq.update');
        Route::delete('/faq/{faq_id}', [FaqController::class, 'destroy'])
            ->name('admin.faq.destroy');
        Route::put('/faq/change-status/{faq_id}', [FaqController::class, 'change_status'])
            ->name('admin.faq.change-status');

        // email-template
        Route::get('/email-template/all', [EmailTemplateController::class, 'index'])
            ->name('admin.email-template.list');
        Route::get('/email-template/edit/{email_template_id}', [EmailTemplateController::class, 'edit'])
            ->name('admin.email-template.edit');
        Route::put('/email-template/edit/{email_template_id}', [EmailTemplateController::class, 'update'])
            ->name('admin.email-template.update');

        // user
        Route::get('/user/all', [UserController::class, 'index'])
            ->name('admin.user.list');
        Route::any('/user', [UserController::class, 'index'])
            ->name('admin.user.search');
        Route::get('/user/add', [UserController::class, 'create'])
            ->name('admin.user.add');
        Route::post('/user/add', [UserController::class, 'store'])
            ->name('admin.user.store');
        Route::get('/user/view/{user_id}', [UserController::class, 'show'])
            ->name('admin.user.show');
        Route::get('/user/edit/{user_id}', [UserController::class, 'edit'])
            ->name('admin.user.edit');
        Route::put('/user/edit/{user_id}', [UserController::class, 'update'])
            ->name('admin.user.update');
        Route::delete('/user/{user_id}', [UserController::class, 'destroy'])
            ->name('admin.user.destroy');
        Route::any('/user/change-status/{user_id}', [UserController::class, 'change_status'])
            ->name('admin.user.change-status');

        // transaction
        Route::get('/transaction/all', [TransactionController::class, 'index'])
            ->name('admin.transaction.list');
        Route::any('/transaction', [TransactionController::class, 'index'])
            ->name('admin.transaction.search');
        Route::get('/transaction/view/{transaction_id}', [TransactionController::class, 'show'])
            ->name('admin.transaction.show');
        Route::put('/transaction/refund/{transaction_id}', [TransactionController::class, 'process_refund'])
            ->name('admin.transaction.refund');

        // provider
        Route::get('/provider/all', [ProviderController::class, 'index'])
            ->name('admin.provider.list');
        Route::any('/provider', [ProviderController::class, 'index'])
            ->name('admin.provider.search');
        Route::get('/provider/add', [ProviderController::class, 'create'])
            ->name('admin.provider.add');
        Route::post('/provider/add', [ProviderController::class, 'store'])
            ->name('admin.provider.store');
        Route::get('/provider/view/{provider_id}', [ProviderController::class, 'show'])
            ->name('admin.provider.show');
        Route::get('/provider/edit/{provider_id}', [ProviderController::class, 'edit'])
            ->name('admin.provider.edit');
        Route::put('/provider/edit/{provider_id}', [ProviderController::class, 'update'])
            ->name('admin.provider.update');
        Route::delete('/provider/{provider_id}', [ProviderController::class, 'destroy'])
            ->name('admin.provider.destroy');
        Route::any('/provider/change-status/{provider_id}', [ProviderController::class, 'change_status'])
            ->name('admin.provider.change-status');

        // pages
        Route::get('/page/all', [PageController::class, 'index'])
            ->name('admin.page.list');
        Route::any('/page', [PageController::class, 'index'])
            ->name('admin.page.search');
        Route::get('/page/edit/{page_id}', [PageController::class, 'edit'])
            ->name('admin.page.edit');
        Route::put('/page/edit/{page_id}', [PageController::class, 'update'])
            ->name('admin.page.update');
    });
});