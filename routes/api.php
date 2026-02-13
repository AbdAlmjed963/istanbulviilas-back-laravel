<?php

use App\Http\Controllers\Api\Admin\PropertyController;
use App\Http\Controllers\Api\Admin\CategoryController;
use App\Http\Controllers\Api\Admin\UserController;
use App\Http\Controllers\Api\Admin\AuthController;
use App\Http\Controllers\Api\Admin\RatingController;
use App\Http\Controllers\Api\PublicPropertyController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public API Routes (المعرض العام)
|--------------------------------------------------------------------------
*/

Route::get('/properties', [PublicPropertyController::class, 'index']);
Route::get('/properties/{id}', [PublicPropertyController::class, 'show']);
Route::get('/categories-list', [PublicPropertyController::class, 'getCategories']);
// مسار للزوار لإضافة تقييم جديد
Route::post('/properties/{id}/rate', [PublicPropertyController::class, 'storeRating']);
Route::get('/properties/getimgas/{id}', [PublicPropertyController::class, 'getImages']);
/*
|--------------------------------------------------------------------------
| Admin Auth Routes (تسجيل دخول الإدارة)
|--------------------------------------------------------------------------
*/
Route::post('/admin/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Protected Admin Routes (لوحة التحكم)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum','admin'])->prefix('admin')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    // إدارة العقارات (CRUD)
    Route::apiResource('properties', PropertyController::class);

    // --- إدارة الوسائط (صور، فيديو، شهادات، أمن) ---
    // رفع ملفات جديدة (صور عقار، شهادات، أمن، فيديو)
    // Route::post('/properties/{id}/upload-media', [PropertyController::class, 'uploadMedia']);
    // حذف ملف ميديا محدد (سواء كان صورة أو فيديو أو شهادة)
    // Route::delete('/media/{media_id}', [PropertyController::class, 'deleteMedia']);
    // إعادة ترتيب الصور (لتحديد الصورة البارزة)
    Route::post('/media/reorder', [PropertyController::class, 'reorderMedia']);
    // Route::post('/media/update', [PropertyController::class, 'bulkUpdateMedia']);
Route::post('/media/manageMedia/{id}', [PropertyController::class, 'manageMedia']);


    // --- إدارة التقييمات ---
    // عرض التقييمات، حذفها، أو إخفائها (is_visible)
    Route::apiResource('ratings', RatingController::class)->only(['index', 'destroy', 'update']);

    // إدارة الملاك (Users/Owners)
    Route::apiResource('users', UserController::class);

    // إدارة التصنيفات (Categories)
    Route::apiResource('categories', CategoryController::class);
});



// جلب معلومات الأدمن (عام)
Route::get('/admin/profile', [App\Http\Controllers\Api\PublicPropertyController::class, 'getAdminProfile']);
