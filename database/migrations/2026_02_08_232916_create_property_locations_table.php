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
    Schema::create('property_locations', function (Blueprint $table) {
        $table->id();
        $table->foreignId('property_id')->constrained()->onDelete('cascade'); // الربط مع العقار
        $table->string('address_ar')->nullable(); // العنوان بالعربي
        $table->string('address_en')->nullable(); // العنوان بالإنجليزي
        $table->string('address_tr')->nullable(); // العنوان بالتركي
        $table->decimal('lat', 10, 8); // خط العرض
        $table->decimal('lng', 11, 8); // خط الطول
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('property_locations');
    }
};
