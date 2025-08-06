@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Branch Statement</h5>
            </div>
            <div class="card-body">
                <div class="form-row">
                    <div class="form-group col-md-2">
                        <label for="date">Date</label>
                        <input type="text" class="form-control datetimepicker_5" id="date" name="date"
                            placeholder="Select Date" autocomplete="off">
                    </div>
                    <div class="form-group col-md-2">
                        <label for="todate">To Date</label>
                        <input type="text" class="form-control datetimepicker_5" id="todate" name="todate"
                            placeholder="Select To Date" autocomplete="off">
                    </div>
                    <div class="form-group col-md-3">
                        <label for="invoice">Invoice</label>
                        <input type="text" class="form-control" id="invoice" name="invoice"
                            placeholder="Enter Invoice Number">
                    </div>
                    <div class="form-group col-md-3">
                        <label for="branch">Branch</label>
                        <select class="form-control" id="branch" name="branch_id">
                            <option value="">Select Branch</option>
                            @foreach ($frenchisess as $frenchises)
                                <option value="{{ $frenchises->id }}">{{ $frenchises->branch_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group col-md-2 mt-4 pt-1">
                        <button type="submit" class="btn btn-primary form-control" id="search">Search
                            Stataement</button>
                    </div>
                </div>

                <br>
                @include('components/alert')
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="stock_transfer_table">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Created By</th>
                                <th>Date</th>
                                <th>Branch</th>
                                <th>To Branch</th>
                                <th>Invoice</th>
                                <th>Naration</th>
                                <th>Debit</th>
                                <th>Credit</th>
                                <th>Balance</th>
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
        $("#search").click(function(e) {
            var branch_id = $("[name=branch_id] :selected").val();
            var invoice = $("#invoice").val();
            var date = $("#date").val();
            var todate = $("#todate").val();

            var data = [
                branch_id,
                invoice,
                date,
                todate,
            ]

            // if ((branch_id == '' || branch_id == undefined) && invoice == '' || invoice == undefined) {
            //     Swal.fire({
            //         title: "Sorry!",
            //         text: `Please Select Branch or Input Invoice No`,
            //         icon: "error"
            //     });
            //     $(this).val('');
            //     $("#branch_id").focus();
            //     return false;
            // }


            $('#stock_transfer_table').DataTable({
                processing: true,
                responsive: true,
                serverSide: true,
                destroy: true,
                ajax: {
                    url: "{{ route('branch.getstatement') }}",
                    type: 'get',
                    data: function(d) {
                        d.branch_id = branch_id;
                        d.invoice = invoice;
                        d.date = date;
                        d.todate = todate;
                    },
                    cache: false,
                },
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'user.name',
                        name: 'user.name'
                    },
                    {
                        data: 'transaction_date',
                        name: 'transaction_date',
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
                            var formattedDateTime = formattedDate + ' ' + hours + ':' + minutes +
                                ' ' +
                                ampm; // Example: 20-03-2024 03:30 PM
                            return formattedDate;
                        }
                    },
                    {
                        data: 'branch.branch_name',
                        name: 'branch.branch_name'
                    },
                    {
                        data: 'transfer_branch.branch_name',
                        name: 'transfer_branch.branch_name'
                    },
                    {
                        data: 'voucher_no',
                        name: 'voucher_no'
                    },
                    {
                        data: 'naration',
                        name: 'naration'
                    },

                    {
                        data: 'debit',
                        name: 'debit',
                        render: function(data) {
                            return parseFloat(data).toFixed(2); // Format to 2 decimal places
                        }
                    },
                    {
                        data: 'credit',
                        name: 'credit',
                        render: function(data) {
                            return parseFloat(data).toFixed(2); // Format to 2 decimal places
                        }
                    },
                    {
                        data: 'balance',
                        name: 'balance',
                        render: function(data) {
                            return parseFloat(data).toFixed(2); // Format to 2 decimal places
                        }
                    }
                ]

            });


        });
    </script>
@endsection
