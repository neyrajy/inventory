<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('smartstock_assets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id')->nullable()->index();
            $table->unsignedBigInteger('school_id')->nullable()->index();
            $table->foreignId('category_id')->nullable()->constrained('smartstock_categories')->nullOnDelete();
            $table->foreignId('store_id')->nullable()->constrained('smartstock_stores')->nullOnDelete();
            $table->string('asset_code', 80);
            $table->string('name', 180);
            $table->text('description')->nullable();
            $table->string('serial_number', 120)->nullable();
            $table->date('purchase_date')->nullable();
            $table->decimal('purchase_cost', 14, 2)->nullable();
            $table->string('condition_status', 30)->default('good');
            $table->string('assigned_to')->nullable();
            $table->string('status', 30)->default('active');
            $table->timestamps();
            $table->unique(['school_id', 'asset_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('smartstock_assets');
    }
};
