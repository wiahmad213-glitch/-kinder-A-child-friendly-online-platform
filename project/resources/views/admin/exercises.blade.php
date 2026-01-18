@extends('admin.layout', ['title' => 'Courses'])

@section('content')
    <div class="container-xxl py-2 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 70vh">
        <div class="container">

            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="listen-tab" data-bs-toggle="tab" data-bs-target="#listen"
                        type="button" role="tab" aria-controls="listen" aria-selected="true">Listen Exercises</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="speck-tab" data-bs-toggle="tab" data-bs-target="#speck" type="button"
                        role="tab" aria-controls="speck" aria-selected="false">Speck Exercises</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="choose-tab" data-bs-toggle="tab" data-bs-target="#choose" type="button"
                        role="tab" aria-controls="choose" aria-selected="false">Choose Exercises</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="text-tab" data-bs-toggle="tab" data-bs-target="#text" type="button"
                        role="tab" aria-controls="text" aria-selected="false">Text Exercises</button>
                </li>
            </ul>
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active" id="listen" role="tabpanel" aria-labelledby="listen-tab">
                    <div class="" id="listenEx">
                        <table class=" table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Text</th>
                                    <th>Image</th>
                                    <th>level</th>
                                    <th>Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach (App\Models\ListenExercise::all() as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->text }}</td>
                                        <td><img src="/images/exercises/{{ $item->image }}" width="50px" height="50px"
                                                alt=""></td>
                                        <td>{{ $item->level }}</td>
                                        <td>
                                            <form action="{{ route('admin.exersises.deleteListen', $item->id) }}"
                                                method="POST" onSubmit="if(!confirm('Sure To Delete?')){return false;}">
                                                @csrf
                                                <button class="btn btn-danger btn-sm p-0 px-1"><i
                                                        class="fa fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="border mt-3 p-3">
                        <form enctype="multipart/form-data" id="addListenExForm">
                            <div class="row">
                                @csrf
                                <div class="col-md-4 mb-2">
                                    <input type="text" name="text" placeholder="text" required class=" form-control">
                                </div>
                                <div class="col-md-4 mb-2">
                                    <input type="number" min="1" max="3" name="level" placeholder="level"
                                        required class=" form-control">
                                </div>
                                <div class="col-md-4 mb-2">
                                    <input type="file" name="image" required class=" form-control">
                                </div>
                                <div class="col-md-12 text-center mt-2">
                                    <button type="submit" class="btn btn-sm btn-primary">Save</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="tab-pane fade" id="speck" role="tabpanel" aria-labelledby="speck-tab">
                    <div class="" id="SpeckEx">
                        <table class=" table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Text</th>
                                    <th>Image</th>
                                    <th>level</th>
                                    <th>Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach (App\Models\SpeckExercise::all() as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->text }}</td>
                                        <td><img src="/images/exercises/{{ $item->image }}" width="50px" height="50px"
                                                alt=""></td>
                                        <td>{{ $item->level }}</td>
                                        <td>
                                            <form action="{{ route('admin.exersises.deleteSpeck', $item->id) }}"
                                                method="POST" onSubmit="if(!confirm('Sure To Delete?')){return false;}">
                                                @csrf
                                                <button class="btn btn-danger btn-sm p-0 px-1"><i
                                                        class="fa fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="border mt-3 p-3">
                        <form enctype="multipart/form-data" id="addSpeckExForm">
                            <div class="row">
                                @csrf
                                <div class="col-md-4 mb-2">
                                    <input type="text" name="text" placeholder="text" required
                                        class=" form-control">
                                </div>
                                <div class="col-md-4 mb-2">
                                    <input type="number" min="1" max="3" name="level"
                                        placeholder="level" required class=" form-control">
                                </div>
                                <div class="col-md-4 mb-2">
                                    <input type="file" name="image" required class=" form-control">
                                </div>
                                <div class="col-md-12 text-center mt-2">
                                    <button type="submit" class="btn btn-sm btn-primary">Save</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="tab-pane fade" id="choose" role="tabpanel" aria-labelledby="choose-tab">

                    <div class="" id="ChoiceEx">
                        <table class=" table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Question</th>
                                    <th>Level</th>
                                    <th>Image</th>
                                    <th>answers</th>
                                    <th>correct answer</th>
                                    <th>delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach (App\Models\ChoiceExercise::all() as $ex)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $ex->question }}</td>
                                        <td>{{ $ex->level }}</td>
                                        <td>
                                            @if ($ex->image)
                                                <img src="/images/exercises/{{ $ex->image }}" width="50px"
                                                    height="50px">
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            @if ($ex->choice_types == 'text')
                                                {{ $ex->choices }}
                                            @else
                                                @php
                                                    $imgs = explode('&', $ex->choices);
                                                @endphp
                                                @foreach ($imgs as $img)
                                                    <img src="/images/exercises/{{ $img }}" width="50px"
                                                        height="50px">
                                                @endforeach
                                            @endif
                                        </td>
                                        <td>
                                            @if ($ex->choice_types == 'text')
                                                {{ $ex->correct_answer }}
                                            @else
                                                <img src="/images/exercises/{{ $ex->correct_answer }}" width="50px"
                                                    height="50px">
                                            @endif
                                        </td>
                                        <td>
                                            <form action="{{ route('admin.exersises.deleteChoice', $ex->id) }}"
                                                method="POST" onSubmit="if(!confirm('Sure To Delete?')){return false;}">
                                                @csrf
                                                <button type="submit" class="btn btn-danger btn-sm p-0 px-1"><i
                                                        class="fa fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="border mt-3 p-3">
                        <form enctype="multipart/form-data" id="ChoiceExForm">
                            @csrf
                            <div class="row">
                                <div class="col-md-9 mb-2">
                                    <input type="text" name="question" placeholder="question" required
                                        class=" form-control">
                                </div>
                                <div class="col-md-3 mb-2">
                                    <input type="number" min="1" max="3" name="level"
                                        placeholder="level" required class=" form-control">
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label for="">question image</label>
                                    <input type="file" name="cover" class=" form-control" accept="image\*">
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label for="">Choice Types</label>
                                    <select name="choice_types" required class=" form-control" id="">
                                        <option value="" disabled selected>choice types
                                        </option>
                                        <option value="text">Text</option>
                                        <option value="images">Images</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label for="">Images</label>
                                    <input type="file" name="images[]" accept="image\*" multiple
                                        class=" form-control">
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label for="">Correct Image</label>
                                    <input type="file" name="image" accept="image\*" class=" form-control">
                                </div>
                                <div class="col-md-6 mb-2">
                                    <input type="text" name="choices" placeholder="Choices" class=" form-control">
                                </div>
                                <div class="col-md-6 mb-2">
                                    <input type="text" name="choice" placeholder="Correct Choice"
                                        class=" form-control">
                                </div>
                                <div class="col-md-12 text-center mt-2">
                                    <button type="submit" class="btn btn-sm btn-primary">Save</button>
                                </div>
                            </div>
                        </form>
                    </div>

                </div>

                <div class="tab-pane fade" id="text" role="tabpanel" aria-labelledby="text-tab">

                    <div class="" id="TextEx">
                        <table class=" table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Question</th>
                                    <th>Level</th>
                                    <th>Image</th>
                                    <th>correct answer</th>
                                    <th>delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach (App\Models\TextExercise::all() as $ex)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $ex->question }}</td>
                                        <td>{{ $ex->level }}</td>
                                        <td>
                                            @if ($ex->image)
                                                <img src="/images/exercises/{{ $ex->image }}" width="50px"
                                                    height="50px">
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            {{ $ex->correct_answer }}
                                        </td>
                                        <td>
                                            <form action="{{ route('admin.exersises.deleteText', $ex->id) }}"
                                                method="POST" onSubmit="if(!confirm('Sure To Delete?')){return false;}">
                                                @csrf
                                                <button type="submit" class="btn btn-danger btn-sm p-0 px-1"><i
                                                        class="fa fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="border mt-3 p-3">
                        <form enctype="multipart/form-data" id="addTextExForm">
                            @csrf
                            <div class="row">
                                <div class="col-md-9 mb-2">
                                    <input type="text" name="question" placeholder="question" required
                                        class=" form-control">
                                </div>
                                <div class="col-md-3 mb-2">
                                    <input type="number" min="1" max="3" name="level"
                                        placeholder="level" required class=" form-control">
                                </div>
                                <div class="col-md-6 mb-2">
                                    <input type="text" name="correct_answer" placeholder="Correct Answer"
                                        class=" form-control">
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label for="">question image</label>
                                    <input type="file" name="cover" class=" form-control" accept="image\*">
                                </div>
                                <div class="col-md-12 text-center mt-2">
                                    <button type="submit" class="btn btn-sm btn-primary">Save</button>
                                </div>
                            </div>
                        </form>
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
        <script>
            $(document).ready(function() {
                $('#addListenExForm').on('submit', function(e) {
                    e.preventDefault();

                    let formData = new FormData(this);

                    $.ajax({
                        url: "{{ route('admin.exersises.addListen') }}",
                        type: "POST",
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response) {
                            Swal.fire({
                                position: "top",
                                text: response.msg,
                                showConfirmButton: false,
                                timer: 1500
                            });
                            $('#addListenExForm')[0].reset();
                            $("#listenEx").load(window.location.href + " #listenEx");
                        },
                        error: function(xhr) {
                            Swal.fire({
                                position: "top",
                                icon: "error",
                                showConfirmButton: false,
                                timer: 1500
                            });
                        }
                    });
                });
            });
        </script>
        <script>
            $(document).ready(function() {
                $('#ChoiceExForm').on('submit', function(e) {
                    e.preventDefault();

                    let formData = new FormData(this);

                    $.ajax({
                        url: "{{ route('admin.exersises.addChoice') }}",
                        type: "POST",
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response) {
                            Swal.fire({
                                position: "top",
                                text: response.msg,
                                showConfirmButton: false,
                                timer: 1500
                            });
                            $('#ChoiceExForm')[0].reset();
                            $("#ChoiceEx").load(window.location.href + " #ChoiceEx");
                        },
                        error: function(xhr) {
                            Swal.fire({
                                position: "top",
                                icon: "error",
                                showConfirmButton: false,
                                timer: 1500
                            });
                        }
                    });
                });
            });
        </script>
        <script>
            $(document).ready(function() {
                $('#addSpeckExForm').on('submit', function(e) {
                    e.preventDefault();

                    let formData = new FormData(this);

                    $.ajax({
                        url: "{{ route('admin.exersises.addSpeck') }}",
                        type: "POST",
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response) {
                            Swal.fire({
                                position: "top",
                                text: response.msg,
                                showConfirmButton: false,
                                timer: 1500
                            });
                            $('#addSpeckExForm')[0].reset();
                            $("#SpeckEx").load(window.location.href + " #SpeckEx");
                        },
                        error: function(xhr) {
                            Swal.fire({
                                position: "top",
                                icon: "error",
                                showConfirmButton: false,
                                timer: 1500
                            });
                        }
                    });
                });
            });
        </script>
        <script>
            $(document).ready(function() {
                $('#addTextExForm').on('submit', function(e) {
                    e.preventDefault();

                    let formData = new FormData(this);

                    $.ajax({
                        url: "{{ route('admin.exersises.addText') }}",
                        type: "POST",
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function(response) {
                            Swal.fire({
                                position: "top",
                                text: response.msg,
                                showConfirmButton: false,
                                timer: 1500
                            });
                            $('#addTextExForm')[0].reset();
                            $("#TextEx").load(window.location.href + " #TextEx");
                        },
                        error: function(xhr) {
                            Swal.fire({
                                position: "top",
                                icon: "error",
                                showConfirmButton: false,
                                timer: 1500
                            });
                        }
                    });
                });
            });
        </script>
    @endpush
@endsection
