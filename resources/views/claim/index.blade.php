@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Claim List</h5>
                <a href="{{ route('claim.create') }}" class="btn btn-primary btn-sm mb-10">Add New</a>
            </div>
            <div class="card-body">
                <br>
                @include('components/alert')
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="dt-responsive">
                        <thead class="thead-light">
                            <tr>
                                <th>{{ __('Sl') }}</th>
                                <th>{{ __('Adjusted Date') }}</th>
                                <th>{{ __('Manufacturer') }}</th>
                                <th>{{ __('Claim Details') }}</th>
                                <th>{{ __('Claim Amount') }}</th>
                                <th>{{ __('Adjust Amount') }}</th>
                                <th>{{ __('Due Amount') }}</th>
                                <th>{{ __('Remarks') }}</th>
                                <th>Status</th>
                                <th>{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $key => $value)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ date('d F y', strtotime($value->adjusted_date)) }}</td>
                                    {{-- <td>{{ date('d F y', strtotime($value->created_at)) }}</td> --}}
                                    <td>{{ $value->supplier->supplier_name ?? '' }}</td>
                                    <td>{{ $value->claim_details }}</td>
                                    <td>{{ $value->claim_amount }}</td>
                                    <td>{{ $value->adjusted_amount }}</td>
                                    <td>{{ number_format($value->claim_amount - $value->adjusted_amount, 2) }}</td>
                                    <td>{{ $value->remarks }}</td>
                                    <td>
                                        @if ($value->status == 1)
                                            <span class="badge badge-primary bg-primary">Approved</span>
                                        @else
                                            <span class="badge bg-danger text-white">Pending</span>
                                        @endif
                                   <td>
                                       <div class="btn-group" role="group" aria-label="Action Buttons">
                                          <a href="{{ route('claim.edit', $value->id) }}" class="btn btn-success btn-sm">
                                                {{ __('Edit') }}
                                          </a>

                                          <a href="{{ route('claim.show', $value->id) }}" class="btn btn-primary btn-sm">
                                                {{ __('View') }}
                                          </a>

                                          {{-- @if ($value->status != 1)
                                                <form action="{{ route('claim.destroy', $value->id) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure to delete it?') }}');">
                                                   @csrf
                                                   @method('DELETE')
                                                   <button type="submit" class="btn btn-danger btn-sm">
                                                      {{ __('Delete') }}
                                                   </button>
                                                </form>
                                          @endif --}}
                                       </div>
                                    </td>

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
