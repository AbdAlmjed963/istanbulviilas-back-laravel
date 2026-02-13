<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // الجدول الأساسي يحتوي فقط على المعرفات والبيانات غير المترجمة (مثل slug)
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            // $table->string('name'); <-- تم حذف هذا السطر لأنه يسبب الخطأ
            $table->string('slug')->unique(); 
            $table->timestamps();
        });

        // جدول الترجمة هو الذي يحتوي على حقل "الاسم"
        Schema::create('category_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('locale')->index(); // ar, en, tr
            $table->string('name'); // الحقل المترجم هنا فقط
            $table->unique(['category_id', 'locale']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // يجب حذف جدول الترجمة أولاً أو استخدام dropIfExists لجدول التصنيفات
        Schema::dropIfExists('category_translations');
        Schema::dropIfExists('categories');
    }
};