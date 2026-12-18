<?php

use App\Http\Controllers\About;
use App\Http\Controllers\Analytics;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Billing;
use App\Http\Controllers\EarningController;
use App\Http\Controllers\Blogs;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Contact;
use App\Http\Controllers\CreateOrder;
use App\Http\Controllers\Create_template;
use App\Http\Controllers\Dashboard;
use App\Http\Controllers\Detailed;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\Faq;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\GetDemo;
use App\Http\Controllers\Home;
use App\Http\Controllers\Invite;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\Login;
use App\Http\Controllers\Logout;
use App\Http\Controllers\Medical;
use App\Http\Controllers\NewHome;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Notification;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Orderdetail;
use App\Http\Controllers\Orders;
use App\Http\Controllers\OrderTemplate;
use App\Http\Controllers\Platform;
use App\Http\Controllers\Privacy;
use App\Http\Controllers\Profile;
use App\Http\Controllers\Subscriptions;
use App\Http\Controllers\Support;
use App\Http\Controllers\Team;
use App\Http\Controllers\Term;
use App\Http\Controllers\TrackOrder;
use App\Http\Controllers\UserProfile;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\Who;
use App\Http\Controllers\Why;
use App\Http\Controllers\Fleet;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\RecurringRouteController;
use Illuminate\Support\Facades\Route;
use Ramsey\Collection\Set;

// use App\Http\Controllers\SettingController;

Route::get('/', [Home::class, 'newhome'])->name('newhome');
Route::get('/about', [About::class, 'about'])->name('about');
Route::get('/medical', [Medical::class, 'medical'])->name('medical');
Route::get('/who-we-serve', [Who::class, 'who'])->name('who');
Route::get('/our-fleet', [Fleet::class, 'fleet'])->name('fleet');
Route::get('/our-platform', [Platform::class, 'platform'])->name('platform');
Route::get('/medical-courier-services', [Platform::class, 'medical_courier_services'])->name('medical-courier-services');
Route::get('/why-fiorex', [Why::class, 'why'])->name('why-fiorex');
Route::get('/our-team', [Team::class, 'team'])->name('team');
Route::get('/get-a-demo', [GetDemo::class, 'demo'])->name('demo');
Route::get('/contact', [ContactController::class, 'contact'])->name('contact');
Route::get('/login', [Login::class, 'login'])->name('login');
Route::get('/admin/login', [Login::class, 'adminLogin'])->name('admin-login');
Route::post('/admin/login', [Login::class, 'adminLoginSubmit'])->name('admin.login.submit');

Route::post('/loginsave', [Login::class, 'loginSubmit'])->name('login.submit');
Route::post('/register', [Login::class, 'register'])->name('register.submit');

Route::get('/blogs', [Blogs::class, 'blogs'])->name('blogs');
Route::get('privacy-policies', [Privacy::class, 'privacy'])->name('privacy');
Route::get('/privacy-policy', [Privacy::class, 'appprivacy']);
Route::get('/terms-conditions', [Term::class, 'appterm']);
Route::get('/termsconditions', [Term::class, 'term'])->name('termsconditions');;

Route::get('/faq', [FaqController::class, 'faq'])->name('faq');
Route::get('/detailed-blog', [Detailed::class, 'detailed'])->name('detailed-blog');
Route::get('/complete-profile', [Profile::class, 'profile'])->name('complete-profile');
Route::get('/user-dashboard', [Dashboard::class, 'dashboard'])->name('dashboard');
Route::post('/profile/update', [UserProfile::class, 'updateProfile'])->name('profile.update');

Route::get('/create-template', [Create_template::class, 'create_template'])->name('create-template');
Route::get('/price', [SettingController::class, 'index'])->name('price'); // for dynamic pricing settings

Route::post('/logout', [Logout::class, 'logout'])->name('logout');
Route::post('/admin-logout', [Logout::class, 'adminlogout'])->name('admin-logout');
Route::get('/order-detail/{id}', [Orderdetail::class, 'orderdetail'])->name('order-detail');
Route::post('/order/{id}/reorder', [OrderController::class, 'reorder'])->name('order-reorder');

Route::post('/order/store', [OrderController::class, 'store'])->name('order.store');
Route::get('/notification', [Notification::class, 'notification'])->name('notification');

// FAQ Management
Route::post('/faqsection', [FaqController::class, 'store'])->name('admin.store');
Route::put('/faqsection/{id}', [FaqController::class, 'update'])->name('admin.faq.update');
Route::delete('/faqsection/{id}', [FaqController::class, 'destroy'])->name('admin.delete');

Route::post('/new-vehicles', [VehicleController::class, 'store'])->name('vehicles.store');
Route::get('/new-vehicles/{id}/edit', [VehicleController::class, 'edit'])->name('vehicles.edit');
Route::put('/new-vehicles/{id}', [VehicleController::class, 'update'])->name('vehicles.update');
Route::delete('/new-vehicles/{id}', [VehicleController::class, 'destroy'])->name('vehicles.delete');

Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])
    ->name('password.email');

// Page where user lands after clicking reset link
Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])
    ->name('password.reset');

