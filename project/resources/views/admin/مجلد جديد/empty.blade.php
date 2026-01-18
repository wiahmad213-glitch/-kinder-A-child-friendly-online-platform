@extends('admin.layout', ['title' => 'Courses'])

@section('content')
    <div class="container-xxl py-2 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 70vh">
        <div class="container">

            <div class="">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h3>Courses Management</h3>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">Add
                        Course</button>
                </div>
                <div class="bg-light p-4 rounded-2">

                    <div class="">
                        <table class=" table table-hover">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Course Name</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>kfkfj kdfjkad</td>
                                </tr>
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
@endsection
