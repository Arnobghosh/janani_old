@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">All Campaign</h5>
                <a class="btn btn-primary text-white btn-sm mb-2" type="button" data-toggle="modal"
                    data-target="#campaignInsert">Add Campaign</a>
            </div>
            <div class="card-body">
                <br>
                @include('components/alert')
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="dt-responsive">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Branch Name</th>
                                <th>Campaign Image</th>
                                <th>Campaign Name</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                {{-- <th>Discount Type</th>
                            <th>Discount Amount</th> --}}
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($campaigns as $value)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $value->branch->name }}</td>
                                    <td>
                                        <img src="{{ asset('image/campaign') }}/{{ $value->img }}" alt="campaign Image"
                                            width="80" height="80">
                                    </td>
                                    <td style="text-transform:capitalize;">{{ $value->campaign_name }}
                                    </td>
                                    <td style="text-transform:capitalize;">
                                        {{ date('d-M-Y H:i:s A', strtotime($value->start_date)) }}
                                    </td>
                                    <td style="text-transform:capitalize;">
                                        {{ date('d-M-Y H:i:s A', strtotime($value->end_date)) }}</td>
                                    {{-- <td style="text-transform:capitalize;">{{ $value->discount_type }}</td>
                                                    <td style="text-transform:capitalize;">{{ $value->discount_amount }}</td> --}}
                                    <td>
                                        <label class="ui-switch switch-solid switch-success"><input type="checkbox"
                                                onchange="changestatus(event, <?php echo $value->id; ?>)"
                                                <?php if ($value->status == 1) {
                                                    echo 'checked';
                                                } else {
                                                    echo '';
                                                } ?>><span></span></label>
                                    </td>
                                    <td class="serial_list">
                                        {{-- @can('edit campaign') --}}


                                        <a href="{{ route('addChampaignProduct', $value->id) }}"
                                            class="btn btn-primary btn-sm tableEdit text-white">
                                            Add Product
                                        </a>

                                        <a data-toggle="modal" data-target="#viewCampaign{{ $value->id }}"
                                            class="btn btn-primary btn-sm tableEdit text-white">
                                            <i class="fa fa-eye"></i>
                                        </a>


                                        @include('modal.campaginview')

                                        <!-- Edit Button -->
                                        <a data-toggle="modal" data-target="#campaignEdit{{ $value->id }}"
                                            class="btn btn-info btn-sm tableEdit text-white">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        {{-- @endcan --}}

                                        {{-- @can('delete campaign') --}}


                                        <a onclick="confirmDelete(event, {{ $value->id }})" href="javascript:void(0)"
                                            class="btn btn-danger btn-sm">
                                            <i class="fa fa-trash"></i>
                                        </a>

                                        <!-- Delete form -->
                                        <form id="delete-form-{{ $value->id }}"
                                            action="{{ route('campaign.destroy', $value->id) }}" method="POST"
                                            style="display: none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>


                                    </td>
                                </tr>
                                @include('modal.campaignedit')
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


    </div>

    <!-- Add Campaign Modal -->
    <div class="modal fade" id="campaignInsert" tabindex="-1" role="dialog" aria-labelledby="campaignInsertTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="campaignInsertTitle">Add Campaign</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form action="{{ route('campaign.store') }}" enctype="multipart/form-data" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Select Branch<span style="color: red;">*</span></label>
                                    <select class="form-control select2_demo" id="branch_id" name="branch_id" required>
                                        <option value="">Select an option</option>
                                        @foreach ($all_branch as $branch)
                                            <option value="{{ $branch->id }}"
                                                {{ Auth::user()->branch_id == $branch->id ? 'selected readonly' : '' }}>
                                                {{ $branch->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="form-group">
                                    <label>Campaign Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="campaign_name"
                                        placeholder="Enter Campaign Name" required>
                                    @error('campaign_name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6 col-12">
                                <div class="form-group">
                                    <label>Campaign Image</label>
                                    <input type="file" class="form-control" name="img">
                                    @error('img')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6 col-12">
                                <div class="form-group">
                                    <label>Start Date <span class="text-danger">*</span></label>
                                    <input type="datetime-local" class="form-control" name="start_date"
                                        value="{{ now()->format('Y-m-d\TH:i') }}" required>
                                    @error('start_date')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6 col-12">
                                <div class="form-group">
                                    <label>End Date <span class="text-danger">*</span></label>
                                    <input type="datetime-local" class="form-control" name="end_date"
                                        value="{{ now()->format('Y-m-d\TH:i') }}" required>
                                    @error('end_date')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6 col-12">
                                <div class="form-group">
                                    <label>Status <span class="text-danger">*</span></label>
                                    <select class="form-control" name="status" required>
                                        <option value="">Select Status</option>
                                        <option value="1" selected>Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                    @error('status')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>

            </div>
        </div>
    </div>


    <!-- END: Page content-->
@endsection
@section('script')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            flatpickr("#datetimepicker_1", {
                enableTime: true,
                dateFormat: "Y-m-d H:i",
            });

            flatpickr("#datetimepicker_2", {
                enableTime: true,
                dateFormat: "Y-m-d H:i",
            });
        });


        function confirmDelete(event, valueId) {
            event.preventDefault(); // Prevent the default action

            let confirmation = confirm("Are you sure you want to delete this item? This action cannot be undone.");

            if (confirmation) {
                document.getElementById("delete-form-" + valueId).submit();
            }
        }
    </script>

    <script>
        function changestatus(event, id) {
            event.preventDefault();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            // alert();
            $.ajax({
                'url': "{{ route('campaignStatusCange') }}",
                'type': 'get',
                'dataType': 'text',
                data: {
                    id: id
                },
                success: function(data) {
                    toastr.success('Status Change Successfully', {
                        positionClass: 'toast-bottom-full-width',
                    });
                    setTimeout(function() {
                        location.reload();
                    }, 3000);
                    return false;
                }
            });
        }
    </script>
@endsection
