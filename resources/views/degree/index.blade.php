@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="box-title">Designation</h5>
                        <a href="{{ url('designation/create') }}" class="btn btn-primary btn-sm mb-10">Add New</a>
                    </div>
                    <div class="px-3 mt-2">
                        @include('components.alert')
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered w-100" id="dt-responsive">
                                <thead>
                                    <tr>
                                        <td>SL</td>
                                        <td>Branch</td>
                                        <td>Designation</td>
                                        <td>Status</td>
                                        <td>Action</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $designation)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $designation->branch->name }}</td>
                                            <td>{{ $designation->name }}</td>
                                            <td>
                                                @if ($designation->status == 0)
                                                    <span class="badge badge-danger">{{ 'Inactive' }}</span>
                                                @else
                                                    <span class="badge badge-primary">{{ 'Active' }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn btn-group" role="group">

                                                    <a href="{{ url('designation/' . $designation->id . '/edit') }}"
                                                        class="btn btn-info btn-sm tableEdit"><i class="fa fa-edit"></i>
                                                    </a>

                                                    <a type="button" onclick="confirmDelete(event, {{ $designation->id }})"
                                                        href="javascript:void(0)" class="btn btn-danger btn-sm tableEdit"><i
                                                            class="fa fa-trash"></i>
                                                    </a>
                                                </div>
                                                <!-- Delete form -->
                                                <form id="delete-form-{{ $designation->id }}"
                                                    action="{{ route('designation.destroy', $designation->id) }}"
                                                    method="POST" style="display: none;">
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

        function confirmDelete(event, designationId) {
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
                    $("#delete-form-" + designationId).submit();
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    // The user clicked the cancel button or dismissed the dialog by other means
                    console.log('User cancelled deletion');
                }
            });
        }
    </script>
@endsection