// Submit new password
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])
    ->name('password.update');
// Route::get('/drivers', [Driver::class, 'driver'])->name('drivers');
// Route::get('/driver-details', [Driver::class, 'driverDetails'])->name('driver-details');
// Route::get('/become-a-driver', [Driver::class, 'becomeADriver'])->name('become-a-driver');
// Route::get('/add-driver', [Driver::class, 'addDriver'])->name('add-driver');
Route::get('/newdata', [VehicleController::class, 'newdata'])->name('newdata');
Route::get('/add-vehicle', [VehicleController::class, 'addVehicle'])->name('add-vehicle');
Route::get('/subscriptions-edit', [Subscriptions::class, 'subscriptionEdit'])->name('subscription-edit');

Route::get('/driver-details/{id}', [DriverController::class, 'driverDetails'])->name('driver-details');
Route::get('/add-driver', [DriverController::class, 'addDriver'])->name('add-driver');
Route::post('/drivers', [DriverController::class, 'store'])->name('drivers.store');
Route::get('/edit-driver/{id}', [DriverController::class, 'edit'])->name('edit-driver');
Route::put('/drivers/{id}', [DriverController::class, 'update'])->name('drivers.update');
Route::delete('/drivers/{id}', [DriverController::class, 'destroy'])->name('drivers.delete');
// Route::post('/drivers/assign', [DriverController::class, 'assignOrder'])->name('drivers.assign');
Route::post('/drivers/assign/{orderNumber}', [DriverController::class, 'assignOrder'])->name('drivers.assign');
Route::get('/assign-order/{driver}', [DriverController::class, 'assignOrderModalData'])->name('orders.assign.data');
Route::post('/assign-order', [DriverController::class, 'assignOrder'])->name('orders.assign');
Route::post('/orders/{order}/update-status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
Route::post('/orders/{order}/cancel', [OrderController::class, 'cancelOrder'])->name('orders.cancel');
Route::post('/change-password', [UserProfile::class, 'changePassword'])->name('change.password');
Route::post('/drivers/{id}/toggle-status', [DriverController::class, 'toggleStatus'])->name('driver.toggleStatus');


// Route::get('/support/ticket/{id}', [Support::class, 'show'])->name('support.show');

Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/create-order', [CreateOrder::class, 'createorder'])->name('create-order');
    Route::get('/active-order', [OrderTemplate::class, 'ordertemplate'])->name('active-order');
    Route::get('/track-order', [TrackOrder::class, 'trackorder'])->name('track-order');
    Route::get('/user-dashboard', [Dashboard::class, 'dashboard'])->name('dashboard');
    Route::get('/user-profile', [UserProfile::class, 'userprofile'])->name('my-profile');
    Route::get('/my-order', [Orders::class, 'orders'])->name('orders');
    Route::get('/new-invoice', [InvoiceController::class, 'invoice'])->name('invoice');
    Route::get('/analytics', [Analytics::class, 'analytics'])->name('analytics');
    Route::get('/subscriptions', [Subscriptions::class, 'subscription'])->name('subscriptions');
    Route::get('/invite', [Invite::class, 'invite'])->name('invite');
    Route::get('/support', [Support::class, 'support'])->name('support');
    Route::get('/drivers', [DriverController::class, 'driver'])->name('drivers');
    Route::get('/new-vehicles', [VehicleController::class, 'vehicles'])->name('vehicles');
    Route::get('/billing', [Billing::class, 'billing'])->name('billing');
    Route::get('/invoice/{id}/pdf', [Billing::class, 'downloadPdf'])->name('invoice.pdf');
    Route::get('/driver-location/{id}', [OrderController::class, 'driverLocation']);
    Route::get('/order-track/{id}', [OrderController::class, 'track'])->name('order-track');
    Route::get('/order-history', [OrderController::class, 'orderhistory'])->name('order-history');
    Route::get('/reports', [Billing::class, 'reports'])->name('reports');
    Route::get('/reports/csv', [Billing::class, 'exportCSV'])->name('reports.csv');
    Route::get('/reports/pdf', [Billing::class, 'exportPDF'])->name('reports.pdf');
    Route::resource('roles', RoleController::class);
    Route::resource('users', UserController::class);
    Route::get('/compliance', [Support::class, 'compliance'])->name('compliance');
    Route::get('/notification', [NotificationController::class, 'notification'])->name('notification');
    Route::post('/notifications', [NotificationController::class, 'update'])->name('notifications.update');
    Route::post('/notifications/read/{id}', [NotificationController::class, 'markAsRead'])
    ->name('notifications.read');
    Route::get('/routes', [RecurringRouteController::class, 'routes'])->name('routes');
    Route::post('/routes/store', [RecurringRouteController::class, 'store'])->name('routes.store');

    Route::get('/routes/{id}/edit', [RecurringRouteController::class, 'edit'])->name('routes.edit');
    Route::post('/routes/{id}/update', [RecurringRouteController::class, 'update'])->name('routes.update');

    Route::post('/routes/{id}/pause', [RecurringRouteController::class, 'pause'])->name('routes.pause');
    Route::post('/routes/{id}/cancel', [RecurringRouteController::class, 'cancel'])->name('routes.cancel');
    Route::post('/alerts/read/{id}', [NotificationController::class, 'markAsRead']);
});

