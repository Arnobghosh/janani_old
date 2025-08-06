@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Customer List</h5>
                <div>
                    <a href="{{ route('customer.create') }}" class="btn btn-primary btn-sm mb-10">Add Customer</a>
                    <a href="{{ route('customer.import') }}" class="btn btn-danger btn-sm mb-10 d-none">Import Customer</a>
                </div>
            </div>
            <div class="card-body">
                <br>
                @include('components/alert')
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="dt-customers">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Date</th>
                                <th>Branch</th>
                                <th>Add By</th>
                                <th>Name</th>
                                <th>Mobile Number</th>
                                <th>Address</th>
                                <th>Due</th>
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
        var table = $('#dt-customers').DataTable({
            processing: true,
            responsive: true,
            serverSide: true,
            destroy: true,
            ajax: {
                url: "{{ route('customer.index') }}",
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
                    data: 'created_at',
                    name: 'created_at',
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
                        var formattedDateTime = formattedDate + ' ' + hours + ':' + minutes + ' ' +
                            ampm; // Example: 20-03-2024 03:30 PM
                        return formattedDateTime;
                    }
                },
                {
                    data: 'branch.name',
                    name: 'branch.name'
                },
                {
                    data: 'added_by',
                    name: 'added_by'
                },
                {
                    data: 'full_name',
                    name: 'full_name'
                },
                {
                    data: 'mobile',
                    name: 'mobile'
                },
                {
                    data: 'address',
                    name: 'address'
                },
                {
                    data: 'due_amount',
                    name: 'due_amount',
                    render: function(data, type, row) {
                        let amount = parseFloat(data);
                        return isNaN(amount) ? '0.00' : amount.toFixed(2);
                    }
                },
                {
                    data: 'action',
                    name: 'action',
                    className: 'text-center'
                }
            ],
            lengthMenu: [
                [25, 100, 500, 1000, 2000, -1], // Values
                [25, 100, 500, 1000, 2000, 'All'] // Display labels
            ],
            pageLength: 25, // Default page length

        });


        $('body').on('click', '.tableDelete', function() {

            var id = $(this).data('id');

            Swal.fire({
                title: "Do you want to delete this ?",
                showDenyButton: true,
                confirmButtonText: "Save",
                denyButtonText: `Cancel`,
                icon: 'warning',
            }).then((result) => {
                /* Read more about isConfirmed, isDenied below */
                if (result.isConfirmed) {

                    // Assuming 'id' is properly defined before this code block
                    var url = "{{ route('customer.destroy', ['customer' => ':id']) }}".replace(':id', id);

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
