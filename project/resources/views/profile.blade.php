@extends('layouts.main')

@section('content')
    <!-- Page Header End -->
    <div class="container-xxl py-5 page-header position-relative mb-5">
        <div class="container py-5">
            <h1 class="display-2 text-white animated slideInDown mb-4">Child's Profile</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">Home</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">Profile</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->


    <div class="container-xxl py-2 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container">
            <div class="row">
                <div class="col-lg-9">
                    <div class="tab-content" id="v-pills-tabContent">

                        <div class="tab-pane fade show active" id="v-pills-profile" role="tabpanel"
                            aria-labelledby="v-pills-profile-tab">
                            <div class="bg-light p-4 rounded-2">
                                <form>
                                    <div class="row g-3">
                                        <div class="col-sm-6">
                                            <div class="form-floating">
                                                <input type="text" class="form-control border-0" id="gname"
                                                    placeholder="Gurdian Name">
                                                <label for="gname">Child Name</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-floating">
                                                <input type="email" class="form-control border-0" id="gmail"
                                                    placeholder="Gurdian Email">
                                                <label for="gmail">Gurdian Email</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-floating">
                                                <input type="text" class="form-control border-0" id="password"
                                                    placeholder="Password">
                                                <label for="password">Password</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-floating">
                                                <input type="text" class="form-control border-0" id="cname"
                                                    placeholder="Child Name">
                                                <label for="cname">Child Name</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-floating">
                                                <input type="text" class="form-control border-0" id="cage"
                                                    placeholder="Child Age">
                                                <label for="cage">Child Age</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-floating">
                                                <select name="" class="form-select border-0" id="gender">
                                                    <option value="">Boy</option>
                                                    <option value="">Girl</option>
                                                </select>
                                                <label for="gender">Child Gender</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-floating">
                                                <select name="" class="form-select border-0" id="state">
                                                    <option value="">Normal</option>
                                                </select>
                                                <label for="state">Child State</label>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-floating">
                                                <select name="" class="form-select border-0" id="living">
                                                    <option value="">City</option>
                                                    <option value="">Countryside</option>
                                                </select>
                                                <label for="living">Living Type</label>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <button class="btn btn-primary w-100 py-3" type="submit">Save Changes</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="v-pills-courses" role="tabpanel"
                            aria-labelledby="v-pills-courses-tab">...</div>

                        <div class="tab-pane fade" id="v-pills-reports" role="tabpanel"
                            aria-labelledby="v-pills-reports-tab">...</div>

                        <div class="tab-pane fade" id="v-pills-messages" role="tabpanel"
                            aria-labelledby="v-pills-messages-tab">...</div>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="nav flex-column nav-pills card  rounded-0" id="v-pills-tab" role="tablist"
                        aria-orientation="vertical">
                        <button class="nav-link rounded-0 active" id="v-pills-profile-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-profile" type="button" role="tab"
                            aria-controls="v-pills-profile" aria-selected="false">Profile</button>
                        <button class="nav-link rounded-0" id="v-pills-courses-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-courses" type="button" role="tab"
                            aria-controls="v-pills-courses" aria-selected="false">Courses</button>
                        <button class="nav-link rounded-0" id="v-pills-reports-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-reports" type="button" role="tab"
                            aria-controls="v-pills-reports" aria-selected="false">Reports</button>
                        <button class="nav-link rounded-0" id="v-pills-messages-tab" data-bs-toggle="pill"
                            data-bs-target="#v-pills-messages" type="button" role="tab"
                            aria-controls="v-pills-messages" aria-selected="false">Messages</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
