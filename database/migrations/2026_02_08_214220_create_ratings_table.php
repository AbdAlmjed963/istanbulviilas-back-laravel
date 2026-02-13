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
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('property_id')->constrained()->onDelete('cascade');
        
            $table->string('visitor_name')->nullable(); // اسم اختياري يضعه الزائر
            $table->tinyInteger('stars')->unsigned(); // من 1 إلى 5
            $table->text('comment')->nullable();
            $table->boolean('is_visible')->default(true); // للأدمن للتحكم في ظهور التقييم
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ratings');
    }
};
