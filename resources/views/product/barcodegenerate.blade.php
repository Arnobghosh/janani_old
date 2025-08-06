@extends('admin.masterAdmin')
@section('content')
    <div class="page-content fade-in-up">
        <!-- BEGIN: Page heading-->
        <div class="page-heading">
            <div class="page-breadcrumb">
                <h1 class="page-title">Barcode Generate</h1>
            </div>
        </div>
        <!-- BEGIN: Page content-->
        <div>
            <div class="card">
                <div class="card-body">


                    <form class=" form-success mb-4" method="post">
                        <div class="row">

                            <div class="col-md-5">
                                <div class="form-group">
                                    <label class="">Select Product</label>
                                    <div class="md-form m-0">
                                        <select class="form-control select2_demo" name="product_id" id="product_id">
                                            <option value="">Select an option</option>
                                            <?php foreach ($data as $key => $product): ?>
                                            <option value="{{ $product->id }}">{{ $product->product_name }} -
                                                {{ $product->product_code }}</option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                </div>
                            </div>


                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="">Quantity <span class="material-icons"
                                            style="color: red;font-size: 10px;">star_rate</span></label>
                                    <div class="md-form m-0">
                                        <input class="form-control" type="text" id="quantity" name="quantity" required>
                                    </div>
                                </div>
                            </div>


                            <div class="col-md-2">
                                <div class="form-group">
                                    <button class="btn btn-primary btn-block" id="report" type="submit"
                                        style="margin-top:28px">GENERATE</button>
                                </div>
                            </div>
                        </div>
                        {!! Form::close() !!}
                </div>
            </div>
            <center><img src="{{ URL::to('images/12.gif') }}" style="display: none;" id="loader" alt=""></center>
            <span id="get_content"></span>

        </div>
        <!-- END: Page content-->
    </div>
@endsection

@section('script')
    <script>
        $("#product_id").change(function(e) {
            e.preventDefault();

            var product_id = $("#product_id :selected").val();


            $.ajax({
                'url': "{{ url('/getproductwisecolor') }}",
                'type': 'get',
                'dataType': 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    product_id: product_id
                },
                success: function(data) {

                    if (data.status == 1) {

                        $("#color_id").empty();
                        var total_colors = data.all_colors.length;

                        if (total_colors == 1) {

                            data.all_colors.forEach(colors => {
                                const option = document.createElement('option');
                                option.value = colors.color_id;
                                option.textContent = colors.color.color_name;
                                document.getElementById('color_id').appendChild(option);
                            });


                        } else {

                            // Add "Select an option" prompt
                            const selectOption = document.createElement('option');
                            selectOption.value = "";
                            selectOption.textContent = "Select an option";
                            document.getElementById('color_id').appendChild(selectOption);

                            data.all_colors.forEach(colors => {
                                const option = document.createElement('option');
                                option.value = colors.color_id;
                                option.textContent = colors.color.color_name;
                                document.getElementById('color_id').appendChild(option);
                            });
                        }

                        $("#color_id").attr('required', true);
                    }
                }
            });
        })

        $('#report').click(function(e) {
            e.preventDefault();

            var product_id = $("[name=product_id]").val();
            var color_id = $("[name=color_id]").val();
            var quantity = $("[name=quantity]").val();


            if (product_id == '') {
                alert('Select Product First.');
                return false;
            }

            if (quantity == '') {
                alert('Input Quanity');
                return false;
            }

            $('#loader').removeAttr('style');
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                'url': "{{ url('/getproductbarcodegenerate') }}",
                'type': 'get',
                'dataType': 'text',
                data: {
                    product_id: product_id,
                    color_id: color_id,
                    quantity: quantity
                },
                success: function(data) {
                    if (data == 'f1') {
                        $('#loader').attr("style", "display: none;");
                    } else {
                        $('#loader').attr("style", "display: none;");
                        $('#get_content').html(data);
                    }
                }
            });
        });
    </script>
@endsection
