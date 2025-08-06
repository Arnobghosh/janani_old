@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Courier Payment List</h5>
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
                                <th>Payment Type</th>
                                <th>Courier</th>
                                <th>Payment Amount</th>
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
            url: "{{ route('courier.data') }}",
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
                data: 'payment_date',
                name: 'payment_date',
                render: function(data) {
                    if (!data) return ''; // Handle empty data

                    // Convert the date string to a JavaScript Date object
                    var dateObject = new Date(data);

                    // Check if the dateObject is valid
                    if (isNaN(dateObject.getTime())) return ''; // Handle invalid dates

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
                    var formattedDateTime = formattedDate + ' ' + hours + ':' + minutes + ' ' + ampm;

                    return formattedDateTime; // Example: 20-03-2024 03:30 PM
                }
            },
            {
                data: 'added_by.name',
                name: 'added_by.name'
            },
            {
                data: 'payment_type',
                name: 'payment_type'
            },
            {
                data: 'courier.courier_name',
                name: 'courier.courier_name'
            },
            {
                data: 'payment_amonut',
                name: 'payment_amonut'
            },
            {
                data: 'remarks',
                name: 'remarks'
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
            title: "Do you want to delete this ?",
            showDenyButton: true,
            confirmButtonText: "Save",
            denyButtonText: `Cancel`
        }).then((result) => {
            /* Read more about isConfirmed, isDenied below */
            if (result.isConfirmed) {

                // Assuming 'id' is properly defined before this code block
                var url = "{{ route('courier.destroy', ['courier' => ':id']) }}".replace(':id', id);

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