@extends('admin.layout', ['title' => 'Courses'])

@section('content')
    <div class="container-xxl py-2" style="min-height: 70vh">
        <div class="container">

            <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                <ul class="nav justify-content-center">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="#">Courses</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-dark" href="{{ route('admin.exersises') }}">Exercises</a>
                    </li>
                </ul>
                <button class="btn btn-dark btn-sm" id="addCourse">Add Course</button>
            </div>

            <div class="mb-4" style="display: none" id="addCourseForm">
                <div class="bg-light p-4 rounded-2">
                    <p>Add Course:</p>
                    <form action="{{ route('admin.courses.add') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-4 mb-2">
                                <select name="state_id" required class=" form-control" id="">
                                    <option value="" disabled selected>status</option>
                                    @foreach ($statuses as $s)
                                        <option value="{{ $s->id }}">{{ $s->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 mb-2">
                                <select name="trainer_id" required class=" form-control" id="">
                                    <option value="" disabled selected>trainer</option>
                                    @foreach ($trainers as $t)
                                        <option value="{{ $t->id }}">{{ $t->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 mb-2">
                                <input type="text" class=" form-control" required name="title" placeholder="title">
                            </div>
                            <div class="col-md-4 mb-2">
                                <input type="file" class=" form-control" required name="image" accept="image\*">
                            </div>
                            <div class="col-md-4 mb-2">
                                <select name="age" required class=" form-control" id="">
                                    <option value="" disabled selected>Age group</option>
                                    <option value="any">any year</option>
                                    <option value="1-2">1-2 years</option>
                                    <option value="3-4">3-4 years</option>
                                    <option value="5-7">5-7 years</option>
                                    <option value="8-12">8-12 years</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-2">
                                <input type="number" min="1" max="5" class=" form-control" required
                                    name="duration_per_day" placeholder="duration per day">
                            </div>
                            <div class="col-md-6 mb-2">
                                <input type="text" class=" form-control" required name="desc"
                                    placeholder="description">
                            </div>
                            <div class="col-md-6 mb-2">
                                <input type="text" class=" form-control" required name="features" placeholder="features">
                            </div>
                            <div class="col-md-12 mb-2">
                                <label for="">Keywords</label>
                                <select class="js-example-basic-multiple" name="keywords[]" style="width: 100%"
                                    multiple="multiple" required>
                                    @foreach ($keywords as $k)
                                        <option value="{{ $k->id }}">{{ $k->keyword }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 mb-2">
                                <input type="text" class=" form-control" required name="level_desc[]"
                                    placeholder="level 1 desc">
                            </div>
                            <div class="col-md-4 mb-2">
                                <input type="text" class=" form-control" name="level_desc[]" placeholder="level 2 desc">
                            </div>
                            <div class="col-md-4 mb-2">
                                <input type="text" class=" form-control" name="level_desc[]" placeholder="level 3 desc">
                            </div>
                            <div class="col-md-12 text-center mt-2">
                                <button class="btn btn-primary">Save Data</button>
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
                                    <th>Course Name</th>
                                    <th>Status</th>
                                    <th>Trainer</th>
                                    <th>age group</th>
                                    <th>levels</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($courses as $c)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $c->title }}</td>
                                        <td>{{ $c->Status->name }}</td>
                                        <td>{{ $c->Trainer->name }}</td>
                                        <td>{{ $c->age }}</td>
                                        <td>{{ count($c->Levels) }}</td>
                                        <td>
                                            <form action="{{ route('admin.courses.delete', $c->id) }}" method="POST"
                                                onSubmit="if(!confirm('Sure To Delete?')){return false;}">
                                                @csrf
                                                <button class="btn btn-danger btn-sm p-0 px-1"><i
                                                        class="fa fa-trash"></i></button>
                                                <button type="button" class="btn btn-primary btn-sm p-0 px-1"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editModal{{ $c->id }}"><i
                                                        class="fa fa-edit"></i></button>
                                                <a href="{{ route('admin.courses.exercises', $c->id) }}"
                                                    title="Exercises" class="btn btn-dark btn-sm p-0 px-1"><i
                                                        class="far fa-file-alt"></i></a>
                                            </form>
                                        </td>
                                    </tr>
                                    <div class="modal fade" id="editModal{{ $c->id }}" tabindex="-1"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">{{ $c->title }}
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <form action="{{ route('admin.courses.edit', $c->id) }}" method="POST"
                                                    enctype="multipart/form-data">
                                                    <div class="modal-body">
                                                        @csrf
                                                        <div class="row">
                                                            <div class="col-md-4 mb-2">
                                                                <select name="state_id" required class=" form-control"
                                                                    id="">
                                                                    <option value="" disabled selected>status
                                                                    </option>
                                                                    @foreach ($statuses as $s)
                                                                        <option value="{{ $s->id }}"
                                                                            {{ $c->state_id == $s->id ? 'selected' : '' }}>
                                                                            {{ $s->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4 mb-2">
                                                                <select name="trainer_id" required class=" form-control"
                                                                    id="">
                                                                    <option value="" disabled selected>trainer
                                                                    </option>
                                                                    @foreach ($trainers as $t)
                                                                        <option value="{{ $t->id }}"
                                                                            {{ $c->trainer_id == $t->id ? 'selected' : '' }}>
                                                                            {{ $t->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4 mb-2">
                                                                <input type="text" class=" form-control" required
                                                                    value="{{ $c->title }}" name="title"
                                                                    placeholder="title">
                                                            </div>
                                                            <div class="col-md-4 mb-2">
                                                                <input type="file" class=" form-control"
                                                                    name="image" accept="image\*">
                                                            </div>
                                                            <div class="col-md-4 mb-2">
                                                                <select name="age" required class=" form-control"
                                                                    id="">
                                                                    <option value="" disabled selected>Age group
                                                                    </option>
                                                                    <option value="any"
                                                                        {{ $c->age == 'any' ? 'selected' : '' }}>any year
                                                                    </option>
                                                                    <option value="1-2"
                                                                        {{ $c->age == '1-2' ? 'selected' : '' }}>1-2 years
                                                                    </option>
                                                                    <option value="3-4"
                                                                        {{ $c->age == '3-4' ? 'selected' : '' }}>3-4 years
                                                                    </option>
                                                                    <option value="5-7"
                                                                        {{ $c->age == '5-7' ? 'selected' : '' }}>5-7 years
                                                                    </option>
                                                                    <option value="8-12"
                                                                        {{ $c->age == '8-12' ? 'selected' : '' }}>8-12
                                                                        years</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-4 mb-2">
                                                                <input type="number" min="1" max="5"
                                                                    class=" form-control" required name="duration_per_day"
                                                                    placeholder="duration per day"
                                                                    value="{{ $c->duration_per_day }}">
                                                            </div>
                                                            <div class="col-md-6 mb-2">
                                                                <input type="text" class=" form-control" required
                                                                    name="desc" placeholder="description"
                                                                    value="{{ $c->desc }}">
                                                            </div>
                                                            <div class="col-md-6 mb-2">
                                                                <input type="text" class=" form-control" required
                                                                    name="features" placeholder="features"
                                                                    value="{{ $c->features }}">
                                                            </div>
                                                            <div class="col-md-12 mb-2">
                                                                <label for="">Keywords</label>
                                                                <select class="js-example-basic-multiple"
                                                                    name="keywords[]" style="width: 100%"
                                                                    multiple="multiple">
                                                                    @php
                                                                        $keys = $c->Keywords
                                                                            ->pluck('key_id')
                                                                            ->toArray();
                                                                    @endphp
                                                                    @foreach ($keywords as $k)
                                                                        <option value="{{ $k->id }}"
                                                                            {{ in_array($k->id, $keys) ? 'selected' : '' }}>
                                                                            {{ $k->keyword }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-primary">Save</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>


    <!-- Modal -->
    <div class="modal" id="addModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Course</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    ...
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Save Data</button>
                </div>
            </div>
        </div>
    </div>

    @push('js')
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>
            $(document).ready(function() {
                $('.js-example-basic-multiple').select2();
            });
        </script>
    @endpush
@endsection
