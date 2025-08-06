@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Staff Full Ledger</h5>
                <a href="{{ route('staff.printledger', $staff->id) }}" class="btn btn-success btn-sm">Print</a>
            </div>
            <div class="card-body">
                <br>
                @include('components/alert')
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="dt-responsives">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Date</th>
                                <th>Invoice</th>
                                <th>Memo Number</th>
                                {{-- <th>Purpose</th> --}}
                                <th>Debit</th>
                                <th>Credit</th>
                                <th>Discount</th>
                                <th>Balance</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($staff_ledger as $key => $value)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td style="text-transform:capitalize;">
                                        {{ date('d-m-Y h:i A', strtotime($value->on_transaction_date)) }}</td>
                                    <td style="text-transform:capitalize;">
                                        {{ $value->sale ? $value->sale->invoice : '' }} -
                                        {{ $value->sale ? $value->sale->manual_invoice : '' }}</td>
                                    <td style="text-transform:capitalize;">
                                        {{ $value->collection ? $value->collection->memo_no : '' }} -
                                        {{ $value->collection ? $value->collection->manual_memo : '' }}</td>
                                    {{-- <td style="text-transform:capitalize;">{{ $value->purpose }}</td> --}}
                                    <td style="text-transform:capitalize;">
                                        {{ $value->debit ? number_format($value->debit, 2) : '--' }}</td>
                                    <td style="text-transform:capitalize;">
                                        {{ $value->credit ? ($value->type == 0 ? '--' : number_format($value->credit, 2)) : '--' }}
                                    </td>
                                    <td style="text-transform:capitalize;">
                                        {{ $value->discount ? number_format($value->discount, 2) : '--' }}</td>
                                    <td style="text-transform:capitalize;">
                                        <?php
                                        $result2 = \App\Models\StaffLedger::where('on_transaction_date', '<', $value->on_transaction_date)->where('staff_id', $value->staff_id)->orderBy('on_transaction_date', 'asc')->get();
                                        
                                        $total_deposit_amount = 0;
                                        $total_credit_amount = 0;
                                        foreach ($result2 as $llvalue) {
                                            $total_deposit_amount += $llvalue->debit + $llvalue->discount;
                                            $total_credit_amount += $llvalue->credit;
                                        }
                                        
                                        $total_credit = $value->credit + $total_credit_amount;
                                        $total_debit = $total_deposit_amount + $value->discount + $value->debit;
                                        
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
@section('script')
    <script>
        $(document).ready(function() {
            $('#dt-responsives').DataTable({
                responsive: true,
                pageLength: 20, // Default to show 20 rows
                lengthMenu: [
                    [20, 50, 100, 200, -1],
                    [20, 50, 100, 200, "All"]
                ]
            });
        });
    </script>
@endsection
