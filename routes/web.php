<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\PackageController;

use App\Http\Controllers\PawnTicketController;        // GOLD PAWNING
use App\Http\Controllers\PaymentController;           // GOLD PAYMENTS

use App\Http\Controllers\GoldKaratController;
use App\Http\Controllers\ServiceChargeController;

use App\Http\Controllers\VehicleController;           // VEHICLES
use App\Http\Controllers\VehiclePawnTicketController; // VEHICLE PAWN TICKETS
use App\Http\Controllers\VehiclePaymentController;    // VEHICLE PAYMENTS
use App\Http\Controllers\VehicleUploadController;     // VEHICLE DOCS + PHOTOS


/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/customers/search', function () {
    $term = request('term');

    return \App\Models\Customer::where('nic', 'like', "%$term%")
        ->orWhere('name', 'like', "%$term%")
        ->limit(7)
        ->get();
})->name('customers.search');


/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Auth::routes();


/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/home', [HomeController::class, 'index'])->name('home');


    /*
    |--------------------------------------------------------------------------
    | SYSTEM MANAGEMENT
    |--------------------------------------------------------------------------
    */
    Route::resource('roles', RoleController::class);
    Route::resource('users', UserController::class);


    /*
    |--------------------------------------------------------------------------
    | CORE ENTITIES
    |--------------------------------------------------------------------------
    */
    Route::resource('customers', CustomerController::class);
    Route::resource('packages', PackageController::class);
    Route::resource('karats', GoldKaratController::class);
    Route::resource('service_charges', ServiceChargeController::class);


    /*
    |--------------------------------------------------------------------------
    | GOLD PAWNING MODULE
    |--------------------------------------------------------------------------
    */
    Route::resource('pawn_tickets', PawnTicketController::class);

    Route::get('/pawn_tickets/{ticket}/print-a5',
        [PawnTicketController::class, 'printA5'])
        ->name('pawn_tickets.printA5');

    Route::get('/pawn_tickets/{ticket}/pdf',
        [PawnTicketController::class, 'pdf'])
        ->name('pawn_tickets.pdf');

    Route::get('/pawn_tickets/{ticket}/payment',
        [PaymentController::class, 'create'])
        ->name('payments.create');

    Route::post('/pawn_tickets/{ticket}/payment',
        [PaymentController::class, 'store'])
        ->name('payments.store');

    Route::get('/pawn_tickets/{ticket}/payments/history',
        [PaymentController::class, 'history'])
        ->name('payments.history');


    /*
    |--------------------------------------------------------------------------
    | VEHICLE MASTER DATA
    |--------------------------------------------------------------------------
    */
    Route::resource('vehicles', VehicleController::class);


    /*
    |--------------------------------------------------------------------------
    | VEHICLE UPLOADS (PHOTOS + DOCUMENTS)
    |--------------------------------------------------------------------------
    */
    Route::prefix('vehicles/{vehicle}')->group(function () {

        Route::get('/uploads', 
            [VehicleUploadController::class, 'index'])
            ->name('vehicle.uploads.index');

        Route::post('/upload-photo',
            [VehicleUploadController::class, 'uploadPhoto'])
            ->name('vehicle.uploads.photo');

        Route::post('/upload-document',
            [VehicleUploadController::class, 'uploadDocument'])
            ->name('vehicle.uploads.document');

        Route::delete('/photo/{photo}',
            [VehicleUploadController::class, 'deletePhoto'])
            ->name('vehicle.uploads.photo.delete');

        Route::delete('/document/{doc}',
            [VehicleUploadController::class, 'deleteDocument'])
            ->name('vehicle.uploads.document.delete');
    });

    // 🚫 REMOVE OLD WRONG ROUTE (DO NOT ADD AGAIN)
    // Route::get('/vehicle-uploads', ... )


    /*
    |--------------------------------------------------------------------------
    | VEHICLE PAWN TICKET MODULE
    |--------------------------------------------------------------------------
    */
    Route::get('/vehicle-pawn', 
        [VehiclePawnTicketController::class, 'index'])
        ->name('vehicle_pawn.index');

    Route::get('/vehicle-pawn/create',
        [VehiclePawnTicketController::class, 'create'])
        ->name('vehicle_pawn.create');

    Route::post('/vehicle-pawn/store',
        [VehiclePawnTicketController::class, 'store'])
        ->name('vehicle_pawn.store');

    Route::get('/vehicle-pawn/{ticket}',
        [VehiclePawnTicketController::class, 'show'])
        ->name('vehicle_pawn.show');

    Route::get('/vehicle-pawn/{ticket}/print-a5',
        [VehiclePawnTicketController::class, 'printA5'])
        ->name('vehicle_pawn.printA5');

    Route::get('/vehicle-pawn/{ticket}/pdf',
        [VehiclePawnTicketController::class, 'pdf'])
        ->name('vehicle_pawn.pdf');


    /*
    |--------------------------------------------------------------------------
    | VEHICLE PAYMENTS
    |--------------------------------------------------------------------------
    */
    Route::get('/vehicle-pawn/{ticket}/payment',
        [VehiclePaymentController::class, 'create'])
        ->name('vehicle_pawn.payments.create');

    Route::post('/vehicle-pawn/{ticket}/payment',
        [VehiclePaymentController::class, 'store'])
        ->name('vehicle_pawn.payments.store');

    Route::get('/vehicle-pawn/{ticket}/payments/history',
        [VehiclePaymentController::class, 'history'])
        ->name('vehicle_pawn.payments.history');

    Route::get('/vehicle-pawn/payments',
        [VehiclePaymentController::class, 'index'])
        ->name('vehicle_pawn.payments.index');
});
