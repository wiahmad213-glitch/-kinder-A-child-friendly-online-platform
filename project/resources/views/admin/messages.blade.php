@extends('admin.layout', ['title' => 'Messages'])

@push('css')
    <style>
        #chat3 .form-control {
            border-color: transparent;
        }

        #chat3 .form-control:focus {
            border-color: transparent;
            box-shadow: inset 0px 0px 0px 1px transparent;
        }

        .badge-dot {
            border-radius: 50%;
            height: 10px;
            width: 10px;
            margin-left: 2.9rem;
            margin-top: -.75rem;
        }
    </style>
@endpush

@section('content')
    <div class="container-xxl py-2 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 70vh">
        <div class="container">

            <div class="">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h3>Messages</h3>
                    {{-- <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">Add
                        Course</button> --}}
                </div>
                <div class="bg-light p-4 rounded-2">

                    <div class="card" id="chat3" style="border-radius: 15px;">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 col-lg-5 col-xl-4 mb-4 mb-md-0">
                                    <div class="p-3">
                                        <div data-mdb-perfect-scrollbar-init style="position: relative">
                                            <ul class="list-unstyled mb-0">
                                                @foreach ($convs as $c)
                                                    <li class="p-2 border-bottom">
                                                        <a href="{{ route('admin.messages', $c->id) }}"
                                                            class="d-flex justify-content-between">
                                                            <div class="d-flex flex-row">
                                                                <div class="pt-1">
                                                                    <p class="fw-bold mb-0">{{ $c->Child->name }}
                                                                    </p>
                                                                    <p class="small text-muted">
                                                                        {{ $c->LastMessage->message }}
                                                                    </p>
                                                                </div>
                                                            </div>
                                                            <div class="pt-1">
                                                                <p class="small text-muted mb-1">
                                                                    {{ $c->LastMessage->created_at->diffForHumans() }}
                                                                </p>
                                                            </div>
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                @isset($conv)
                                    <div class="col-md-6 col-lg-7 col-xl-8">
                                        <div class="pt-3 pe-3" data-mdb-perfect-scrollbar-init
                                            style="position: relative;max-height: 100vh;overflow-y: scroll">
                                            @foreach ($conv->Messages as $m)
                                                @if ($m->sender == 'child')
                                                    <div class="d-flex flex-row justify-content-start">
                                                        <div>
                                                            <p class="small p-2 ms-3 mb-1 rounded-3 border bg-body-tertiary">
                                                                {{ $m->message }}
                                                            </p>
                                                            <p class="small ms-3 mb-3 rounded-3 text-muted float-end">
                                                                {{ $m->created_at->format('H:i') }}
                                                                | {{ $m->created_at->format('M d') }}</p>
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="d-flex flex-row justify-content-end">
                                                        <div>
                                                            <p class="small p-2 ms-3 mb-1 rounded-3 bg-primary text-white">
                                                                {{ $m->message }}
                                                            </p>
                                                            <p class="small ms-3 mb-3 rounded-3 text-muted float-end">
                                                                {{ $m->created_at->format('H:i') }}
                                                                | {{ $m->created_at->format('M d') }}</p>
                                                        </div>
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>
                                        <div class="text-muted pe-3 pt-3 mt-2">
                                            <form action="{{ route('admin.messages', $conv->id) }}" class="row"
                                                method="POST">
                                                @csrf
                                                <div class="col-9">
                                                    <input type="text" name="message" required
                                                        class="form-control form-control-lg " id="exampleFormControlInput2"
                                                        placeholder="Type message">
                                                </div>
                                                <div class="col-3">
                                                    <button type="submit" class="btn btn-light"><i
                                                            class="fas fa-paper-plane"></i></button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @endisset
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>


@endsection
