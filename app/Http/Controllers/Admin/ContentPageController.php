<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentPage;
use Illuminate\Http\Request;

class ContentPageController extends Controller
{
    
    public function termConditions()
    {
        $data['page_title'] = "Term And Conditions";
        $data['term'] = ContentPage::where('type',1)->first();
        return view('admin.contentpage.term_condition',$data);
    }
    public function termConditionsUpdate(Request $request)
    {
        $validate = $request->validate([
            'description'=>'required'
        ]);
        $term = ContentPage::where('type',1)->first();
        $term->description = $request->description;
        $term->update();
        session()->flash('success', 'Term and Conditions updated  Successfully');
        return back();

    }
    public function privacypolicy()
    {
        $data['page_title'] = "Privacy Policy";
        $data['privacy'] = ContentPage::where('type',2)->first();
        return view('admin.contentpage.privacy',$data);
    }
    public function privaypolicyUpdate(Request $request)
    {
        $validate = $request->validate([
            'description'=>'required'
        ]);
        $privacy = ContentPage::where('type',2)->first();
        $privacy->description = $request->description;
        $privacy->update();
        session()->flash('success', 'Privacy ContentPage updated  Successfully');
        return back();

    }
    public function cookiepolicy()
    {
        $data['page_title'] = "Cookies ContentPage";
        $data['term'] = ContentPage::where('type',3)->first();
        return view('admin.contentpage.cookiepolicy',$data);
    }
    public function cookiepolicyUpdate(Request $request)
    {
        $validate = $request->validate([
            'description'=>'required'
        ]);
        $privacy = ContentPage::where('type',3)->first();
        $privacy->description = $request->description;
        $privacy->update();
        session()->flash('success', 'Cookies ContentPage updated  Successfully');
        return back();
    }
    public function about()
    {
        $data['page_title'] = "About Page";
        $data['term'] = ContentPage::where('type',4)->first();
        return view('admin.contentpage.about',$data);
    }
    public function aboutUpdate(Request $request)
    {
        $validate = $request->validate([
            'description'=>'required'
        ]);
        $term = ContentPage::where('type',4)->first();
        $term->description = $request->description;
        $term->update();
        session()->flash('success', 'About Page updated  Successfully');
        return back();

    }
    public function datadeletion()
    {
        $data['page_title'] = "Data Deletion Page";
        $data['term'] = ContentPage::where('type',5)->first();
        return view('admin.contentpage.datadeletion',$data);
    }
    public function dataDeletionUpdate(Request $request)
    {
        $validate = $request->validate([
            'description'=>'required'
        ]);
        $term = ContentPage::where('type',5)->first();
        $term->description = $request->description;
        $term->update();
        session()->flash('success', ' Page updated  Successfully');
        return back();

    }
}