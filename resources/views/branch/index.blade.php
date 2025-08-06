@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Branch List</h5>
                <button class="btn btn-primary btn-sm mb-10" type="button" data-toggle="modal"
                    data-target="#exampleModalCenter">
                    Add Branch
                </button>
            </div>
            <div class="card-body">
                <br>
                @include('components/alert')
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="dt-responsive">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Add By</th>
                                <th>Name</th>
                                <th>Address</th>
                                <th>Contact Number</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($branches as $value)
                                <tr>
                                    <td>{{ $value->id }}</td>
                                    <td style="text-transform:capitalize;">
                                        {{ $value->added_by ? $value->added_by->name : '' }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->name }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->address }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->contact_number }}</td>
                                    <td>
                                        <label class="ui-switch switch-solid switch-success"><input type="checkbox"
                                                onchange="changestatus(event, <?php echo $value->id; ?>)"
                                                <?php if ($value->status == 'Active') {
                                                    echo 'checked';
                                                } else {
                                                    echo '';
                                                } ?>><span></span></label>
                                    </td>
                                    <td>
                                        <div style="display: flex;gap:10px">
                                            <button class="btn btn-primary btn-sm"
                                                onclick="editInfo(event, {{ $value->id }})">Edit</button>
                                            <form method="POST" action="{{ route('branch.destroy', $value->id) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm d-none"
                                                    onclick="return confirm('Are you sure to delete this')">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


    </div>
    <!-- END: Page content-->

    <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalCenterTitle">Add Brand</h5><button class="close" type="button"
                        data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                </div>

                {!! Form::open(['id' => 'saveInfo', 'method' => 'post', 'files' => true]) !!}
                <div class="modal-body">

                    <div class="form-group mb-4">
                        <label>Branch Name <span style="color: red;">*</span></label>
                        <input class="form-control" type="text" name="name" required="">
                    </div>

                    <div class="form-group mb-4">
                        <label>Branch Address <span style="color: red;">*</span></label>
                        <input class="form-control" type="text" name="address" required="">
                    </div>

                    <div class="form-group mb-4">
                        <label>Contact Number <span style="color: red;">*</span></label>
                        <input class="form-control" type="text" name="contact_number" required="">
                    </div>

                    <input type="hidden" value="{{ Auth::id() }}" name="user_id">
                    <input type="hidden" value="Active" name="status">

                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" type="button" data-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="submit" id="add_branch">Save</button>
                </div>
                {!! Form::close() !!}

            </div>
        </div>
    </div>

    <div class="modal fade" id="editModel" tabindex="-1" role="dialog" aria-labelledby="editModelTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="editModelTitle">Edit Brand</h5><button class="close" type="button"
                        data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                </div>

                {!! Form::open(['id' => 'updateInfo', 'method' => 'put', 'files' => true]) !!}
                <div class="modal-body">
                    @method('put')
                    <div class="form-group mb-4">
                        <label>Branch Name <span style="color: red;">*</span></label>
                        <input class="form-control edit_name" type="text" name="name" required="">
                    </div>

                    <div class="form-group mb-4">
                        <label>Branch Address <span style="color: red;">*</span></label>
                        <input class="form-control edit_address" type="text" name="address" required="">
                    </div>

                    <div class="form-group mb-4">
                        <label>Contact Number <span style="color: red;">*</span></label>
                        <input class="form-control edit_contact_number" type="text" name="contact_number"
                            required="">
                    </div>

                    <input type="hidden" value="{{ Auth::id() }}" name="user_id">

                    <input type="hidden" class="id" name="id">

                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" type="button" data-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="submit" id="editBranch">Save</button>
                </div>
                {!! Form::close() !!}

            </div>
        </div>
    </div>
