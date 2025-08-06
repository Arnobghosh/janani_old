@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Sale Return List</h5>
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
                                <th>Sale Invoice</th>
                                <th>Return Invoice</th>
                                <th>Customer</th>
                                <th>Mobile</th>
                                <th>Total Amount</th>
                                <th>Discount</th>
                                <th>Quantity</th>
                                <th>Collection</th>
                                <th>Remarks</th>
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
            url: "{{ route('salereturn.index') }}",
            type: 'GET',
            cache: false,
            data: function(d) {


            }
        },
        columns: [{
                data: 'id',
                name: 'id'
            },
            {
                data: 'on_return_date',
                name: 'on_return_date',
                render: function(data) {
                    // Convert the date string to a JavaScript Date object
                    var dateObject = new Date(data);
                    // Format the date using desired format
                    var formattedDate = $.datepicker.formatDate('dd-mm-yy', dateObject);
                    // Get hours and minutes
                    var hours = dateObject.getHours();
                    var minutes = ('0' + dateObject.getMinutes()).slice(-2);
                    // Set AM or PM
                    var ampm = hours >= 12 ? 'PM' : 'AM';
                    // Convert hours from 24-hour to 12-hour format
                    hours = hours % 12;
                    hours = hours ? hours : 12; // Handle midnight (0 hours)
                    // Combine date, time, and AM/PM
                    var formattedDateTime = formattedDate + ' ' + hours + ':' + minutes + ' ' + ampm; // Example: 20-03-2024 03:30 PM
                    return formattedDateTime;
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
                data: 'sale.invoice',
                name: 'sale.invoice'
            },
            {
                data: 'sale.customer.full_name',
                name: 'sale.customer.full_name'
            },
            {
                data: 'sale.customer.mobile',
                name: 'sale.customer.mobile'
            },
            {
                data: 'total_amount',
                name: 'total_amount'
            },
            {
                data: 'total_discount',
                name: 'total_discount'
            },
            {
                data: 'total_quantity',
                name: 'total_quantity'
            },
            {
                data: 'return_amount',
                name: 'return_amount'
            },
            {
                data: 'reason',
                name: 'reason'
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
                var url = "{{ route('salereturn.destroy', ['salereturn' => ':id']) }}".replace(':id', id);

                $.ajax({
                    url: url,
                    type: 'DELETE', // Correct the method type to 'DELETE'
                    dataType: 'json',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {

                        if(response.status == "success"){
                            // Handle success response here, if needed
                            Swal.fire(`${response.message}`, "", "success");
                            setTimeout(() => {
                                location.reload();
                            }, 3000);
                        }else{
                            Swal.fire(`${response.message}`, "", "error");
                        }

                    },
                    error: function(xhr, status, error) {
                        // Handle errors or failures in the AJAX request
                        console.error(xhr.responseText);
                        Swal.fire("Failed to delete sale return record", "", "error");
                    }
                });

            } else if (result.isDenied) {
                Swal.fire("Delete Cancel Successfully", "", "info");
            }
        });

    });
</script>
@endsection
