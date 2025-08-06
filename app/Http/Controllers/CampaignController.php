<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Campaign;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\CampaignProduct;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class CampaignController extends Controller
{
    public $branch_id;
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $this->branch_id = Auth::user()->branch_id;
            return $next($request);
        });
    }

    public function index()
    {
        // dd(Auth::user()->branch_id);
        $all_branch = Branch::when($this->branch_id > 0, function ($query) {
            return $query->where('id', $this->branch_id);
        })->get();
        // dd($all_branch);
        $campaigns  = Campaign::with('branch', 'user')->when($this->branch_id > 0, function ($query) {
            return $query->where('branch_id', $this->branch_id);
        })->get();
        return view('campaign.index', compact('campaigns', 'all_branch'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'campaign_name'   => 'required|string|max:255',
            'img'             => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'start_date'      => 'required',
            'end_date'        => 'required|after:start_date',
            'free_delivery'   => 'nullable|boolean',
            'status'          => 'required|integer|in:0,1',
            'user_id'         => 'required|exists:users,id',
            'branch_id'         => 'required|exists:branchs,id',
        ]);
        // dd($request->all());
        $campaign_data                  = $request->all();
        $campaign_data['campaign_slug'] = Str::slug($campaign_data['campaign_name']);
        if ($request->hasFile('img')) {
            $imageName = time() . '.' . $request->img->extension();
            $request->img->move(public_path('image/campaign'), $imageName);
            $campaign_data['img'] = $imageName;
        }

        Campaign::create($campaign_data);

        return back()->with('success', 'Campaign added successfully');
    }

    // FOR CHANGE STATUS
    public function campaignStatusCange(Request $request)
    {

        // dd($request->all());
        $campaign_info = Campaign::find($request->id);
        if ($campaign_info->status == 1) {
            $campaign_info['status'] = 0;
        } else {
            $campaign_info['status'] = 1;
        }
        $campaign_info->save();
    }

    public function update(Request $request, Campaign $campaign)
    {
        $request->validate([
            'campaign_name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|integer|in:0,1',
            'user_id' => 'required|exists:users,id',
            'branch_id' => 'required|exists:branchs,id',
        ]);

        $campaign_data = $request->all();

        if ($request->hasFile('img')) {
            $previousImage = public_path('image/campaign') . '/' . $campaign->img;
            if (File::exists($previousImage)) {
                File::delete($previousImage);
            }
            $imageName = time() . '.' . $request->img->getClientOriginalExtension();
            $request->img->move(public_path('image/campaign'), $imageName);
            $campaign_data['img'] = $imageName;
        } else {
            $campaign_data['img'] = $campaign->img;
        }
        $campaign->update($campaign_data);
        return back()->with('success', 'Campaign updated successfully');
    }
    public function destroy($id)
    {
        $campaign = Campaign::findOrFail($id);

        $product_exists = CampaignProduct::where('campaign_id', $campaign->id)->exists();
        if ($product_exists) {
            return back()->with('failed', 'Cannot delete campaign as products are associated with it.');
        } else {
            if (!empty($campaign->img)) {
                $previousImage = public_path('image/campaign/' . $campaign->img);
                if (File::exists($previousImage)) {
                    File::delete($previousImage);
                }
            }
            $campaign->delete();

            return back()->with('success', 'Campaign deleted successfully');
        }
    }
}
