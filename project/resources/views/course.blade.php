@extends('layouts.main')


@section('content')
    <!-- Page Header End -->
    <div class="container-xxl py-5 page-header position-relative mb-5">
        <div class="container py-5">
            <h1 class="display-2 text-white animated slideInDown mb-4">{{ $course->title }}</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('courses') }}">Courses</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page"><a class="text-white"
                            href="{{ route('course', $course->id) }}">{{ $course->title }}</a></li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->


    @if (!empty($course) and empty($level))
        <div class="container-xxl py-3 wow fadeInUp" data-wow-delay="0.1s">
            <div class="container">
                <div class="card shadow-lg p-4">
                    <div class="row align-items-center">
                        <div class="col-lg-4 rounded-1">
                            <img src="/images/courses/{{ $course->image }}" class=" rounded-2 img-fluid w-100"
                                alt="">
                        </div>
                        <div class="col-md-8 d-flex">
                            <div class="">
                                <div class="d-flex justify-content-between">
                                    <h3>{{ $course->title }}</h3>
                                    <span class="bg-primary text-white rounded-pill py-2 px-3" href="#">Status:
                                        {{ $course->Status->name }}</span>
                                </div>
                                <p class="mt-2 mb-1">
                                    {{ $course->desc }}
                                </p>
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        @php
                                            $features = explode('&', $course->features);
                                        @endphp
                                        @foreach ($features as $f)
                                            <p class="m-0"><i
                                                    class="fa fa-check me-2 text-primary"></i>{{ $f }}
                                            </p>
                                        @endforeach
                                    </div>
                                    <div class="col-md-6 rounded-2 bg-light p-3">
                                        <div class="row g-1">
                                            <div class="col-4">
                                                <div class="border-top border-3 border-primary pt-2">
                                                    <h6 class="text-primary mb-1">Age:</h6>
                                                    <small>{{ $course->age }} Years</small>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="border-top border-3 border-success pt-2">
                                                    <h6 class="text-success mb-1">Duraition:</h6>
                                                    <small>{{ $course->duration_per_day }} Hour Per Day</small>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="border-top border-3 border-warning pt-2">
                                                    <h6 class="text-warning mb-1">{{ count($course->Levels) }} Levels:</h6>
                                                    <small>{{ $course->ExercisesCount }} Exercises</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <div class="d-flex align-items-center">
                                        <img class="rounded-circle flex-shrink-0"
                                            src="/images/trainers/{{ $course->Trainer->Trainer->image }}" alt=""
                                            style="width: 45px; height: 45px;">
                                        <div class="ms-3">
                                            <h6 class="text-primary mb-1">{{ $course->Trainer->name }}</h6>
                                            <small>Teacher</small>
                                        </div>
                                    </div>
                                    @if (App\Models\ChildCourse::where('course_id', $course->id)->where('child_id', Auth::id())->exists())
                                        <a href="{{ route('course.start', [$course->id]) }}"
                                            class="btn btn-primary btn-lg mt-4">Continue Course<i
                                                class="fa fa-arrow-right ms-2"></i></a>
                                    @else
                                        <a href="{{ route('course.start', [$course->id]) }}"
                                            class="btn btn-primary btn-lg mt-4">Start Course<i
                                                class="fa fa-arrow-right ms-2"></i></a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @isset($level)
        <div class="container-xxl py-3 wow fadeInUp" data-wow-delay="0.1s">
            <div class="container">
                <div class="row">
                    <div class="col-md-3 mb-2">
                        <div class="card shadow-sm ps-2">
                            <div class="card-body episodes">
                                <p class=" fs-4 mb-0">Available Levels</p>
                                @foreach ($course->Levels()->where('level', '<=', App\Models\ChildCourse::where('course_id', $course->id)->where('child_id', Auth::id())->pluck('level'))
                                    ->get() as $l)
                                    @php
                                        $done = App\Models\ChildCourseFinishLevel::where('child_id', Auth::id())
                                            ->where('level_id', $l->id)
                                            ->first();
                                    @endphp
                                    <a href="{{ route('course.start', ['id' => $course->id, 'level' => $l->level]) }}"
                                        class="d-block py-2 {{ $done ? 'text-dark' : '' }}">Level {{ $l->level }}
                                        <span
                                            style="font-size: 14px">{{ $done ? ' (Finished at: ' . $done->created_at->format('Y-m-d') . ')' : '' }}</span></a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-md-9">
                        <div class="card shadow-lg p-4">
                            <div class="row">
                                <div class="col-md-3">
                                    <h3>Level {{ $level->level }}:</h3>
                                    <p class="mx-0">{{ $level->desc }}</p>
                                </div>
                                <div class="col-md-9 course_exs">
                                    @foreach ($level->Exercises as $ex)
                                        @php
                                            $var = Auth::user()
                                                ->ChildCourseExercise()
                                                ->where('exercise_id', $ex->id)
                                                ->first();
                                        @endphp
                                        <div class="py-3 row align-items-center" style="font-size: 18px">
                                            <span class="col-2 {{ $var->answer == 1 ? 'text-success' : 'text-primary' }}">Ex.
                                                {{ $ex->number }}:</span>
                                            <span class="col-7">{{ $ex->title }}</span>
                                            <span class="col-3">

                                                @if ($var)
                                                    <p style="font-size: 14px">Last Tried ({{ $var->repetition }}):
                                                        <b>{{ $var->answer == 1 ? 'Done' : 'Feild' }}</b>
                                                        {{ $var->updated_at->format('Y-m-d') }}
                                                    </p>
                                                    @if ($var->answer == 0 and $var->updated_at <= now()->subWeek())
                                                        <form action="{{ route('course.exercise', $ex->id) }}" method="get">
                                                            <button type="submit"
                                                                class="btn btn-outline-primary btn-sm rounded-pill">Return
                                                                Exercise</button>
                                                        </form>
                                                    @endif
                                                @else
                                                    <form action="{{ route('course.exercise', $ex->id) }}" method="get">
                                                        <button type="submit"
                                                            class="btn btn-outline-primary btn-sm rounded-pill">Start
                                                            Exercise</button>
                                                    </form>
                                                @endif
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endisset


@endsection
