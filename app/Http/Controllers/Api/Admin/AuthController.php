<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
   
    /**
     * تسجيل دخول الأدمن وإصدار التوكن
     */
    public function login(Request $request)
    {
        // 1. التحقق من البيانات المدخلة
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. البحث عن المستخدم في قاعدة البيانات
        $user = User::where('email', $request->email)->first();

        // 3. التحقق من صحة البيانات وصلاحية الأدمن
        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'بيانات الدخول غير صحيحة'
            ], 401);
        }

        // التأكد أن المستخدم هو "أدمن" حصراً
        if ($user->role !== 'admin') {
            return response()->json([
                'status' => 'error',
                'message' => 'ليس لديك صلاحية الوصول للوحة التحكم'
            ], 403);
        }

     
    
        $token = $user->createToken('admin_access_token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role
            ]
        ]);
    }

    /**
     * تسجيل الخروج وإبطال التوكن
     */
    public function logout(Request $request)
    {
        // حذف التوكن الحالي للمستخدم المسجل دخول
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'تم تسجيل الخروج بنجاح'
        ]);
    }
}
