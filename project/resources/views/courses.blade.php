@extends('layouts.main')

@section('content')
    <!-- Page Header End -->
    <div class="container-xxl py-5 page-header position-relative mb-5">
        <div class="container py-5">
            <h1 class="display-2 text-white animated slideInDown mb-4">Courses</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Courses</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->


    <div class="container-xxl py-2">
        <div class="container">
            <div class="row">
                <div class="col-md-9 row g-4">
                    @forelse ($courses as $item)
                        <div class="col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                            <div class="classes-item">
                                <div class="bg-light rounded-circle w-75 mx-auto p-3">
                                    <img class="img-fluid rounded-circle" src="/images/Courses/{{ $item->image }}"
                                        alt="">
                                </div>
                                <div class="bg-light rounded p-4 pt-5 mt-n5">
                                    <a class="d-block text-center h3 mt-3 mb-4"
                                        href="{{ route('course', $item->id) }}">{{ $item->title }}</a>
                                    <div class="d-flex align-items-center justify-content-between mb-4">
                                        <div class="d-flex align-items-center">
                                            <img class="rounded-circle flex-shrink-0"
                                                src="/images/trainers/{{ $item->Trainer->Trainer->image }}" alt=""
                                                style="width: 45px; height: 45px;">
                                            <div class="ms-3">
                                                <h6 class="text-primary mb-1">{{ $item->Trainer->name }}</h6>
                                                <small>Teacher</small>
                                            </div>
                                        </div>
                                        <span class="bg-primary text-white rounded-pill py-2 px-3"
                                            href="">{{ $item->Status->name }}</span>
                                    </div>
                                    <div class="row g-1">
                                        <div class="col-4">
                                            <div class="border-top border-3 border-primary pt-2">
                                                <h6 class="text-primary mb-1">Age:</h6>
                                                <small>{{ $item->age }} Years</small>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="border-top border-3 border-success pt-2">
                                                <h6 class="text-success mb-1">Duraition:</h6>
                                                <small>{{ $item->duration_per_day }} Hour Per Day</small>
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="border-top border-3 border-warning pt-2">
                                                <h6 class="text-warning mb-1">{{ count($item->Levels) }} Levels:</h6>
                                                <small>{{ $item->ExercisesCount }} Exercises</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty 
                    <h4>No Data...</h4>
                    @endforelse
                </div>
                <div class="col-md-3 my-2 pt-5">
                    <div class="card shadow-sm ps-2">
                        <div class="card-body episodes">
                            <p class=" fs-4 mb-0">Status List</p>
                            @foreach (App\Models\Status::all() as $s)
                                <a href="{{ route('courses', $s->id) }}" class="d-block py-2">{{ $s->name }}</a>
                            @endforeach
                        </div>
                    </div>
                    <div class="mt-4">
                        <div class="card">
                            <div class="card-header">
                                Suggested for you
                            </div>
                            <div class="card-body p-1">
                                <div id="carouselExampleDark" class="carousel carousel-dark slide" data-bs-ride="carousel">
                                    <div class="carousel-inner">
                                        @foreach ($sggCourses as $item)
                                            <div class="carousel-item {{ $loop->iteration == 1 ? 'active' : '' }} "
                                                data-bs-interval="5000">
                                                <img src="/images/courses/{{ $item->image }}"
                                                    class="d-block w-100 rounded-2" style="opacity: 0.4" alt="...">
                                                <a href="{{ route('course', $item->id) }}">
                                                    <div class="carousel-caption d-block">
                                                        <h5>{{ $item->title }}</h5>
                                                        <p>{{ $item->desc }}</p>
                                                    </div>
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                    <button class="carousel-control-prev" type="button"
                                        data-bs-target="#carouselExampleDark" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Previous</span>
                                    </button>
                                    <button class="carousel-control-next" type="button"
                                        data-bs-target="#carouselExampleDark" data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Next</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
