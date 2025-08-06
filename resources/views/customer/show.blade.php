@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->

    <style>
        .table td{
            padding: 0.50rem;
            vertical-align: middle!important;
        }
    </style>

    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Customer Full Ledger</h5>
                <a href="{{ route('customer.printledger', $customer_info->id) }}" class="btn btn-success btn-sm">Print</a>
            </div>
            <div class="card-body">
                <br>
                @include('components/alert')
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="dt-responsives">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Add By</th>
                                <th>Date</th>
                                <th>Invoice</th>
                                <th>Memo Number</th>
                                <th>Purpose</th>
                                <th>Debit</th>
                                <th>Credit</th>
                                <th>Discount</th>
                                <th>Balnace</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach($customer_ledger as $value)

                            <tr>
                                <td >{{ $value->id }}</td>
                                <td  style="text-transform:capitalize;">{{ $value->added_by ? $value->added_by->name : '' }}</td>
                                <td   style="text-transform:capitalize;">{{ date("d-m-Y h:i A", strtotime($value->on_transaction_date)) }}</td>
                                <td  style="text-transform:capitalize;">{{ $value->sale ? $value->sale->invoice : '' }} </td>
                                <td  style="text-transform:capitalize;"></td>
                                <td style="text-transform:capitalize;">{{ $value->purpose }}</td>
                                <td style="text-transform:capitalize;">{{ $value->debit ? number_format($value->debit, 2) : '--' }}</td>
                                <td style="text-transform:capitalize;">
                                    {{ $value->credit ? number_format($value->credit, 2) : '--' }}
                                </td>
                                <td style="text-transform:capitalize;">
                                    {{ $value->discount ? number_format($value->discount, 2) : '--' }}
                                </td>
                                <td  style="text-transform:capitalize;">
                                    <?php
                                        // $result2 = \App\Models\CustomerLedger::where('on_transaction_date', '<', $value->on_transaction_date)
                                        //     ->where('customer_id', $value->customer_id)
                                        //     ->orderBy('on_transaction_date', 'asc')
                                        //     ->get() ;

                                        // $total_deposit_amount = 0 ;
                                        // $total_credit_amount  = 0;
                                        // foreach($result2 as $llvalue){
                                        //     $total_deposit_amount   += $llvalue->debit ;
                                        //     $total_credit_amount  += $llvalue->credit+$llvalue->discount ;
                                        // }

                                        // $total_credit  = $value->credit+$total_credit_amount+$value->discount;
                                        // $total_debit   = $total_deposit_amount + $value->debit;
                                        // $balance       = $total_debit - $total_credit;

                                        // echo number_format($balance, 2);
                                        
                                        
                                    ?>
                                    
                                    <?php
                                        $result2 = \App\Models\CustomerLedger::where('on_transaction_date', '<', $value->on_transaction_date)
                                            ->where('customer_id', $value->customer_id)
                                            ->orderBy('on_transaction_date', 'asc')
                                            ->get() ;
        
                                        $total_deposit_amount = 0 ;
                                        $total_credit_amount  = 0;
                                        foreach($result2 as $llvalue){
                                            $total_deposit_amount   += $llvalue->debit ;
                                            $total_credit_amount  += $llvalue->credit+$llvalue->discount ;
                                        }
        
                                        $total_credit  = $value->credit+$total_credit_amount+$value->discount;
                                        $total_debit   = $total_deposit_amount + $value->debit;
                                        $balance       = $total_debit - $total_credit;
        
                                        echo number_format($balance, 2);
                                    ?>
                                </td>
                                <td  style="text-transform:capitalize;">{{ $value->remarks }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


    </div>
    <!-- END: Page content-->

@endsection
@section('js')
<script>
    $(document).ready(function() {
        $('#dt-responsives').DataTable({
            "ordering": false  // Disable sorting entirely
        });
    });

</script>
@endsection
