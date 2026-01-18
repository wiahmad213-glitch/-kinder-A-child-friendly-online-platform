@extends('admin.layout', ['title' => 'Programs'])

@section('content')
    <div class="container-xxl py-2 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 70vh">
        <div class="container">

            <div class="d-flex justify-content-between align-items-center mb-3 border-bottom">
                <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ Request::is('Admin/programs') ? 'active' : '' }}" id="pills-Programs-tab"
                            data-bs-toggle="pill" data-bs-target="#pills-Programs" type="button" role="tab"
                            aria-controls="pills-Programs" aria-selected="true">Programs</button>
                    </li>
                    @isset($program)
                        <li class="nav-item" role="presentation">
                            <button
                                class="nav-link
                            @if (Request::is('Admin/programs/episodes/*') and empty($_GET['ep'])) active @endif
                            "
                                id="pills-Episodes-tab" data-bs-toggle="pill" data-bs-target="#pills-Episodes" type="button"
                                role="tab" aria-controls="pills-Episodes" aria-selected="false">Episodes</button>
                        </li>
                    @endisset
                    @isset($episode)
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ !empty($_GET['ep']) ? 'active' : '' }}" id="pills-EpisodesEx-tab"
                                data-bs-toggle="pill" data-bs-target="#pills-EpisodesEx" type="button" role="tab"
                                aria-controls="pills-EpisodesEx" aria-selected="false">Episodes Exercises</button>
                        </li>
                    @endisset
                </ul>
                <button class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">Add Program</button>
            </div>

            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade {{ Request::is('Admin/programs') ? 'show active' : '' }}" id="pills-Programs"
                    role="tabpanel" aria-labelledby="pills-Programs-tab">

                    <table class=" table table-hover">
                        <thead>
                            <tr>
                                <th>Status</th>
                                <th>Name</th>
                                <th>Age Group</th>
                                <th>description</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($programs as $p)
                                <tr>
                                    <td>{{ $p->Status->name }}</td>
                                    <td>{{ $p->title }}</td>
                                    <td>{{ $p->age }} Years</td>
                                    <td>{{ $p->desc }}</td>
                                    <td>
                                        <form action="{{ route('admin.programs.delete', $p->id) }}" method="POST"
                                            onSubmit="if(!confirm('Sure To Delete?')){return false;}">
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm p-0 px-1"><i
                                                    class="fa fa-trash"></i></button>
                                            <button type="button" class="btn btn-dark btn-sm p-0 px-1"><i
                                                    class="fa fa-info" data-bs-toggle="modal"
                                                    data-bs-target="#infoModal{{ $p->id }}"></i></button>
                                            <button type="button" class="btn btn-success btn-sm p-0 px-1"><i
                                                    class="fa fa-plus" title="Add Episode" data-bs-toggle="modal"
                                                    data-bs-target="#addEpModal{{ $p->id }}"></i></button>
                                            <a href="{{ route('admin.programs.episodes', $p->id) }}"
                                                class="btn btn-primary btn-sm p-0 px-1"><i class="fa fa-play"></i></a>
                                        </form>
                                    </td>
                                </tr>
                                <div class="modal fade" id="infoModal{{ $p->id }}" tabindex="-1"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">{{ $p->title }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>{{ $p->details }}</p>
                                                <img src="/images/programs/{{ $p->image }}" class=" img-fluid"
                                                    alt="">
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Close</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal fade" id="addEpModal{{ $p->id }}" tabindex="-1"
                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">{{ $p->title }} - Add
                                                    Episode</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <form action="{{ route('admin.programs.addEp', $p->id) }}" method="POST"
                                                enctype="multipart/form-data">
                                                @csrf
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-md-6 mb-2">
                                                            <input type="number" min="1" max="20"
                                                                name="number" placeholder="Ep. Number" required
                                                                class=" form-control">
                                                        </div>
                                                        <div class="col-md-6 mb-2">
                                                            <select name="type" required class=" form-control"
                                                                id="">
                                                                <option value="" disabled selected>Type</option>
                                                                <option value="video">local video</option>
                                                                <option value="url">youtube url</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-12 mb-2">
                                                            <input type="text" min="1" max="20"
                                                                name="desc" placeholder="Ep. Desc." required
                                                                class=" form-control">
                                                        </div>
                                                        <div class="col-md-6 mb-2">
                                                            <input type="file" name="episode" class=" form-control">
                                                        </div>
                                                        <div class="col-md-6 mb-2">
                                                            <input type="text" name="url"
                                                                placeholder="Youtube url" class=" form-control">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Close</button>
                                                    <button type="submit" class="btn btn-primary">Save data</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="5">No Data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
                <div class="tab-pane fade 
                @if (Request::is('Admin/programs/episodes/*') and empty($_GET['ep'])) show active @endif
                "
                    id="pills-Episodes" role="tabpanel" aria-labelledby="pills-Episodes-tab">
                    @isset($program)
                        <div class=" table-responsive">
                            <table class=" table">
                                <tr>
                                    <th>number</th>
                                    <th>type</th>
                                    <th>desc</th>
                                    <th>delete</th>
                                </tr>
                                @foreach ($program->Episodes()->orderBy('number')->get() as $ep)
                                    <tr>
                                        <td>{{ $ep->number }}</td>
                                        <td>{{ $ep->type }}</td>
                                        <td>{{ $ep->desc }}</td>
                                        <td>
                                            <form action="{{ route('admin.programs.episode.delete', $ep->id) }}"
                                                method="POST" onSubmit="if(!confirm('Sure To Delete?')){return false;}">
                                                @csrf
                                                <button type="submit" class="btn btn-danger btn-sm p-0 px-1"><i
                                                        class="fa fa-trash"></i></button>
                                                <button type="button" class="btn btn-warning btn-sm p-0 px-1"><i
                                                        class="fa fa-plus" title="Add Exercise" data-bs-toggle="modal"
                                                        data-bs-target="#addExModal{{ $ep->id }}"></i></button>
                                                <a href="{{ url()->current() }}?ep={{ $ep->id }}"
                                                    class="btn btn-primary btn-sm p-0 px-1"><i class="fa fa-eye"
                                                        title="Show Exercise"></i></a>
                                            </form>
                                        </td>
                                    </tr>
                                    <div class="modal fade" id="addExModal{{ $ep->id }}" tabindex="-1"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Add
                                                        Exercise</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <form action="{{ route('admin.programs.addEx', $ep->id) }}" method="POST"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-md-12 mb-2">
                                                                <input type="text" name="question" placeholder="question"
                                                                    required class=" form-control">
                                                            </div>
                                                            <div class="col-md-6 mb-2">
                                                                <label for="">question image</label>
                                                                <input type="file" name="cover" required
                                                                    class=" form-control" accept="image\*">
                                                            </div>
                                                            <div class="col-md-6 mb-2">
                                                                <label for="">Choice Types</label>
                                                                <select name="type" required class=" form-control"
                                                                    id="">
                                                                    <option value="" disabled selected>choice types
                                                                    </option>
                                                                    <option value="text">Text</option>
                                                                    <option value="images">Images</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6 mb-2">
                                                                <label for="">Images</label>
                                                                <input type="file" name="images[]" accept="image\*"
                                                                    multiple class=" form-control">
                                                            </div>
                                                            <div class="col-md-6 mb-2">
                                                                <label for="">Correct Image</label>
                                                                <input type="file" name="image" accept="image\*"
                                                                    class=" form-control">
                                                            </div>
                                                            <div class="col-md-6 mb-2">
                                                                <input type="text" name="choices" placeholder="Choices"
                                                                    class=" form-control">
                                                            </div>
                                                            <div class="col-md-6 mb-2">
                                                                <input type="text" name="choice"
                                                                    placeholder="Correct Choice" class=" form-control">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-primary">Save data</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </table>
                        </div>
                    @endisset
                </div>
                @isset($episode)
                    <div class="tab-pane fade {{ !empty($_GET['ep']) ? 'show active' : '' }}" id="pills-EpisodesEx"
                        role="tabpanel" aria-labelledby="pills-EpisodesEx-tab">
                        <div class=" table-responsive">
                            <table class=" table">
                                <tr>
                                    <th>Question</th>
                                    <th>Image</th>
                                    <th>answers</th>
                                    <th>correct answer</th>
                                    <th>delete</th>
                                </tr>
                                @foreach ($episode->Exercises as $ex)
                                    <tr>
                                        <td>{{ $ex->question }}</td>
                                        <td> <img src="/images/programsEx/{{ $ex->image }}" width="50px"
                                                height="50px"></td>
                                        <td>
                                            @if ($ex->choice_types == 'text')
                                                {{ $ex->choices }}
                                            @else
                                                @php
                                                    $imgs = explode('&', $ex->choices);
                                                @endphp
                                                @foreach ($imgs as $img)
                                                    <img src="/images/programsEx/{{ $img }}" width="50px"
                                                        height="50px">
                                                @endforeach
                                            @endif
                                        </td>
                                        <td>
                                            @if ($ex->choice_types == 'text')
                                                {{ $ex->correct_answer }}
                                            @else
                                                <img src="/images/programsEx/{{ $ex->correct_answer }}" width="50px"
                                                    height="50px">
                                            @endif
                                        </td>
                                        <td>
                                            <form action="{{ route('admin.programs.episode.Ex.delete', $ex->id) }}"
                                                method="POST" onSubmit="if(!confirm('Sure To Delete?')){return false;}">
                                                @csrf
                                                <button type="submit" class="btn btn-danger btn-sm p-0 px-1"><i
                                                        class="fa fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                    <div class="modal fade" id="addExModal{{ $ep->id }}" tabindex="-1"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Add
                                                        Exercise</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <form action="{{ route('admin.programs.addEx', $ep->id) }}" method="POST"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="modal-body">
                                                        <div class="row">
                                                            <div class="col-md-12 mb-2">
                                                                <input type="text" name="question" placeholder="question"
                                                                    required class=" form-control">
                                                            </div>
                                                            <div class="col-md-6 mb-2">
                                                                <label for="">question image</label>
                                                                <input type="file" name="cover" required
                                                                    class=" form-control" accept="image\*">
                                                            </div>
                                                            <div class="col-md-6 mb-2">
                                                                <label for="">Choice Types</label>
                                                                <select name="type" required class=" form-control"
                                                                    id="">
                                                                    <option value="" disabled selected>choice types
                                                                    </option>
                                                                    <option value="text">Text</option>
                                                                    <option value="images">Images</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6 mb-2">
                                                                <label for="">Images</label>
                                                                <input type="file" name="images[]" accept="image\*"
                                                                    multiple class=" form-control">
                                                            </div>
                                                            <div class="col-md-6 mb-2">
                                                                <label for="">Correct Image</label>
                                                                <input type="file" name="image" accept="image\*"
                                                                    class=" form-control">
                                                            </div>
                                                            <div class="col-md-6 mb-2">
                                                                <input type="text" name="choices" placeholder="Choices"
                                                                    class=" form-control">
                                                            </div>
                                                            <div class="col-md-6 mb-2">
                                                                <input type="text" name="choice"
                                                                    placeholder="Correct Choice" class=" form-control">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-primary">Save data</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </table>
                        </div>
                    </div>
                @endisset
            </div>

        </div>
    </div>


    <!-- Modal -->
    <div class="modal" id="addModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Program</h5>
                    {{-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> --}}
                </div>
                <form action="{{ route('admin.programs.add') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-3 mb-2">
                                <select name="state_id" required class=" form-control" id="">
                                    <option value="" disabled selected>status</option>
                                    @foreach ($statuses as $s)
                                        <option value="{{ $s->id }}">{{ $s->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 mb-2">
                                <input type="text" name="title" placeholder="name" required class=" form-control">
                            </div>
                            <div class="col-md-6 mb-2">
                                <input type="text" name="desc" placeholder="description" required
                                    class=" form-control">
                            </div>
                            <div class="col-md-8 mb-2">
                                <input type="text" name="details" placeholder="details" required
                                    class=" form-control">
                            </div>
                            <div class="col-md-2 mb-2">
                                <select name="age" required class=" form-control" id="">
                                    <option value="" disabled selected>Age group</option>
                                    <option value="any">any year</option>
                                    <option value="1-2">1-2 years</option>
                                    <option value="3-4">3-4 years</option>
                                    <option value="5-7">5-7 years</option>
                                    <option value="8-12">8-12 years</option>
                                </select>
                            </div>
                            <div class="col-md-2 mb-2">
                                <input type="file" accept="image\*" name="image" required class=" form-control">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
