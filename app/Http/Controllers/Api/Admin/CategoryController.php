<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Http\Resources\CategoryResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

/**
 * Class CategoryController
 * مسؤول عن إدارة تصنيفات العقارات من قبل لوحة تحكم الإدارة.
 */
class CategoryController extends Controller
{
    /**
     * 1. عرض جميع التصنيفات بنظام الموارد الموحد.
     */
    public function index(): JsonResponse
    {
        // جلب التصنيفات مع الترجمات وترتيبها. 
       
        $categories = Category::with('translations')->orderBy('id', 'desc')->get();
            
        return response()->json([
            'status' => true,
            'data'   => CategoryResource::collection($categories)
        ]);
    }

    /**
     * 2. إضافة تصنيف جديد مع توليد الـ Slug تلقائياً.
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'ar.name' => 'required|string|max:100|unique:category_translations,name',
            'en.name' => 'required|string|max:100|unique:category_translations,name',
            'tr.name' => 'required|string|max:100|unique:category_translations,name',
        ]);

        try {
            $category = Category::create([
                'slug' => Str::slug($request->input('en.name')),
                'ar'   => ['name' => $request->input('ar.name')],
                'en'   => ['name' => $request->input('en.name')],
                'tr'   => ['name' => $request->input('tr.name')],
            ]);

            return response()->json([
                'status'  => true,
                'message' => 'Category created successfully',
                'data'    => new CategoryResource($category)
            ], 201);

        } catch (\Exception $e) {
            Log::error("Store Category Error: " . $e->getMessage());
            return response()->json(['status' => false, 'message' => 'Server Error'], 500);
        }
    }

    /**
     * 3. عرض تصنيف واحد (مع معالجة نوع الـ ID).
     */
    public function show($id): JsonResponse
    {
        if (!is_numeric($id)) {
            return response()->json(['status' => false, 'message' => 'Invalid ID format'], 400);
        }

        $category = Category::with('translations')->find($id);

        if (!$category) {
            return response()->json(['status' => false, 'message' => 'Category not found'], 404);
        }

        return response()->json([
            'status' => true,
            'data'   => new CategoryResource($category)
        ]);
    }

    /**
     * 4. تحديث التصنيف وتحديث الـ Slug عند الحاجة.
     */
    public function update(Request $request, $id): JsonResponse
    {
        if (!is_numeric($id)) return response()->json(['status' => false, 'message' => 'Invalid ID'], 400);

        $category = Category::find($id);
        if (!$category) return response()->json(['status' => false, 'message' => 'Not Found'], 404);

        $request->validate([
            'ar.name' => 'sometimes|string|max:100',
            'en.name' => 'sometimes|string|max:100',
            'tr.name' => 'sometimes|string|max:100',
        ]);

        $data = $request->all();

        if ($request->has('en.name')) {
            $data['slug'] = Str::slug($request->input('en.name'));
        }

        $category->update($data);

        return response()->json([
            'status'  => true,
            'message' => 'Category updated successfully',
            'data'    => new CategoryResource($category->load('translations'))
        ]);
    }

    /**
     * 5. حذف تصنيف مع التحقق من التبعيات (الأداء الأمثل).
     */
    public function destroy($id): JsonResponse
    {
        if (!is_numeric($id)) return response()->json(['status' => false, 'message' => 'Invalid ID'], 400);

        $category = Category::withCount('properties')->find($id);

        if (!$category) {
            return response()->json(['status' => false, 'message' => 'Category not found'], 404);
        }
        
        // التحقق من وجود عقارات مرتبطة لمنع أخطاء قاعدة البيانات (Integrity Constraint)
        if ($category->properties_count > 0) {
            return response()->json([
                'status'  => false,
                'message' => "Cannot delete category. It has {$category->properties_count} linked properties."
            ], 422);
        }

        $category->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Category deleted successfully'
        ]);
    }
}