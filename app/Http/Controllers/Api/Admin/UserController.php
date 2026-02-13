<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator; 
use Illuminate\Support\Facades\Log;
use App\Http\Resources\UserResource;
class UserController extends Controller
{
    /**
     * 1. عرض قائمة الملاك (Owners) فقط
     */
    public function index()
    {
        $owners = User::with('profile')
            
            ->latest()
            ->paginate(10);

        return response()->json([
            'status' => 'success',
            'data' => UserResource::collection($owners)
        ]);
    }

 /**
     * إنشاء حساب مالك جديد مع ملفه الشخصي ووثائقه.
     * يستخدم Transaction لضمان عدم إنشاء مستخدم بدون ملف شخصي.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'               => 'required|string|max:255',
            'email'              => 'required|email|unique:users,email',
            'password'           => 'required|min:8',
            'contact_phone'      => 'required|string',
            'identity_proof'     => 'nullable|file|mimes:pdf,jpg,png|max:5120',
            'security_clearance' => 'nullable|file|mimes:pdf,jpg,png|max:5120',
            'certificates.*'     => 'nullable|file|mimes:pdf,jpg,png|max:5120',
        ]);

        return DB::transaction(function () use ($request) {
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
                'role'     => 'owner',
            ]);

            // رفع الملفات باستخدام دالة مساعدة خاصة (لسهولة الصيانة)
            $identityPath = $request->hasFile('identity_proof') ? $request->file('identity_proof')->store('owners/identities', 'public') : null;
            $securityPath = $request->hasFile('security_clearance') ? $request->file('security_clearance')->store('owners/security', 'public') : null;
            
            $certificatesPaths = [];
            if ($request->hasFile('certificates')) {
                foreach ($request->file('certificates') as $file) {
                    $certificatesPaths[] = $file->store('owners/certificates', 'public');
                }
            }

            $user->profile()->create([
                'owner_name'         => $request->name,
                'contact_phone'      => $request->contact_phone,
                'identity_proof'     => $identityPath,
                'security_clearance' => $securityPath,
                'certificates'       => $certificatesPaths,
            ]);

            return response()->json(['status' => 'success', 'data' => ['user_id' => $user->id]], 201);
        });
    }
    /**
     * عرض بيانات مالك محدد مع كافة الوثائق
     */
    public function show($id)
    {
        // 1. جلب المستخدم مع العلاقات الضرورية فقط
        $user = User::with(['profile', 'properties.translations'])
           
            ->find($id);
        if (!$user) {
            return response()->json(['status' => 'error', 'message' => 'Owner not found'], 404);
        }

        // 2. تصفية بيانات الملف الشخصي (Profile)
        $profile = null;
        if ($user->profile) {
            $certs = is_string($user->profile->certificates) 
                     ? json_decode($user->profile->certificates, true) 
                     : $user->profile->certificates;

            $profile = [
                'id'                 => $user->profile->id,
                'owner_name'         => $user->profile->owner_name,
                'contact_phone'      => $user->profile->contact_phone,
                // 'identity_url'       => $user->profile->identity_proof ? asset('storage/' . $user->profile->identity_proof) : null,
                // 'security_url'       => $user->profile->security_clearance ? asset('storage/' . $user->profile->security_clearance) : null,
                'certificates_urls'  => collect($certs)->map(fn($path) => asset('storage/' . $path)),
            ];
        }

        // // 3. تصفية بيانات العقارات (Properties)
        // $properties = $user->properties->map(function ($property) {
        //     // جلب الترجمة الحالية (بناءً على لغة التطبيق أو اللغة الإنجليزية كافتراضي)
        //     $translation = $property->translations->where('locale', app()->getLocale())->first() 
        //                   ?? $property->translations->first();

        //     return [
        //         'id'            => $property->id,
        //         'category_id'   => $property->category_id,
        //         'title'         => $translation ? $translation->title : $property->title,
        //         'description'   => $translation ? $translation->description : $property->description,
        //         'price'         => [
        //             'daily'   => $property->price_daily,
        //             'monthly' => $property->price_monthly,
        //             'yearly'  => $property->price_yearly,
        //         ],
        //         'is_active'      => (bool) $property->is_active,
        //         'rating'         => $property->average_rating,
        //         'reviews_count'  => $property->total_reviews,
        //         'created_at'     => $property->created_at->format('Y-m-d'),
        //     ];
        // });

        // 4. تجميع الاستجابة النهائية النظيفة
        return response()->json([
            'status' => 'success',
            'data'   => [
                'id'         => $user->id,
                'name'       => $user->name,
                'email'      => $user->email,
                'profile'    => $profile,
            
            ]
        ]);
    }

