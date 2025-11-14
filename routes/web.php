<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; // <-- Make sure Auth is imported
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProductController; // <-- Import ProductController

// Import Models to count
use App\Models\Product;
use App\Models\Sale;
use App\Models\Purchase;
use App\Models\Spoilage;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- Authentication Routes ---

// Show Login Form
Route::get('/login', function () {
    return view('login');
})->name('login')->middleware('guest'); // 'guest' means only show if not logged in

// Handle Login POST
Route::post('/login', [LoginController::class, 'authenticate']);

// Handle Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


// --- Registration Routes ---
Route::get('/register', [RegisterController::class, 'create'])->name('register')->middleware('guest');
Route::post('/register', [RegisterController::class, 'store']);


// --- Application Routes ---
// This group now requires a user to be logged in
Route::group(['prefix' => 'app', 'middleware' => 'auth' ], function () {

    // Dashboard
    Route::get('/dashboard', function () {
        // Fetch real data
        $productCount = Product::count();
        $salesCount = Sale::count();
        $purchaseCount = Purchase::count(); // Or Purchase::sum('purchase_qty') if you want item count
        $spoilageCount = Spoilage::count();

        // Pass this data to the view
        return view('dashboard', [
            'productCount' => $productCount,
            'salesCount' => $salesCount,
            'purchaseCount' => $purchaseCount,
            'spoilageCount' => $spoilageCount,
        ]);
    })->name('dashboard');

    // Reports
    Route::get('/reports', function () {
        return view('reports');
    })->name('reports');

    // ** NEW INVENTORY ROUTE **
    // This uses the ProductController's 'index' method
    Route::get('/inventory', [ProductController::class, 'index'])->name('inventory');


});

// Redirect base URL to login or dashboard
Route::get('/', function () {
    // This will now properly check auth
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});