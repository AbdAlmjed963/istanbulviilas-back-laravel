<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Property;
use App\Models\PropertyMedia;
use App\Http\Resources\PropertyResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

use Str;
 /**
 * Class PropertyController
 * إدارة كاملة للعقارات (لوحة التحكم) مع استغلال الـ Scopes لتحسين الأداء وفصل الاهتمامات.
 */
 
class PropertyController extends Controller
{
 /**
     * عرض قائمة العقارات مع الفلترة والبحث.
     * Filter.
     */
    public function index(Request $request)
    {
        // 1. بناء الاستعلام مع العلاقات الأساسية
       $properties = Property::with(['category', 'media', 'translations', 'user.profile', 'location'])
            ->filter($request->all()) // استدعاء الـ Scope الشامل من الموديل
            ->latest()
            ->paginate(15);
            

        return PropertyResource::collection($properties)->additional([
            'status'  => true,
            'message' => $properties->isEmpty() ? 'No properties found' : 'Data retrieved successfully'
        ]);
    }
    /**
     * 3. عرض التفاصيل
     */
    /**
     * عرض تفاصيل عقار محدد مع معالجة حالة عدم الوجود
     */
    public function show($id): JsonResponse|PropertyResource
    {
        if (!is_numeric($id)) {
            return response()->json(['status' => false, 'message' => 'Invalid ID format'], 400);
        }
        // 1. محاولة جلب العقار مع العلاقات المطلوبة
        $property = Property::with(['category', 'media', 'translations', 'user.profile', 'location'])
            ->find($id);

        // 2. التحقق مما إذا كان العقار موجوداً
       if (!$property) {
            return response()->json(['status' => false, 'message' => 'Property not found'], 404);
        }
        
        // 1. تحويل الميديا إلى روابط كاملة وترتيبها
        $allMedia = $property->media->sortBy('order')->map(function ($item) {
            return [
                'id'       => $item->id,
                'url'      => asset('storage/' . $item->file_path),
                'type'     => $item->type,
                'category' => $item->category,
                'order'    => $item->order
            ];
        })->values();

        // 3. في حال الوجود، إرسال البيانات عبر الـ Resource
        return (new PropertyResource($property))->additional([
            
            'all_media' => $allMedia,
            'status' => true,
        ]);
    }

