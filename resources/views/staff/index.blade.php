@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="box-title">Staff</h5>
                        <a href="{{ url('staff/create') }}" class="btn btn-primary btn-sm mb-10">Add New Staff</a>
                    </div>
                    <div class="px-3 mt-2">
                        @include('components.alert')
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="dt-scroll-horizonal" style="width:100%">
                                <thead>
                                    <tr>
                                        <td>S/L</td>
                                        <th>Branch</th>
                                        <td>Image</td>
                                        <td>Name</td>
                                        <td>Mobile Number</td>
                                        <td>Salary Amount</td>
                                        <td>Balance</td>
                                        <td>Status</td>
                                        <td>Join Date</td>
                                        <td>Action</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $staff)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $staff->branch->name }}</td>
                                            <td>
                                                @if ($staff->img)
                                                    <img src="{{ asset('image/staff') }}/{{ $staff->img }}"
                                                        alt="staff Image" width="50" height="50">
                                                @endif
                                            </td>
                                            <td>{{ $staff->name }}</td>
                                            <td>{{ $staff->number }}</td>
                                            <td>{{ $staff->salary_amount }}</td>
                                            <td>{{ $staff->balance }}</td>
                                            <td>
                                                @if ($staff->status == '1')
                                                    <span class="badge bg-primary text-white">Active</span>
                                                @else
                                                    <span class="badge bg-danger text-white">Inactive</span>
                                                @endif
                                            </td>
                                            <td>{{ $staff->join_date }}</td>
                                            <td>
                                                <div class="btn btn-group d-flex" style="gap: 6px;" role="group">
                                                    <a href="{{ url('staff/' . $staff->id . '/details') }}"
                                                        class="btn btn-primary btn-sm "><i class="fa fa-eye"></i></a>

                                                    <a href="{{ url('staff/' . $staff->id . '/ledger') }}"
                                                        class="btn btn-success btn-sm "><i class="fa fa-book"></i></a>

                                                    <a href="{{ url('staff/' . $staff->id . '/edit') }}"
                                                        class="btn btn-info btn-sm tableEdit"><i class="fa fa-edit"></i></a>

                                                    <a type="button" onclick="confirmDelete(event, {{ $staff->id }})"
                                                        href="javascript:void(0)" class="btn btn-danger btn-sm tableEdit"><i
                                                            class="fa fa-trash"></i></a>
                                                </div>
                                                <!-- Delete form -->
                                                <form id="delete-form-{{ $staff->id }}"
                                                    action="{{ route('staff.destroy', $staff->id) }}" method="POST"
                                                    style="display: none;">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div><!-- END: Page content-->
@endsection
@section('script')
    <script>
        $('#dt-scroll-horizonal').DataTable({
            processing: true,
            responsive: true,
        });

        function confirmDelete(event, staffId) {
            event.preventDefault();

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {

                if (result.value) {
                    $("#delete-form-" + staffId).submit();
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    // The user clicked the cancel button or dismissed the dialog by other means
                    console.log('User cancelled deletion');
                }
            });
        }
    </script>
@endsection
