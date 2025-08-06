@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Exchange List</h5>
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
                                <th>Exchange No</th>
                                <th>Invoice No</th>
                                <th>Customer Name</th>
                                <th>Change Amount</th>
                                <th>Exchange Quantity</th>
                                <th>Receive Quantity</th>
                                <th>Status</th>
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
            url: "{{ route('exchange.index') }}",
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
                data: 'return_date',
                name: 'return_date',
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
                data: 'exchange_invoice',
                name: 'aexchange_invoice'
            },
            {
                data: 'sale.invoice',
                name: 'sale.invoice',
            },
            {
                data: 'sale.customer.full_name',
                name: 'sale.customer.full_name'
            },
            {
                data: 'exchange_amounts',
                name: 'exchange_amounts'
            },
            {
                data: 'exchange_quantity',
                name: 'exchange_quantity'
            },
            {
                data: 'receive_quantity',
                name: 'receive_quantity'
            },
            {
                data: 'statuss',
                name: 'statuss'
            },
            {
                data: 'action',
                name: 'action'
            }
        ]
    });

    $(document).on('click', '.changestatus', function(e){
        e.preventDefault();

        var id  = $(this).data('id');

        Swal.fire({
            title: "Do you want to change this invoice status ?",
            showDenyButton: true,
            confirmButtonText: "Save",
            denyButtonText: `Cancel`
        }).then((result) => {
            /* Read more about isConfirmed, isDenied below */
            if (result.isConfirmed) {

                // Assuming 'id' is properly defined before this code block

                $.ajax({
                    url: "{{ route('exchange.statuschange') }}",
                    type: 'post', // Correct the method type to 'DELETE'
                    dataType: 'json',
                    data: {id:id},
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
                        Swal.fire("Failed to delete sale record", "", "error");
                    }
                });

            } else if (result.isDenied) {
                Swal.fire("Delete Cancel Successfully", "", "info");
            }
        });
    })
</script>
@endsection