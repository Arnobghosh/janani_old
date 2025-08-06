@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Sender List</h5>
                <button class="btn btn-primary btn-sm mb-10" type="button" data-toggle="modal" data-target="#exampleModalCenter">
                    Add New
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
                                <th>Name</th>
                                <th>Contact Number</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $value)
                            <tr>
                                <td>{{ $value->id }}</td>
                                <td style="text-transform:capitalize;">{{ $value->name }}</td>
                                <td style="text-transform:capitalize;">{{ $value->mobile }}</td>
                                <td>
                                    <label class="ui-switch switch-solid switch-success"><input type="checkbox" onchange="changestatus(event, <?php echo $value->id ; ?>)"  <?php if($value->status == 1){echo "checked"; }else{echo ""; } ?>><span></span></label>
                                </td>
                                <td>
                                    <div style="display: flex;gap:10px">
                                        <button class="btn btn-primary btn-sm" onclick="editcolor(event, {{ $value->id }})">Edit</button>
                                        <form method="POST" action="{{ route('warrantysender.destroy', $value->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure to delete this')">Delete</button>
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

    <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalCenterTitle">Add Warranty Sender</h5><button class="close" type="button" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                </div>

                {!! Form::open(['id' => 'savewarrantyperson','method' => 'post','files' => true]) !!}
                <div class="modal-body">

                    <div class="form-group mb-4">
                        <label>Name<span style="color: red;">*</span></label>
                        <input class="form-control" type="text" name="name" required="">
                    </div>


                    <div class="form-group mb-4">
                        <label>Mobile<span style="color: red;">*</span></label>
                        <input class="form-control" type="text" name="mobile" required="">
                    </div>

                    <input type="hidden" name="user_id" value="{{ Auth::id() }}">
                    <input type="hidden" name="status" value="1">

                </div>
                <div class="modal-footer">
                    <button class="btn btn-light" type="button" data-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="submit">Save</button>
                </div>
                {!! Form::close() !!}

            </div>
        </div>
    </div>

    <div class="modal fade" id="editModel" tabindex="-1" role="dialog" aria-labelledby="editModelTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="editModelTitle">Edit Color</h5><button class="close" type="button" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                </div>

                {!! Form::open(['id' => 'updateWarrantyInfo','method' => 'POST','files' => true]) !!}
                    <div class="modal-body">
                        <input type="hidden" name="_method" value="PUT">
                        <div class="form-group mb-4">
                            <label>Name<span style="color: red;">*</span></label>
                            <input class="form-control edit_name" type="text" name="name" required="">
                        </div>


                        <div class="form-group mb-4">
                            <label>Mobile<span style="color: red;">*</span></label>
                            <input class="form-control edit_mobile" type="text" name="mobile" required="">
                        </div>
                        <input type="hidden" class="primary_id" name="primary_id">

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

    $("#savewarrantyperson").submit(function(e){
        e.preventDefault();

        let myForm   = document.getElementById('savewarrantyperson');
        let formData = new FormData(myForm);

        $.ajax({
            'url':"{{ route('warrantysender.store') }}",
            'data': formData,
            'processData': false, // prevent jQuery from automatically transforming the data into a query string.
            'contentType': false,
            'type': 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(data) {

                if (data.status == 'success') {

                    $("#exampleModalCenter").modal('hide');
                    $('#savewarrantyperson')[0].reset(); // Resetting the form

                    Swal.fire({
                        position: "top-end",
                        icon: "success",
                        title: `Thanks! Warranty Sender Successfully Added`,
                        showConfirmButton: false,
                        timer: 2999
                    });

                    setTimeout(function(){
                        location.reload();
                    }, 3000);

                }else{
                    Swal.fire({
                        title: "Sorry !",
                        text: `Somting Went Wrong`,
                        icon: "error"
                    });
                    return false
                }
            },
            error:function (response){
                $.each(response.responseJSON.errors,function(field_name,error){

                    Swal.fire({
                        title: "Sorry !",
                        text: `${error}`,
                        icon: "error"
                    });

                })
            }
        })

    })


    function editcolor(event, id)
    {
        event.preventDefault();

        var url = "{{ route('warrantysender.edit', ['warrantysender' => ':id']) }}".replace(':id', id);

        $.ajax({
            'url':url,
            'type':'get',
            'dataType':'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {id: id},
            success:function(data){

                $("#editModel").modal('show');

                $(".edit_name").val(data.name);
                $(".edit_mobile").val(data.mobile);
                $(".primary_id").val(data.id);

            }
        });
    }

    $("#updateWarrantyInfo").submit(function(e) {
        e.preventDefault();

        let myForm   = document.getElementById('updateWarrantyInfo');
        let formData = new FormData(myForm);
        var color_id = $("[name=primary_id]").val();

        $.ajax({
            url: "{{ route('warrantysender.update', ['warrantysender' => ':id']) }}".replace(':id', color_id),
            data: formData,
            processData: false,
            contentType: false,
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(data) {

                if (data.status === 'success') {
                    $("#editModel").modal('hide');
                    $('#updateWarrantyInfo')[0].reset(); // Resetting the form

                    Swal.fire({
                        position: "top-end",
                        icon: "success",
                        title: "Thanks! Warranty Sender Successfully Updated",
                        showConfirmButton: false,
                        timer: 2999
                    });

                    setTimeout(function() {
                        location.reload();
                    }, 3000);
                } else {
                    Swal.fire({
                        title: "Sorry!",
                        text: "Something went wrong.",
                        icon: "error"
                    });
                }
            },
            error: function(response) {
                console.log(response);
                return false;
                if (response.responseJSON && response.responseJSON.errors) {
                    $.each(response.responseJSON.errors, function(field_name, error) {
                        Swal.fire({
                            title: "Sorry!",
                            text: `${error}`,
                            icon: "error"
                        });
                    });
                } else {
                    // General network error handling
                    Swal.fire({
                        title: "Error!",
                        text: "An unexpected error occurred. Please try again.",
                        icon: "error"
                    });
                }
            }
        });
    });


    function changestatus(event, id) {
        event.preventDefault() ;

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            'url':"{{ route('color.create') }}",
            'type':'get',
            'dataType':'text',
            data: {id: id},
            success:function(data){
                Swal.fire({
                    title: "Thanks!",
                    text: 'Status Change Successfully.',
                    type: "success"
                });
                setTimeout(() => {
                    location.reload();
                }, 3000);
                return false ;
            }
        });
    }

</script>
@endsection
