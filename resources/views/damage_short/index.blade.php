@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="box-title">Damage Short Product</h5>
                <a href="{{ route('damage-short-product.create') }}" class="btn btn-primary btn-sm mb-10">Add New</a>
            </div>
            <div class="card-body">
                <br>
                @include('components/alert')
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="purchase_table">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Date</th>
                                <th>Added By</th>
                                <th>Invoice</th>
                                <th>Box Qty</th>
                                <th>Single Qty</th>
                                <th>Total Qty</th>
                                <th>Total Price</th>
                                <th>Note</th>
                                <th>Action</th>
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
    <script>
       $('#purchase_table').DataTable({
    processing: true,
    responsive: true,
    serverSide: true,
    destroy: true,
    ajax: {
        url: "{{ route('damage_short_product_list') }}",
        type: 'GET',
        cache: false,
        data: function(d) {
            // You can add any additional parameters here if needed
        }
    },
    columns: [
        {
            data: 'DT_RowIndex',
            name: 'DT_RowIndex',
            searchable: false,
            orderable: false
        },
        {
            data: 'on_date',
            name: 'on_date',
            render: function(data) {
                var dateObject = new Date(data);
                var formattedDate = $.datepicker.formatDate('dd-mm-yy', dateObject);
                var hours = dateObject.getHours();
                var minutes = ('0' + dateObject.getMinutes()).slice(-2);
                var ampm = hours >= 12 ? 'PM' : 'AM';
                hours = hours % 12 || 12;
                return `${formattedDate} ${hours}:${minutes} ${ampm}`;
            }
        },
        {
            data: 'user.name',
            name: 'user.name'
        },
        {
            data: 'invoice',
            name: 'invoice'
        },
        {
            data: 'box_quantity',
            name: 'box_quantity'
        },
        {
            data: 'single_quantity',
            name: 'single_quantity'
        },
        {
            data: 'total_qty',
            name: 'total_qty'
        },
        {
            data: 'total_price',
            name: 'total_price'
        },
        {
            data: 'note',
            name: 'note'
        },
        {
            data: 'action',
            name: 'action'
        }
    ]
});


        $('body').on('click', '.tableDelete', function() {

            var id = $(this).data('id');

            Swal.fire({
                title: "Do you want to delete this invoice ?",
                showDenyButton: true,
                confirmButtonText: "Save",
                denyButtonText: `Cancel`
            }).then((result) => {
                /* Read more about isConfirmed, isDenied below */
                if (result.isConfirmed) {

                    // Assuming 'id' is properly defined before this code block
                    var url = "{{ route('sale.destroy', ['sale' => ':id']) }}".replace(':id', id);

                    $.ajax({
                        url: url,
                        type: 'DELETE', // Correct the method type to 'DELETE'
                        dataType: 'json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {

                            if (response.status == "success") {
                                // Handle success response here, if needed
                                Swal.fire(`${response.message}`, "", "success");
                                setTimeout(() => {
                                    location.reload();
                                }, 3000);
                            } else {
                                Swal.fire(`${response.message}`, "", "error");
                            }

                        },
                        error: function(xhr, status, error) {
                            // Handle errors or failures in the AJAX request
                            console.error(xhr.responseText);
                            Swal.fire("Failed to delete sale record", "", "error");
                        }
                    });

                } else if (result.isDenied) {
                    Swal.fire("Delete Cancel Successfully", "", "info");
                }
            });

        });
    </script>
@endsection
