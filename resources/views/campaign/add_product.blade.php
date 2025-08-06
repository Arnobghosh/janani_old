@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title"> Campaign Products Add </h5>
                <a class="btn btn-primary text-white btn-sm mb-2" href="{{ route('campaign.index') }}">Back</a>
            </div>
            <div class="card-body">
                @include('components/alert')
                <div class="row">
                    {{-- ------ Card 1: Add Campaign Product Form ---  --}}
                    <div class="col-md-12 col-12">
                        <div class="card" style="margin-bottom: 0px">
                            <div class="card-header">
                                <h5 class="box-title text-primary">ADD CAMPAIGN PRODUCT</h5>
                            </div>
                            <div class="card-body" style="padding-bottom: 0px">
                                <form action="{{ url('campaign-product') }}" enctype="multipart/form-data" method="POST">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="row">
                                            {{-- Hidden Campaign ID --}}
                                            <input type="hidden" name="campaign_id" value="{{ $id }}">
                                            <input type="hidden" name="branch_id" value="{{ $campaign_info->branch_id }}">


                                            <div class="col-md-6">
                                                <div class="form-group mb-2">
                                                    <label>Product <span class="text-danger">*</span></label>
                                                    <select required class="form-control select2_demo2" id="product_id"
                                                        name="product_id">
                                                        <option value="">Select a Product</option>
                                                        @foreach ($products as $product)
                                                            <option value="{{ $product->id }}"
                                                                {{ old('product_id') == $product->id ? 'selected' : '' }}
                                                                sale_price="{{ $product->sale_price }}"
                                                                image="{{ $product->image }}">
                                                                {{ $product->product_name }} -
                                                                {{ $product->product_code }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('product_id')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            {{-- Product Selection --}}
                                            {{-- <div class="col-md-6">
                                                                <div class="form-group mb-2">
                                                                    <label>Product Image</label>
                                                                    <br>
                                                                    <img id="product_image" src=""
                                                                        alt="Product Image" width="250" height="250">
                                                                </div>
                                                            </div> --}}

                                            <div class="col-md-6">
                                                <div class="form-group mb-2">
                                                    <label>Sale Price</label>
                                                    <input type="text" id="sale_price" readonly class="form-control">
                                                </div>
                                            </div>

                                            {{-- Discount Type --}}
                                            <div class="col-md-6">
                                                <div class="form-group mb-2">
                                                    <label>Discount Type <span class="text-danger">*</span></label>
                                                    <select class="form-control" name="discount_type" id="discount_type"
                                                        required>
                                                        <option value="">Select Discount Type</option>
                                                        <option value="amount">Amount</option>
                                                        <option value="free">Free Products</option>
                                                    </select>
                                                    @error('discount_type')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            {{-- Discount Amount --}}
                                            <div class="col-md-6">
                                                <div class="form-group mb-2">
                                                    <label>Quantity(Size Of Purchase Qty) <span
                                                            class="text-danger">*</span></label>
                                                    <input id="discount_qty" value="0" class="form-control"
                                                        type="number" name="discount_qty" step="any" required>
                                                    @error('discount_qty')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>


                                            {{-- Discount Type --}}
                                            <div class="col-md-6" id="amount_type_div" style="display: none">
                                                <div class="form-group mb-2">
                                                    <label>Amount Discount Type <span class="text-danger">*</span></label>
                                                    <select class="form-control" name="discount_amount_type"
                                                        id="discount_amount_type">
                                                        <option value="">Select Discount Type</option>
                                                        <option value="percentage">Percentage</option>
                                                        <option value="flat">Flat</option>
                                                    </select>
                                                    @error('discount_amount_type')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>


                                            {{-- Discount Free Qty --}}
                                            <div class="col-md-6" id="free_qty_div" style="display: none">
                                                <div class="form-group mb-2">
                                                    <label>Product Free Quantity <span class="text-danger">*</span></label>
                                                    <input id="free_qty" value="0" class="form-control" type="number"
                                                        name="free_qty" step="any" required>
                                                    @error('free_qty')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            {{-- Discount Amount --}}
                                            <div class="col-md-6" id="discount_amount_div" style="display: none">
                                                <div class="form-group mb-2">
                                                    <label>Discount Amount <span class="text-danger">*</span></label>
                                                    <input id="discount_percetange" value="0" class="form-control"
                                                        type="number" name="discount_percetange" step="any" required>
                                                    @error('discount_percetange')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>


                                            <div class="col-md-6">
                                                <div class="mb-2">
                                                    <label class="form-label">Start Date <span
                                                            class="text-danger">*</span></label>
                                                    <input
                                                        value="{{ old('end_date', \Carbon\Carbon::parse($campaign_info->start_date)->format('Y-m-d H:s:i')) }}"
                                                        class="form-control" type="datetime-local" name="start_date"
                                                        required>
                                                    @error('start_date')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <!-- End Date -->
                                            <div class="col-md-6">
                                                <div class="mb-2">
                                                    <label class="form-label">End Date <span
                                                            class="text-danger">*</span></label>
                                                    <input
                                                        value="{{ old('end_date', \Carbon\Carbon::parse($campaign_info->end_date)->format('Y-m-d H:s:i')) }}"
                                                        class="form-control" type="datetime-local" name="end_date"
                                                        required>
                                                    @error('end_date')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                            </div>


                                        </div>


                                        {{-- User ID --}}
                                        <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">

                                        {{-- Form Buttons --}}
                                        <div class="modal-footer">
                                            <a href="{{ route('campaign.index') }}" class="btn btn-light"
                                                type="button">Close</a>
                                            <button class="btn btn-primary" type="submit">Save</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- ------ Card 2: Manage Campaign Products Table ---  --}}
                    <div class="col-md-12 col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="box-title">MANAGE CAMPAIGN PRODUCTS</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-striped w-100" id="dt-responsive">
                                        <thead class="thead-light">
                                            <tr>
                                                <th>SL</th>
                                                <th>Product Name</th>
                                                <th>Discount </th>
                                                <th>Start Date</th>
                                                <th>End Date</th>
                                                <th>Added by</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($campaign_products as $value)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $value->product->product_name ?? '' }}</td>
                                                    <td> <span class="text-primary">Qty :
                                                            {{ $value->discount_qty }} | </span>
                                                        {{ $value->discount_type }} /
                                                        @if ($value->discount_type == 'amount')
                                                            {{ $value->discount_amount }} taka
                                                        @else
                                                            {{ $value->free_qty }} pc
                                                        @endif
                                                    </td>
                                                    <td>{{ \Carbon\Carbon::parse($value->start_date)->format('Y-M-d H:i') ?? '' }}
                                                    </td>
                                                    <td>{{ \Carbon\Carbon::parse($value->end_date)->format('Y-M-d H:i') ?? '' }}
                                                    </td>
                                                    <td>{{ $value->user->name ?? '' }}</td>
                                                    <td>
                                                        <div class="btn-group" role="group">
                                                            <a data-bs-toggle="modal"
                                                                data-bs-target="#campaign_product_edit{{ $value->id }}"
                                                                class="btn btn-info btn-sm text-white">
                                                                <i class="fa fa-edit"></i>
                                                            </a>

                                                            <a onclick="confirmDelete(event, {{ $value->id }})"
                                                                href="javascript:void(0)" class="btn btn-danger btn-sm">
                                                                <i class="fa fa-trash"></i>
                                                            </a>

                                                            <!-- Delete form -->
                                                            <form id="delete-form-{{ $value->id }}"
                                                                action="{{ route('campaign-product.destroy', $value->id) }}"
                                                                method="POST" style="display: none;">
                                                                @csrf
                                                                @method('DELETE')
                                                            </form>

                                                        </div>
                                                    </td>
                                                </tr>
                                                @include('modal.camaign-product-edit', [
                                                    'value' => $value,
                                                ])
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>


    <!-- END: Page content-->
