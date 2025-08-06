@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Claim Edit</h5>
                        <a href="{{ url('claim') }}" class="btn btn-primary btn-sm mb-10">Back</a>
                    </div>
                    <div class="card-body">
                        @include('components.alert')
                        <form action="{{ route('claim.update',$claim->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">

                                <div class="col-12 col-lg-6 col-12 mb-3">
                                    <div class="mb-1">
                                        <label class="form-label" for="select2-basic">Select Supplier<span
                                                class="text-danger">*</span></label>
                                        <select class="select2 form-select select2_demo" name="manufacturer_id"
                                            id="manufacturer_id" required>
                                            <option value="">Select an option</option>
                                            @foreach ($all_company as $manufacturer)
                                                <option value="{{ $manufacturer->id }}"
                                                    {{ $manufacturer->id == $claim->manufacturer_id ? 'selected' : '' }}>
                                                    {{ $manufacturer->supplier_name }} ->
                                                    {{ $manufacturer->contact_number }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                @php
                                    $pending_claim = $claim->claim_amount - $claim->adjusted_amount;
                                @endphp

                                <div class="col-md-6 col-lg-6 col-12 mb-3">
                                    <div class="mb-1">
                                        <label class="form-label" for="first-name-column">Claim Amount <span
                                                class="text-danger">*</span></label>
                                        <input type="number" step="any" readonly class="form-control"
                                            value="{{ $claim->claim_amount ?? '0' }}" name="claim_main_amount" required />
                                    </div>
                                </div>

                                <div class="col-md-6 col-lg-6 col-12 mb-3">
                                    <div class="mb-1">
                                        <label class="form-label" for="first-name-column">Pending Claim Amount <span
                                                class="text-danger">*</span></label>
                                        <input type="number" step="any" readonly class="form-control"
                                            value="{{ $pending_claim ?? '0' }}" name="pending_claim" required />
                                    </div>
                                </div>

                                <div class="col-md-6 col-lg-6 col-12 mb-3">
                                    <div class="mb-1">
                                        <label class="form-label" for="first-name-column">Adjusted Amount <span
                                                class="text-danger">*</span></label>
                                        <input type="number" step="any" class="form-control"
                                            value="" name="adjusted_amount" required />
                                    </div>
                                </div>

                                <div class="col-md-6 col-lg-6 col-12 mb-3">
                                    <div class="mb-1">
                                        <label class="form-label" for="email-id-column">Adjust Date<span
                                                class="text-danger">*</span></label>
                                        <input type="text" id="fp-default"
                                            class="form-control flatpickr-basic flatpickr-input active"
                                            placeholder="YYYY-MM-DD" name="adjusted_date" readonly="readonly"
                                            value="{{ $claim->adjusted_date }}" required>
                                    </div>
                                </div>

                                <div class="col-md-6 col-lg-6 col-12 mb-3">
                                    <div class="mb-1">
                                        <label class="form-label" for="status">
                                                {{ __('Status') }}<span class="text-danger">*</span>
                                        </label>
                                        <select class="form-control" name="status" id="status" required>
                                                <option value="">{{ __('Select an option') }}</option>
                                                <option value="0" {{ $claim->status == 0 ? 'selected' : '' }}>
                                                {{ __('Pending') }}
                                                </option>
                                                <option value="1" {{ $claim->status == 1 ? 'selected' : '' }}>
                                                {{ __('Approved') }}
                                                </option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6 col-lg-6 col-12 mb-3">
                                    <div class="mb-1">
                                        <label class="form-label" for="first-name-column">Claim Details <span
                                                class="text-danger">*</span></label>
                                        <textarea name="claim_details" class="form-control" id="claim_details" required>{{ $claim->claim_details }}</textarea>
                                    </div>
                                </div>

                                <div class="col-md-6 col-lg-6 col-12 mb-3">
                                    <div class="mb-1">
                                        <label class="form-label" for="first-name-column">Note</label>
                                        <textarea name="remarks" class="form-control">{{ $claim->remarks }}</textarea>
                                    </div>
                                </div>
                                {{-- ========= Status =========   --}}
                                 <div class="col-md-6 col-lg-6 col-12 mb-3">
                                    <div class="mb-1">
                                        <label class="form-label" for="status">
                                                {{ __('Status') }}<span class="text-danger">*</span>
                                        </label>
                                        <select class="form-control" name="status" id="status" required>
                                                <option value="">{{ __('Select an option') }}</option>
                                                <option value="0" {{ $claim->status == 0 ? 'selected' : '' }}>
                                                {{ __('Pending') }}
                                                </option>
                                                <option value="1" {{ $claim->status == 1 ? 'selected' : '' }}>
                                                {{ __('Approved') }}
                                                </option>
                                        </select>
                                    </div>
                                </div>


                                {{-- ========= Soft copy =========   --}}
                                <div class="col-md-6 col-lg-6 col-12 mb-3">
                                    <div class="mb-1">
                                        <label class="form-label" for="first-name-column">Claim Soft Copy</label>
                                        <input type="file" class="form-control mb-2" name="invoice">
                                        <img src="{{ asset('images/claim/' . $claim->invoice ?? '') }}" alt="soft copy"
                                            width="300">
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
