@extends('layouts.main')

@section('content')
    <!-- Page Header End -->
    <div class="container-xxl py-5 page-header position-relative mb-5">
        <div class="container py-5">
            <h1 class="display-2 text-white animated slideInDown mb-4">Children's Programs</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Children's Programs</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->


    <!-- 404 Start -->
    <div class="container-xxl py-5 px-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container text-center">
            <div class="row align-items-center g-4">
                {{-- <div class="col-md-4 col-xs-6 mb-5 me-5 wow fadeInUp cartoon-card" data-wow-delay="0.1s">
                    <div class="team-item position-relative">
                        <img class="img-fluid w-100 shadow-lg rounded-circle" style="height: 350px;"
                            src="/img/cartoon/2.jpg" alt="">
                        <div class="age-text">
                            3 Years
                        </div>
                        <div class="team-text">
                            <h5>Program Name</h5>
                            <p>
                                Lorem ipsum dolor sit amet consectetur adipisicing elit
                            </p>
                            <div class="d-flex align-items-center">
                                <a class="btn btn-square btn-primary btn-sm mx-1" href="{{ route('program', 'test') }}"><i
                                        class="fa fa-play"></i></a>
                                <a class="btn btn-square btn-primary btn-sm  mx-1" href=""><i
                                        class="fa fa-heart"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-xs-6 me-5 wow fadeInUp cartoon-card" data-wow-delay="0.1s">
                    <div class="team-item position-relative">
                        <img class="img-fluid w-100 shadow-lg rounded-circle" style="height: 350px;"
                            src="/img/cartoon/3.jpg" alt="">
                        <div class="age-text">
                            3 Years
                        </div>
                        <div class="team-text">
                            <h3>Program Name</h3>
                            <p>
                                Lorem ipsum dolor sit amet consectetur adipisicing elit
                            </p>
                            <div class="d-flex align-items-center">
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fa fa-play"></i></a>
                                <a class="btn btn-square btn-primary  mx-1" href=""><i class="fa fa-heart"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-xs-6 wow me-5 fadeInUp cartoon-card" data-wow-delay="0.1s">
                    <div class="team-item position-relative">
                        <img class="img-fluid w-100 rounded-circle shadow-lg" style="height: 350px;"
                            src="/img/cartoon/1.jpg" alt="">
                        <div class="age-text">
                            3 Years
                        </div>
                        <div class="team-text">
                            <h3>Program Name</h3>
                            <p>
                                Lorem ipsum dolor sit amet consectetur adipisicing elit
                            </p>
                            <div class="d-flex align-items-center">
                                <a class="btn btn-square btn-primary mx-1" href=""><i class="fa fa-play"></i></a>
                                <a class="btn btn-square btn-primary  mx-1" href=""><i class="fa fa-heart"></i></a>
                            </div>
                        </div>
                    </div>
                </div> --}}
                @foreach ($programs as $program)
                    @php
                        $ageRange = explode('-', $program->age);
                        $age = false;
                        if (count($ageRange) == 2) {
                            if (Auth::user()->ChildAge >= $ageRange[0] and Auth::user()->ChildAge <= $ageRange[1]) {
                                $age = true;
                            }
                        }
                    @endphp
                    @if ($program->age == 'any' or $age)
                        <div class="col-md-4 col-xs-6 mb-5 me-5 wow fadeInUp cartoon-card" data-wow-delay="0.1s">
                            <div class="team-item position-relative">
                                <img class="img-fluid w-100 rounded-circle shadow-lg" style="height: 350px;"
                                    src="/images/programs/{{ $program->image }}" alt="">
                                <div class="age-text">
                                    {{ $program->age }} Years
                                </div>
                                <div class="team-text">
                                    <h3>{{ $program->title }}</h3>
                                    <p>
                                        {{ $program->desc }}
                                    </p>
                                    <div class="d-flex align-items-center">
                                        <a class="btn btn-square btn-primary mx-1"
                                            href="{{ route('program', $program->id) }}"><i class="fa fa-play"></i></a>
                                        <a class="btn btn-square btn-primary  mx-1" href="#"
                                            onclick="favProgram('{{ $program->id }}')"><i class="fa fa-heart"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
            <div class="my-5 pt-5">
                <button class="btn btn-sm btn-dark rounded-circle">1</button>
                <button class="btn btn-sm btn-primary rounded-circle">2</button>
                <button class="btn btn-sm btn-primary rounded-circle">3</button>
                <button class="btn btn-sm btn-primary rounded-circle">4</button>
                ...
                <button class="btn btn-sm btn-primary rounded-circle">9</button>
            </div>
        </div>
    </div>
    <!-- 404 End -->
@endsection