@endsection
@section('script')
    <script type="text/javascript">
        $("#saveInfo").submit(function(e) {
            e.preventDefault();

            let myForm = document.getElementById('saveInfo');
            let formData = new FormData(myForm);

            $("#add_branch").prop('disabled', true);

            $.ajax({
                'url': "{{ route('branch.store') }}",
                'data': formData,
                'processData': false, // prevent jQuery from automatically transforming the data into a query string.
                'contentType': false,
                'type': 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(data) {
                    $("#add_branch").prop('disabled', true);
                    if (data.success) {
                        $("#exampleModalCenter").modal('hide');
                        $('#saveInfo')[0].reset(); // Resetting the form

                        Swal.fire({
                            position: "top-end",
                            icon: "success",
                            title: `Thanks! Branch Successfully Added`,
                            showConfirmButton: false,
                            timer: 2999
                        });

                        setTimeout(function() {
                            location.reload();
                        }, 3000);

                    } else {
                        Swal.fire({
                            title: "Sorry !",
                            text: `Somting Went Wrong ${data.error_message}`,
                            type: "error"
                        });
                        return false
                    }
                },
                error: function(xhr, status, error) {
                    if (xhr.status === 422) {
                        // Laravel validation error
                        let errors = xhr.responseJSON.errors;
                        let errorMessage = '';

                        for (let key in errors) {
                            errorMessage += errors[key][0] + '\n'; // Get the first error for each field
                        }

                        Swal.fire({
                            title: "Validation Error",
                            text: errorMessage,
                            icon: "warning"
                        });
                    } else {
                        // Other errors
                        Swal.fire({
                            title: "Error!",
                            text: `Something went wrong. Please try again. Error ${xhr.status}: ${xhr.statusText}`,
                            icon: "error"
                        });
                    }
                }
            })

        })


        function editInfo(event, id) {
            event.preventDefault();

            var url = "{{ route('branch.edit', ['branch' => ':id']) }}".replace(':id', id);

            $.ajax({
                'url': url,
                'type': 'get',
                'dataType': 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    id: id
                },
                success: function(data) {

                    $("#editModel").modal('show');

                    $(".edit_name").val(data.name);
                    $(".edit_address").val(data.address);
                    $(".edit_contact_number").val(data.contact_number);
                    $(".id").val(data.id);

                }
            });
        }

        $("#updateInfo").submit(function(e) {
            e.preventDefault();

            var color_id = $("[name=id]").val();

            let myForm = document.getElementById('updateInfo');
            let formData = new FormData(myForm);
            // Add the _method field to simulate a PUT request
            formData.append('_method', 'PUT');

            $("#editBranch").prop('disabled', true);

            $.ajax({
                'url': "{{ route('branch.update', ['branch' => ':id']) }}".replace(':id', color_id),
                'type': 'post', // Keep POST method
                'data': formData,
                'processData': false,
                'contentType': false, // Necessary for FormData
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(data) {
                    $("#editBranch").prop('disabled', true);

                    if (data.success) {
                        $("#editModel").modal('hide');
                        $('#updateInfo')[0].reset(); // Reset the form

                        Swal.fire({
                            position: "top-end",
                            icon: "success",
                            title: `Thanks! Branch Successfully Updated`,
                            showConfirmButton: false,
                            timer: 2999
                        });

                        setTimeout(function() {
                            location.reload();
                        }, 3000);

                    } else {
                        Swal.fire({
                            title: "Sorry !",
                            text: `Something Went Wrong ${data.error_message}`,
                            icon: "error"
                        });
                        return false;
                    }
                },
                error: function(xhr, status, error) {
                    if (xhr.status === 422) {
                        // Laravel validation error
                        let errors = xhr.responseJSON.errors;
                        let errorMessage = '';

                        for (let key in errors) {
                            errorMessage += errors[key][0] + '\n'; // Get the first error for each field
                        }

                        Swal.fire({
                            title: "Validation Error",
                            text: errorMessage,
                            icon: "warning"
                        });
                    } else {
                        // Other errors
                        Swal.fire({
                            title: "Error!",
                            text: `Something went wrong. Please try again. Error ${xhr.status}: ${xhr.statusText}`,
                            icon: "error"
                        });
                    }
                }
            });
        });


        function changestatus(event, id) {
            event.preventDefault();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                'url': "{{ route('branch.create') }}",
                'type': 'get',
                'dataType': 'text',
                data: {
                    id: id
                },
                success: function(data) {

                    Swal.fire({
                        position: "top-end",
                        icon: "success",
                        title: `Thanks! Status Change Successfully`,
                        showConfirmButton: false,
                        timer: 2999
                    });

                    setTimeout(() => {
                        location.reload();
                    }, 3000);
                    return false;
                }
            });
        }
    </script>
@endsection
