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
                <h5 class="box-title">Full Cashbok</h5>
            </div>
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered w-100" >
                        <thead class="thead-light">
                            <tr>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th colspan="3"><center>Cash</center></th>
                                @foreach($all_bank as $bank)
                                    <th colspan="3">
                                        <center>
                                            {{ $bank->bank_name }}
                                            <br>
                                            {{ $bank->account_number }}
                                        </center>
                                    </th>
                                @endforeach
                            </tr>
                            <tr>
                                <th>SL</th>
                                <th>Date</th>
                                <th>Purpose</th>
                                <th>Debit</th>
                                <th>Credit</th>
                                <th>Balance</th>
                                @foreach($all_bank as $banks)
                                    <th>Debit</th>
                                    <th>Credit</th>
                                    <th>Balance</th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody>
                            <?php 
                                $sl         = 1 ; 
                                foreach ($result as $key=>$value) {
        
                            ?>
                                <tr>
                                    <td><?php echo $sl++ ; ?></td>
                                    <td><?php echo date("d-m-Y h:i a", strtotime($value->on_transaction_date)) ; ?></td>
                                    <td><?php echo $value->purpose ; ?></td>
                                    <td class="text-right">
                                    <?php 
                                        if($value->debit > 0){
                                            echo number_format($value->debit, 2) ;
                                        }else{
                                            echo "--";
                                        }
                                    ?>
                                    </td>
                                    <td class="text-right">
                                    <?php 
                                        if($value->credit > 0){
                                            echo number_format($value->credit, 2) ;
                                        }else{
                                            echo "--";
                                        }
                                    ?>
                                    </td>
                                    <td class="text-right">
                                        <?php 
                                            $cashbook_balance = App\Models\Cashbook::where('on_transaction_date', '<', $value->on_transaction_date)
                                            ->get() ;

                                            $total_earn = 0;
                                            $total_cost = 0;
                                            foreach($cashbook_balance as $cashbalance){
                                                $total_earn += $cashbalance->debit;
                                                $total_cost += $cashbalance->credit;
                                            }

                                            $previous_balance   = $total_earn - $total_cost ;
                                            $total_row_earn     = $value->debit - $value->credit ;
                                            $balance            = $previous_balance + $total_row_earn;

                                            if($value->bank_id == 0){
                                                echo number_format($balance, 2);
                                            }
                                            
                                        ?>
                                    </td>


                                    @foreach($all_bank as $bank_info)
                                        <td class="text-right">
                                        <?php 
                                            if($bank_info->id == $value->bank_id && $value->bank_debit > 0){
                                                echo number_format($value->bank_debit, 2) ;
                                            }else{
                                                echo "--";
                                            }
                                        ?>
                                        </td>
                                        <td class="text-right">
                                            <?php 
                                                if($bank_info->id == $value->bank_id && $value->bank_credit > 0){
                                                    echo number_format($value->bank_credit, 2) ;
                                                }else{
                                                    echo "--";
                                                }
                                            ?>
                                        </td>
                                        <td class="text-right">
                                            <?php 
                                                $cashbook_bank_balance = App\Models\Cashbook::where('on_transaction_date', '<', $value->on_transaction_date)
                                                ->where('bank_id', $bank_info->id)
                                                ->orderBy('on_transaction_date', 'asc')
                                                ->get() ;

                                                $total_bank_earn = 0;
                                                $total_bank_cost = 0;
                                                foreach($cashbook_bank_balance as $bankcashbookValue){
                                                    $total_bank_earn += $bankcashbookValue->bank_debit ? $bankcashbookValue->bank_debit : 0;
                                                    $total_bank_cost += $bankcashbookValue->bank_credit ? $bankcashbookValue->bank_credit : 0;
                                                }

                                                $previous_bank_balance   = $total_bank_earn - $total_bank_cost ;
                                                $total_row_bank_earn     = $value->bank_debit - $value->bank_credit ;
                                                $bank_balance            = $previous_bank_balance + $total_row_bank_earn ;
                                                
                                                if($value->bank_id != 0 && $bank_info->id == $value->bank_id){
                                                    echo number_format($bank_balance, 2);
                                                }else{
                                                    echo "--";
                                                }

                                            ?>
                                        </td>

                                    @endforeach

                                </tr>
                            <?php } ?>
                        </tbody> 

                    </table>
                </div>
            </div>
        </div>


    </div>
    <!-- END: Page content-->

@endsection