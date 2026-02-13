<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule; 

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your closure based console
| commands. Each closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

// الأمر الافتراضي الموجود مسبقاً
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/**
 * جدولة مهام النسخ الاحتياطي
 */

// القيام بنسخ احتياطي لقاعدة البيانات والملفات كل أسبوع (يوم الأحد الساعة 00:00)
Schedule::command('backup:run')->weeklyOn(0, '00:00');

// تنظيف النسخ القديمة بناءً على القواعد التي وضعناها في ملف config/backup.php
// نقوم بتشغيلها بعد النسخ بساعة واحدة لضمان عدم حدوث تداخل
Schedule::command('backup:clean')->weeklyOn(0, '01:00');