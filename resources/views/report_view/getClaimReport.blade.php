<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class="">Claim Report From <?php echo date('d-m-Y', strtotime($from_date)); ?> To <?php echo  date('d-m-Y', strtotime($to_date)); ?>
                </h5>
            </div>
            <div class="col-md-2">
               {!! Form::open(['url' =>'printExpenseReport','method' => 'post','role' => 'form','class'=>'form-horizontal']) !!}
                    <input type="hidden" name="from_date" value="<?php echo $from_date; ?>">
                    <input type="hidden" name="to_date" value="<?php echo $to_date; ?>">
                    <input type="hidden" name="supplier_id" value="<?php echo $supplier_id; ?>">
                    <button type="submit" style="float:right;" class="btn btn-success d-none" >Print</button>
              {!! Form::close() !!} 
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover" >

                <thead class="thead-light">
                    <tr>
                        <th>SL</th>
                        <th>Date</th>
                        <th>Supplir Name</th>
                        <th>Claim No</th>
                        <th>Details</th>
                        <th>Amount</th>
                        <th>Adjust Amount </th>
                        <th>Remarks</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalPaymentAmount = 0;
                        $totalAdjustAmount = 0;
                    @endphp
                    @foreach($result as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ \Carbon\Carbon::parse($item['adjusted_date'])->format('d-m-Y') }}</td>
                        <td>{{ $item['supplier']['supplier_name'] }}</td>
                        <td>{{ $item['claim_number'] }}</td>
                        <td>{{ $item['claim_details'] }}</td>
                        <td>{{ $item['claim_amount'] }}</td>
                        <td>{{ $item['adjusted_amount']}}</td>
                        <td>{{ $item['remarks'] }}</td>
                    </tr>
                    @php
                        $totalPaymentAmount += $item['claim_amount'];
                        $totalAdjustAmount += $item['adjusted_amount'];
                    @endphp
                    @endforeach
                </tbody>
               <tfoot>
                  <tr>
                     <th colspan="5" class="text-right">Total</th>
                     <th>{{ number_format($totalPaymentAmount, 2) }}</th>
                     <th>{{ number_format($totalAdjustAmount, 2) }}</th>
                     <th colspan="2"></th>
                  </tr>
               </tfoot>

                
            </table>


        </div>
    </div>
</div>
