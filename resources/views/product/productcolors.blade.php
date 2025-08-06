@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <!-- BEGIN: Page heading-->
    <div class="page-heading">
        <div class="page-breadcrumb">
            <h1 class="page-title">Product Color : <strong>{{ $product_info->product_name }}</strong></h1><br>
        </div>
    </div>
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-6 col-md-6 col-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Add Product Color</h5>
                    </div>
                    <div class="card-body">
                        @include('components/alert')

                        {!! Form::open(['route' => 'product.colorstore','method' => 'post','files' => true]) !!}

                            <div class="form-group mb-4">
                                <label>Select Color <span style="color: red;">*</span></label>
                                <select class="form-control select2_demo" id="color_id" name="color_id" required>
                                    <option value="">Select an option</option>
                                    <?php foreach ($all_color as $key => $color): ?>
                                        <option value="{{ $color->id }}" {{ $color->id == old('color_id') ? 'selected' : '' }}>{{ $color->color_name }}</option>
                                    <?php endforeach ?>
                                </select>


                                <input type="hidden" name="product_id" value="{{ $product_info->id }}">
                            </div>

                            <div class="form-group"><button class="btn btn-primary mr-2" type="submit">Submit</button></div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Product Color</h5>
                    </div>
                    <div class="card-body">

                        <div class="table-responsive">
                            <table class="table table-bordered w-100" id="dt-responsive">
                                <thead class="thead-light">
                                    <tr>
                                        <th>SL</th>
                                        <th>Color Name</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($product_info->product_color as $value)
                                    <tr> 
                                        <td>{{ $value->id }}</td>
                                        <td style="text-transform:capitalize;">{{ $value->color ? $value->color->color_name : '' }}</td>
                                        <td>
                                            <label class="ui-switch switch-solid switch-success"><input type="checkbox" onchange="changestatus(event, <?php echo $value->id ; ?>)"  <?php if($value->status == 1){echo "checked"; }else{echo ""; } ?>><span></span></label>
                                        </td>
                                        <td>
                                            <div style="display: flex;gap:5px">
                                                <form method="POST" action="{{ route('product.colordistory', $value->id) }}">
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
        </div>
    </div><!-- END: Page content-->
@endsection
@section('script')
<script>
    function changestatus(event, id) {
        event.preventDefault() ;

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $.ajax({
            'url':"{{ url('/changeproductcolorstatus') }}",
            'type':'post',
            'dataType':'text',
            data: {id: id},
            success:function(data){
                swal({
                    title: "Thanks!",
                    text: 'Status Change Successfully.',
                    icon: "success"
                });
                return false ;
            }
        });
    }
</script>
@endsection
