<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->timestamps();
        });

        Schema::create('academic_years', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('name', 20);
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_current')->default(false);
            $table->timestamps();
            $table->unique(['school_id', 'name']);
            $table->index(['school_id', 'is_current']);
        });

        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('name', 50);
            $table->smallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->unique(['school_id', 'name']);
            $table->index(['school_id', 'sort_order']);
        });

        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();
            $table->string('name', 20);
            $table->timestamps();
            $table->unique(['class_id', 'name']);
        });

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('student_code', 20);
            $table->string('admission_no', 30)->nullable();
            $table->string('first_name', 60);
            $table->string('last_name', 60)->nullable();
            $table->string('gender', 10);
            $table->date('date_of_birth');
            $table->string('blood_group', 3)->nullable();
            $table->string('religion', 50)->nullable();
            $table->string('photo_path', 255)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('phone', 25)->nullable();
            $table->string('address_line', 255)->nullable();
            $table->string('city', 80)->nullable();
            $table->string('state', 80)->nullable();
            $table->string('postal_code', 15)->nullable();
            $table->string('country', 60)->nullable();
            $table->date('admission_date');
            $table->string('status', 20)->default('active');
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['school_id', 'student_code'], 'uq_school_code');
            $table->index(['school_id', 'status'], 'idx_school_status');
            $table->index(['school_id', 'last_name', 'first_name'], 'idx_school_name');
        });

        Schema::create('student_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes');
            $table->foreignId('section_id')->nullable()->constrained('sections');
            $table->string('roll_no', 10)->nullable();
            $table->timestamps();
            $table->unique(['student_id', 'academic_year_id'], 'uq_student_year');
            $table->index(['class_id', 'section_id']);
        });

        Schema::create('guardians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('full_name', 120);
            $table->string('phone', 25)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('occupation', 100)->nullable();
            $table->string('address', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('student_guardians', function (Blueprint $table) {
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('guardian_id')->constrained('guardians')->cascadeOnDelete();
            $table->string('relation', 10);
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
            $table->primary(['student_id', 'guardian_id']);
        });

        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('name', 80);
            $table->timestamps();
            $table->unique(['school_id', 'name']);
        });

        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->string('name', 80);
            $table->date('exam_date')->nullable();
            $table->timestamps();
            $table->unique(['school_id', 'academic_year_id', 'name']);
        });

        Schema::create('exam_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained('subjects');
            $table->decimal('marks_obtained', 6, 2);
            $table->decimal('max_marks', 6, 2)->default(100);
            $table->timestamps();
            $table->unique(['student_id', 'exam_id', 'subject_id'], 'uq_result');
        });

        Schema::create('attendance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->date('date');
            $table->string('status', 10);
            $table->string('remark', 255)->nullable();
            $table->timestamps();
            $table->unique(['student_id', 'date'], 'uq_student_day');
            $table->index(['date', 'status']);
        });

        Schema::create('fee_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years');
            $table->string('fee_type', 60);
            $table->decimal('amount_due', 10, 2);
            $table->decimal('amount_paid', 10, 2)->default(0);
            $table->date('due_date')->nullable();
            $table->date('paid_on')->nullable();
            $table->string('payment_method', 20)->nullable();
            $table->string('receipt_no', 30)->nullable();
            $table->string('status', 10)->default('pending');
            $table->timestamps();
            $table->index(['student_id', 'academic_year_id']);
            $table->index(['status', 'due_date']);
        });

        Schema::create('bus_routes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->string('route_name', 100);
            $table->string('vehicle_no', 20)->nullable();
            $table->string('driver_name', 100)->nullable();
            $table->string('driver_phone', 25)->nullable();
            $table->timestamps();
        });

        Schema::create('student_transport', function (Blueprint $table) {
            $table->foreignId('student_id')->primary()->constrained('students')->cascadeOnDelete();
            $table->foreignId('route_id')->constrained('bus_routes');
            $table->string('pickup_point', 150)->nullable();
            $table->timestamps();
        });

        // PostgreSQL CHECK constraints replace MySQL ENUM columns.
        DB::statement("ALTER TABLE students ADD CONSTRAINT students_gender_check CHECK (gender IN ('male','female','other'))");
        DB::statement("ALTER TABLE students ADD CONSTRAINT students_blood_group_check CHECK (blood_group IS NULL OR blood_group IN ('A+','A-','B+','B-','AB+','AB-','O+','O-'))");
        DB::statement("ALTER TABLE students ADD CONSTRAINT students_status_check CHECK (status IN ('active','inactive','transferred','graduated'))");
        DB::statement("ALTER TABLE student_guardians ADD CONSTRAINT student_guardians_relation_check CHECK (relation IN ('father','mother','guardian'))");
        DB::statement("ALTER TABLE attendance ADD CONSTRAINT attendance_status_check CHECK (status IN ('present','absent','late','leave'))");
        DB::statement("ALTER TABLE fee_payments ADD CONSTRAINT fee_payments_method_check CHECK (payment_method IS NULL OR payment_method IN ('cash','card','upi','bank','online'))");
        DB::statement("ALTER TABLE fee_payments ADD CONSTRAINT fee_payments_status_check CHECK (status IN ('pending','partial','paid','overdue'))");
        DB::statement("ALTER TABLE exam_results ADD CONSTRAINT exam_results_marks_check CHECK (marks_obtained >= 0 AND max_marks > 0 AND marks_obtained <= max_marks)");
        DB::statement("ALTER TABLE fee_payments ADD CONSTRAINT fee_payments_amounts_check CHECK (amount_due >= 0 AND amount_paid >= 0)");
        DB::statement("ALTER TABLE academic_years ADD CONSTRAINT academic_years_dates_check CHECK (end_date >= start_date)");
    }

    public function down(): void
    {
        Schema::dropIfExists('student_transport');
        Schema::dropIfExists('bus_routes');
        Schema::dropIfExists('fee_payments');
        Schema::dropIfExists('attendance');
        Schema::dropIfExists('exam_results');
        Schema::dropIfExists('exams');
        Schema::dropIfExists('subjects');
        Schema::dropIfExists('student_guardians');
        Schema::dropIfExists('guardians');
        Schema::dropIfExists('student_enrollments');
        Schema::dropIfExists('students');
        Schema::dropIfExists('sections');
        Schema::dropIfExists('classes');
        Schema::dropIfExists('academic_years');
        Schema::dropIfExists('schools');
    }
};
