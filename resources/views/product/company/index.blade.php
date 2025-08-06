@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Company List</h5>
                <a href="{{ route('company.create') }}" class="btn btn-primary btn-sm mb-10">Add Company</a>
            </div>
            <div class="card-body">
                <br>
                @include('components/alert')
                <div class="table-responsive">
                    <table class="table table-bordered w-100" id="dt-responsive">
                        <thead class="thead-light">
                            <tr>
                                <th>SL</th>
                                <th>Company Name</th>
                                <th>Contact Number</th>
                                <th>Address</th>
                                <th>Logo</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($result as $value)
                                <tr>
                                    <td>{{ $value->id }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->company_name }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->contact_number }}</td>
                                    <td style="text-transform:capitalize;">{{ $value->address }}</td>
                                    <td>
                                        <img src="{{ URL::to('public/images/company/' . $value->logo) }}" alt=""
                                            width="70" height="50">
                                    </td>
                                    <td>
                                        <label class="ui-switch switch-solid switch-success"><input type="checkbox"
                                                onchange="changestatus(event, <?php echo $value->id; ?>)"
                                                <?php if ($value->status == 1) {
                                                    echo 'checked';
                                                } else {
                                                    echo '';
                                                } ?>><span></span></label>
                                    </td>
                                    <td>
                                        <a href="{{ route('company.edit', $value->id) }}"
                                            class="btn btn-primary btn-sm">Edit</a>
                                        <form method="POST" action="{{ route('category.destroy', $value->id) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure to delete this categroy')">Delete</button>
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
    <!-- END: Page content-->
@endsection
@section('script')
    <script type="text/javascript">
        function changestatus(event, id) {
            event.preventDefault();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $.ajax({
                'url': "{{ url('/changecompanystatus') }}",
                'type': 'post',
                'dataType': 'text',
                data: {
                    id: id
                },
                success: function(data) {
                    Swal.fire({
                        title: "Thanks!",
                        text: 'Status Change Successfully.',
                        icon: "success"
                    });
                    // setTimeout(() => {
                    //     location.reload();
                    // }, 3000);
                    return false;
                }
            });
        }
    </script>
@endsection
