<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PropertyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray(Request $request): array
    {
        // تقسيم الميديا حسب التصنيف
        $mediaGrouped = $this->media->groupBy('category');

        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'features' => $this->additional_features,
            'location' => [
                'address' => $this->location?->{"address_" . app()->getLocale()},
                'lat' => $this->location ? (float) $this->location->lat : null,
                'lng' => $this->location ? (float) $this->location->lng : null,
            ],

            'pricing' => [
                'daily' => $this->price_daily,
                'monthly' => $this->price_monthly,
                'yearly' => $this->price_yearly,
            ],

            'rating' => [
                'average' => (float) number_format($this->reviews()->avg('stars') ?? 0, 1),
                'count' => $this->reviews()->count(),
            ],

            'category' => [
                'id' => $this->category_id,
                'name' => $this->category?->name,
            ],
                 'owner' => [
                'name' => $this->user?->profile?->owner_name ?? "not found",
                'phone' => $this->user?->profile?->contact_phone,
            ],
            // إرجاع صورة رئيسية واحدة فقط
            'main_image' => $this->getMainImage($mediaGrouped->get('property_image')),

            'is_active' => (bool) $this->is_active,
            'created_at' => $this->created_at->format('Y-m-d'),
        ];
    }

    /**
     * دالة مساعدة لجلب الصورة الرئيسية فقط
     */
    private function getMainImage($mediaCollection)
    {
        if (!$mediaCollection || $mediaCollection->isEmpty()) {
            return null;
        }

        // ترتيب الصور حسب الحقل order وأخذ الأولى
        $firstItem = $mediaCollection->sortBy('order')->first();

        return [
            'id' => $firstItem->id,
            'url' => asset('storage/' . $firstItem->file_path),
            'type' => $firstItem->type,
        ];
    }
}
