
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_categories', function (Blueprint $table) {

            $table->id();

            $table->unsignedInteger('vendor_id');
            $table->unsignedInteger('category_id');
            $table->unsignedInteger('subcategory_id')->nullable();

            // Foreign Keys
            $table->foreign('vendor_id')
                ->references('id')
                ->on('vendors')
                ->cascadeOnDelete();

            $table->foreign('category_id')
                ->references('id')
                ->on('categories')
                ->restrictOnDelete();

            $table->foreign('subcategory_id')
                ->references('id')
                ->on('categories')
                ->nullOnDelete();

            // Prevent duplicate vendor-category mapping
            $table->unique(
                ['vendor_id', 'category_id', 'subcategory_id'],
                'vendor_category_unique'
            );

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_categories');
    }
};
