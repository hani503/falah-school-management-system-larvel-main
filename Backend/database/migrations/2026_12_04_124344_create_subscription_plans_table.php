
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug')->unique();

            $table->string('billing_model', 30);

            $table->unsignedInteger('max_students')->default(200);
            $table->unsignedInteger('storage_limit_mb')->default(1024);
            $table->unsignedInteger('trial_days')->default(14);

            $table->decimal('monthly_price', 12, 2)->default(0);
            $table->decimal('yearly_price', 12, 2)->default(0);

            $table->boolean('allow_overage')->default(false);

            $table->jsonb('addons')->default('[]');
            $table->jsonb('modules')->default('[]');

            $table->text('description')->nullable();

            $table->boolean('is_best_plan')->default(false);
            $table->boolean('is_popular')->default(false);
            $table->boolean('is_public')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_plans');
    }
};
