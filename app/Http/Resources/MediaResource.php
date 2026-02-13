<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Class MediaResource
 * مسؤول عن تحويل بيانات ميديا العقار (صور/فيديوهات) إلى تنسيق JSON نظيف.
 * مصمم بناءً على Migration جدول property_media.
 */
class MediaResource extends JsonResource
{
    /**
     * تحويل المورد إلى مصفوفة.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'       => $this->id,
            

            'url'      => $this->file_path ? asset('storage/' . $this->file_path) : null,
            
            // تصنيف الميديا (image, video) بناءً على حقل enum في المايجريشن
            'file_type' => $this->type, 
            
            // الغرض من الملف (property_image, certificate, security)
            'purpose'   => $this->category, 
            
            
            'sort_order' => (int) $this->order,
            
        
            'file_name' => basename($this->file_path),
        ];
    }
}