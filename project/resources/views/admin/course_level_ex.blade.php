@extends('admin.layout', ['title' => 'Courses Exercises'])

@section('content')
    <div class="container-xxl py-2" style="min-height: 70vh">
        <div class="container">

            <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                <ul class="nav justify-content-center">
                    <li class="nav-item">
                        <a class="nav-link text-dark" aria-current="page" href="{{ route('admin.courses') }}">Courses</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark" href="{{ route('admin.exersises') }}">Exercises</a>
                    </li>
                </ul>
            </div>

            <div class="mb-4" style="display: block" id="addCourseForm">
                <div class="bg-light p-4 rounded-2">
                    <h5>Add Excersises to {{ $course->title }} Course:</h5>
                    <form action="{{ route('admin.courses.exercises.add') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-2 mb-2">
                                <select name="course_level_id" required class=" form-control" id="">
                                    <option value="" disabled selected>Level</option>
                                    @foreach ($course->Levels as $t)
                                        <option value="{{ $t->id }}">{{ $t->level }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 mb-2">
                                <input type="number" min="1" max="20" placeholder="number"
                                    class=" form-control" required name="number">
                            </div>
                            <div class="col-md-2 mb-2">
                                <input type="number" min="50" max="100" step="5" class=" form-control"
                                    required name="done_percent" placeholder="done percent %">
                            </div>
                            <div class="col-md-6 mb-2">
                                <input type="text" class=" form-control" required name="title" placeholder="title">
                            </div>
                            <div class="col-md-12 text-center mt-2">
                                <button class="btn btn-outline-primary btn-sm">Save Data</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <script>
                document.getElementById("addCourse").addEventListener("click", function() {
                    document.getElementById("addCourseForm").style.display = 'block';
                });
            </script>

            <div class="">
                <div class="bg-light p-4 rounded-2">

                    <div class="">
                        <table class=" table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Level</th>
                                    <th>Title</th>
                                    <th>Number</th>
                                    <th>Done Percent</th>
                                    <th>Exercises Count</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($course->Levels()->orderBy('level')->get() as $level)
                                    @foreach ($level->Exercises as $ex)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $level->level }}</td>
                                            <td>{{ $ex->title }}</td>
                                            <td>{{ $ex->number }}</td>
                                            <td>{{ $ex->done_percent }}</td>
                                            <td>{{ count($ex->Exercises) }}</td>
                                            <td>
                                                <form action="{{ route('admin.courses.exercises.delete', $ex->id) }}"
                                                    method="POST"
                                                    onSubmit="if(!confirm('Sure To Delete?')){return false;}">
                                                    @csrf
                                                    @method('delete')
                                                    <button class="btn btn-danger btn-sm p-0 px-1"><i
                                                            class="fa fa-trash"></i></button>
                                                    <button type="button" class="btn btn-primary btn-sm p-0 px-1"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#infoModal{{ $ex->id }}"><i class="fa fa-eye"
                                                            title="show info."></i></button>
                                                    <button type="button" title="Add Exercises"
                                                        onclick="addEx('{{ $ex->id }}')"
                                                        class="btn btn-dark btn-sm p-0 px-1"><i class="fa fa-plus"></i></a>
                                                </form>
                                            </td>
                                        </tr>
                                        <div class="modal" id="infoModal{{ $ex->id }}" tabindex="-1"
                                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-fullscreen">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="exampleModalLabel">{{ $ex->title }}
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">

                                                        @forelse ($ex->Exercises()->orderBy('content_type')->get() as $item)
                                                            @php
                                                                $model =
                                                                    class_basename(
                                                                        get_class($item->Content()->getRelated()),
                                                                    ) ?? null;
                                                            @endphp
                                                            <div class="d-flex justify-content-between align-items-center mb-3"
                                                                style="font-size: 14px">
                                                                <span>{{ $loop->iteration }}</span>
                                                                <span>{{ $model }}</span>
                                                                @if ($model == 'SpeckExercise' or $model == 'ListenExercise')
                                                                    <span>{{ 'Text: ' . $item->Content->text }}</span>
                                                                @elseif($model == 'TextExercise')
                                                                    <span>{{ 'Qs: ' . $item->Content->question }}</span>
                                                                    <span>{{ 'C.An: ' . $item->Content->correct_answer }}</span>
                                                                @elseif($model == 'ChoiceExercise')
                                                                    <span>{{ 'Qs: ' . $item->Content->question }}</span>
                                                                    @if ($item->Content->choice_types == 'images')
                                                                        <span><img
                                                                                src="/images/exercises/{{ $item->Content->correct_answer }}"
                                                                                width="40px" height="40px"
                                                                                alt=""></span>
                                                                    @else
                                                                        <span>{{ 'C.An: ' . $item->Content->correct_answer }}</span>
                                                                    @endif
                                                                @endif
                                                                <span>{{ 'Level: ' . $item->Content->level }}</span>
                                                                <span><img
                                                                        src="/images/exercises/{{ $item->Content->image }}"
                                                                        width="40px" height="40px" alt=""></span>
                                                                <span>
                                                                    <form
                                                                        onSubmit="if(!confirm('Sure To Delete?')){return false;}"
                                                                        action="{{ route('admin.courses.exercises.deleteContent', $item->id) }}"
                                                                        method="POST">
                                                                        @csrf
                                                                        @method('delete')
                                                                        <button class="btn btn-danger btn-sm p-0 px-1"><i
                                                                                class="fa fa-trash"></i></button>
                                                                    </form>
                                                                </span>
                                                            </div>
                                                            <hr>
                                                        @empty
                                                            <h6>No Data</h6>
                                                        @endforelse
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="mt-3 border p-2" id="addEx" style="display: none">
                <form action="{{ route('admin.courses.exercises.addContent') }}" method="POST">
                    <div class="row">
                        @csrf
                        <div class="col-md-6 mb-2">
                            <input type="hidden" name="id" required id="Ex_Id">
                            <label for="">Listen Exercise</label>
                            <select class="js-example-basic-multiple" name="listen[]" style="width: 100%"
                                multiple="multiple">
                                @foreach (App\Models\ListenExercise::all() as $item)
                                    <option value="{{ $item->id }}">{{ $item->text }} - level:{{ $item->level }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label for="">Speck Exercise</label>
                            <select class="js-example-basic-multiple" name="speck[]" style="width: 100%"
                                multiple="multiple">
                                @foreach (App\Models\SpeckExercise::all() as $item)
                                    <option value="{{ $item->id }}">{{ $item->text }} - level:{{ $item->level }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label for="">Choose Exercise</label>
                            <select class="js-example-basic-multiple" name="choose[]" style="width: 100%"
                                multiple="multiple">
                                @foreach (App\Models\ChoiceExercise::all() as $item)
                                    <option value="{{ $item->id }}">{{ $item->question }} -
                                        level:{{ $item->level }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label for="">Text Exercise</label>
                            <select class="js-example-basic-multiple" name="text[]" style="width: 100%"
                                multiple="multiple">
                                @foreach (App\Models\TextExercise::all() as $item)
                                    <option value="{{ $item->id }}">{{ $item->question }} -
                                        level:{{ $item->level }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-12 text-center">
                            <button class="btn btn-primary btn-sm">Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>



    @push('js')
        <script>
            function addEx(id) {
                document.getElementById('Ex_Id').value = id;
                $('#addEx').show();
            }
        </script>
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>
            $(document).ready(function() {
                $('.js-example-basic-multiple').select2();
            });
        </script>
    @endpush
@endsection
