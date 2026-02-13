<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
class RatingController extends Controller
{
    /**
     * عرض قائمة التقييمات مع بيانات العقارات المرتبطة بها
     */
    public function index(): JsonResponse
    {
     try {
            // جلب التقييمات مع العقار وترجماته لضمان ثبات الأداء
            $ratings = Rating::with(['property.translations'])
                ->latest()
                ->paginate(20);

            return response()->json([
                'status' => true,
                'message' => 'Ratings retrieved successfully',
                'data' => $ratings
            ]);
        } catch (\Exception $e) {
            Log::error("Rating Index Error: " . $e->getMessage());
            return response()->json(['status' => false, 'message' => __('Server Error')], 500);
        }
    }
    /**
     * تحديث حالة الظهور (قبول أو إخفاء التقييم)
     */
    public function update(Request $request, $id): JsonResponse
    {
        if (!is_numeric($id)) {
            return response()->json(['status' => false, 'message' => 'Invalid ID format'], 400);
        }
        $request->validate([
            'is_visible' => 'required|boolean'
        ]);

        $rating = Rating::find($id);
         if (!$rating) {
            return response()->json(['status' => false, 'message' => 'Rating not found'], 404);
        }
        $rating->update([
            'is_visible' => $request->is_visible
        ]);

       return response()->json([
            'status' => true,
            'message' => $request->is_visible ? __('Rating is now visible') : __('Rating has been hidden'),
            'data' => []
        ]);
    }
    /**
     * حذف التقييم نهائياً
     */
    public function destroy($id): JsonResponse
    {
        if (!is_numeric($id)) {
            return response()->json(['status' => false, 'message' => 'Invalid ID format'], 400);
        }
        $rating = Rating::find($id);
         if (!$rating) {
        return response()->json([
            'status' => 'error',
            'message' => 'rating not found' 
        ], 404);
    }
        $rating->delete();
       return response()->json([
            'status' => true,
            'message' => __('Rating deleted successfully')
        ]);
    }
}
