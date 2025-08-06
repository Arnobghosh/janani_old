<div class="card">
    <div class="card-body">

        {{-- Statement Header --}}
        <div class="row mb-4">
            <div class="col-md-12 text-center">
                <h4 class="mb-0">Daily Summary Report</h4>
                <small>
                    <strong>Period:</strong> {{ date('d-m-Y', strtotime($from_date)) }} to
                    {{ date('d-m-Y', strtotime($to_date)) }}
                </small>
            </div>
        </div>

        {{-- Opening Balance --}}
        <div class="row mb-3">
            <div class="col-md-12">
                <h5><strong>Opening Balance:</strong> {{ number_format($opening, 2) }}</h5>
            </div>
        </div>

        <div class="row">
            {{-- Debit Transactions --}}
            <div class="col-md-6">
                <h5>Debit Transactions</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Date</th>
                                <th>Bank</th>
                                <th>Purpose</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($debit_datas as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ \Carbon\Carbon::parse($item->on_transaction_date)->format('d-m-Y h:i A') }}
                                    </td>
                                    <td>{{ $item->bank->bank_name }}</td>
                                    <td style="text-transform:capitalize;">
                                        {{ $item->purpose }}
                                        @if ($item->remarks)
                                            <br><small><i>{{ $item->remarks }}</i></small>
                                        @endif
                                    </td>
                                    <td class="text-end">{{ number_format($item->debit, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-end">Total</th>
                                <th class="text-end">{{ number_format($debit_datas->sum('debit'), 2) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- Credit Transactions --}}
            <div class="col-md-6">
                <h5>Credit Transactions</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-sm">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Date</th>
                                <th>Bank</th>
                                <th>Purpose</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($credit_datas as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ \Carbon\Carbon::parse($item->on_transaction_date)->format('d-m-Y h:i A') }}
                                    </td>
                                    <td>{{ $item->bank->bank_name }}</td>
                                    <td style="text-transform:capitalize;">
                                        {{ $item->purpose }}
                                        @if ($item->remarks)
                                            <br><small><i>{{ $item->remarks }}</i></small>
                                        @endif
                                    </td>
                                    <td class="text-end">{{ number_format($item->credit, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-end">Total</th>
                                <th class="text-end">{{ number_format($credit_datas->sum('credit'), 2) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        {{-- Closing Balance --}}
        <div class="row mt-4">
            <div class="col-md-12">
                <h5>
                    <strong>Closing Balance:</strong>
                    {{ number_format($opening + $debit_datas->sum('debit') - $credit_datas->sum('credit'), 2) }}
                </h5>
            </div>
        </div>
    </div>
</div>
