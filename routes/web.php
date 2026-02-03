<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CampController;
use App\Http\Controllers\BeneficiaryController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\FilterController;
use App\Http\Controllers\SmsController;
use App\Http\Controllers\UserController;
use App\Services\SmsService;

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







Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::resource('camps', CampController::class);
    Route::resource('beneficiaries', BeneficiaryController::class);
    Route::resource('projects', ProjectController::class);
    Route::post('/check-id', [BeneficiaryController::class, 'checkId'])->name('check.id');
    Route::get('/', [AuthController::class, 'dashboard'])->name('dashboard');
});
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/projects/{project}/add-beneficiaries', [ProjectController::class, 'showAddBeneficiariesForm'])->name('projects.addBeneficiaries');
    Route::post('/projects/{project}/add-beneficiaries', [ProjectController::class, 'storeBeneficiaries']);
    Route::resource('filter', FilterController::class);
    Route::get('filterfile', [FilterController::class,'checkFile'])->name('filter.filterfile');
    Route::post(
    'filterfile',
    [FilterController::class, 'checkBenficiaryExcel']
)->name('filter.checkExcel');

    Route::post('/filter/export', [FilterController::class, 'exportBeneficiaries']);
    // route ثابت للـ DataTable Ajax
    Route::post('beneficiaries/search', [FilterController::class, 'searchBeneficiaries'])->name('beneficiaries.search');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/send-sms', [SmsController::class, 'index'])->name('sms.index');
    Route::post('/send-sms', [SmsController::class, 'send'])->name('sms.send');
    Route::get('/send-sms/count', [SmsController::class, 'count'])->name('sms.count');
    Route::post(
        '/projects/assign-camp-beneficiaries',
        [ProjectController::class, 'assignCampAndBeneficiaries']
    )->name('projects.assignCampAndBeneficiaries');
    Route::post('/camps/beneficiaries', [CampController::class, 'getBeneficiaries'])
        ->name('camps.beneficiaries');
        Route::get('/test-env', function () {
    dd(env('TWILIO_FROM'), config('services.twilio.from'));
});

});
