<?php

namespace App\Http\Controllers\Admin;

use App\Models\Game;
use App\Models\Team;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class GameController extends Controller
{
    public function index()
    {
        $data['pageTitle'] = 'All Games';
        return view('admin.games.index',$data);
    }
    public function list(Request $request)
    {
        if ($request->ajax()) {
            $data = Game::all();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('game_image', function ($data) {
                    $path = getMedia($data->game_image);
                    return '<img src="'.$path.'" alt="'.$data->game_name.'" width="80" height="80" style="object-fit: cover; border-radius: 5px;">';
                })
                ->addColumn('game_logo', function ($data) {
                    if(!empty($data->game_logo)) {
                        $path = getMedia($data->game_logo);
                        return '<img src="'.$path.'" alt="'.$data->game_name.'" width="50" height="50" style="object-fit: contain;">';
                    } else {
                        return 'N/A';
                    }
                })
                ->addColumn('follower', function ($data) {
                    return '<span class="badge badge-info">'.$data->follower.'</span>';
                })
                ->addColumn('status', function($row){
                    $status = $row->status == '1' ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
                    return $status;
                })
                ->addColumn('action', function($row) {
                    $actionBtn = '';
                
                    if(Auth::user()->can('edit-games')) {
                        $actionBtn .= "<a href='".route('admin.games.edit', $row)."' ><i class='fa fa-edit text-info m-1'></i></a>";
                    }
                
                    if(Auth::user()->can('delete-games')) {
                        $actionBtn .= " <a href='".route('admin.games.delete', $row)."' onclick='return confirm(\"Are you sure you want to delete this record?\");'> 
                            <i class='fa fa-trash text-danger m-1'></i> 
                        </a>";
                    }
                    if(!Auth::user()->can('edit-games')&& !Auth::user()->can('delete-games'))
                    {
                        $actionBtn .="<span clas='text-danger'>Permission not granted</span>";
                    }
                
                    return $actionBtn;
                })
                ->rawColumns(['action', 'game_image', 'game_logo', 'status', 'follower'])
                ->make(true);
        }
    }

    public function create()
    {
        $data['page_title'] = 'Add a new Game';
        return view('admin.games.create',$data);
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'game_name'=>'required',
            'game_type'=>'required',
            'game_image'=>'required|file|mimes:jpg,png,jpeg,gif',
            'game_logo'=>'nullable|file|mimes:jpg,png,jpeg,gif',
        ]);
        $game = New Game;
        $game->game_name = $request->game_name;
        $game->game_rules = $request->game_rules;
        $game->status = $request->status;
        $game->game_type = $request->game_type;
        $game->follower = $request->follower ?? 0;
        
        $game_image = $request->file('game_image');
        if (!empty($game_image)) {
            $uploadlogoPath = storeMedia($game_image, 'game_image');
            $game->game_image= $uploadlogoPath;
        }
        
        $game_logo = $request->file('game_logo');
        if (!empty($game_logo)) {
            $uploadlogoPath = storeMedia($game_logo, 'game_logo');
            $game->game_logo = $uploadlogoPath;
        }
        
        $res = $game->save();
        if($res)
        {
            session()->flash('message', 'New Game is created ');
            return redirect()->route('admin.games.index');
        }
    }
    // public function show($id)
    // {
    //     $data['page_title'] ='Edit Game';
    //     $data['game'] =Game::find($id);
    //     return view('admin.games.view',$data);
    // }
    public function edit($id)
    {
        $data['page_title'] ='Edit Game';
        $data['game'] =Game::find($id);
        return view('admin.games.edit',$data);
    }
    public function update($id,Request $request)
    {
        $validated = $request->validate([
            'game_name'=>'required',
            'game_type'=>'required',

        ]);
        $game = Game::find($id);
        $game->game_name = $request->game_name;
        $game->game_rules = $request->game_rules;
        $game->status = $request->status;
        $game->game_type = $request->game_type;
        $game->follower = $request->follower ?? $game->follower;
        
        $game_image = $request->file('game_image');
        if (!empty($game_image)) {
            $uploadlogoPath = storeMedia($game_image, 'game_image');
            $game->game_image = $uploadlogoPath;
        }
        
        $game_logo = $request->file('game_logo');
        if (!empty($game_logo)) {
            $uploadlogoPath = storeMedia($game_logo, 'game_logo');
            $game->game_logo = $uploadlogoPath;
        }
        
        $res = $game->update();
        if($res)
        {
            session()->flash('message', 'Game is updated ');
            return redirect()->route('admin.games.index');
        }
    }
    public function delete($id)
    {
        $res = Game::where('id',$id)->delete();
        if($res)
        {
            session()->flash('message', 'Game is deleted ');
            return redirect()->route('admin.games.index');
        }
    }
    
    public function resetFollowers($id)
    {
        $game = Game::find($id);
        $game->follower = 0;
        $result = $game->save();
        
        if($result) {
            session()->flash('message', 'Game followers reset successfully');
            return redirect()->route('admin.games.index');
        }
    }
}
