
<!-- View Campaign Modal -->
<div class="modal fade" id="viewCampaign{{ $value->id }}" tabindex="-1" role="dialog" aria-labelledby="viewCampaignTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="viewCampaignTitle">View Campaign</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-success text-left">
                        <tbody>
                            <tr>
                                <th>Campaign Name</th>
                                <td>{{ $value->campaign_name }}</td>
                            </tr>
                            <tr>
                                <th>Campaign Image</th>
                                <td>
                                    <img src="{{ asset('image/campaign/' . $value->img) }}"
                                         alt="Campaign Image" width="100" class="img-fluid">
                                </td>
                            </tr>
                            <tr>
                                <th>Start Date</th>
                                <td>{{ $value->start_date }}</td>
                            </tr>
                            <tr>
                                <th>End Date</th>
                                <td>{{ $value->end_date }}</td>
                            </tr>

                            {{-- Optional fields can be uncommented as needed --}}
                            {{-- 
                            <tr>
                                <th>Discount Type</th>
                                <td>{{ $value->discount_type }}</td>
                            </tr>
                            <tr>
                                <th>Discount Amount</th>
                                <td>{{ $value->discount_amount }}</td>
                            </tr>
                            <tr>
                                <th>Free Delivery</th>
                                <td>{{ $value->free_delivery ? 'Yes' : 'No' }}</td>
                            </tr> 
                            --}}

                            <tr>
                                <th>Status</th>
                                <td>
                                    @if ($value->status == '1')
                                        <span class="badge badge-primary">Active</span>
                                    @else
                                        <span class="badge badge-danger">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Added by</th>
                                <td>{{ $value->user->name ?? '' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>
