<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h5 class="box-title" class="">Due Customer List</h5>
            </div>
            <div class="col-md-2">
               {!! Form::open(['url' =>'printduecustomer','method' => 'post','role' => 'form','class'=>'form-horizontal']) !!}
                    <input type="hidden" name="type" value="<?php echo $type; ?>">
                    <button type="submit" style="float:right;" class="btn btn-success d-none" >Print</button>
              {!! Form::close() !!} 
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover" >

                <thead class="thead-light">
                    <tr>
                        <th>SL</th>
                        <th>Name</th>
                        <th>Mobile</th>
                        <th>Address</th>
                        <th>Due</th>
                        <th>Type</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $total_due_amount = 0;
                    @endphp
                    @foreach($result as $key => $value)
                    <tr>
                        <td style="text-transform:capitalize;">{{ $key+1 }}</td>
                        <td style="text-transform:capitalize;">{{ $value->full_name }}</td>
                        <td style="text-transform:capitalize;">{{ $value->mobile }}</td>
                        <td style="text-transform:capitalize;">{{ $value->address }}</td>
                        <td style="text-transform:capitalize;">{{ number_format($value->due_amount, 2) }}</td>
                        <td>
                            @if($value->type == 1)
                                <span class="badge badge-success">Offline</span>
                            @else
                                <span class="badge badge-warning">Online</span>
                            @endif
                        </td>
                    </tr>
                    @php
                        $total_due_amount += $value->due_amount;
                    @endphp
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4">Total</th>
                        <th>{{ number_format($total_due_amount, 2) }}</th>
                        <th></th>
                    </tr>
                </tfoot>
                

            </table>


        </div>
    </div>
</div>
