<?php

namespace App\Http\Controllers\Admin;

use App\Models\Package;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PackageController extends Controller
{
    public function create()
    {
        $data['page_title']= 'Create Package';
        return view('admin.packages.create',$data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'stripe_plan_id' => 'nullable|string|max:50',
            'package_name' => 'required|string|max:191',
            'package_price' => 'required|numeric|min:0',
            'year_price' => [
                'nullable',
                'numeric',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->input('month_year_switch') == 1 && ($value === null || !is_numeric($value))) {
                        $fail('The year price is required when yearly pricing is enabled and must be a valid number.');
                    }
                },
            ],
            'portfolio_media' => 'required|integer|min:0',
            'tournament_limit' => 'required|integer|min:0',
            'live_stream' => 'required|integer|min:0',
            'time' => 'required|in:Month',
            'month_year_switch' => 'sometimes|boolean',
        ]);

        // Assign default values where necessary
        $month_year_switch = $request->input('month_year_switch', 0);
        $year_price = ($month_year_switch != 0) ? (float) $request->input('year_price', 0) : 0;

        $package = new Package();
        $package->package_name = $request->input('package_name');
        $package->package_price = (float) $request->input('package_price');
        $package->year_price = $year_price;
        $package->month_year_switch = $month_year_switch;
        $package->portfolio_media = (int) $request->input('portfolio_media');
        $package->tournament_limit = (int) $request->input('tournament_limit');
        $package->live_stream = (int) $request->input('live_stream');
        $package->time = 'Month'; // Default value

        $package->save();

      

        return redirect()->route('admin.packages.index')->with('message', 'Package created successfully');
    }






    // Read
    public function index()
    {
        $data['packages'] = Package::all();
        $data['page_title']= 'All Packages';
        return view('admin.packages.index',$data);
    }

    public function edit($id)
    {
        $data['package'] = Package::find($id);
        $data['page_title']= 'Edit Package';
        return view('admin.packages.edit',$data);
    }

    // Update


    public function update(Request $request, $id)
    {
        $request->validate([
            'stripe_plan_id' => 'nullable|string|max:50',
            'package_name' => 'required|string|max:191',
            'package_price' => 'required|numeric|min:0',
            'year_price' => [
                'nullable',
                'numeric',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->input('month_year_switch') == 1 && ($value === null || !is_numeric($value))) {
                        $fail('The year price is required when yearly pricing is enabled and must be a valid number.');
                    }
                },
            ],
            'portfolio_media' => 'required|integer|min:0',
            'tournament_limit' => 'required|integer|min:0',
            'live_stream' => 'required|integer|min:0',
            'time' => 'required|in:Month',
            'month_year_switch' => 'sometimes|boolean',
        ]);
        $package= Package::find($id);
        // Assign default values where necessary
        $month_year_switch = $request->input('month_year_switch', 0);
        $year_price = ($month_year_switch != 0) ? (float) $request->input('year_price', 0) : 0;

        // Update package details
        $package->update([
            'package_name' => $request->input('package_name'),
            'package_price' => (float) $request->input('package_price'),
            'year_price' => $year_price,
            'month_year_switch' => $month_year_switch,
            'portfolio_media' => (int) $request->input('portfolio_media'),
            'tournament_limit' => (int) $request->input('tournament_limit'),
            'live_stream' => (int) $request->input('live_stream'),
            'time' => 'Month', // Fixed ENUM value
        ]);
        return redirect()->route('admin.packages.index')->with('message', 'Package updated successfully');
    }


    // Delete
    public function delete($id)
    {
        // Remove the checkPackageValidtion() call and die statement
        if($id > 3)
        {
            Package::where('id',$id)->delete();
            return redirect()->route('admin.packages.index')->with('message', 'Package deleted successfully');
        }
        return redirect()->route('admin.packages.index')->with('error', 'Cannot delete system package');
    }
}
