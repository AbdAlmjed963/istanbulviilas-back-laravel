<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\Category;
use App\Models\User;
use App\Http\Resources\PropertyResource;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\UserResource;
use App\Http\Resources\MediaResource;
use App\Http\Requests\StoreRatingRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Class PublicPropertyController
 * مسؤول عن توفير البيانات العامة للعقارات، التصنيفات، والتقييمات للزوار.
 */
class PublicPropertyController extends Controller
{
    /**
     * عرض قائمة العقارات مع الفلترة المتقدمة.
     * يستخدم Query Scopes داخل الموديل لتحقيق فصل الاهتمامات.
     */
    public function index(Request $request): AnonymousResourceCollection|JsonResponse
    {
        try {
            $properties = Property::with(['media', 'category', 'location', 'translations'])
                ->active()
                ->filter($request->all()) // تم نقل المنطق للموديل
                ->latest()
                ->paginate(min($request->get('per_page', 6), 100));

            if ($properties->isEmpty()) {
                return response()->json([
                    'status' => true,
                    'message' => __('No properties found matching your criteria'),
                    'data' => []
                ], 200); 
            }

            return PropertyResource::collection($properties);
        } catch (\Exception $e) {
            Log::error("Error in Properties Index: {$e->getMessage()}");
            return response()->json(['status' => false, 'message' => __('Server Error')], 500);
        }
    }

    /**
     * عرض تفاصيل عقار محدد.
     */
/**
 * عرض تفاصيل العقار
 * تم إزالة 'int' من $id لتجنب الـ TypeError الصارم في PHP 8.3
 */
public function show($id): \App\Http\Resources\PropertyResource|\Illuminate\Http\JsonResponse
{
    try {
        // 1. التحقق من أن المعرف المرسل رقمي
        if (!is_numeric($id)) {
            return response()->json([
                'status' => false, 
                'message' => 'Invalid property ID format'
            ], 400);
        }
        // 2. تحويل المعرف إلى رقم صحيح
        $id = (int) $id;

        // 3. جلب البيانات مع العلاقات اللازمة (Eager Loading) لتحسين الأداء
        $property = \App\Models\Property::with([
            'media', 
            'category.translations', 
            'user.profile', 
            'location', 
            'translations',
            'reviews' => fn($q) => $q->where('is_visible', true)->latest()
        ])
        ->active()
        ->find($id);

        // 4. التحقق من وجود العقار وإرجاع المورد (Resource)
        if (!$property) {
            return response()->json([
                'status' => false, 
                'message' => 'Property not found or inactive'
            ], 404);
        }

        return new \App\Http\Resources\PropertyResource($property);

    } catch (\Exception $e) {
        // 5. تسجيل الخطأ في حال حدوث أي خلل تقني
        \Illuminate\Support\Facades\Log::error("Error in Property Show: {$e->getMessage()}");
        
        return response()->json([
            'status' => false, 
            'message' => 'An internal server error occurred'
        ], 500);
    }
}

    /**
     * جلب التصنيفات (مع كاش لتحسين أداء السيرفر).
     */
    public function getCategories(): JsonResponse
    {
        // التصنيفات لا تتغير كثيراً، لذا نستخدم الكاش لتقليل ضغط قاعدة البيانات
        $categories = Cache::remember('public_categories', 3600, function () {
            return Category::with('translations')->orderBy('id', 'asc')->get();
        });

        return response()->json([
            'status' => 'success',
            'data' => CategoryResource::collection($categories)
        ]);
    }

    /**
     * تخزين تقييم جديد باستخدام Form Request للتحقق من البيانات.
     */
    public function storeRating(StoreRatingRequest $request, $id): JsonResponse
    {
        try {
          
            if (!is_numeric($id)) {
                return response()->json(['status' => false, 'message' => 'Invalid ID format'], 400);
            }

            $property = Property::active()->find($id);

            if (!$property) {
                return response()->json(['status' => false, 'message' => __('Property not available')], 404);
            }

            $rating = $property->reviews()->create($request->validated() + ['is_visible' => true]);

            return response()->json([
                'status'  => 'success',
                'message' => 'Thank you for your review!',
                'data'    => $rating
            ], 201);
            
        } catch (\Exception $e) {
            Log::error("Error in Store Rating: {$e->getMessage()}");
            return response()->json(['status' => false, 'message' => 'Server Error'], 500);
        }
    }

    /**
     * جلب بروفايل الإدارة.
     */
    public function getAdminProfile(): JsonResponse
    {
        $admin = Cache::remember('admin_profile', 86400, function () {
            return User::with('profile')->where('role', 'admin')->first();
        });

        return $admin 
            ? response()->json(['status' => true, 'data' => new UserResource($admin)])
            : response()->json(['status' => false, 'message' => 'Admin not found'], 404);
    }

    /**
     * جلب صور ميديا العقار.
     */
    /**
 * جلب ميديا العقار (الصور والفيديوهات)
 * تم إزالة النوع 'int' من التوقيع لمنع TypeError 
 */
public function getImages($id): \Illuminate\Http\JsonResponse
{
   
    if (!is_numeric($id)) {
        return response()->json([
            'status' => false, 
            'message' => 'The provided ID is not a valid number.'
        ], 400);
    }

   
    $id = (int) $id;

    try {
        // 3. البحث عن العقار مع الميديا المرتبة
        $property = \App\Models\Property::with(['media' => function($query) {
            $query->orderBy('order', 'asc');
        }])->find($id);

        // 4. التحقق من وجود العقار
        if (!$property) {
            return response()->json([
                'status' => false, 
                'message' => 'Property not found.'
            ], 404);
        }

        // 5. إرجاع البيانات باستخدام الـ MediaResource
        return response()->json([
            'status' => true,
            'data' => \App\Http\Resources\MediaResource::collection($property->media)
        ]);

    } catch (\Exception $e) {
        // تسجيل الخطأ في حال حدوث مشكلة في قاعدة البيانات
        \Illuminate\Support\Facades\Log::error("Error in getImages: " . $e->getMessage());
        
        return response()->json([
            'status' => false, 
            'message' => 'An internal server error occurred.'
        ], 500);
    }
}
}