<?php

namespace App\Http\Controllers\Admin;

use App\Models\Team;
use App\Models\Game;
use App\Models\User;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class TeamController extends Controller
{
    public function index()
    {
        $data['pageTitle'] = 'All Teams';
        return view('admin.teams.index', $data);
    }

    public function list(Request $request)
    {
        if ($request->ajax()) {
            $data = Team::with(['game', 'captaindata'])->orderBy('id', 'desc')->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('logo', function ($data) {
                    if (!empty($data->logo)) {
                        $path = getMedia($data->logo);
                        return '<img src="' . $path . '" alt="' . $data->name . '" width="50" height="50" style="object-fit: cover; border-radius: 5px;">';
                    } else {
                        return '<span class="badge badge-secondary">No Logo</span>';
                    }
                })
                ->addColumn('game_name', function ($data) {
                    return $data->game ? $data->game->game_name : 'N/A';
                })
                ->addColumn('captain_name', function ($data) {
                    return $data->captaindata ? $data->captaindata->username : 'N/A';
                })
                ->addColumn('members_count', function ($data) {
                    $count = TeamMember::where(['team_id' => $data->id, 'status' => 1])->count();
                    return '<span class="badge badge-info">' . $count . '</span>';
                })
                ->addColumn('created_at', function ($data) {
                    return $data->created_at->format('Y-m-d H:i');
                })
                ->addColumn('action', function ($row) {
                    $actionBtn = '';

                    if (Auth::user()->can('view-teams')) {
                        $actionBtn .= "<a href='" . route('admin.teams.show', $row) . "'><i class='fa fa-eye text-warning m-1'></i></a>";
                    }

                    if (Auth::user()->can('edit-team')) {
                        $actionBtn .= "<a href='" . route('admin.teams.edit', $row) . "'><i class='fa fa-edit text-info m-1'></i></a>";
                    }

                    if (Auth::user()->can('delete-team')) {
                        $actionBtn .= "<a href='" . route('admin.teams.delete', $row) . "' onclick=\"return confirm('Are you sure you want to delete this team?');\">
                            <i class='fa fa-trash text-danger m-1'></i>
                        </a>";
                    }

                    if (empty($actionBtn)) {
                        $actionBtn = "<span class='text-danger'>Permission not granted</span>";
                    }

                    return $actionBtn;
                })
                ->rawColumns(['action', 'logo', 'members_count'])
                ->make(true);
        }
    }

    public function create()
    {
        $data['pageTitle'] = 'Create Team';
        $data['games'] = Game::where('status', '1')->get();
        $data['users'] = User::select('id', 'username', 'email')->get();
        return view('admin.teams.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'game_id' => 'required|exists:games,id',
            'captain' => 'required|exists:users,id',
            'about' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $team = new Team();
        $team->name = $request->name;
        $team->game_id = $request->game_id;
        $team->captain = $request->captain;
        $team->about = $request->about;

        if ($request->hasFile('logo')) {
            $team->logo = storeMedia($request->file('logo'), 'teamlogo');
        }

        $team->save();

        // Add captain as team member
        TeamMember::create([
            'user_id' => $request->captain,
            'team_id' => $team->id,
            'status' => 1
        ]);

        session()->flash('message', 'Team created successfully');
        return redirect()->route('admin.teams.index');
    }

    public function show($id)
    {
        $data['pageTitle'] = 'Team Details';
        $data['team'] = Team::with(['game', 'captaindata', 'teamMember.user'])->findOrFail($id);
        return view('admin.teams.view', $data);
    }

    public function edit($id)
    {
        $data['pageTitle'] = 'Edit Team';
        $data['team'] = Team::findOrFail($id);
        $data['games'] = Game::where('status', '1')->get();
        $data['users'] = User::select('id', 'username', 'email')->get();
        return view('admin.teams.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'game_id' => 'required|exists:games,id',
            'captain' => 'required|exists:users,id',
            'about' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $team = Team::findOrFail($id);
        $oldCaptain = $team->captain;

        $team->name = $request->name;
        $team->game_id = $request->game_id;
        $team->captain = $request->captain;
        $team->about = $request->about;

        if ($request->hasFile('logo')) {
            $team->logo = storeMedia($request->file('logo'), 'teamlogo');
        }

        $team->save();

        // Update team membership if captain changed
        if ($oldCaptain != $request->captain) {
            // Remove old captain from team members if exists
            TeamMember::where(['user_id' => $oldCaptain, 'team_id' => $id])->delete();
            
            // Add new captain as team member if not already exists
            TeamMember::firstOrCreate([
                'user_id' => $request->captain,
                'team_id' => $id
            ], [
                'status' => 1
            ]);
        }

        session()->flash('message', 'Team updated successfully');
        return redirect()->route('admin.teams.index');
    }

    public function delete($id)
    {
        $team = Team::findOrFail($id);
        
        // Delete team members first
        TeamMember::where('team_id', $id)->delete();
        
        // Delete the team
        $team->delete();

        session()->flash('message', 'Team deleted successfully');
        return redirect()->route('admin.teams.index');
    }
}