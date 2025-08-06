@extends('admin.masterAdmin')
@section('content')
    <!-- BEGIN: Page content-->
    <div>
        <div class="row">
            <div class="col-12 col-lg-12 mt-4 mt-lg-0">
                <div class="card">
                    <div class="card-header">
                        <h5 class="box-title">Create Purchase</h5>
                    </div>
                    <div class="card-body">
                         @include('components/alert')
                       <form method="post" action="{{ route('purchase.store') }}" style="margin-top: -20px;">
                        @csrf
                            <div class="row mt-2">
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label for="showroom">Invoice No <span style="color: red;">*</span></label>
                                        </div>
                                        <input type="text" class="form-control" name="invoice"
                                            value="PURCAHSE-{{ time() }}" />
                                    </div>
                                </div>

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label for="sale_date">Purchase Date<span style="color: red;">*</span></label>
                                        </div>
                                        <input type="text" class="form-control datetimepicker_5" id="sale_date"
                                            name="sale_date" value="{{ date('d-m-Y') }}" required>
                                    </div>
                                </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <label>Select Branch<span style="color: red;">*</span></label>
                                    <select class="form-control select2_demo" id="branch_id" name="branch_id" required>
                                        <option value="">Select an option</option>
                                        @foreach ($all_branch as $branch)
                                            <option value="{{ $branch->id }}"
                                                {{ Auth::user()->branch_id == $branch->id ? 'selected' : '' }}>
                                                {{ $branch->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <label>Select Supplier <span style="color: red;">*</span></label>
                                        <select class="form-control select2_demo" id="supplier_id" name="supplier_id"
                                            required>
                                            <option value="">Select an option</option>
                                            <?php foreach ($all_supplier as $key => $supplier): ?>
                                            <option value="{{ $supplier->id }}" supplier_due="{{ $supplier->due_amount }}">
                                                {{ $supplier->supplier_name }} - {{ $supplier->contact_number }}</option>
                                            <?php endforeach ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label for="showroom">Total Purchase Amount <span style="color: red;">*</span></label>
                                        </div>
                                        <input required type="number" step="any" class="form-control" name="purchase_amount"
                                            value="" />
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label for="showroom">Total Vat/Tax Amount </label>
                                        </div>
                                        <input type="number" step="any" class="form-control" name="vat_amount"
                                            value="" />
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label for="showroom">Vat/Tax Number </label>
                                        </div>
                                        <input type="text" class="form-control" name="vat_no"
                                            value="" />
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label for="showroom">Total Purchase Quantity <span style="color: red;">*</span></label>
                                        </div>
                                        <input required type="number" step="any" class="form-control" name="purchase_qty"
                                            value="" />
                                    </div>
                                </div>
                                {{-- <div class="col-12 col-md-6 col-lg-6">
                                    <div class="form-group mb-4">
                                        <div class="w-100 d-flex justify-content-between pr-2">
                                            <label for="showroom">Total Free Quantity </label>
                                        </div>
                                        <input type="number" step="any" class="form-control" name="free_qty"
                                            value="" />
                                    </div>
                                </div> --}}
                                

                            

                            {{-- <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <div class="w-100 d-flex justify-content-between pr-2">
                                        <label for="invoice_document">Attach Document </label>
                                    </div>
                                    <input type="file" class="form-control" id="invoice_document" name="invoice_document"
                                        id="file" />
                                </div>
                            </div> --}}

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <div class="w-100 d-flex justify-content-between pr-2">
                                        <label for="order_discount"> Order Discount</label>
                                    </div>
                                    <input type="text" class="form-control discount" id="discount_amount"
                                        name="discount_amount" />
                                </div>
                            </div>

                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="form-group mb-4">
                                    <div class="w-100 d-flex justify-content-between pr-2">
                                        <label for="shipping_cost"> Shipping Cost</label>
                                    </div>
                                    <input type="text" class="form-control shipping_cost" id="shipping_cost"
                                        name="shipping_cost" />
                                </div>
                            </div>

                            <div class="col-12" id="field_container">
                                <div class="d-flex flex-column flex-md-row align-items-md-center" style=" gap: 12px;">
                                    <div class="d-flex align-items-md-center flex-column flex-md-row bank-data-info"
                                        style="flex-grow: 1; gap: 12px;">
                                        <div class="form-group mb-md-4 w-100">
                                            <label style="text-wrap: nowrap;">Payment Method</label>
                                            <select class="form-control bank_type" id="bank_type" name="bank_type"
                                                required>
                                                <option value="">Select an option</option>
                                                <option value="Cash">Cash</option>
                                                <option value="Bank">Bank</option>
                                                <option value="Mobile Bank">Mobile Bank</option>
                                                <option value="Others">Others</option>
                                            </select>
                                        </div>
                                        <div class="form-group referance_no d-none mb-md-4 w-100">
                                            <label>Account</label>
                                            <select class="form-control select2_demo bank_id" id="bank_id"
                                                name="bank_id[]" required>
                                                <option value="">Select an option</option>

                                            </select>
                                        </div>
                                        <div class="form-group referance_no d-none mb-md-4 w-100">
                                            <label>Reference No</label>
                                            <input class="form-control main_referance_no" type="text"
                                                name="referance_no[]">
                                        </div>
                                        <div class="form-group mb-md-4 w-100">
                                            <label>Amount</label>
                                            <input class="form-control collection_amount" type="number" step="any"
                                                name="collection_amount[]" required>
                                        </div>
                                    </div>
                                    <button class="btn btn-danger mt-1 remove" onclick="removeField(this)">
                                        <i class="ft-trash"></i>
                                    </button>
                                    <button class="btn btn-success mt-1" onclick="addField()">
                                        <i class="ft-plus"></i>
                                    </button>
                                </div>
                            </div>


                            <div class="col-12">
                                <div class="form-group">
                                    <label>Notes</label>
                                    <textarea name="remarks" class="form-control"></textarea>
                                </div>

                               

                                <div class="row payment_section">
                                    <div class="col-12 col-md-4 col-lg-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label for="net_total">Net Total</label>
                                            <input type="text" class="form-control" name="net_total" id="net_total"
                                                value="0.00" readonly="">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4 col-lg-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label for="paid_amount">Paid Amount</label>
                                            <input type="text" class="form-control" name="paid_amount"
                                                id="paid_amount" value="0.00" readonly>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4 col-lg-4 col-sm-6 col-xs-6">
                                        <div class="form-group">
                                            <label for="due_amount">Due Amount</label>
                                            <input type="text" class="form-control" name="due_amount" id="due_amount"
                                                value="0.00" readonly="">
                                        </div>
                                    </div>
                                </div>


                                <div class="d-flex justify-content-center g-2">
                                    <button type="button" class="btn btn-danger btn-sm" onclick="locationreload()">
    <i class="fa fa-refresh" aria-hidden="true"></i> Reset
</button>
                                    <button type="submit" class="btn btn-success btn-sm bill_create"><i class="fa fa-floppy-o"
                                            aria-hidden="true"></i> Save</button>
                                </div>

                            </div>

                        </div>

                    </form>

                    </div>
                </div>
            </div>
        </div>
    </div><!-- END: Page content-->
@endsection

@section('script')
    <script>
        $('document').ready(function() {
            $(".select2_demo").select2({

            });
        })

        function locationreload() {
            window.location.reload();
        }
    </script>
     <script>
        function calculateTotals(){
            let purchase_amount = parseFloat($("[name=purchase_amount]").val()) || 0;
            let vat_amount = parseFloat($("[name=vat_amount]").val()) || 0;
            let order_discount = parseFloat($("[name=discount_amount]").val()) || 0;
            let shipping_cost = parseFloat($("[name=shipping_cost]").val()) || 0;
            var all_collection = document.querySelectorAll('.collection_amount');
            var total_collection_amount = 0;
            all_collection.forEach(element => {
                total_collection_amount += parseFloat(element.value) || 0;
            });

            var total = (purchase_amount+shipping_cost+vat_amount)-order_discount;
            console.log(total);
            $('#net_total').val(total.toFixed(2));
            $('#paid_amount').val(total_collection_amount.toFixed(2));
            $('#due_amount').val((total-total_collection_amount).toFixed(2));
        }
        
        $(document).on('keyup', '.collection_amount,input[name="purchase_amount"],input[name="vat_amount"],input[name="discount_amount"],input[name="shipping_cost"]', function(e) {
            e.preventDefault();

            calculateTotals();
        })

        $(document).on('change', '.bank_type', function(e) {
            e.preventDefault();

            var $currentRow = $(this).closest('.d-flex');
            var bank_type = $(this).val();
            var branch_id = $('#branch_id').val();

            if (bank_type != "") {
                $currentRow.find(".referance_no").removeClass("d-none");
            } else {
                $currentRow.find(".referance_no").addClass("d-none");
            }

            // Perform the AJAX request to get accounts based on the selected bank type
            $.ajax({
                url: "{{ route('getbanktypewisebank') }}",
                type: 'GET',
                dataType: 'json',
                data: {
                    bank_type: bank_type,
                    branch_id: branch_id,
                },
                success: function(response) {
                    var $bankIdField = $currentRow.find('.bank_id');

                    $bankIdField.empty();
                    $bankIdField.append(`<option value="">Select ${bank_type}</option>`);
                    $.each(response, function(index, item) {
                        $bankIdField.append('<option value="' + item.id + '">' + item
                            .bank_name + ' (' + item.account_number + ')</option>');
                    });
                }
            });

        });

        function addField() {

            const collectionAmounts = document.querySelectorAll('.collection_amount');

            // Check if any collection_amount fields are empty
            for (let i = 0; i < collectionAmounts.length; i++) {
                if (collectionAmounts[i].value === '') {
                    Swal.fire({
                        title: "Sorry !",
                        text: `Please fill in all the Amount fields before adding a new one.`,
                        icon: "error"
                    });
                    return false
                    return; // Stop execution if any field is empty
                }
            }


            const container = document.querySelector('#field_container');

            const field = document.createElement('div');
            field.setAttribute('class', 'd-flex flex-column flex-md-row align-items-md-center');
            field.style.gap = '12px';
            field.innerHTML = `<div class="d-flex align-items-md-center flex-column flex-md-row bank-data-info"
                                    style="flex-grow: 1; gap: 12px;">
                                    <div class="form-group mb-md-4 w-100">
                                        <label style="text-wrap: nowrap;">Payment Method</label>
                                        <select class="form-control bank_type" id="bank_type" name="bank_type" required>
                                            <option value="">Select an option</option>
                                            <option value="Cash">Cash</option>
                                            <option value="Bank">Bank</option>
                                            <option value="Mobile Bank">Mobile Bank</option>
                                            <option value="Others">Others</option>
                                        </select>
                                    </div>
                                    <div class="form-group referance_no d-none mb-md-4 w-100">
                                        <label>Account</label>
                                        <select class="form-control bank_id select2_demo" id="bank_id" name="bank_id[]" required>
                                            <option value="">Select an option</option>
                                        </select>
                                    </div>
                                    <div class="form-group referance_no d-none mb-md-4 w-100">
                                        <label>Reference No</label>
                                        <input class="form-control main_referance_no" type="text" name="referance_no[]" >
                                    </div>
                                    <div class="form-group mb-md-4 w-100">
                                        <label>Amount</label>
                                        <input class="form-control collection_amount" type="number" step="any"
                                            name="collection_amount[]" required>
                                    </div>
                                </div>
                                <button class="btn btn-danger mt-1 remove" onclick="removeField(this)">
                                    <i class="ft-trash"></i>
                                </button>
                                <button class="btn btn-success mt-1" onclick="addField()">
                                    <i class="ft-plus"></i>
                                </button>
        `;
            container.appendChild(field);

            // Re-initialize select2 for the newly added select element
            $('.select2_demo').select2();

            disableBtn();
        }


        function disableBtn() {
            const container = document.querySelector('#field_container');
            const fieldLength = Array.from(container.children).length;

            if (fieldLength === 0) {
                addField();
                return;
            };

            const firstChild = container.firstElementChild;

            if (fieldLength === 1) {
                firstChild.querySelector('button.remove').setAttribute('disabled', true)
                return;
            }

            firstChild.querySelector('button.remove').removeAttribute('disabled')
        }

        function removeField(btn) {
            const element = btn.parentNode;
            const fieldLength = Array.from(element.parentNode.children).length;

            if (1 < fieldLength) {
                element.parentNode.removeChild(element);
                if (fieldLength === 2) {
                    disableBtn()
                }
            }

            calculateTotals();
        }

        disableBtn()
    </script>

@endsection
