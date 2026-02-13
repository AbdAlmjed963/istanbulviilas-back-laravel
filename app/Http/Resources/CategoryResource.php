<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class CategoryResource
 * مسؤول عن تحويل بيانات التصنيف إلى تنسيق JSON مبسط ونظيف.
 * يركز فقط على الحقول المطلوبة لواجهة المستخدم.
 */
class CategoryResource extends JsonResource
{
    /**
     * تحويل الموديل إلى مصفوفة (Array).
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'      => $this->id,
            'slug'    => $this->slug,
            
            
            // نستخدم Safe Navigation (?->) لضمان عدم حدوث Error إذا كانت الترجمة مفقودة
            "ar" =>["name" =>$this->translate('ar')?->name],
            "en" =>["name" =>$this->translate('en')?->name],
            "tr" =>["name" =>$this->translate('tr')?->name],
            

          
        ];
    }
}