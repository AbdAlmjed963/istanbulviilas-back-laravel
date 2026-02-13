<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class UserResource
 * مسؤول عن تحويل بيانات المستخدم والبروفايل إلى تنسيق JSON آمن واحترافي.
 * يمنع تسريب البيانات الحساسة مثل كلمة المرور أو التوكنات.
 */
class UserResource extends JsonResource
{
    /**
     * تحويل الموديل إلى مصفوفة.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'    => $this->id,
            'role'  => $this->role,
            // دمج بيانات البروفايل فقط إذا كانت محملة (Relationship Loaded)
            'profile' => $this->whenLoaded('profile', function () {
                return [
                    'official_name'      => $this->profile->owner_name,
                    'contact_phone'      => $this->profile->contact_phone,
                    // 'identity_verified'  => !is_null($this->profile->identity_proof),
                    // نرسل روابط الملفات كاملة (Absolute URLs)
                    // 'documents' => [
                    //     'identity' => $this->profile->identity_proof ? asset('storage/' . $this->profile->identity_proof) : null,
                    //     'security' => $this->profile->security_clearance ? asset('storage/' . $this->profile->security_clearance) : null,
                    // ],
                    'certificates'       => $this->profile->certificates, // مصفوفة JSON
                ];
            }),

            'member_since' => $this->created_at?->format('Y-m-d'),
        ];
    }
}