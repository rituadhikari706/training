<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SubcategoryController;

// admin routes Rou
Route::prefix("admin")->group(function () {
    Route::get("/category-list", [CategoryController::class,"categoryList"])->name("categoryList");
    Route::get("/category-form", [CategoryController::class,"categoryForm"])->name("categoryForm");
    Route::get("/category-edit/{id}", [CategoryController::class,"categoryEdit"])->name("categoryEdit");
    Route::post("/category-add-update", [CategoryController::class,"addUpdateCategory"])->name("addUpdateCategory");
    Route::get("/category-delete/{id}", [CategoryController::class,"deleteCategory"])->name("deleteCategory");

    Route::get("/sub-category-list", [SubcategoryController::class,"subCategoryList"])->name("subCategoryList");
    Route::get("/sub-category-form", [SubcategoryController::class,"subCategoryForm"])->name("subCategoryForm");
    Route::get("categories-api", [SubcategoryController::class,"categoriesApi"])->name("categoriesApi");
    // Route::post("/sub-category-add-update", [SubcategoryController::class,"addUpdateCategory"])->name("addUpdateCategory");
    // Route::get("/sub-category-delete/{id}", [SubcategoryController::class,"deleteCategory"])->name("deleteCategory");
});



// public rouites 
Route::get('/',[HomepageController::class,'index'])->name('frontendHomepage');



