@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title"> Damage Stock</h5>
                <a href="{{ route('damage-return.create') }}" class="btn btn-primary btn-sm mb-10"> Damage Return</a>
            </div>
            <div class="card-body">
                @include('components/alert')
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="purchase_table">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Company</th>
                                <th>Product</th>
                                <th>Purchase Price</th>
                                <th>Available Quantity</th>
                                <th>Total Value</th>
                            </tr>
                        </thead>

                    </table>
                </div>
            </div>
        </div>


    </div>
    <!-- END: Page content-->
@endsection
@section('script')
    <script type="text/javascript">
        $('#purchase_table').DataTable({
            processing: true,
            responsive: true,
            serverSide: true,
            destroy: true,
            ajax: {
                url: "{{ route('DamageStock') }}",
                type: 'GET',
                cache: false,
                data: function(d) {

                }
            },
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    searchable: false,
                    orderable: false,
                },
                {
                    data: 'company.company_name',
                    name: 'company.company_name'
                },
                {
                    data: 'product.product_name',
                    name: 'product.product_name'
                },
                {
                    data: 'purchase_price',
                    name: 'purchase_price',
                    render: function(data, type, row) {
                        let purhcase_price = parseFloat(data);
                        return purhcase_price.toFixed(2);
                    }
                },
                {
                    data: 'available_quantity',
                    name: 'available_quantity',
                },
                {
                    data: 'total_value',
                    name: 'total_value',
                    render: function(data) {
                        return (parseFloat(data) || 0).toFixed(2);
                    }
                }
            ]
        });
    </script>
@endsection
