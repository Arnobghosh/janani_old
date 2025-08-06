<!-- Edit Campaign Modal -->
<div class="modal fade" id="campaignEdit{{ $value->id }}" tabindex="-1" role="dialog" aria-labelledby="campaignEditTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Campaign</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                   <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form action="{{ url('campaign', $value->id) }}" enctype="multipart/form-data" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-body">
                    <div class="row">
                        <!-- Campaign Name -->
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label>Campaign Name <span class="text-danger">*</span></label>
                                <input type="text" name="campaign_name" class="form-control"
                                    value="{{ $value->campaign_name }}" placeholder="Enter Campaign Name" required>
                                @error('campaign_name')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Campaign Image -->
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label>Campaign Image</label>
                                <input type="file" name="img" class="form-control">
                                <img src="{{ asset('image/campaign/' . $value->img) }}" width="100" alt="Campaign Image">
                                @error('img')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Start Date -->
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label>Start Date <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="start_date" class="form-control"
                                    value="{{ old('start_date', \Carbon\Carbon::parse($value->start_date)->format('Y-m-d\TH:i')) }}" required>
                                @error('start_date')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- End Date -->
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label>End Date <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="end_date" class="form-control"
                                    value="{{ old('end_date', \Carbon\Carbon::parse($value->end_date)->format('Y-m-d\TH:i')) }}" required>
                                @error('end_date')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label>Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-control" required>
                                    <option value="">Select Status</option>
                                    <option value="1" {{ $value->status == '1' ? 'selected' : '' }}>Active</option>
                                    <option value="0" {{ $value->status == '0' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>