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
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('owner_name'); // اسم صاحب العقار الرسمي
            $table->string('contact_phone'); // رقم التواصل الأساسي

            // الوثائق (روابط ملفات)
            $table->string('identity_proof')->nullable(); // إثبات شخصية
            $table->string('security_clearance')->nullable(); // موافقات أمنية
            $table->json('certificates')->nullable(); // أي شهادات إضافية
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