  /**
 * إضافة العقار مع الترجمات (AR, EN, TR) والموقع الجغرافي
 */
public function store(Request $request)
{
    // 1. التحقق من البيانات (Validation)
    $request->validate([
        'category_id' => 'required|exists:categories,id',
        'user_id'     => 'required|exists:users,id',
        'contact_info' => 'required|string',
        'price_daily' => 'nullable|numeric',
        'price_monthly' => 'nullable|numeric',
        'price_yearly' => 'nullable|numeric',
        'additional_features' => 'nullable|array',
        'is_active'   => 'boolean',
        
        // الموقع
        'address_ar' => 'required|string',
        'address_en' => 'required|string',
        'address_tr' => 'required|string',
        'lat'        => 'required|numeric',
        'lng'        => 'required|numeric',

        // التأكد من وصول بيانات الترجمة بشكل صحيح
        'ar.title'       => 'required|string|max:255',
        'ar.description' => 'required|string',
        'en.title'       => 'required|string|max:255',
        'en.description' => 'required|string',
        'tr.title'       => 'required|string|max:255',
        'tr.description' => 'required|string',
    ]);

    return \DB::transaction(function () use ($request) {
        
        // 2. تجميع بيانات العقار مع مصفوفات اللغات
        $propertyData = [
            'category_id'         => $request->category_id,
            'user_id'             => $request->user_id,
            'contact_info'        => $request->contact_info,
            'price_daily'         => $request->price_daily,
            'price_monthly'       => $request->price_monthly,
            'price_yearly'        => $request->price_yearly,
            'additional_features' => $request->additional_features,
            'is_active'           => $request->is_active ?? true,
            
            // إضافة مصفوفات الترجمة (هذا ما سيتم تخزينه في جدول الترجمات)
            'ar' => $request->ar, // تحتوي على title و description
            'en' => $request->en,
            'tr' => $request->tr,
        ];

        // 3. إنشاء العقار (سيقوم الموديل تلقائياً بإنشاء السجلات في جدول الترجمة لكل لغة)
        $property = \App\Models\Property::create($propertyData);

        // 4. إنشاء بيانات الموقع
        $property->location()->create([
            'address_ar' => $request->address_ar,
            'address_en' => $request->address_en,
            'address_tr' => $request->address_tr,
            'lat'        => $request->lat,
            'lng'        => $request->lng,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'تم حفظ العقار بجميع اللغات بنجاح',
            'id_property' => $property->id,
        ], 201);
    });
}
    /**
     * تحديث بيانات العقار (الأساسيات، الترجمات، والموقع)
     */
    public function update(Request $request, $id): JsonResponse
    {
        if (!is_numeric($id)) return response()->json(['status' => false, 'message' => 'Invalid ID'], 400);
        // 1. العثور على العقار أو إرجاع 404
        $property = Property::find($id);
        if (!$property) {
            return response()->json(['status' => false, 'message' => 'Property not found'], 404);
        }

        // 2. التحقق من البيانات (نفس قواعد الـ store مع جعلها مرنة أحياناً)
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'user_id'     => 'required|exists:users,id',
            'contact_info' => 'required|string',
            'price_daily' => 'nullable|numeric',
            'price_monthly' => 'nullable|numeric',
            'price_yearly' => 'nullable|numeric',
            'additional_features' => 'nullable|array',
            'is_active'   => 'boolean',
            // الموقع
            'address_ar' => 'required|string',
            'address_en' => 'required|string',
            'address_tr' => 'required|string',
            'lat'        => 'required|numeric',
            'lng'        => 'required|numeric',
            // الترجمات
            'ar.title' => 'required|string|max:255',
            'ar.description' => 'required|string',
            'en.title' => 'required|string|max:255',
            'en.description' => 'required|string',
            'tr.title' => 'required|string|max:255',
            'tr.description' => 'required|string',
        ]);

        return DB::transaction(function () use ($request, $property) {
          
            $property->update($request->except(['address_ar', 'address_en', 'address_tr', 'lat', 'lng']));

           
            $property->location()->updateOrCreate(
                ['property_id' => $property->id], // شرط البحث
                [
                    'address_ar' => $request->address_ar,
                    'address_en' => $request->address_en,
                    'address_tr' => $request->address_tr,
                    'lat' => $request->lat,
                    'lng' => $request->lng,
                ]
            );

            return response()->json([
                'status' => 'success',
                'message' => 'Property updated successfully',
                'data' => [
                    'id' => $property->id
                ],
            ], 200); 
        });
    }
    
    
    
    /**
     * حذف العقار نهائياً مع كافة الوسائط المرتبطة به من التخزين وقاعدة البيانات.
     */
    public function destroy($id): JsonResponse
    {
        // 1. التحقق من صحة الرقم المعرف
        if (!is_numeric($id)) {
            return response()->json(['status' => false, 'message' => 'Invalid ID format'], 400);
        }

        // 2. البحث عن العقار مع الوسائط المرتبطة به
        $property = Property::with('media')->find($id);

        if (!$property) {
            return response()->json([
                'status' => false, 
                'message' => 'Property not found'
            ], 404);
        }

        try {
            return DB::transaction(function () use ($property, $id) {
                
                // 3. حذف الملفات الفيزيائية من السيرفر
                // نبحث عن المجلد الكامل للعقار لحذفه دفعة واحدة بدلاً من حذف ملف بملف
                $propertyFolder = "properties/{$id}";
                
                if (Storage::disk('public')->exists($propertyFolder)) {
                    Storage::disk('public')->deleteDirectory($propertyFolder);
                }

                // 4. حذف سجلات الوسائط من قاعدة البيانات (في حال لم يكن هناك Cascade Delete)
                $property->media()->delete();

                // 5. حذف سجل الموقع الجغرافي
                $property->location()->delete();

                // 6. حذف العقار (سيؤدي هذا لحذف الترجمات تلقائياً إذا كنت تستخدم حزمة Astrotomic)
                $property->delete();

                return response()->json([
                    'status' => 'success',
                    'message' => 'تم حذف العقار وجميع ملفاته الملحقة بنجاح'
                ], 200);
            });

        } catch (\Exception $e) {
            // تسجيل الخطأ في السجلات للرجوع إليه
            Log::error("Error deleting property {$id}: " . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'حدث خطأ أثناء عملية الحذف: ' . $e->getMessage()
            ], 500);
        }
    }
    
    
    

    /**
     * 5. رفع الوسائط (تطوير لدعم الصور، الفيديوهات، الشهادات، والأمن)
     */
    /**
     * رفع الوسائط (صور وفيديو) مع التحقق من وجود الملفات ومنع الاستعلامات الفارغة
     */
    // public function uploadMedia(Request $request, $id)
    // {
    //     // 1. التحقق الأولي من صحة المدخلات
    //     $request->validate([
    //         'files'    => 'required|array|min:1', // يجب إرسال مصفوفة ملفات تحتوي على ملف واحد على الأقل
    //         'files.*'  => 'required|file|mimes:jpeg,png,jpg,webp,mp4,mov,avi|max:51200', // 50MB
    //         'category' => 'required|in:property_image,certificate,security,property_video',
    //     ]);

    //     // 2. البحث عن العقار
    //     $property = Property::find($id);
    //     if (!$property) {
    //         return response()->json([
    //             'status'  => 'error',
    //             'message' => 'العقار الذي تحاول رفع ملفات له غير موجود.'
    //         ], 404);
    //     }

    //     // 3. التحقق الإضافي: هل الملفات موجودة فعلاً في الطلب؟ (منع الاستعلامات الفاضية)
    //     if (!$request->hasFile('files')) {
    //         return response()->json([
    //             'status'  => 'error',
    //             'message' => 'لم يتم استلام أي ملفات، يرجى التأكد من إرسال الملفات بشكل صحيح.'
    //         ], 400);
    //     }

    //     $uploadedFiles = [];

    //     // 4. استخدام Transaction لضمان حفظ كل شيء أو لا شيء
    //     return DB::transaction(function () use ($request, $property, &$uploadedFiles, $id) {
    //         foreach ($request->file('files') as $file) {
    //             // التحقق من نوع الملف (صورة أم فيديو)
    //             $mime = $file->getMimeType();
    //             $type = Str::contains($mime, 'video') ? 'video' : 'image';

    //             // تخزين الملف في مجلد منظم
    //             $folder = "properties/{$id}/" . $request->category;
    //             $path   = $file->store($folder, 'public');

    //             // إنشاء السجل في قاعدة البيانات
    //             $media = $property->media()->create([
    //                 'file_path' => $path,
    //                 'type'      => $type,
    //                 'category'  => $request->category,
    //                 'order'     => $property->media()->count() + 1
    //             ]);

    //             $uploadedFiles[] = [
    //                 'id'       => $media->id,
    //                 'url'      => asset('storage/' . $path),
    //                 'category' => $media->category,
    //                 'type'     => $type
    //             ];
    //         }

    //         return response()->json([
    //             'status'  => 'success',
    //             'message' => 'تم رفع ' . count($uploadedFiles) . ' ملفات بنجاح.',
    //             'data'    => $uploadedFiles
    //         ]);
    //     });
    // }

    /**
     * مسار مخصص لحذف ميديا معينة (صورة أو فيديو محدد)
     */
    /**
     * حذف ميديا معينة - مسموح للأدمن فقط
     */
    // public function deleteMedia($media_id)
    // {
       
    //     try {
    //         // 2. البحث عن سجل الميديا
    //         $media = PropertyMedia::find($media_id);

    //         // 3. حالة السجل غير موجود في قاعدة البيانات
    //         if (!$media) {
    //             return response()->json([
    //                 'status' => 'error',
    //                 'message' => 'الملف المطلوب غير موجود في قاعدة البيانات، ربما تم حذفه مسبقاً.'
    //             ], 404);
    //         }

    //         // 4. مسار الملف الفيزيائي
    //         $filePath = $media->file_path;

    //         // 5. حذف الملف الفيزيائي من التخزين
    //         if ($filePath && Storage::disk('public')->exists($filePath)) {
    //             Storage::disk('public')->delete($filePath);
    //         }
        
    //         // 6. حذف السجل من قاعدة البيانات
    //         $media->delete();

    //         return response()->json([
    //             'status' => 'success',
    //             'message' => 'تم حذف الملف وتنظيف السيرفر بنجاح بواسطة المسؤول.'
    //         ], 200);

    //     } catch (\Exception $e) {
    //         // 7. معالجة الأخطاء غير المتوقعة
    //         return response()->json([
    //             'status' => 'error',
    //             'message' => 'حدث خطأ تقني أثناء الحذف: ' . $e->getMessage()
    //         ], 500);
    //     }
    // }

    /**
     * إعادة ترتيب الصور (لتحكم الأدمن في الصورة البارزة)
     */
   /**
     * إعادة ترتيب الوسائط - مسموح للأدمن فقط
     */
    public function reorderMedia(Request $request)
    {
        // 1. التحقق من صحة المدخلات
        $request->validate([
            'items'         => 'required|array|min:1',
            'items.*.id'    => 'required|exists:property_media,id',
            'items.*.order' => 'required|integer|min:1',
        ]);

        try {
            // 2. استخدام Transaction لضمان تحديث الكل أو لا شيء في حال حدوث خطأ
            DB::transaction(function () use ($request) {
                foreach ($request->items as $item) {
                    PropertyMedia::where('id', $item['id'])->update([
                        'order' => $item['order']
                    ]);
                }
            });

            return response()->json([
                'status'  => 'success',
                'message' => 'تم تحديث ترتيب الوسائط بنجاح'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'حدث خطأ أثناء تحديث الترتيب: ' . $e->getMessage()
            ], 500);
        }
    }
    
    
    /**
     * Bulk update media data (Collectively) by ID.
     * Comprehensive error handling to ensure file and database integrity.
     */
    // public function bulkUpdateMedia(Request $request, $property_id)
    // {
    //     // 1. Data Validation
    //     $request->validate([
    //         'media'             => 'required|array|min:1',
    //         'media.*.id'        => 'required|exists:property_media,id',
    //         'media.*.category'  => 'nullable|in:property_image,certificate,security,property_video',
    //         'media.*.order'     => 'nullable|integer',
    //         'media.*.file'      => 'nullable|file|mimes:jpeg,png,jpg,webp,mp4,mov,avi|max:51200',
    //     ]);

    //     try {
    //         return DB::transaction(function () use ($request, $property_id) {
    //             $updatedData = [];

    //             foreach ($request->media as $index => $item) {
    //                 // Check if media belongs to the specified property for security
    //                 $media = PropertyMedia::where('id', $item['id'])
    //                                       ->where('property_id', $property_id)
    //                                       ->first();

    //                 if (!$media) {
    //                     throw new \Exception("Media ID {$item['id']} does not belong to property ID {$property_id}.");
    //                 }

    //                 $updatePayload = [];
    //                 if (isset($item['category'])) $updatePayload['category'] = $item['category'];
    //                 if (isset($item['order']))    $updatePayload['order']    = $item['order'];

    //                 // Handle file replacement if a new file is provided
    //                 if ($request->hasFile("media.{$index}.file")) {
    //                     // 1. Determine the folder based on new or existing category
    //                     $categoryFolder = $item['category'] ?? $media->category;
    //                     $newFile = $request->file("media.{$index}.file");
                        
    //                     // 2. Upload the new file first (Safety first)
    //                     $newPath = $newFile->store("properties/{$property_id}/{$categoryFolder}", 'public');

    //                     if (!$newPath) {
    //                         throw new \Exception("Failed to upload new file for Media ID {$item['id']}");
    //                     }

    //                     // 3. Delete the old physical file from storage
    //                     if ($media->file_path && Storage::disk('public')->exists($media->file_path)) {
    //                         Storage::disk('public')->delete($media->file_path);
    //                     }

    //                     // 4. Update payload with new file data
    //                     $mime = $newFile->getMimeType();
    //                     $updatePayload['file_path'] = $newPath;
    //                     $updatePayload['type'] = Str::contains($mime, 'video') ? 'video' : 'image';
    //                 }

    //                 // Update the database record
    //                 $media->update($updatePayload);
    //                 $updatedData[] = $media->id;
    //             }

    //             return response()->json([
    //                 'status' => 'success',
    //                 'message' => 'Media updated and storage cleaned successfully',
    //                 'data' => [
    //                     'updated_count' => count($updatedData),
    //                     'ids' => $updatedData
    //                 ]
    //             ], 200);
    //         });

    //     } catch (\Exception $e) {
    //         // Detailed error logging
    //         Log::error("Bulk Media Update Failed for Property {$property_id}: " . $e->getMessage());

    //         return response()->json([
    //             'status' => 'error',
    //             'message' => 'Update process failed: ' . $e->getMessage(),
    //         ], 500);
    //     }
    // }
    /**
 * إدارة الوسائط: حذف صور محددة ورفع صور جديدة في طلب واحد
 * مخصصة للتعامل مع التعديلات السريعة (حذف/إضافة/أو كلاهما)
 */
