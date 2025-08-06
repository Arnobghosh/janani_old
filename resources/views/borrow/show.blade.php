@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Borrow Ledger</h5>
                <div>
                    <p>{{ $borrow->name }}</p>
                    <p>{{ $borrow->contact_number }}</p>
                </div>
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
                                <th>Balance</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($borrow_history as $value)
                            <tr> 
                                <td>{{ $value->id }}</td>
                                <td style="text-transform:capitalize;">{{ $value->user ? $value->user->name : '' }}</td>
                                <td  style="text-transform:capitalize;">{{ date("d-m-Y h:i A", strtotime($value->transaction_date)) }}</td>
                                <td style="text-transform:capitalize;">{{ $value->type }}</td>
                                <td style="text-transform:capitalize;">{{ $value->to_lend > 0 ? number_format($value->to_lend, 2) : '--' }}</td>
                                <td style="text-transform:capitalize;">{{ $value->back_amount > 0 ? number_format($value->back_amount, 2): '--' }}</td>
                                <td style="text-transform:capitalize;">
                                    <?php
                                        $result2 = \App\Models\BorrowHistory::where('transaction_date', '<', $value->transaction_date)
                                            ->where('borrow_id', $value->borrow_id)
                                            ->orderBy('transaction_date', 'asc')
                                            ->get() ;

                                        $total_deposit_amount = 0 ;
                                        $total_credit_amount  = 0;
                                        foreach($result2 as $llvalue){
                                            $total_deposit_amount   += $llvalue->to_lend;
                                            $total_credit_amount    += $llvalue->back_amount ;
                                        }

                                        $total_credit  = $value->back_amount+$total_credit_amount;
                                        $total_debit   = $total_deposit_amount+$value->to_lend;

                                        $balance = $total_debit - $total_credit;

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