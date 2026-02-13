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
        Schema::create('property_media', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->onDelete('cascade');
            $table->string('file_path'); // الرابط الكامل للملف
            $table->string('category')->default('property_image'); // property_image, certificate, security
            $table->enum('type', ['image', 'video'])->default('image');
            $table->integer('order')->default(0); // لترتيب الصور (أول صورة تظهر في المعرض)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('property_media');
    }
};
