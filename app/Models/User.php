<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; 

class User extends Authenticatable
{
    /** * استخدام الخصائص المطلوبة:
     * HasApiTokens: لإصدار وإدارة التوكنات (createToken)
     * HasFactory: لإنشاء بيانات وهمية عند الاختبار
     * Notifiable: لإرسال التنبيهات للمستخدم
     */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * الحقول القابلة للتعبئة (Mass Assignment)
     * تم إضافة role و phone لضمان إمكانية تخزينهم
     */
    protected $fillable = [
        
        'name',
        'email',
        'password',
        'role',
        'phone'
    ];

    /**
     * الحقول المخفية التي لا تظهر عند تحويل الموديل إلى JSON (مثل استجابة الـ API)
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * علاقة (One-to-One): كل مستخدم له ملف شخصي واحد
     */
    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    /**
     * علاقة (One-to-Many): المستخدم (Owner) يمكنه إضافة عدة عقارات
     */
    public function properties()
    {
        return $this->hasMany(Property::class);
    }

    /**
     * تحويل أنواع البيانات (Casting)
     * تحويل كلمة المرور إلى Hash تلقائياً وتنسيق التاريخ
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
