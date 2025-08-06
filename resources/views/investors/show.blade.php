@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Invest Ledger</h5>
            </div>
            <div class="card-body">
                <br>
                @include('components/alert')
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="dt-responsive">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Add By</th>
                                <th>Date</th>
                                <th>Purpose</th>
                                <th>Debit</th>
                                <th>Credit</th>
                                <th>Profit</th>
                                <th>Balance</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ledger as $value)
                            <tr> 
                                <td>{{ $value->id }}</td>
                                <td style="text-transform:capitalize;">{{ $value->added_by ? $value->added_by->name : '' }}</td>
                                <td  style="text-transform:capitalize;">{{ date("d-m-Y h:i A", strtotime($value->on_invest_date)) }}</td>
                                <td style="text-transform:capitalize;">{{ $value->purpose }}</td>
                                <td style="text-transform:capitalize;">{{ $value->debit ? number_format($value->debit, 2) : '--' }}</td>
                                <td style="text-transform:capitalize;">{{ $value->credit ? ($value->type == 0 ? '--' : number_format($value->credit, 2)) : '--' }}
                                </td>
                                <td style="text-transform:capitalize;">{{ $value->profit_amount ? number_format($value->profit_amount, 2) : '--' }}</td>
                                <td style="text-transform:capitalize;">
                                    <?php
                                        $result2 = \App\Models\InvestorLedger::where('on_invest_date', '<', $value->on_invest_date)
                                            ->where('investor_id', $value->investor_id)
                                            ->orderBy('on_invest_date', 'asc')
                                            ->get() ;

                                        $total_deposit_amount = 0 ;
                                        $total_credit_amount  = 0;
                                        foreach($result2 as $llvalue){
                                            $total_deposit_amount   += $llvalue->debit;
                                            $total_credit_amount    += $llvalue->credit ;
                                        }

                                        $total_credit  = $value->credit+$total_credit_amount;
                                        $total_debit   = $total_deposit_amount+$value->debit;

                                        $balance = $total_credit - $total_debit;

                                        echo number_format($balance, 2);
                                    ?>    
                                </td>
                                <td style="text-transform:capitalize;">{{ $value->remarks }}</td>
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