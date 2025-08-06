@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Brand List</h5>
                <button class="btn btn-primary btn-sm mb-10" type="button" data-toggle="modal"
                    data-target="#exampleModalCenter">
                    Add Brand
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
                                <th>Brand Name</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $value)
                                <tr>
                                    <td>{{ $value->id }}</td>
                                    <td style="text-transform:capitalize;">
                                        {{ $value->added_by ? $value->added_by->name : '' }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->brand_name }}</td>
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
                                            <form method="POST" action="{{ route('brand.destroy', $value->id) }}">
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
                    <h5 class="modal-title" id="exampleModalCenterTitle">Add Brand</h5><button class="close" type="button"
                        data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                </div>

                {!! Form::open(['id' => 'saveInfo', 'method' => 'post', 'files' => true]) !!}
                <div class="modal-body">

                    <div class="form-group mb-4">
                        <label>Brand Name <span style="color: red;">*</span></label>
                        <input class="form-control" type="text" name="brand_name" required="">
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
                    <h5 class="modal-title" id="editModelTitle">Edit Brand</h5><button class="close" type="button"
                        data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                </div>

                {!! Form::open(['id' => 'updateInfo', 'method' => 'put', 'files' => true]) !!}
                <div class="modal-body">

                    <div class="form-group mb-4">
                        <label>Brand Name <span style="color: red;">*</span></label>
                        <input class="form-control" type="text" name="brand_name_edit" required="">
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

            var brand_name = $("[name=brand_name]").val();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                'url': "{{ route('brand.store') }}",
                'type': 'post',
                'dataType': 'text',
                data: {
                    brand_name: brand_name
                },
                success: function(data) {
                    Swal.fire({
                        title: "Thanks!",
                        text: 'Brand Add Successfully.',
                        type: "success"
                    });
                    setTimeout(() => {
                        location.reload();
                    }, 3000);
                    return false;
                },

                error: function(xhr, status, error) {
                    // Handle error response
                    var errorMessage = xhr.status + ': ' + xhr.statusText;
                    console.error('Error - ' + errorMessage);

                    // You may want to display a more user-friendly message
                    Swal.fire({
                        title: "Error!",
                        text: 'Something went wrong. Please try again.', // Customize based on the error or use the errorMessage variable
                        type: "error"
                    });
                }
            });

        })


        function editInfo(event, id) {
            event.preventDefault();

            var url = "{{ route('brand.edit', ['brand' => ':id']) }}".replace(':id', id);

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

                    $("[name=brand_name_edit]").val(data.brand_name);
                    $("[name=id]").val(data.id);

                }
            });
        }

        $("#updateInfo").submit(function(e) {
            e.preventDefault();

            var brand_name = $("[name=brand_name_edit]").val();
            var color_id = $("[name=id]").val();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                'url': "{{ route('brand.update', ['brand' => ':id']) }}".replace(':id', color_id),
                'type': 'put',
                'dataType': 'text',
                data: {
                    brand_name: brand_name
                },
                success: function(data) {
                    Swal.fire({
                        title: "Thanks!",
                        text: 'Brand Updated Successfully.',
                        type: "success"
                    });
                    setTimeout(() => {
                        location.reload();
                    }, 3000);
                    return false;
                },

                error: function(xhr, status, error) {
                    // Handle error response
                    var errorMessage = xhr.status + ': ' + xhr.statusText;
                    console.error('Error - ' + errorMessage);

                    // You may want to display a more user-friendly message
                    Swal.fire({
                        title: "Error!",
                        text: 'Something went wrong. Please try again.', // Customize based on the error or use the errorMessage variable
                        type: "error"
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
                'url': "{{ route('brand.create') }}",
                'type': 'get',
                'dataType': 'text',
                data: {
                    id: id
                },
                success: function(data) {
                    Swal.fire({
                        title: "Thanks!",
                        text: 'Status Change Successfully.',
                        type: "success"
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