public function manageMedia(Request $request, $id)
{
    // 1. التحقق من البيانات
    $request->validate([
        // الصور المراد حذفها (اختياري)
        'delete_ids'   => 'nullable|array',
        'delete_ids.*' => 'exists:property_media,id',

        // الصور الجديدة المراد رفعها (اختياري)
        'new_files'    => 'nullable|array',
        'new_files.*'  => 'file|mimes:jpeg,png,jpg,webp,mp4,mov,avi|max:51200',
        
        // تصنيف الصور الجديدة (إلزامي فقط في حال وجود ملفات جديدة)
        'category'     => 'required_with:new_files|in:property_image,certificate,security,property_video',
    ]);

    // 2. التأكد من وجود العقار
    $property = Property::find($id);
    if (!$property) {
        return response()->json(['status' => 'error', 'message' => 'Property not found'], 404);
    }

    try {
        return DB::transaction(function () use ($request, $property) {
            $summary = ['deleted_count' => 0, 'uploaded_count' => 0];

            // --- أولاً: عملية الحذف ---
            if ($request->filled('delete_ids')) {
                $mediaToDelete = PropertyMedia::whereIn('id', $request->delete_ids)
                    ->where('property_id', $property->id) // للأمان: التأكد أنها تتبع لهذا العقار
                    ->get();

                foreach ($mediaToDelete as $media) {
                    if (Storage::disk('public')->exists($media->file_path)) {
                        Storage::disk('public')->delete($media->file_path);
                    }
                    $media->delete();
                    $summary['deleted_count']++;
                }
            }

            // --- ثانياً: عملية الرفع ---
            if ($request->hasFile('new_files')) {
                foreach ($request->file('new_files') as $file) {
                    $mime = $file->getMimeType();
                    $type = Str::contains($mime, 'video') ? 'video' : 'image';
                    
                    $folder = "properties/{$property->id}/{$request->category}";
                    $path   = $file->store($folder, 'public');

                    $property->media()->create([
                        'file_path' => $path,
                        'type'      => $type,
                        'category'  => $request->category,
                        'order'     => $property->media()->max('order') + 1
                    ]);
                    $summary['uploaded_count']++;
                }
            }

            // 3. التحقق إذا لم يتم إرسال أي شيء
            if ($summary['deleted_count'] === 0 && $summary['uploaded_count'] === 0) {
                return response()->json([
                    'status'  => 'info',
                    'message' => 'لم يتم إجراء أي تغييرات (لم تُرسل ملفات أو طلبات حذف).'
                ], 200);
            }

            return response()->json([
                'status'  => 'success',
                'message' => "تمت العملية بنجاح: حذف ({$summary['deleted_count']})، رفع ({$summary['uploaded_count']}).",
                'data'    => $summary
            ], 201);
        });

    } catch (\Exception $e) {
        Log::error("Media Management Failed for Property {$id}: " . $e->getMessage());
        return response()->json(['status' => 'error', 'message' => 'حدث خطأ أثناء المعالجة'], 500);
    }
}
}
