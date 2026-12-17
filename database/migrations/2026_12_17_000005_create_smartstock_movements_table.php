<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('smartstock_movements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id')->nullable()->index();
            $table->unsignedBigInteger('school_id')->nullable()->index();
            $table->foreignId('item_id')->constrained('smartstock_items')->restrictOnDelete();
            $table->foreignId('store_id')->constrained('smartstock_stores')->restrictOnDelete();
            $table->foreignId('supplier_id')->nullable()->constrained('smartstock_suppliers')->nullOnDelete();
            $table->string('movement_type', 30);
            $table->string('direction', 3);
            $table->decimal('quantity', 14, 3);
            $table->decimal('unit_cost', 14, 2)->nullable();
            $table->string('reference', 100)->nullable();
            $table->string('reason', 500)->nullable();
            $table->timestamp('occurred_at');
            $table->unsignedBigInteger('created_by')->nullable()->index();
            $table->timestamps();
            $table->index(['item_id', 'store_id', 'occurred_at']);
            $table->index(['school_id', 'movement_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('smartstock_movements');
    }
};
