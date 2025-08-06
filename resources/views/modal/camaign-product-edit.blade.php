<!-- Edit Campaign Product Button -->

<!-- Edit Campaign Product Modal -->
<div class="modal fade" id="campaign_product_edit{{ $value->id }}" tabindex="-1" aria-labelledby="campaign_product_editTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Campaign Product</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ url('campaign-product', $value->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="modal-body">
                    <div class="row">
                        <input type="hidden" name="campaign_id" value="{{ $id }}">

                        <!-- Product -->
                        <div class="col-md-6">
                            <div class="form-group mb-2">
                                <label>Product <span class="text-danger">*</span></label>
                                <select required class="form-control select2_demo2" name="product_id">
                                    <option value="">Select a Product</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}"
                                            {{ old('product_id', $value->product_id) == $product->id ? 'selected' : '' }}>
                                            {{ $product->product_name }} - {{ $product->product_code }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('product_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Discount Type -->
                        <div class="col-md-6">
                            <div class="form-group mb-2">
                                <label>Discount Type <span class="text-danger">*</span></label>
                                <select class="form-control" name="discount_type" id="edit_discount_type_{{ $value->id }}" required>
                                    <option value="">Select Discount Type</option>
                                    <option value="amount" {{ $value->discount_type == 'amount' ? 'selected' : '' }}>Amount</option>
                                    <option value="free" {{ $value->discount_type == 'free' ? 'selected' : '' }}>Free Products</option>
                                </select>
                                @error('discount_type')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Quantity Needed to Qualify -->
                        <div class="col-md-6">
                            <div class="form-group mb-2">
                                <label>Quantity (Size of Purchase Qty) <span class="text-danger">*</span></label>
                                <input type="number" name="discount_qty" class="form-control"
                                       value="{{ old('discount_qty', $value->discount_qty) }}" step="any" required>
                                @error('discount_qty')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Discount Amount Type -->
                        <div class="col-md-6" id="edit_amount_type_div_{{ $value->id }}" style="{{ $value->discount_type == 'amount' ? '' : 'display:none' }}">
                            <div class="form-group mb-2">
                                <label>Amount Discount Type <span class="text-danger">*</span></label>
                                <select class="form-control" name="discount_amount_type">
                                    <option value="">Select Discount Type</option>
                                    <option value="percentage" {{ $value->discount_amount_type == 'percentage' ? 'selected' : '' }}>Percentage</option>
                                    <option value="flat" {{ $value->discount_amount_type == 'flat' ? 'selected' : '' }}>Flat</option>
                                </select>
                                @error('discount_amount_type')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Free Quantity -->
                        <div class="col-md-6" id="edit_free_qty_div_{{ $value->id }}" style="{{ $value->discount_type == 'free' ? '' : 'display:none' }}">
                            <div class="form-group mb-2">
                                <label>Free Quantity <span class="text-danger">*</span></label>
                                <input type="number" name="free_qty" class="form-control"
                                       value="{{ old('free_qty', $value->free_qty) }}" step="any">
                                @error('free_qty')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Discount Amount -->
                        <div class="col-md-6" id="edit_discount_amount_div_{{ $value->id }}" style="{{ $value->discount_type == 'amount' ? '' : 'display:none' }}">
                            <div class="form-group mb-2">
                                <label>Discount Amount <span class="text-danger">*</span></label>
                                <input type="number" name="discount_percetange" class="form-control"
                                       value="{{ old('discount_percetange', $value->discount_percetange) }}" step="any">
                                @error('discount_percetange')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Start Date -->
                        <div class="col-md-6">
                            <div class="form-group mb-2">
                                <label>Start Date <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="start_date" class="form-control"
                                       value="{{ \Carbon\Carbon::parse($value->start_date)->format('Y-m-d\TH:i') }}" required>
                                @error('start_date')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- End Date -->
                        <div class="col-md-6">
                            <div class="form-group mb-2">
                                <label>End Date <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="end_date" class="form-control"
                                       value="{{ \Carbon\Carbon::parse($value->end_date)->format('Y-m-d\TH:i') }}" required>
                                @error('end_date')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Hidden Admin ID -->
                        <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(document).ready(function () {
        $('#edit_discount_type_{{ $value->id }}').on('change', function () {
            let val = $(this).val();
            if (val === 'amount') {
                $('#edit_amount_type_div_{{ $value->id }}').show();
                $('#edit_discount_amount_div_{{ $value->id }}').show();
                $('#edit_free_qty_div_{{ $value->id }}').hide();
            } else if (val === 'free') {
                $('#edit_amount_type_div_{{ $value->id }}').hide();
                $('#edit_discount_amount_div_{{ $value->id }}').hide();
                $('#edit_free_qty_div_{{ $value->id }}').show();
            } else {
                $('#edit_amount_type_div_{{ $value->id }}').hide();
                $('#edit_discount_amount_div_{{ $value->id }}').hide();
                $('#edit_free_qty_div_{{ $value->id }}').hide();
            }
        });
    });
</script>
