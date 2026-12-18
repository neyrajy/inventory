
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organizations', function (Blueprint $table) {
            $table->id();

            $table->string('name', 180);
            $table->string('slug', 200)->unique();

            $table->string('organization_type', 60)
                ->default('other');

            $table->string('email')->nullable();
            $table->string('phone', 40)->nullable();
            $table->text('address')->nullable();

            $table->string('status', 30)->default('active');

            $table->json('settings')->nullable();

            // $table->foreignId('package_id')->nullable()->constrained('packages')->nullOnDelete();

            $table->timestamps();

            $table->index(
                ['status', 'organization_type'],
                'organizations_status_type_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organizations');
    }
};
