@extends('admin.layout', ['title' => 'Child-Assessment'])

@section('content')
    <div class="container-xxl py-2 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 70vh">
        <div class="container">

            <div class="">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h3>Child Assessment Forms Management</h3>
                    <div class="">
                        <button class="btn btn-primary btn-sm" id="addQs">Add
                            Question</button>
                        <button class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#addTypeModal">Add
                            Question Type</button>
                    </div>
                </div>

                <div class="mb-4" style="display: none" id="addQsForm">
                    <div class="bg-light p-4 rounded-2">
                        <p>Add Question:</p>
                        <form action="{{ route('admin.assessment') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <select name="type" class="form-control" required>
                                        <option value="" selected disabled>Qs Style</option>
                                        <option value="text">text</option>
                                        <option value="choice_text">choice text</option>
                                        <option value="choice_img">choice img</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <select name="type_id" class="form-control" required>
                                        <option value="type_id" selected disabled>Qs Type</option>
                                        @foreach (App\Models\QuestionType::all() as $item)
                                            <option value="{{ $item->id }}">
                                                {{ $item->type . ' | ' . $item->Status->name . ' | ' . $item->qs_to . ' | ' . ($item->age ?? 'any age') }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-12 mb-2">
                                    <input type="text" required class=" form-control" name="question"
                                        placeholder="question.." id="">
                                </div>
                                <div class="col-md-6 mb-2">
                                    <input type="text" class=" form-control" name="choices" placeholder="choices.."
                                        id="">
                                </div>
                                <div class="col-md-3 mb-2">
                                    <input type="text" class=" form-control" name="good_answers"
                                        placeholder="good_answers.." id="">
                                </div>
                                <div class="col-md-3 mb-2">
                                    <input type="text" class=" form-control" name="bad_answers"
                                        placeholder="bad_answers.." id="">
                                </div>
                                <div class="col-12 row targetDiv" id="div0">
                                    <div class="col-md-12">
                                        <div id="group1" class="fvrduplicate">
                                            <div class="row align-items-center entry pt-4">
                                                <div class="col-md-6 mb-2">
                                                    <select class="form-control" required name="keywords[]"
                                                        style="width: 100%">
                                                        <option value="" selected disabled>Keywords...</option>
                                                        @foreach (App\Models\Keyword::all() as $k)
                                                            <option value="{{ $k->id }}">{{ $k->keyword }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-5 mb-2">
                                                    <div class="form-group">
                                                        <input class="form-control" name="wieght[]" type="number"
                                                            placeholder="Weight" min="0" max="3" required>
                                                    </div>
                                                </div>
                                                <div class="col-1  text-center">
                                                    <div class="form-group">
                                                        <label>&nbsp;</label>
                                                        <button type="button" class="btn btn-success btn-sm btn-add">
                                                            <i class="fa fa-plus" aria-hidden="true"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-12 text-center">
                                    <button class="btn btn-primary btn-sm">Save Data</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <script>
                    document.getElementById("addQs").addEventListener("click", function() {
                        document.getElementById("addQsForm").style.display = 'block';
                    });
                </script>

                <div class="bg-light p-4 rounded-2">

                    <div class="">
                        <table class=" table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Question</th>
                                    <th>Style</th>
                                    <th>choices</th>
                                    <th>good answers</th>
                                    <th>bad answers</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($questions as $q)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $q->question }}</td>
                                        <td>{{ $q->type }}</td>
                                        <td>{{ $q->choices }}</td>
                                        <td>{{ $q->good_answers }}</td>
                                        <td>{{ $q->bad_answers }}</td>
                                        <td>
                                            <form action="{{ route('admin.assessment') }}" method="POST"
                                                onSubmit="if(!confirm('Sure To Delete?')){return false;}">
                                                @csrf
                                                @method('delete')
                                                <input type="hidden" name="id" value="{{ $q->id }}" required>
                                                <button class="btn btn-danger btn-sm p-0 px-1"><i
                                                        class="fa fa-trash"></i></button>
                                                <button type="button" class="btn btn-primary btn-sm p-0 px-1"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#infoModal{{ $q->id }}"><i
                                                        class="fa fa-info"></i></button>
                                            </form>
                                        </td>
                                    </tr>

                                    <div class="modal" id="infoModal{{ $q->id }}" tabindex="-1"
                                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel">Add Question Type</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p><b>Qs Type: </b>
                                                        {{ $q->Type->type . ' | ' . $q->Type->Status->name . ' | ' . $q->Type->qs_to . ' | ' . ($q->Type->age ?? 'any age') }}
                                                    </p>
                                                    <p><b>Keywords: </b>
                                                        @foreach ($q->Keywords as $item)
                                                            {{ $item->Keyword->keyword . ' - (' . $item->wieght . ') ; ' }}
                                                        @endforeach
                                                    </p>


                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="7">No Data</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>



    <div class="modal" id="addTypeModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Question Type</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.assessment.addType') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-2">
                                <select name="type" class="form-control" required>
                                    <option value="" selected disabled>Type</option>
                                    <option value="Personal information">Personal information</option>
                                    <option value="Mental question">Mental question</option>
                                    <option value="Physical question">Physical question</option>
                                    <option value="Practical question">Practical question</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-2">
                                <select name="state_id" class="form-control" required>
                                    <option value="" selected disabled>Status</option>
                                    @foreach (App\Models\Status::all() as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-2">
                                <select name="qs_to" class="form-control" required>
                                    <option value="" selected disabled>Qs To</option>
                                    <option value="child">child</option>
                                    <option value="parent">parent</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-2">
                                <select name="age" required class=" form-control" id="">
                                    <option value="" disabled selected>Age group</option>
                                    <option value="">any year</option>
                                    <option value="1-2">1-2 years</option>
                                    <option value="3-4">3-4 years</option>
                                    <option value="5-7">5-7 years</option>
                                    <option value="8-12">8-12 years</option>
                                </select>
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

    @push('js')
        <script>
            $(function() {
                $(document).on('click', '.btn-add', function(e) {
                    e.preventDefault();
                    var controlForm = $(this).closest('.fvrduplicate'),
                        currentEntry = $(this).parents('.entry:first'),
                        newEntry = $(currentEntry.clone()).appendTo(controlForm);
                    newEntry.find('input').val('');
                    newEntry.find('textarea').val('');
                    controlForm.find('.entry:not(:last) .btn-add')
                        .removeClass('btn-add').addClass('btn-remove')
                        .removeClass('btn-success').addClass('btn-danger')
                        .html('<i class="fa fa-minus" aria-hidden="true"></i>');
                }).on('click', '.btn-remove', function(e) {
                    $(this).closest('.entry').remove();
                    return false;
                });
            });
        </script>
    @endpush
@endsection
