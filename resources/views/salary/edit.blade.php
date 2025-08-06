@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-lg-12">
                <div class="card card-fullheight">
                    <div class="card-header">
                        <h5 class="box-title">Company Edit</h5>
                        <a href="{{ url('company') }}" class="btn btn-primary btn-sm mb-10">Back</a>
                    </div>
                    <div class="card-body">
                        @include('components.alert')
                        <form action="{{ url('company', $data->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">

                                {{-- Comapny Name  --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Company Name<span style="color: red;">*</span></label>
                                        <input required class="form-control @error('company_name') is-invalid @enderror" type="text" name="company_name" value="{{old('company_name',$data->company_name)}}">
                                    </div>
                                </div>

                                {{-- company sl number  --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Company SL Number<span style="color: red;">*</span></label>
                                        <input required class="form-control @error('company_sl') is-invalid @enderror" type="number" name="company_sl" value="{{old('company_sl',$data->company_sl)}}">
                                    </div>
                                </div>

                                {{-- contact persone  --}}

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Contact Persone Name<span style="color: red;">*</span></label>
                                        <input required class="form-control @error('contact_person_name') is-invalid @enderror" type="text" name="contact_person_name" value="{{old('contact_person_name',$data->contact_person_name)}}">
                                    </div>
                                </div>

                                {{-- contact persone number  --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Contact Persone Number<span style="color: red;">*</span></label>
                                        <input required class="form-control @error('contact_person_number') is-invalid @enderror" type="number" name="contact_person_number" value="{{old('contact_person_number',$data->contact_person_number)}}">
                                    </div>
                                </div>

                                        <input type="hidden" name="opening_balance" value="{{old('opening_balance',$data->opening_balance)}}">
                                {{-- date  --}}
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Date <span style="color: red;">*</span></label>
                                        <input required class="form-control datetimepicker_5 @error('date') is-invalid @enderror" type="text" name="date" value="{{ old('date',date("Y-m-d"),$data->date)}}">
                                    </div>
                                </div>

                                {{-- Status  --}}
                                 <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label for="status" class="form-label">Status *</label>
                                        <select required id="status" name="status"
                                            class="form-control @error('status') is-invalid @enderror">
                                            <option value="">Select status Type</option>
                                              <option value="1" @if (old('status',$data->status) == '1') selected @endif>Active
                                            </option>
                                            <option value="0" @if (old('status',$data->status) == '0') selected @endif>deActive
                                            </option>
                                        </select>
                                    </div>
                                </div>

                            </div>



                            <div class="form-group"><button class="btn btn-primary mr-2" type="submit">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div><!-- END: Page content-->
@endsection