 /**
     * تحديث بيانات المالك - نسخة محسنة لتجنب الـ Timeout
     */
  public function update(Request $request, $id)
    {
        try {
            // 1. جلب المالك والتأكد من وجوده
            $user = User::with('profile')->find($id);
            if (!$user) {
                return response()->json(['status' => 'error', 'message' => 'المستخدم غير موجود.'], 404);
            }

            // 2. التحقق من المدخلات
            $validator = Validator::make($request->all(), [
                'name'               => 'sometimes|string|max:255',
                'email'              => 'sometimes|email|unique:users,email,' . $id,
                'password'           => 'nullable|min:8',
                'contact_phone'      => 'sometimes|string',
                'identity_proof'     => 'nullable|file|mimes:pdf,jpg,png|max:5120',
                'security_clearance' => 'nullable|file|mimes:pdf,jpg,png|max:5120',
                'certificates.*'     => 'nullable|file|mimes:pdf,jpg,png|max:5120',
            ]);

            if ($validator->fails()) {
                return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
            }

            // 3. معالجة الملفات خارج الترانزاكشن لتسريع الرد
            $profileData = [];

            // رفع الهوية
            if ($request->hasFile('identity_proof')) {
                if ($user->profile && $user->profile->identity_proof) {
                    Storage::disk('public')->delete($user->profile->identity_proof);
                }
                $profileData['identity_proof'] = $request->file('identity_proof')->store('owners/identities', 'public');
            }

            // رفع الورقة الأمنية
            if ($request->hasFile('security_clearance')) {
                if ($user->profile && $user->profile->security_clearance) {
                    Storage::disk('public')->delete($user->profile->security_clearance);
                }
                $profileData['security_clearance'] = $request->file('security_clearance')->store('owners/security', 'public');
            }

            // معالجة الشهادات (تخزن في حقل longtext)
            if ($request->hasFile('certificates')) {
                $oldCerts = $user->profile->certificates ?? [];
                if (is_string($oldCerts)) $oldCerts = json_decode($oldCerts, true) ?: [];
                
                foreach ($oldCerts as $path) Storage::disk('public')->delete($path);

                $newPaths = [];
                foreach ($request->file('certificates') as $file) {
                    $newPaths[] = $file->store('owners/certificates', 'public');
                }
                $profileData['certificates'] = $newPaths;
            }

            // 4. تحديث قاعدة البيانات بسرعة
            DB::transaction(function () use ($request, $user, $profileData) {
                $user->update([
                    'name'     => $request->name ?? $user->name,
                    'email'    => $request->email ?? $user->email,
                    'password' => $request->password ? Hash::make($request->password) : $user->password,
                ]);

                if (!$user->profile) {
                    $user->profile()->create(array_merge([
                        'owner_name' => $user->name,
                        'contact_phone' => $request->contact_phone
                    ], $profileData));
                } else {
                    $profileData['owner_name'] = $request->name ?? $user->profile->owner_name;
                    $profileData['contact_phone'] = $request->contact_phone ?? $user->profile->contact_phone;
                    $user->profile()->update($profileData);
                }
            });

            return response()->json(['status' => 'success', 'message' => 'تم تحديث البيانات بنجاح.']);

        } catch (\Exception $e) {
            Log::error("Update Timeout Error: " . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'حدث خطأ غير متوقع.'], 500);
        }
    }
/**
     * 5. حذف المالك مع كافة ملفاته، شهاداته، وعقاراته (بشكل آمن وصامت)
     */
    public function destroy($id)
    {
        try {
            // 1. جلب المستخدم مع كافة العلاقات المرتبطة بالملفات
            $user = User::with(['profile', 'properties.media'])->where('role', 'owner')->find($id);

            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'عذراً، المالك غير موجود أو تم حذفه مسبقاً.'
                ], 404);
            }

            // 2. جمع كافة مسارات الملفات المراد حذفها قبل البدء في الحذف من القاعدة
            $filesToDelete = collect();

            // أ- ملفات الملف الشخصي (الهوية والورقة الأمنية)
            if ($user->profile) {
                if ($user->profile->identity_proof) $filesToDelete->push($user->profile->identity_proof);
                if ($user->profile->security_clearance) $filesToDelete->push($user->profile->security_clearance);
                
                // ب- الشهادات (بما أنها مخزنة كـ JSON في حقل longtext)
                $certs = $user->profile->certificates;
                if (is_string($certs)) $certs = json_decode($certs, true) ?: [];
                if (is_array($certs)) {
                    foreach ($certs as $path) $filesToDelete->push($path);
                }
            }

            // ج- ملفات العقارات (الصور والفيديوهات)
            foreach ($user->properties as $property) {
                foreach ($property->media as $media) {
                    $filesToDelete->push($media->file_path);
                }
            }

            // 3. تنفيذ الحذف من قاعدة البيانات داخل Transaction لضمان النزاهة
            DB::transaction(function () use ($user) {
                // الحذف هنا سيعتمد على الـ Cascade في قاعدة البيانات لحذف الملف الشخصي والعقارات
                $user->delete();
            });

            // 4. حذف الملفات الفيزيائية من التخزين (بعد نجاح حذف السجلات)
            // نستخدم filter لضمان عدم محاولة حذف مسارات فارغة
            foreach ($filesToDelete->filter() as $filePath) {
                if (Storage::disk('public')->exists($filePath)) {
                    Storage::disk('public')->delete($filePath);
                }
            }

            return response()->json([
                'status' => 'success',
                'message' => 'تم حذف حساب المالك وجميع الملفات والعقارات التابعة له بنجاح.'
            ]);

        } catch (\Exception $e) {
            // تسجيل الخطأ للمبرمج فقط
            Log::error("Delete Owner Error: " . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'حدث خطأ غير متوقع أثناء عملية الحذف، يرجى المحاولة لاحقاً.'
            ], 500);
        }
    }
}
