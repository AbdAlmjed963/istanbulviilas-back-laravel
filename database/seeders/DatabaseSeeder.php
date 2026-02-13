<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Property;
use App\Models\PropertyLocation;
use App\Models\Rating;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // تنظيف المجلد القديم قبل البدء
        Storage::disk('public')->deleteDirectory('properties');
        Storage::disk('public')->makeDirectory('properties');

        // 1. حساب الأدمن
        User::create([
            'name' => 'Admin Master',
            'email' => 'administanbul@gmail.com',
            'password' => Hash::make('cHHQ18ze5F0u+;'),
            'role' => 'admin',
            'phone' => '0980981768',
        ]);

        // 2. التصنيفات
        $categories = [
            ['slug' => 'apartments', 'ar' => 'شقق', 'en' => 'Apartments', 'tr' => 'Daireler'],
            ['slug' => 'villas', 'ar' => 'فيلات', 'en' => 'Villas', 'tr' => 'Villalar'],
        ];

        foreach ($categories as $cat) {
            $category = Category::create(['slug' => $cat['slug']]);
            $category->translateOrNew('ar')->name = $cat['ar'];
            $category->translateOrNew('en')->name = $cat['en'];
            $category->translateOrNew('tr')->name = $cat['tr'];
            $category->save();
        }

        // // 3. الملاك
        // User::factory(5)->create(['role' => 'owner']);

        // // 4. بناء العقارات مع تحميل ملفات حقيقية
        // Property::factory(10)->create()->each(function ($property) {
            
        //     // ترجمات العقار
        //     $property->translateOrNew('ar')->title = 'عقار فاخر ' . rand(1,100);
        //     $property->translateOrNew('ar')->description = 'وصف كامل وشامل للعقار مع كافة الضمانات.';
        //     $property->save();

        //     // --- تحميل وحفظ الصور الحقيقية للعقار ---
        //     for ($i = 1; $i <= 3; $i++) {
        //         $this->downloadAndSaveFile($property, 'image', 'property_image');
        //     }

        //     // --- تحميل وحفظ صور الشهادات (Certificates) ---
        //     $this->downloadAndSaveFile($property, 'image', 'certificate');

        //     // --- تحميل وحفظ صور الأمن (Security/Safety) ---
        //     $this->downloadAndSaveFile($property, 'image', 'security');

        //     // --- تحميل وحفظ فيديو حقيقي (Video) ---
        //     // ملاحظة: الفيديو قد يستغرق وقتاً طويلاً في التحميل، لذا سنستخدم فيديو صغير جداً
        //     $this->downloadAndSaveFile($property, 'video', 'property_video');

        //     // إضافة الموقع والتقييمات
        //     PropertyLocation::factory()->create(['property_id' => $property->id]);
        //     Rating::factory(3)->create(['property_id' => $property->id]);
        // });
    }

    /**
     * وظيفة لتحميل الملف وحفظه في الـ Storage
     */
    private function downloadAndSaveFile($property, $type, $category)
    {
        $url = ($type == 'video') 
                ? 'https://www.w3schools.com/html/mov_bbb.mp4' 
                : 'https://loremflickr.com/800/600/building';

        try {
            $contents = file_get_contents($url);
            $extension = ($type == 'video') ? 'mp4' : 'jpg';
            $fileName = 'properties/' . Str::random(10) . '_' . $category . '.' . $extension;
            
            Storage::disk('public')->put($fileName, $contents);

            $property->media()->create([
                'file_path' => $fileName, // سيتم تخزين المسار النسبي: properties/filename.jpg
                'type' => $type,
                'category' => $category, // تم إضافة تصنيف الميديا (صورة، شهادة، أمن)
                'order' => rand(1, 10)
            ]);
        } catch (\Exception $e) {
            // في حال فشل التحميل
        }
    }
}