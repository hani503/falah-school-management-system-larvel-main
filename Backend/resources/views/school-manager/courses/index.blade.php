@extends('layouts.app')

@section('title', 'Courses')
@section('page-title', 'Courses')

@section('content')
    @php
        $courses = [
            ['name' => 'Mathematics', 'code' => 'MATH-101', 'icon' => 'calculator', 'color' => 'ic-cyan', 'students' => 312, 'teacher' => 'Sara Khan'],
            ['name' => 'Physics', 'code' => 'PHY-201', 'icon' => 'lightning-charge', 'color' => 'ic-coral', 'students' => 184, 'teacher' => 'Ahmed Ali'],
            ['name' => 'English', 'code' => 'ENG-110', 'icon' => 'book', 'color' => 'ic-gold', 'students' => 276, 'teacher' => 'Mariam Noor'],
            ['name' => 'Biology', 'code' => 'BIO-150', 'icon' => 'flower1', 'color' => 'ic-slate', 'students' => 152, 'teacher' => 'Rashid Hasan'],
            ['name' => 'History', 'code' => 'HIS-120', 'icon' => 'bank', 'color' => 'ic-cyan', 'students' => 98, 'teacher' => 'Fatima Karim'],
            ['name' => 'Computer Science', 'code' => 'CS-210', 'icon' => 'pc-display', 'color' => 'ic-coral', 'students' => 205, 'teacher' => 'Omar Farooq'],
        ];
    @endphp

    <section class="row g-3">
      @foreach ($courses as $course)
        <div class="col-sm-6 col-xl-4">
          <div class="sc-card card-body h-100 d-flex flex-column gap-3">
            <div class="d-flex align-items-center gap-3">
              <div class="stat-icon"><i class="bi bi-{{ $course['icon'] }} {{ $course['color'] }}"></i></div>
              <div>
                <h2 class="card-title mb-0">{{ $course['name'] }}</h2>
                <div class="stat-label">{{ $course['code'] }}</div>
              </div>
            </div>
            <div class="d-flex justify-content-between text-muted small">
              <span><i class="bi bi-person-workspace me-1"></i>{{ $course['teacher'] }}</span>
              <span><i class="bi bi-people me-1"></i>{{ $course['students'] }} students</span>
            </div>
            <a href="#" class="btn btn-primary w-100 mt-auto">View Course</a>
          </div>
        </div>
      @endforeach
    </section>
@endsection
