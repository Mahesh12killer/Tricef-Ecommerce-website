<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use PHPUnit\Framework\Attributes\Group;

Route::get('/', [DashboardController::class,'homepage']);

Route::get('/tricefAdmin', [DashboardController::class, 'index']);

Route::prefix('tricefAdmin')->group(function () {
    Route::get("/dashboard",[DashboardController::class, 'dashboardPage'])->name('tricefAdmin.dashboard');
    Route::get("/addCategory",[DashboardController::class, 'addCategoryPage'])->name('tricefAdmin.addCategory');
    Route::get("/addProduct",[DashboardController::class, 'addProductPage'])->name('tricefAdmin.addProduct');
    Route::get("/allProducts",[DashboardController::class, 'allProductsPage'])->name('tricefAdmin.allProducts');
    Route::get("/orders",[DashboardController::class, 'ordersPage'])->name('tricefAdmin.orders');

});

Route::prefix('/tricefAdmin/adminPages')->group(function(){
    Route::post("/addcategory",[DashboardController::class,'addCategory']);
    Route::get("/addcategory/edit/{id}", [DashboardController::class, 'editCat']);
    Route::post("/addcategory/update",[DashboardController::class, 'updateCat']);
    Route::get("/addcategory/delete/{id}", [DashboardController::class, 'deleteCat']);
    Route::get('/addcategory/deletedb/{id}',[DashboardController::class,'deleteCatDb']);

    Route::post('/addProduct',[DashboardController::class, 'addProduct']);
    Route::get('/addProduct/edit/{id}',[DashboardController::class, 'editProduct']);
    Route::post("/addProduct/update",[DashboardController::class,'updateProduct']);
    Route::get('allProduct/delete/{id}',[DashboardController::class,'deleteProduct']);
    Route::get('/allProduct/deletedb/{id}',[DashboardController::class,'deleteProductDb']);
});




Route::get('/createAdmin', [DashboardController::class, 'create']);
Route::get("/loginAdmin", [DashboardController::class, 'login']);
Route::post("/createAdmin", [DashboardController::class, 'createAdmin']);
Route::post("/loginAdmin", [DashboardController::class, 'loginAdmin']);
Route::get('/logout', [DashboardController::class, 'logout'])->name('tricefAdmin.logout');

