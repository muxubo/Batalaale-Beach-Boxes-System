@extends('dashboard')
@section('admin')

<div class="content-wrapper">
    <div class="page-heading">
        <h1 class="page-title">Add Form Data</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href=""><i class="la la-home font-20"></i></a>
            </li>
        </ol>
    </div>

    <div class="page-content fade-in-up">
        <div class="ibox">
            <div class="ibox-head">
                <div class="ibox-title">All Forms</div>
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addFormModal">
                    <i class="fa fa-plus-circle"></i> Add New
                </button>
            </div>

            <!-- Table for listing forms -->
            <div class="ibox-body">
                <table class="table table-bordered table-responsive table-hover">
                    <thead>
                        <tr>
                            <th>SL</th>
                            <th>Phone</th>
                            <th>City</th>
                            <th>Email</th>
                            <th>Created at</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($VisitorForm as $key => $form)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $form->phone }}</td>
                            <td>{{ $form->city }}</td>
                            <td>{{ $form->email }}</td>
                            <td>{{ $form->created_at }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Add Modal -->
        <div class="modal fade" id="addFormModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New Form</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form action="{{ route('VisitorForm.store') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="form-group">
                                <label>Phone:</label>
                                <input type="text" name="phone" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>City:</label>
                                <input type="text" name="city" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Email:</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Box Name:</label>
                                <input type="text" name="box_name" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Description:</label>
                                <textarea name="description" class="form-control"></textarea>
                            </div>
                            <div class="form-group">
                                <label>Address:</label>
                                <input type="text" name="address" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Opening Hours:</label>
                                <input type="text" name="hours" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Facilities:</label>
                                <textarea name="facilities" class="form-control"></textarea>
                            </div>
                            <div class="form-group">
                                <label>Rating:</label>
                                <input type="number" name="rating" class="form-control" min="0" max="5">
                            </div>
                            <div class="form-group">
                                <label>Website:</label>
                                <input type="text" name="website" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Visit Date:</label>
                                <input type="date" name="visit_date" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>VisitorForm:</label>
                                <input type="text" name="VisitorForm" class="form-control">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save Form</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection