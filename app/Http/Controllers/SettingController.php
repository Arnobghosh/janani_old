<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Setting;

class SettingController extends Controller
{
    public function settings()
    {
        $setting = Setting::first();
        return view('setting.settings', compact('setting'));
    }

    public function insertorupdatesettings(Request $request)
    {
        $this->validate($request, [
            'company_name'  => 'required',
            'mobile'        => 'required',
        ]);

        $input = $request->all();

        $setting = Setting::first();
        if($setting){
            $data = Setting::find($setting->id);
            if($request->hasFile('logo')){
                if($setting->logo){

                    $image_link = "public/images/".$setting->logo;
                    if (file_exists($image_link)) {
                        unlink($image_link);
                    }

                }

                $imagename = Str::slug($request->company_name).'-'.time().'.'.$request->logo->extension();
                $request->logo->move(public_path('images'), $imagename);
                $input['logo'] = $imagename;
            }
            $data->update($input);
        }else{

            if($request->hasFile('logo')){

                $imagename = Str::slug($request->company_name).'-'.time().'.'.$request->logo->extension();
                $request->logo->move(public_path('images'), $imagename);
                $input['logo'] = $imagename;
            }

            Setting::create($input);
        }

        return back()->with('success', 'Thanks! Setting Updated Successfully.');
    }

    public function databasebackup()
    {
        return view('backup.databasebackup');
    }

}
