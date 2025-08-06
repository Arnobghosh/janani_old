@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->

    <div>
        <style>
            .dataTables_wrapper .dt-buttons {
                float: right;
                /* Move buttons to the right */
                margin-bottom: 10px;
                /* Optional: Add space below buttons */
            }

            th,
            td {
                text-align: center;
            }
        </style>
        <div class="card">
            <div class="card-header">

                <form method="POST" id="form-filter" class="col-md-12 px-0 row" style="align-items: center">
                    @csrf
                    <div class="col-12 col-md-3 col-lg-3">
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
                    <div class="form-group col-12 col-md-3 col-lg-3">
                        <label for="category_id" class=" col-form-label">Company</label>
                        <select id="company_id" name="company_id" class="form-control select2_demo">
                            <option value="">Select Company</option>
                            @foreach ($all_company as $company)
                                <option value="{{ $company->id }}">{{ $company->company_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-12 col-md-3 col-lg-3">
                        <label for="category_id" class=" col-form-label">Category</label>
                        <select id="category_id" name="category_id" class="form-control select2_demo">
                            <option value="">Select category</option>
                            @foreach ($all_category as $category)
                                <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-12 col-md-2 col-lg-2">
                        <label for="brand_id" class=" col-form-label">Brand</label>
                        <select id="brand_id" name="brand_id" class="form-control select2_demo">
                            <option value="">Select Brand</option>
                            @foreach ($all_brand as $brand)
                                <option value="{{ $brand->id }}">{{ $brand->brand_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-1">
                        <div style="margin-top:28px;">
                            <div style="margin-top:28px;">
                                <button id="btn-filter" class="btn btn-primary btn-floating" type="button"><i
                                        class="fa fa-search" aria-hidden="true"></i></button>
                            </div>
                        </div>
                    </div>
                </form>

            </div>
            <div class="card-body">
                <br>
                @include('components/alert')
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="stock-table">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Branch Name</th>
                                <th>Product Name</th>
                                <th>Product Code</th>
                                <th>Stock Unit</th>
                                <th>Cost Price</th>
                                <th>Stock Qty</th>
                                <th>Stock Value</th>
                                <th>Sale Value</th>
                            </tr>
                        </thead>

                        <tbody>

                        </tbody>

                        <tfoot>
                            <tr>
                                <td colspan="6" class="text-center">Total</td>
                                <td class="total_stock text-center"></td>
                                <td class="total_purchase_value text-center"></td>
                                <td class="total_sale_value text-center"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>


    </div>
    <!-- END: Page content-->
@endsection
@section('script')
    <script>
        var table = $('#stock-table').DataTable({
            processing: true,
            responsive: true,
            serverSide: true,
            destroy: true,
            ajax: {
                url: "{{ route('current.stock') }}",
                type: 'GET',
                cache: false,
                data: function(d) {
                    d.category_id = $('#category_id :selected').val();
                    d.brand_id = $('#brand_id :selected').val();
                    d.company_id = $('#company_id :selected').val();
                    d.branch_id = $('#branch_id :selected').val();
                }
            },
            columns: [{
                    data: 'id',
                    name: 'id'
                },
                {
                    data: 'branch.name',
                    name: 'branch.name'
                },
                {
                    data: 'product.product_name',
                    name: 'product.product_name'
                },
                {
                    data: 'product.product_code',
                    name: 'product.product_code'
                },
                {
                    data: 'product.unit.unit_name',
                    name: 'product.unit.unit_name'
                },
                {
                    data: 'purchase_price',
                    name: 'purchase_price'
                },
                {
                    data: 'available_stock',
                    name: 'available_stock'
                },
                {
                    // Calculate and display total_purchase_value
                    data: null,
                    name: 'total_purchase_value',
                    render: function(data, type, row) {
                        let purchasePrice = parseFloat(row.purchase_price) || 0;
                        let availableStock = parseFloat(row.available_stock) || 0;
                        let totalPurchaseValue = purchasePrice * availableStock;
                        return totalPurchaseValue.toFixed(2);
                    }
                },
                {
                    // Calculate and display total_sale_value
                    data: null,
                    name: 'total_sale_value',
                    render: function(data, type, row) {
                        let salePrice = parseFloat(row.sale_price) || 0;
                        let availableStock = parseFloat(row.available_stock) || 0;
                        let totalSaleValue = salePrice * availableStock;
                        return totalSaleValue.toFixed(2);
                    }
                }
            ],
            dom: 'Blfrtip',
            lengthMenu: [
                [25, 100, 500, 1000, 2000, -1], // Values
                [25, 100, 500, 1000, 2000, 'All'] // Display labels
            ],
            pageLength: 25, // Default page length
            footerCallback: function(row, data, start, end, display) {
                var api = this.api();

                var intVal = function(i) {
                    return typeof i === 'string' ?
                        i.replace(/[\$,]/g, '') * 1 :
                        typeof i === 'number' ?
                        i :
                        0;
                };

                // Total available_stock (column 6)
                var totalQty = api
                    .column(6, {
                        page: 'current'
                    })
                    .data()
                    .reduce(function(a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);

                // Total purchase value (column 7)
                var totalPurchaseValue = api
                    .column(7, {
                        page: 'current'
                    })
                    .data()
                    .reduce(function(a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);

                // Total sale value (column 8)
                var totalSaleValue = api
                    .column(8, {
                        page: 'current'
                    })
                    .data()
                    .reduce(function(a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);

                // Update footer
                $(api.column(6).footer()).html(totalQty.toFixed(2));
                $(api.column(7).footer()).html(totalPurchaseValue.toFixed(2));
                $(api.column(8).footer()).html(totalSaleValue.toFixed(2));
            }

        });

        $("#btn-filter").click(function() {
            table.ajax.reload(); // Reload the data with filters applied
        })
    </script>
@endsection
