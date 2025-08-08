@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Refund Expense List</h5>
                <button class="btn btn-primary btn-sm mb-10" type="button" data-toggle="modal"
                    data-target="#exampleModalCenter">
                    Add Refund Expense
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
                                <th>Branch</th>
                                <th>Add By</th>
                                <th>Category Name</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $value)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td style="text-transform:capitalize;">
                                        {{ $value->branch ? $value->branch->name : '' }}</td>
                                    <td style="text-transform:capitalize;">
                                        {{ $value->added_by ? $value->added_by->name : '' }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->name }}</td>
                                    <td>
                                        <label class="ui-switch switch-solid switch-success"><input type="checkbox"
                                                onchange="changestatus(event, <?php echo $value->id; ?>)"
                                                <?php if ($value->status == 1) {
                                                    echo 'checked';
                                                } else {
                                                    echo '';
                                                } ?>><span></span></label>
                                    </td>
                                    <td>
                                        <div style="display: flex;gap:10px">
                                            <button class="btn btn-primary btn-sm"
                                                onclick="editInfo(event, {{ $value->id }})">Edit</button>
                                            <form method="POST" action="{{ route('color.destroy', $value->id) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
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
                    <h5 class="modal-title" id="exampleModalCenterTitle">Add Refund Expense</h5><button class="close"
                        type="button" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                </div>

                {!! Form::open(['id' => 'saveInfo', 'method' => 'post', 'files' => true]) !!}
                <div class="modal-body">
                    <div class="form-group mb-4">
                        <label>Select Branch<span style="color: red;">*</span></label>
                        <select class="form-control select2_demo" id="branch_id" name="branch_id" required>
                            <option value="">Select an option</option>
                            @foreach ($all_branch as $branch)
                                <option value="{{ $branch->id }}"
                                    {{ Auth::user()->branch_id == $branch->id ? 'selected' : '' }}>
                                    {{ $branch->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mb-4">
                        <label>Expense Name <span style="color: red;">*</span></label>
                        <input class="form-control" type="text" name="name" required="">
                    </div>
                    <div class="form-group mb-4">
                        <label>Previous Balance <span style="color: red;">*</span></label>
                        <input class="form-control" type="text" name="balance" required="">
                    </div>

                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" type="button" data-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="submit">Save</button>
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
                    <h5 class="modal-title" id="editModelTitle">Edit Refund Expense</h5><button class="close"
                        type="button" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                </div>

                {!! Form::open(['id' => 'updateInfo', 'method' => 'put', 'files' => true]) !!}
                <div class="modal-body">
                    <div class="form-group mb-4">
                        <label>Edit Branch<span style="color: red;">*</span></label>
                        <select class="form-control select2_demo" id="branch_id_edit" name="branch_id_edit" required>
                            <option value="">Select an option</option>
                            @foreach ($all_branch as $branch)
                                <option value="{{ $branch->id }}"
                                    {{ Auth::user()->branch_id == $branch->id ? 'selected' : '' }}>
                                    {{ $branch->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mb-4">
                        <label>Category Name <span style="color: red;">*</span></label>
                        <input class="form-control" type="text" name="category_name_edit" required="">
                    </div>

                    <input type="hidden" name="id">

                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" type="button" data-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="submit">Save</button>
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

            var name = $("[name=name]").val();
            var branch_id = $("[name=branch_id]").val();
            var balance = $("[name=balance]").val();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                'url': "{{ route('refundexpense.store') }}",
                'type': 'post',
                'dataType': 'text',
                data: {
                    name: name,
                    branch_id: branch_id,
                    balance: balance
                },
                success: function(data) {

                    Swal.fire({
                        title: "Thanks!",
                        text: 'Refund Expense Add Successfully.',
                        icon: "success"
                    });
                    setTimeout(() => {
                        location.reload();
                    }, 3000);
                    return false;
                },

                error: function(xhr, status, error) {
                    // Handle error response
                    var errorMessage = xhr.status + ': ' + xhr.statusText;

                    // You may want to display a more user-friendly message
                    Swal.fire({
                        title: "Error!",
                        text: 'Something went wrong. Please try again.', // Customize based on the error or use the errorMessage variable
                        icon: "error"
                    });
                }
            });

        })


        function editInfo(event, id) {
            event.preventDefault();

            var url = "{{ route('refundexpense.edit', ['refundexpense' => ':id']) }}".replace(':id', id);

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
                    $("[name=category_name_edit]").val(data.name);
                    $("[name=branch_id_edit]").val(data.branch_id);
                    $("[name=id]").val(data.id);

                }
            });
        }

        $("#updateInfo").submit(function(e) {
            e.preventDefault();

            var name = $("[name=category_name_edit]").val();
            var branch_id = $("[name=branch_id_edit]").val();
            var color_id = $("[name=id]").val();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                'url': "{{ route('refundexpense.update', ['refundexpense' => ':id']) }}".replace(':id',
                    color_id),
                'type': 'put',
                'dataType': 'text',
                data: {
                    name: name,
                    branch_id: branch_id
                },
                success: function(data) {
                    Swal.fire({
                        title: "Thanks!",
                        text: 'Refund Expense Updated Successfully.',
                        icon: "success"
                    });
                    setTimeout(() => {
                        location.reload();
                    }, 3000);
                    return false;
                },

                error: function(xhr, status, error) {
                    // Handle error response
                    var errorMessage = xhr.status + ': ' + xhr.statusText;
                    // You may want to display a more user-friendly message
                    Swal.fire({
                        title: "Error!",
                        text: 'Something went wrong. Please try again.', // Customize based on the error or use the errorMessage variable
                        icon: "error"
                    });
                }
            });

        })

        function changestatus(event, id) {
            event.preventDefault();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                'url': "{{ route('refundexpense.create') }}",
                'type': 'get',
                'dataType': 'text',
                data: {
                    id: id
                },
                success: function(data) {
                    Swal.fire({
                        title: "Thanks!",
                        text: 'Status Change Successfully.',
                        icon: "success"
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
