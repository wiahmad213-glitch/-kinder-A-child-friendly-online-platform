@extends('admin.layout', ['title' => 'MainTebles'])

@section('content')
    <div class="container-xxl py-2 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 70vh">
        <div class="container">

            <div class="row">
                <div class="col-md-8 mb-2">
                    <div class="card">
                        <div class="p-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h3>Status</h3>
                                <button class="btn btn-primary btn-sm" id="addState">Add
                                    Status</button>
                            </div>
                            <div class="my-2" style="display: none" id="addStateForm">
                                <form action="{{ route('admin.addState') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row align-items-center">
                                        <div class="col-3">
                                            <input type="text" name="name" required class=" form-control"
                                                placeholder="Name">
                                        </div>
                                        <div class="col-5">
                                            <input type="text" name="desc" required class=" form-control"
                                                placeholder="desc">
                                        </div>
                                        <div class="col-3">
                                            <input type="file" name="image" class=" form-control">
                                        </div>
                                        <div class="col-1">
                                            <button type="submit" class="btn btn-outline-dark btn-sm">Save</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <script>
                                document.getElementById("addState").addEventListener("click", function() {
                                    document.getElementById("addStateForm").style.display = 'block';
                                });
                            </script>
                            <div class="bg-light p-4 rounded-2">

                                <div class="" style="height: 200px;overflow-y: scroll">
                                    <table class=" table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Description</th>
                                                <th>Image</th>
                                                <th>Delete</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($statuses as $status)
                                                <tr>
                                                    <td>{{ $status->name }}</td>
                                                    <td>{{ $status->desc }}</td>
                                                    <td>
                                                        @if ($status->image)
                                                            <img src="/images/statuses/{{ $status->image }}" width="30px"
                                                                height="30px">
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <form action="{{ route('admin.deleteState', $status->id) }}"
                                                            method="POST"
                                                            onSubmit="if(!confirm('Sure To Delete?')){return false;}">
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
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="p-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h3>Keywords</h3>
                                <button class="btn btn-primary btn-sm" id="addKeyword">Add
                                    Keyword</button>
                            </div>
                            <div class="my-2" style="display: none" id="addKeywordForm">
                                <form action="{{ route('admin.addKeyword') }}" method="POST">
                                    @csrf
                                    <div class="row align-items-center">
                                        <div class="col-8">
                                            <input type="text" name="keywords" required class=" form-control"
                                                placeholder="Keywords...">
                                        </div>
                                        <div class="col-4">
                                            <button type="submit" class="btn btn-outline-dark btn-sm">Save</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <script>
                                document.getElementById("addKeyword").addEventListener("click", function() {
                                    document.getElementById("addKeywordForm").style.display = 'block';
                                });
                            </script>
                            <div class="bg-light p-4 rounded-2">

                                <div class="" style="max-height: 200px;overflow-y: scroll">
                                    <table class=" table table-hover">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Keyword</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($keywords as $k)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $k->keyword }}</td>
                                                    <td>
                                                        <form action="{{ route('admin.deleteKeyword', $k->id) }}"
                                                            method="POST"
                                                            onSubmit="if(!confirm('Sure To Delete?')){return false;}">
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
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-5 mb-2">
                    <div class="card">
                        <div class="p-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h3>Status Keys</h3>
                                <button class="btn btn-primary btn-sm" id="addStateKeys">Add
                                    StatusKeys</button>
                            </div>
                            <div class="my-2" style="display: none" id="addStateKeysForm">
                                <form action="{{ route('admin.addStateKeys') }}" method="POST">
                                    @csrf
                                    <div class="row align-items-center">
                                        <div class="col-3">
                                            <select name="state_id" required class=" form-control" id="">
                                                <option value="" disabled selected>status</option>
                                                @foreach ($statuses as $s)
                                                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-3">
                                            <select class=" form-control" name="key_id">
                                                <option value="" disabled selected>keyword</option>
                                                @foreach ($keywords as $k)
                                                    <option value="{{ $k->id }}">{{ $k->keyword }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-5">
                                            <input type="text" name="desc" required class=" form-control"
                                                placeholder="desc">
                                        </div>
                                        <div class="col-1">
                                            <button type="submit" class="btn btn-outline-dark btn-sm">Save</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <script>
                                document.getElementById("addStateKeys").addEventListener("click", function() {
                                    document.getElementById("addStateKeysForm").style.display = 'block';
                                });
                            </script>
                            <div class="bg-light p-4 rounded-2">

                                <div class="">
                                    <table class=" table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Status</th>
                                                <th>Keys</th>
                                                {{-- <th>Edit</th> --}}
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($statuses as $status)
                                                <tr>
                                                    <td>{{ $status->name }}</td>
                                                    <td>{{ $status->Keys }}</td>
                                                    {{-- <td>
                                                        <form action="{{ route('admin.deleteState', $status->id) }}"
                                                            method="POST"
                                                            onSubmit="if(!confirm('Sure To Delete?')){return false;}">
                                                            @csrf
                                                            <button class="btn btn-danger btn-sm p-0 px-1"><i
                                                                    class="fa fa-edit"></i></button>
                                                        </form>
                                                    </td> --}}
                                                </tr>

                                                <!-- Modal -->
                                                {{-- <div class="modal" id="editModal{{ $status->id }}" tabindex="-1"
                                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-fullscreen">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="exampleModalLabel">Add Course
                                                                </h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <form action="{{route('admin.editStateKeys', $status->id)}}" method="POST">
                                                                @csrf
                                                                <div class="modal-body">
                                                                    
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        data-bs-dismiss="modal">Close</button>
                                                                    <button type="button" class="btn btn-primary">Save
                                                                        Data</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div> --}}
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="card">
                        <div class="p-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h3>Trainers</h3>
                                <button class="btn btn-primary btn-sm" id="addTrainer">Add
                                    trainer</button>
                            </div>
                            <div class="my-2" style="display: none" id="addTrainerForm">
                                <form action="{{ route('admin.addTrainer') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="row align-items-center">
                                        <div class="col-4 mb-2">
                                            <input type="text" name="name" required class=" form-control"
                                                placeholder="Name">
                                        </div>
                                        <div class="col-4 mb-2">
                                            <input type="email" name="email" required class=" form-control"
                                                placeholder="email">
                                        </div>
                                        <div class="col-4 mb-2">
                                            <input type="password" name="password" required class=" form-control"
                                                placeholder="password">
                                        </div>
                                        <div class="col-3 mb-2">
                                            <input type="file" name="image" required class=" form-control"
                                                placeholder="dsec" accept="image\*">
                                        </div>
                                        <div class="col-7 mb-2">
                                            <input type="text" name="desc" required class=" form-control"
                                                placeholder="dsec">
                                        </div>

                                        <div class="col-2">
                                            <button type="submit" class="btn btn-outline-dark btn-sm">Save</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <script>
                                document.getElementById("addTrainer").addEventListener("click", function() {
                                    document.getElementById("addTrainerForm").style.display = 'block';
                                });
                            </script>
                            <div class="bg-light p-4 rounded-2">

                                <div class="" style="max-height: 200px;overflow-y: scroll">
                                    <table class=" table table-hover">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>name</th>
                                                <th>email</th>
                                                <th>desc</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($trainers as $k)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $k->name }}</td>
                                                    <td>{{ $k->email }}</td>
                                                    <td>{{ $k->Trainer->desc }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>



    @push('js')
        {{-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <script>
            $(document).ready(function() {
                $('.js-example-basic-multiple').select2();
            });
        </script> --}}

        <script>
            $(document).ready(function() {
                $('#addStateKeysForm form').on('submit', function(e) {
                    e.preventDefault();
                    let formData = new FormData(this);

                    $.ajax({
                        url: "{{ route('admin.addStateKeys') }}",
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
                            $('#addStateKeysForm form')[0].reset();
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