@endsection
@section('script')
    <script>
        $(document).on('change', '#discount_type', function() {
            var discount_type = $(this).val();
            if (discount_type == 'amount') {
                $('#amount_type_div').show();
                $('#discount_amount_div').show();
                $('#free_qty_div').hide();
            } else {
                $('#amount_type_div').hide();
                $('#discount_amount_div').hide();
                $('#free_qty_div').show();
            }
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $(".select2_demo2").select2({
                //placeholder: "Select an option",
            });
        });

        $('#dt-scroll-horizonal').DataTable({
            processing: true,
            responsive: true,
        });

        function confirmDelete(event, valueId) {
            event.preventDefault(); // Prevent the default action

            let confirmation = confirm("Are you sure you want to delete this item? This action cannot be undone.");

            if (confirmation) {
                document.getElementById("delete-form-" + valueId).submit();
            }
        }
    </script>

    <script>
        function checkDiscount() {
            var discount_type = $('#discount_type').val();
            var sale_price = $('#sale_price').val();
            var discount_amount = $('#discount_amount').val();

            if (discount_type == 'percentage') {
                if (discount_amount > 100) {
                    alert('Discount amount should not be greater than 100%');
                    $('#discount_amount').val('');
                    return false;
                }
            }
        }
        $(document).on('keyup', '#discount_amount', function() {
            checkDiscount();
        })
        $(document).on('change', '#discount_type', function() {
            checkDiscount();
        })
        $(document).ready(function() {
            // Detect change on the product select dropdown
            $(document).on('change', '#campaign_category_id', function() {
                checkDiscount();
                var product_id = $(this).val();
                var campaign_category_id = $('#campaign_category_id').val();
                // Make sure product_id is selected
                if (product_id) {
                    $.ajax({
                        url: '{{ route('getProductCategoryId') }}',
                        method: 'POST',
                        data: {
                            product_id: product_id,
                            campaign_category_id: campaign_category_id
                        },
                        success: function(response) {
                            $('#sale_price').val(response.sell_price);
                            $('#discount_amount').val(response.dis_amount);
                            $('#discount_type').val(response.dis_type);

                        },
                        error: function(xhr, status, error) {
                            console.error('AJAX Error:', error);
                        }
                    });
                }
            });
        });

        $("#product_id").change(function(e) {
            e.preventDefault();
            var sale_price = $("#product_id :selected").attr('sale_price');
            var image = $("#product_id :selected").attr('image');
            $('#product_image').attr('src', image);
            console.log(sale_price);
            $('#sale_price').val(sale_price);
        });
    </script>
@endsection
