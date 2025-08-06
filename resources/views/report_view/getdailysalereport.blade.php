<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class="">Daily Sale Report From <?php echo date('d-m-Y', strtotime($from_date)); ?> To <?php echo date('d-m-Y', strtotime($to_date)); ?>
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
                <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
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
                        <th>Invoice</th>
                        <th>M.Invoice</th>
                        <th>Staff</th>
                        <th>Mobile</th>
                        <th>Address</th>
                        <th>Total Amount</th>
                        <th>Discount</th>
                        <th>Quantity</th>
                        <th>Collection</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalAmount = 0;
                        $totalDiscount = 0;
                        $totalQuantity = 0;
                        $totalCollection = 0;
                    @endphp

                    @foreach ($result as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ \Carbon\Carbon::parse($item['on_sale_date'])->format('d-m-Y h:i A') }}</td>
                            <td>{{ $item['invoice'] }}</td>
                            <td>{{ $item['manual_invoice'] }}</td>
                            <td>{{ $item['staff']['name'] ?? "" }}</td>
                            <td>{{ $item['staff']['number'] }}</td>
                            <td>{{ $item['staff']['present_address'] ?? "" }}</td>
                            <td>{{ $item['total_amount'] ?? "--" }}</td>
                            <td>{{ $item['total_discount'] ?? "--" }}</td>
                            <td>{{ number_format($item['total_quantity']) }}</td>
                            <td>{{ $item['collection_amount'] ?? "--" }}</td>
                        </tr>

                        @php
                            $totalAmount += $item['total_amount'];
                            $totalDiscount += $item['total_discount'];
                            $totalQuantity += $item['total_quantity'];
                            $totalCollection += $item['collection_amount'];
                        @endphp
                    @endforeach

                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="7"><strong>Total:</strong></td>
                        <td><strong>{{ number_format($totalAmount, 4) }}</strong></td>
                        <td><strong>{{ number_format($totalDiscount, 4) }}</strong></td>
                        <td><strong>{{ $totalQuantity }}</strong></td>
                        <td><strong>{{ number_format($totalCollection, 4) }}</strong></td>
                    </tr>
                </tfoot>
            </table>


        </div>
    </div>
</div>
<script>
    $('#dt-responsive').DataTable({
        
        responsive: true,
        dom: 'Blfrtip',  // Enable buttons
        buttons: [
            { extend: 'copy', className: 'btn btn-secondary' },
            { extend: 'csv', className: 'btn btn-info' },
            { extend: 'excel', className: 'btn btn-success' },
            { extend: 'pdf', className: 'btn btn-danger' },
            { extend: 'print', className: 'btn btn-primary' }
        ],
        lengthMenu: [
            [25, 100, 500, 1000, 2000, -1], // Values
            [25, 100, 500, 1000, 2000, 'All'] // Display labels
        ],
    });
</script>