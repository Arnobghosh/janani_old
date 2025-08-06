@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Add Claim</h5>
                        <a href="{{ url('claim') }}" class="btn btn-primary btn-sm mb-10">Back</a>
                    </div>
                    <div class="card-body">
                        @include('components.alert')
                        <form action="{{ route('claim.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <div class="col-12 col-lg-6 col-12">
                                    <div class="mb-1">
                                        <label class="form-label" for="select2-basic">Select Supplier<span
                                                class="text-danger">*</span></label>
                                        <select class="select2 form-select select2_demo" name="manufacturer_id"
                                            id="manufacturer_id" required>
                                            <option value="">Select an option</option>
                                            @foreach ($all_company as $manufacturer)
                                                <option value="{{ $manufacturer->id }}">
                                                    {{ $manufacturer->supplier_name }} ->
                                                    {{ $manufacturer->contact_number }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6 col-lg-6 col-12 mb-3">
                                    <div class="mb-1">
                                        <label class="form-label" for="first-name-column">Claim Details <span
                                                class="text-danger">*</span></label>
                                        <textarea name="claim_details" class="form-control" id="claim_details" required></textarea>
                                    </div>
                                </div>

                                <div class="col-md-6 col-lg-6 col-12 mb-3">
                                    <div class="mb-1">
                                        <label class="form-label" for="first-name-column">Claim Amount <span
                                                class="text-danger">*</span></label>
                                        <input type="number" step="any" class="form-control" name="claim_amount"
                                            required />
                                    </div>
                                </div>

                                <div class="col-md-6 col-lg-6 col-12 mb-3">
                                    <div class="mb-1">
                                        <label class="form-label" for="email-id-column">Adjusted Date
                                            <span class="text-danger">*</span></label>
                                        <input type="text" id="fp-default"
                                            class="form-control datetimepicker_5"
                                            placeholder="YYYY-MM-DD" value="{{ date('Y-m-d') }}" name="adjusted_date" required>
                                    </div>
                                </div>

                                <input type="hidden" name="status" id="status" value="0">
                                {{-- ========= Status =========   --}}
                  

                                <div class="col-md-6 col-lg-6 col-12 mb-3">
                                    <div class="mb-1">
                                        <label class="form-label" for="first-name-column">Note</label>
                                        <textarea name="remarks" class="form-control"></textarea>
                                    </div>
                                </div>

                                <div class="col-md-6 col-lg-6 col-12 mb-3">
                                    <div class="mb-1">
                                        <label class="form-label" for="first-name-column">Claim Soft Copy</label>
                                        <input type="file" class="form-control" name="invoice">
                                    </div>
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary me-1"
                                        id="bill_create">{{ __('submit') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- END: Page content-->
@endsection
