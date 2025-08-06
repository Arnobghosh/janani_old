<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class="">Daily Sale Campaign Discount Report From <?php echo date('d-m-Y', strtotime($from_date)); ?> To
                    <?php echo date('d-m-Y', strtotime($to_date)); ?>
                </h5>
            </div>
            <div class="col-md-2">
                {!! Form::open([
                    'url' => 'printExpenseReport',
                    'method' => 'post',
                    'role' => 'form',
                    'class' => 'form-horizontal',
                ]) !!}
                <input type="hidden" name="from_date" value="<?php echo $from_date; ?>">
                <input type="hidden" name="to_date" value="<?php echo $to_date; ?>">
                <input type="hidden" name="staff_id" value="<?php echo $staff_id; ?>">
                <button type="submit" style="float:right;" class="btn btn-success d-none">Print</button>
                {!! Form::close() !!}
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover" id="dt-responsive">
                <thead class="thead-light">
                    <tr>
                        <th>SL</th>
                        <th>Date</th>
                        <th>Branch</th>
                        <th>Invoice</th>
                        <th>M.Invoice</th>
                        <th>Staff</th>
                        <th>Campaign Discount Amount</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalCamDis = 0;
                    @endphp

                    @foreach ($result as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ \Carbon\Carbon::parse($item['on_sale_date'])->format('d-m-Y h:i A') }}</td>
                            <td>{{ $item['branch']->name ?? '' }}</td>
                            <td>{{ $item['invoice'] }}</td>
                            <td>{{ $item['manual_invoice'] }}</td>
                            <td>{{ $item['staff']['name'] ?? '' }}</td>
                            <td>{{ $item['campaign_discount'] ?? '--' }}</td>
                        </tr>

                        @php
                            $totalCamDis += $item['campaign_discount'];
                        @endphp
                    @endforeach

                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6"><strong>Total:</strong></td>
                        <td><strong>{{ number_format($totalCamDis, 4) }}</strong></td>
                    </tr>
                </tfoot>
            </table>


        </div>
    </div>
</div>
<script>
    $('#dt-responsive').DataTable({

        responsive: true,
        dom: 'Blfrtip', // Enable buttons
        buttons: [{
                extend: 'copy',
                className: 'btn btn-secondary'
            },
            {
                extend: 'csv',
                className: 'btn btn-info'
            },
            {
                extend: 'excel',
                className: 'btn btn-success'
            },
            {
                extend: 'pdf',
                className: 'btn btn-danger'
            },
            {
                extend: 'print',
                className: 'btn btn-primary'
            }
        ],
        lengthMenu: [
            [25, 100, 500, 1000, 2000, -1], // Values
            [25, 100, 500, 1000, 2000, 'All'] // Display labels
        ],
    });
</script>
