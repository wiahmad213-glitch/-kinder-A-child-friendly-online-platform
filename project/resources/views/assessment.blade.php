@extends('layouts.main')

@section('content')
    <!-- Page Header End -->
    <div class="container-xxl py-5 page-header position-relative mb-5">
        <div class="container py-5">
            <h1 class="display-2 text-white animated slideInDown mb-4">Child Assessment</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Child Assessment</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->


    <!-- 404 Start -->
    <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container text-center">
            <p class=" display-6">This form includes 20 questions, the first 5 of which are directed to the parents, then
                the rest are directed
                to the child.</p>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="d-flex justify-content-between">
                        <button class=" btn btn-primary btn-sm">Question 1 of 20</button>
                        <button class=" btn btn-dark btn-sm">For parents</button>
                    </div>

                    <div class="my-4">
                        <div class="bg-light rounded p-5">
                            <p class="fs-5">Tempor stet labore dolor clita stet diam amet ipsum dolor duo ipsum rebum stet
                                dolor amet diam stet. Est stet ea lorem amet est kasd kasd erat eos</p>
                            <div class="d-flex align-items-center bg-white me-n5" style="border-radius: 50px 0 0 50px;">
                                <div class="ps-5 py-2">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="btn-group radioBtn">
                                                <a class="btn btn-primary ActiveBtn" data-toggle="fun" data-title="1">choice
                                                    1</a>
                                                <a class="btn btn-primary notActiveBtn" data-toggle="fun"
                                                    data-title="2">choice 2</a>
                                                <a class="btn btn-primary notActiveBtn" data-toggle="fun"
                                                    data-title="3">choice 3</a>
                                                <a class="btn btn-primary notActiveBtn" data-toggle="fun"
                                                    data-title="4">choice 4</a>
                                            </div>
                                            <input type="text" name="fun" id="fun">
                                        </div>
                                        @push('js')
                                            <script>
                                                $('.radioBtn a').on('click', function() {
                                                    var sel = $(this).data('title');
                                                    var tog = $(this).data('toggle');
                                                    $('#' + tog).prop('value', sel);

                                                    $('a[data-toggle="' + tog + '"]').not('[data-title="' + sel + '"]').removeClass('ActiveBtn').addClass(
                                                        'notActiveBtn');
                                                    $('a[data-toggle="' + tog + '"][data-title="' + sel + '"]').removeClass('notActiveBtn').addClass(
                                                        'ActiveBtn');
                                                })
                                            </script>
                                        @endpush
                                    </div>
                                </div>
                                <i class="	fas fa-th fa-3x text-primary ms-auto me-4 d-none d-sm-flex"></i>
                            </div>
                        </div>
                    </div>

                    <div class="my-4">
                        <div class=" bg-light rounded p-5">
                            <p class="fs-5">Tempor stet labore dolor clita stet diam amet ipsum dolor duo ipsum rebum stet
                                dolor amet diam stet. Est stet ea lorem amet est kasd kasd erat eos</p>
                            <div class="d-flex align-items-center bg-white me-n5" style="border-radius: 50px 0 0 50px;">
                                <img class="img-fluid flex-shrink-0 rounded-circle" src="/img/classes-6.jpg"
                                    style="width: 90px; height: 90px;">
                                <div class="px-3 w-100">
                                    <input type="text" class=" form-control" placeholder="enter answer..." name=""
                                        id="">
                                </div>
                                <i class="fa fa-quote-right fa-3x text-primary me-4 d-none d-sm-flex"></i>
                            </div>
                        </div>
                    </div>

                    <div class="my-4">
                        <div class="bg-light rounded">
                            <div class="row align-items-center g-0">
                                <div class="col-lg-6">
                                    <div class="p-5">
                                        <p>Lorem ipsum dolor sit, ab debitis ullam eveniet et?</p>
                                        <form>
                                            <div class="form-group">
                                                <div class="input-group">
                                                    <div class="btn-group row radioBtn">
                                                        <div class="col-md-6 mb-2">
                                                            <a class="w-100 btn btn-primary ActiveBtn" data-toggle="fun"
                                                                data-title="1">
                                                                <img class=" img-fluid rounded"
                                                                    style="height: 100px; width: 100px;"
                                                                    src="img/classes-5.jpg">
                                                            </a>
                                                        </div>
                                                        <div class="col-md-6 mb-2">
                                                            <a class="w-100 btn btn-primary notActiveBtn" data-toggle="fun"
                                                                data-title="2">
                                                                <img class=" img-fluid rounded"
                                                                    style="height: 100px; width: 100px;"
                                                                    src="img/classes-6.jpg">
                                                            </a>
                                                        </div>
                                                        <div class="col-md-6 mb-2">
                                                            <a class="w-100 btn btn-primary notActiveBtn" data-toggle="fun"
                                                                data-title="3">
                                                                <img class=" img-fluid rounded"
                                                                    style="height: 100px; width: 100px;"
                                                                    src="img/classes-4.jpg">
                                                            </a>
                                                        </div>
                                                        <div class="col-md-6 mb-2">
                                                            <a class="w-100 btn btn-primary notActiveBtn" data-toggle="fun"
                                                                data-title="4">
                                                                <img class=" img-fluid rounded"
                                                                    style="height: 100px; width: 100px;"
                                                                    src="img/classes-3.jpg">
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <input type="hidden" name="fun" id="fun">
                                                </div>
                                                @push('js')
                                                    <script>
                                                        $('.radioBtn a').on('click', function() {
                                                            var sel = $(this).data('title');
                                                            var tog = $(this).data('toggle');
                                                            $('#' + tog).prop('value', sel);

                                                            $('a[data-toggle="' + tog + '"]').not('[data-title="' + sel + '"]').removeClass('ActiveBtn').addClass(
                                                                'notActiveBtn');
                                                            $('a[data-toggle="' + tog + '"][data-title="' + sel + '"]').removeClass('notActiveBtn').addClass(
                                                                'ActiveBtn');
                                                        })
                                                    </script>
                                                @endpush
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="col-lg-6 pe-4">
                                    <img class=" img-fluid rounded" src="img/appointment.jpg">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="">
                        <button class="btn btn-dark">prev</button>
                        <button class="btn btn-primary">Next</button>
                    </div>

                    <div class="mt-5 pt-5">
                        <div>
                            <h1 class="mb-4">End of Evaluation Report</h1>
                            <p>Tempor erat elitr rebum at clita. Diam dolor diam ipsum sit. Aliqu diam amet diam et eos.
                                Clita erat ipsum et lorem et sit, sed stet lorem sit clita duo justo magna dolore erat amet
                            </p>
                            <p class="mb-4">Stet no et lorem dolor et diam, amet duo ut dolore vero eos. No stet est diam
                                rebum amet diam ipsum. Clita clita labore, dolor duo nonumy clita sit at, sed sit sanctus
                                dolor eos, ipsum labore duo duo sit no sea diam. Et dolor et kasd ea. Eirmod diam at dolor
                                est vero nonumy magna.</p>
                            <div class="row g-4 align-items-center justify-content-center">
                                <a class="btn btn-primary rounded-pill py-3 px-5" href="">Start Course (Course
                                    Name)</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- 404 End -->
@endsection
