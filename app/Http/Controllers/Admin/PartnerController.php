<?php

namespace App\Http\Controllers\Admin;

use App\Models\Partner;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PartnerController extends Controller
{
    public function index()
    {
        $data['page_title']= 'All Partners';
        $data['partners'] = Partner::all();
        return view('admin.partner.index',$data);
    }
    public function store(Request $request)
    {

        $image = $request->file('image');
        $partner = New Partner;
        if (!empty($image)) {
            $partner->image= storeMedia($image, 'partner_image');
        }
        $res = $partner->save();
        if($res)
        {
            session()->flash('message', 'Partner is added ');
            return redirect()->route('admin.partners.index');
        }
    }
    public function delete(Request $request,$id)
    {
        $res = Partner::where('id',$id)->delete();;
        if($res)
        {
            session()->flash('message', 'Partner is deleted ');
            return redirect()->route('admin.partners.index');
        }
    }
}
