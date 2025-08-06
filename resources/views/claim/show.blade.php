@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="card">
            <div class="card-header">
                <h5 class="box-title">Claim Details</h5>
                <a href="{{ route('claim.index') }}" class="btn btn-primary btn-sm mb-10">Back</a>
            </div>
            <div class="card-body">
                
                <!-- Multilingual -->
                <section id="multilingual-datatable">
                    <div class="row">
                        <div class="col-12">
                           <div class="card">
                              <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <ul>
                                            <li><b>Supplier Name : </b> <span>{{ $claim->supplier->supplier_name }}</span></li>
                                            <li><b>Claim Amount : </b> <span>{{ $claim->claim_amount }}</span></li>
                                            <li><b>Adjusted Amount : </b> <span>{{ $claim->adjusted_amount }}</span></li>
                                            <li><b>Pending Amount : </b> <span>{{ $claim->claim_amount - $claim->adjusted_amount }}</span></li>
                                         </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <h5>Soft Copy of Claim</h5>
                                        <img src="{{ asset('images/claim/'.$claim->invoice ?? "") }}" alt="soft copy" width="300">
                                    </div>
                                </div>
                              </div>
                           </div>
                        </div>
                    </div>
                </section>
                <!--/ Multilingual -->

            </div>
        </div>


    </div>
    <!-- END: Page content-->
@endsection
