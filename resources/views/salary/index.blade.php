@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="box-title">Salary</h5>
                        <a href="{{ url('salary/create') }}" class="btn btn-primary btn-sm mb-10">Add New</a>
                    </div>
                    <div class="px-3 mt-2">
                        @include('components.alert')
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered w-100" id="dt-responsive">
                                <thead>
                                    <tr>
                                        <td>S/L</td>
                                        <td>Branch</td>
                                        <td>Staff Name</td>
                                        <td>Staff Number</td>
                                        <td>Salary Month</td>
                                        <td>Salary Year</td>
                                        <td>Salary Amount</td>
                                        <td>Fine Amount</td>
                                        <td>Date</td>
                                        {{-- <td>Action</td> --}}
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $salary)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $salary->branch->name }}</td>
                                            <td>{{ $salary->staff->name }}</td>
                                            <td>{{ $salary->staff->number }}</td>
                                            <td>{{ $salary->month ?? '' }}</td>
                                            <td>{{ $salary->year }}</td>
                                            <td>{{ $salary->amount }}</td>
                                            <td>{{ $salary->fine_amount }}</td>
                                            <td>{{ $salary->salary_date }}</td>
                                            {{-- <td>
                                              <div class="btn btn-group" role="group">
                                                  <a href="{{ url('salary/' . $salary->id . '/details') }}"
                                                    class="btn btn-primary btn-sm tableEdit"><i class="fa fa-eye"></i>
                                                </a>

                                                <a type="button" onclick="confirmDelete(event, {{ $salary->id }})"
                                                    href="javascript:void(0)" class="btn btn-danger btn-sm tableEdit"><i
                                                        class="fa fa-trash"></i>
                                                </a>
                                              </div>
                                                <!-- Delete form -->
                                                <form id="delete-form-{{ $salary->id }}"
                                                    action="{{ route('salary.destroy', $salary->id) }}" method="POST"
                                                    style="display: none;">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                            </td> --}}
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
        $(document).ready(function() {
            $('#dt-scroll-horizonal').DataTable({
                dom: 'Bfrtip', // This is necessary to enable the buttons
                buttons: [
                    'print'
                ],
                processing: true,
                responsive: true,
            });
        });

        function confirmDelete(event, salaryId) {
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
                    $("#delete-form-" + salaryId).submit();
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    // The user clicked the cancel button or dismissed the dialog by other means
                    console.log('User cancelled deletion');
                }
            });
        }
    </script>
@endsection
