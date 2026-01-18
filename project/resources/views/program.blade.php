@extends('layouts.main')

@section('content')
    <!-- Page Header End -->
    <div class="container-xxl py-5 page-header position-relative mb-5">
        <div class="container py-5">
            <h1 class="display-2 text-white animated slideInDown mb-4">{{ $program->title }}</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('programs') }}">Programs</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">{{ $program->title }}</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->


    <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-3">
                    <img class="img-fluid w-100 shadow-lg rounded" src="/images/programs/{{ $program->image }}"
                        alt="">
                </div>
                <div class="col-md-6">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3>{{ $program->title }} </h3>
                        <h4>Status: {{ $program->Status->name }}</h4>
                        <h3 class=" text-primary">{{ $program->age }} Years</h3>
                    </div>
                    <p class=" border shadow-sm p-2"><b>Details: </b>{{ $program->details }}</p>
                </div>
                <div class="col-md-3">
                    <div class="card text-center">
                        <div class="card-body episodes">
                            @foreach ($program->Episodes as $item)
                                <a href="{{ route('program', [$program->id, $item->id]) }}"
                                    class="d-block {{ in_array($item->id, Auth::user()->ChildProgramEpisodes()->pluck('episode_id')->toArray()) ? 'text-dark' : '' }} py-2">Episode
                                    {{ $item->number }}</a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container">

            @if (!empty($question))
                <div id="questionDiv">
                    <div class="d-flex justify-content-between pe-4">
                        <h3>{{ $program->title }}</h3>
                        <h3 class=" text-primary">{{ $program->age }} Years</h3>
                    </div>

                    {{-- qs --}}
                    <div class="my-4 d-flex justify-content-center">
                        <div class="bg-light rounded w-75">
                            <div class="row align-items-center g-0">
                                <div class="col-lg-6">
                                    <div class="p-5">
                                        <p>{{ $question->question }}</p>
                                        @php
                                            $choices = explode('&', $question->choices);
                                        @endphp
                                        <form>
                                            <div class="form-group">
                                                <div class="input-group">
                                                    <div class="btn-group row radioBtn">
                                                        @foreach ($choices as $c)
                                                            <div class="col-md-6 mb-2">
                                                                <a class="w-100 btn btn-primary notActiveBtn"
                                                                    data-toggle="qs" data-title="{{ $c }}">
                                                                    @if ($question->choice_types == 'images')
                                                                        <img class=" img-fluid rounded"
                                                                            style="height: 100px; width: 100px;"
                                                                            src="/images/programsEx/{{ $c }}">
                                                                    @else
                                                                        {{ $c }}
                                                                    @endif
                                                                </a>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                    <div class="d-flex justify-content-center w-100 mt-3">
                                                        <button class="btn btn-primary btn-sm rounded-pill" type="button"
                                                            id="Confirm-Answer" disabled>Confirm
                                                            Answer</button>
                                                    </div>
                                                    <input type="hidden" name="qs" id="qs">
                                                    <input type="hidden" name="c_qs" id="c_qs"
                                                        value="{{ $question->correct_answer }}">
                                                </div>
                                                @push('js')
                                                    <script>
                                                        let QsId = {{ $question->id }};
                                                        let state = null;
                                                        $('.radioBtn a').on('click', function() {
                                                            var sel = $(this).data('title');
                                                            var tog = $(this).data('toggle');
                                                            $('#' + tog).prop('value', sel);
                                                            $('#' + 'Confirm-Answer').prop('disabled', false);

                                                            $('a[data-toggle="' + tog + '"]').not('[data-title="' + sel + '"]').removeClass('ActiveBtn').addClass(
                                                                'notActiveBtn');
                                                            $('a[data-toggle="' + tog + '"][data-title="' + sel + '"]').removeClass('notActiveBtn').addClass(
                                                                'ActiveBtn');
                                                        })
                                                        $('#Confirm-Answer').on('click', function() {
                                                            if ($('#qs').val() == $('#c_qs').val()) {
                                                                Swal.fire({
                                                                    position: "top",
                                                                    html: "<div class='text-success'><i class='fa fa-check-circle fa-lg mx-4'></i>Correct Answer</div>",
                                                                    showConfirmButton: false,
                                                                    timer: 1500
                                                                });
                                                                state = 1;

                                                            } else {
                                                                Swal.fire({
                                                                    position: "top",
                                                                    html: "<div class='text-danger'><i class='fas fa-exclamation-circle fa-lg mx-4'></i>False Answer</div>",
                                                                    showConfirmButton: false,
                                                                    timer: 1500
                                                                });
                                                                state = 0;
                                                            }
                                                            $.ajax({
                                                                url: "/answerProgramEpisodeQs/" + QsId + "/" + state,
                                                                type: "GET",
                                                                success: function(response) {
                                                                    if (state == 0)
                                                                        setTimeout(() => {
                                                                            location.reload();
                                                                        }, 1600);
                                                                    else {
                                                                        $('#questionDiv').hide();
                                                                        $('#episodeDiv').show();
                                                                    }
                                                                },
                                                                error: function(xhr) {
                                                                    Swal.fire({
                                                                        position: "top",
                                                                        html: "<div class='text-danger'><i class='	fas fa-exclamation-circle fa-lg mx-4'></i>Feild to answer question</div>",
                                                                        showConfirmButton: false,
                                                                        timer: 1500
                                                                    });
                                                                }
                                                            });
                                                        });
                                                    </script>
                                                @endpush
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <img class=" img-fluid rounded" src="/images/programsEx/{{ $question->image }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            @if (!empty($episode))
                <div id="episodeDiv" class="border shadow p-4"
                    @if ($question) style="display: none" @endif>
                    <div class="d-flex justify-content-between mb-3 pe-4">
                        <h3>{{ $program->title }} - Episode: {{ $episode->number }}</h3>
                        <h3 class=" text-primary">For {{ $program->age }} Years</h3>
                    </div>

                    {{-- episode --}}
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            @if ($episode->type == 'url')
                                <iframe width="100%" height="400" src="{{ $episode->episode }}"
                                    title="YouTube video player" frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                            @else
                                <video style="width: 100%" controls>
                                    <source src="/images/programs_videos/{{ $episode->episode }}" type="video/mp4">
                                    <source src="/images/programs_videos/{{ $episode->episode }}" type="video/ogg">
                                    Your browser does not support the video tag.
                                </video>
                            @endif
                        </div>
                        <div class="col-md-4 px-2 pt-2">
                            <p><b>Description:</b> {{ $episode->desc }}</p>
                        </div>
                    </div>
                    <div class="text-center mt-4">
                        @isset($prevEp)
                            <a href="{{ route('program', [$program->id, $prevEp]) }}" class="btn btn-dark btn-sm">Previose
                                Episode</a>
                        @endisset
                        @isset($nextEp)
                            <a href="{{ route('program', [$program->id, $nextEp]) }}" class="btn btn-primary btn-sm">Next
                                Episode</a>
                        @endisset
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
