@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Warranty product receive</h5>
                    </div>
                    <div class="card-body">
                        @include('components/alert')

                        {!! Form::open(['id' => 'collection','method' => 'post','files' => true]) !!}
                            <div class="row">

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Select Customer<span style="color: red;">*</span></label>
                                        <select class="form-control select2_demo" id="customer_id" name="customer_id" required>
                                            <option value="">Select an option</option>
                                            @foreach($all_customer as $customer)
                                            <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->full_name." ".$customer->mobile }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>


                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Select Receive By<span style="color: red;">*</span></label>
                                        <select class="form-control select2_demo" id="sender_id" name="sender_id">
                                            <option value="">Select an option</option>
                                            @foreach($all_sender as $sender)
                                            <option value="{{ $sender->id }}"  {{ old('sender_id') == $sender->id ? 'selected' : '' }}>{{ $sender->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Select Product<span style="color: red;">*</span></label>
                                        <select class="form-control select2_demo" id="product_id" name="product_id" required>
                                            <option value="">Select an option</option>
                                            @foreach($all_product as $product)
                                                <option value="{{ $product->id }}"  {{ old('sender_id') == $product->id ? 'selected' : '' }}>{{ $product->product_name }} - {{ $product->product_code }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Serial Number</label>
                                        <input class="form-control" type="text" name="serial" >
                                    </div>
                                </div>


                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>New Serial</label>
                                        <input class="form-control" type="text" name="change_serial" >
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Service Charge<span style="color: red;">*</span></label>
                                        <input class="form-control" type="number" step="any" name="service_charge" value="{{ old('service_charge') }}" required>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Cost Amount <span style="color: red;">*</span></label>
                                        <input class="form-control" type="number" step="any" name="cost_amount" value="{{ old('cost_amount') }}" required>
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Collection Amount <span style="color: red;">*</span></label>
                                        <input class="form-control" type="number" step="any" name="collection_amount" value="{{ old('collection_amount') }}" required>
                                    </div>
                                </div>


                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Description </label>
                                        <textarea name="description" class="form-control">{{ old('description') }}</textarea>
                                    </div>
                                </div>

                            </div>


                            <div class="form-group"><button class="btn btn-primary mr-2" type="submit" id="collection_button">Submit</button></div>
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div><!-- END: Page content-->
@endsection
@section('script')
<script>

    $("#collection").submit(function(e){
        e.preventDefault();

        let myForm    = document.getElementById('collection');
        let formData = new FormData(myForm);

        $("#collection_button").prop('disabled', true);

        $.ajax({
            'url':"{{ route('warrantyreceive.store') }}",
            'data': formData,
            'processData': false, // prevent jQuery from automatically transforming the data into a query string.
            'contentType': false,
            'type': 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(data) {


                $("#collection_button").prop('disabled', false);
                if (data.status == "success") {

                    $('#collection')[0].reset(); // Resetting the form

                    Swal.fire({
                        position: "top-end",
                        icon: "success",
                        title: `Thanks! Warranty Product Add Successfully Completed`,
                        showConfirmButton: false,
                        timer: 2999
                    });

                    setTimeout(() => {
                        location.reload();
                    }, 3000);


                }else{
                    Swal.fire({
                        title: "Sorry !",
                        text: `${data.message}`,
                        type: "error"
                    });
                    return false
                }
            }
        })


    })
</script>
@endsection
