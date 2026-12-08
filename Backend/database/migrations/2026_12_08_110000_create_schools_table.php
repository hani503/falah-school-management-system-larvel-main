<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schools', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();

            $table->foreignId('admin_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('admin_name');
            $table->string('admin_email')->index();
            $table->string('admin_phone', 30)->nullable();

            $table->foreignId('subscription_plan_id')->nullable()->constrained('subscription_plans')->nullOnDelete();
            $table->string('plan_name');
            $table->string('billing_period', 20)->default('monthly');
            $table->string('status', 20)->default('active')->index();

            $table->string('onboarding_template', 120)->nullable();
            $table->string('payment_status', 20)->default('paid');
            $table->decimal('amount_received', 12, 2)->nullable();
            $table->string('payment_method', 50)->nullable();
            $table->string('custom_domain')->nullable();

            $table->unsignedInteger('db_rows')->default(0);
            $table->date('registered_at')->nullable();
            $table->date('subscription_expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schools');
    }
};