// Route::middleware(['auth', 'role:customer,admin'])->group(function () {

// });

Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
Route::get('/invoices/{invoice}/download', [InvoiceController::class, 'download'])->name('invoices.download');
Route::post('/invoices/update-status', [InvoiceController::class, 'updateStatus'])
    ->name('invoices.updateStatus');
Route::delete('/orders/{id}', [OrderController::class, 'destroy'])->name('orders.destroy');

Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    // Route::get('/dashboard', function () {
    //     return view('web_pages/dashboard');
    // })->name('admin.dashboard');

    Route::get('/faqsection', [FaqController::class, 'faqsection'])->name('admin.faqsection');

    // Route::get('/login', function () {
    //     return view('web_pages/login');
    // })->name('admin.login');


});

// Store new ticket
Route::post('/support', [Support::class, 'store'])
    ->name('support.store');

// View specific ticket chat
Route::get('/support/ticket/{ticket}', [Support::class, 'show'])
    ->name('support.show');

Route::post('/drivers/{driver}/inactive', [DriverController::class, 'inactive'])->name('drivers.inactive');
Route::post('/drivers/{driver}/active', [DriverController::class, 'active'])->name('drivers.active');
Route::get('/companies', [CompanyController::class, 'index'])->name('companies.index');
Route::delete('/companies/{user}', [CompanyController::class, 'destroy'])->name('companies.destroy');
Route::get('/companies/{id}', [CompanyController::class, 'show'])
    ->name('companies.show');
// Route::get('/companies/create', [CompanyController::class, 'create'])
//     ->name('companies.create');
Route::get('/companies/{id}/edit', [CompanyController::class, 'edit'])->name('companies.edit');
Route::put('/companies/{id}', [CompanyController::class, 'update'])->name('companies.update');
Route::get('/company-create', [CompanyController::class, 'company_create'])->name('company-create');
Route::post('/company', [CompanyController::class, 'store'])->name('companies.store');

Route::get('/settings', [SettingController::class, 'settings'])->name('settings');
Route::get('/settings/create', [SettingController::class, 'create'])->name('settings.create');
Route::post('/settings/store', [SettingController::class, 'storedata'])->name('settings.store');
Route::post('/settings/update/{id}', [SettingController::class, 'update'])->name('settings.update');
Route::get('/settings/delete/{id}', [SettingController::class, 'destroy'])->name('settings.delete');

Route::get('/admin-earning', [EarningController::class, 'adminEarnings'])
    ->name('admin-earning');

// Reply to chat (with or without file)
Route::post('/support/ticket/{ticket}/reply', [Support::class, 'reply'])
    ->name('support.reply');


Route::get('/get-states/{country}', [OrderController::class, 'getStates'])
    ->name('location.states');

Route::get('/get-cities/{state}', [OrderController::class, 'getCities'])
    ->name('location.cities');
Route::get('/facilities', [FacilityController::class, 'facilities_list'])->name('facilities-list');
Route::post('/facilities/store', [FacilityController::class, 'store'])->name('facilities.store');
Route::get('/facilities/edit/{id}', [FacilityController::class, 'edit'])->name('facilities.edit');;
Route::post('/facilities/update/{id}', [FacilityController::class, 'update'])->name('facilities.update');
Route::delete('/facilities/delete/{id}', [FacilityController::class, 'destroy'])->name('facilities.delete');

Route::post('/contact-submit', [ContactController::class, 'store'])->name('contact.submit');
// 🔹 Show OTP Verification Page (GET)
Route::get('/verify-account/{id}', [AuthController::class, 'showVerifyPage'])
    ->name('verify.account');

// 🔹 Verify OTP (POST)
Route::post('/verify-account/{id}', [AuthController::class, 'verifyOtp'])
    ->name('verify.account.otp');

Route::get('/reset-password', [AuthController::class, 'showResetForm']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);
Route::get('/password-reset-success', function () {
    return view('auth.password-success');
})->name('password.success');

Route::get('/pod/download/{id}', [OrderController::class, 'downloadPod'])->name('pod.download');

Route::post('/bulk-approve', [CompanyController::class, 'bulkApproveCod'])->name('bulk-approve');
Route::post('/bulk-reject', [CompanyController::class, 'bulkRejectCod'])
    ->name('bulk-reject');
Route::get('/cod-request', [CompanyController::class, 'codRequestsPage'])
    ->name('cod-request');

Route::get('/compliance/hipaa',[Support::class, 'hipaa'])->name('compliance.hipaa');
Route::get('/compliance/insurance', [Support::class, 'insurance'])->name('compliance.insurance');
Route::get('/compliance/chain',[Support::class, 'chain'])->name('compliance.chain');
Route::get('/compliance/driver',[Support::class, 'driver'])->name('compliance.driver');

// web.php
// web.php

Route::get('/check-email', [DriverController::class, 'checkEmail'])
    ->name('check.email');
