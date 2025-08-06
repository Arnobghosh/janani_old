@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Staff Due List</h5>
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
                                <th>Staff</th>
                                <th>Amount</th>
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
            url: "{{ route('staffDueData') }}",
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
                data: 'on_transaction_date',
                name: 'on_transaction_date',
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
                data: 'staff.name',
                name: 'staff.name'
            },
            {
                data: 'debit',
                name: 'debit'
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

    $('body').on('click', '.tableDelete', function () {
    var id = $(this).data('id');

    Swal.fire({
        title: "Do you want to delete this memo?",
        showDenyButton: true,
        confirmButtonText: "Yes, Delete",
        denyButtonText: "Cancel"
    }).then((result) => {
        if (result.isConfirmed) {

            var url = "{{ route('staff-due.destroy', ':id') }}".replace(':id', id);

            $.ajax({
                url: url,
                type: 'DELETE',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    if (response.status === "success") {
                        Swal.fire(response.message, "", "success");
                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                    } else {
                        Swal.fire(response.message, "", "error");
                    }
                },
                error: function (xhr) {
                    console.error(xhr.responseText);
                    Swal.fire("Failed to delete record", "", "error");
                }
            });

        } else if (result.isDenied) {
            Swal.fire("Delete canceled", "", "info");
        }
    });
});

</script>


@endsection