<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('smartstock_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id')->nullable()->index();
            $table->unsignedBigInteger('school_id')->nullable()->index();
            $table->foreignId('category_id')->nullable()->constrained('smartstock_categories')->nullOnDelete();
            $table->string('sku', 80);
            $table->string('name', 180);
            $table->text('description')->nullable();
            $table->string('item_type', 30)->default('consumable');
            $table->string('unit', 30)->default('piece');
            $table->decimal('reorder_level', 14, 3)->default(0);
            $table->decimal('unit_cost', 14, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['school_id', 'sku']);
            $table->index(['school_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('smartstock_items');
    }
};
