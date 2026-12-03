<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SchoolDemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $now = now();

            $schoolId = DB::table('schools')->insertGetId([
                'name' => 'Falah Public School',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $yearId = DB::table('academic_years')->insertGetId([
                'school_id' => $schoolId,
                'name' => '2026-27',
                'start_date' => '2026-04-01',
                'end_date' => '2027-03-31',
                'is_current' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $classId = DB::table('classes')->insertGetId([
                'school_id' => $schoolId,
                'name' => 'Class VI',
                'sort_order' => 6,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $sectionId = DB::table('sections')->insertGetId([
                'class_id' => $classId,
                'name' => 'A',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $subjectIds = [];
            foreach (['English', 'Mathematics', 'Science', 'Computer'] as $subjectName) {
                $subjectIds[$subjectName] = DB::table('subjects')->insertGetId([
                    'school_id' => $schoolId,
                    'name' => $subjectName,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $examId = DB::table('exams')->insertGetId([
                'school_id' => $schoolId,
                'academic_year_id' => $yearId,
                'name' => 'Test 1',
                'exam_date' => '2026-06-15',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $routeId = DB::table('bus_routes')->insertGetId([
                'school_id' => $schoolId,
                'route_name' => 'Main City Route',
                'vehicle_no' => 'ABC-123',
                'driver_name' => 'Muhammad Ali',
                'driver_phone' => '03001234567',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $students = [
                ['F-6522', 'Ayesha', 'Khan', 'female', '2014-02-10', 'F-2026-001'],
                ['F-6523', 'Ahmed', 'Raza', 'male', '2013-11-22', 'F-2026-002'],
                ['F-6524', 'Fatima', 'Noor', 'female', '2014-07-05', 'F-2026-003'],
            ];

            foreach ($students as $index => $student) {
                $studentId = DB::table('students')->insertGetId([
                    'school_id' => $schoolId,
                    'student_code' => $student[0],
                    'admission_no' => $student[5],
                    'first_name' => $student[1],
                    'last_name' => $student[2],
                    'gender' => $student[3],
                    'date_of_birth' => $student[4],
                    'blood_group' => null,
                    'religion' => null,
                    'email' => null,
                    'phone' => null,
                    'address_line' => 'Sample Street',
                    'city' => 'Rawalpindi',
                    'state' => 'Punjab',
                    'postal_code' => null,
                    'country' => 'Pakistan',
                    'admission_date' => '2026-04-01',
                    'status' => 'active',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                DB::table('student_enrollments')->insert([
                    'student_id' => $studentId,
                    'academic_year_id' => $yearId,
                    'class_id' => $classId,
                    'section_id' => $sectionId,
                    'roll_no' => (string) ($index + 1),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                $guardianId = DB::table('guardians')->insertGetId([
                    'school_id' => $schoolId,
                    'full_name' => $student[1] . ' ' . $student[2] . ' Parent',
                    'phone' => '0300123456' . ($index + 1),
                    'occupation' => 'Business',
                    'address' => 'Sample Street, Rawalpindi',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                DB::table('student_guardians')->insert([
                    'student_id' => $studentId,
                    'guardian_id' => $guardianId,
                    'relation' => 'father',
                    'is_primary' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                DB::table('student_transport')->insert([
                    'student_id' => $studentId,
                    'route_id' => $routeId,
                    'pickup_point' => 'Main Stop',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                DB::table('attendance')->insert([
                    'student_id' => $studentId,
                    'date' => '2026-12-01',
                    'status' => $index === 1 ? 'late' : 'present',
                    'remark' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                DB::table('fee_payments')->insert([
                    'student_id' => $studentId,
                    'academic_year_id' => $yearId,
                    'fee_type' => 'Tuition Fee',
                    'amount_due' => 5000,
                    'amount_paid' => $index === 0 ? 5000 : 2500,
                    'due_date' => '2026-12-10',
                    'paid_on' => $index === 0 ? '2026-12-01' : null,
                    'payment_method' => $index === 0 ? 'cash' : null,
                    'receipt_no' => $index === 0 ? 'FEE-0001' : null,
                    'status' => $index === 0 ? 'paid' : 'partial',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                foreach ($subjectIds as $subjectName => $subjectId) {
                    DB::table('exam_results')->insert([
                        'student_id' => $studentId,
                        'exam_id' => $examId,
                        'subject_id' => $subjectId,
                        'marks_obtained' => $subjectName === 'Mathematics' ? 88 : 82,
                        'max_marks' => 100,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        });
    }
}
