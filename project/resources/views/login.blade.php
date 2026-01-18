@extends('layouts.main')

@section('content')
    <!-- Page Header End -->
    <div class="container-xxl py-5 page-header position-relative mb-5" style="min-height: 80vh">
        <div class="container py-5">
            <h1 class="display-2 text-white animated slideInDown mb-4">Login</h1>

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="text-center">
                    <div class="form-floating mb-2 w-50">
                        <input type="email" class="form-control border-0" style="opacity: 0.7" id="email"
                            placeholder="email" name="email" value="{{ old('email') }}" required>
                        <label for="email">email</label>
                    </div>
                    <div class="form-floating w-50">
                        <input type="password" name="password" required class="form-control border-0" style="opacity: 0.7"
                            id="password" placeholder="password">
                        <label for="password">password</label>
                    </div>
                    <div class="form-floating mt-2 w-50">
                        <button type="submit" class="btn btn-primary btn-lg rounded-2">Login</button>
                        <div>
                            <p class="text-start text-white border-bottom pb-1 fw-bold" style="width: fit-content">Don't
                                have account?! <a href="/#Join-Us">create
                                    one</a>.</p>
                        </div>
                        @if ($errors->any())
                            <div class="alert bg-danger ">
                                <div class="text-white">
                                    @foreach ($errors->all() as $error)
                                        <p class="p-0 m-0">{{ $error }}</p>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- Page Header End -->
@endsection
