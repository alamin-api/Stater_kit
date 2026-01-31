<?php

namespace App\Http\Controllers\Web\Backend\User;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class UserController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = User::user()->latest()->get();
            return DataTables::of($query)
                ->addColumn('serial', function ($row) {
                    static $i = 1000;
                    $i++;
                    return 'U-' . $i;
                })
                ->addColumn('name', fn(User $u) => $u->first_name . ' ' . $u->last_name ?? 'N/A')
                ->addColumn('phone', fn(User $u) => $u->phone ?? 'N/A')
                ->addColumn('singed_up', fn(User $u) => $u->created_at?->format('d-m-Y') ?? 'N/A')
                ->addColumn('last_application', function (User $u) {
                    $lastApp = $u->candidateProfile?->applications?->first();
                    return $lastApp ? $lastApp->created_at->format('d M Y') : 'N/A';
                })
                ->addColumn('is_active', function (User $u) {
                    $next    = $u->is_active ? 0 : 1;
                    $checked = $u->is_active ? 'checked' : '';
                    return '
                        <a href="#" class="change_status" data-id="' . $u->id . '" data-enabled="' . $next . '"
                            data-title="Do you want to ' . ($next ? 'Enable' : 'Disable') . ' it?"
                            data-description="' . ($next ? 'He will access account' : 'He will be disabled') . '"
                            data-bs-toggle="modal" data-bs-target="#statusModal">
                            <label class="switch">
                                <input type="checkbox" ' . $checked . '>
                                <span class="slider round"></span>
                            </label>
                        </a>';
                })
                ->addColumn('action', function (User $u) {
                    return view('components.action-buttons', [
                        'id'     => $u->id,
                        'show'   => 'users.show',
                        'delete' => true,
                    ])->render();
                })

                ->rawColumns(['is_active', 'action'])
                ->make(true);
        }

        return view('backend.layouts.users.index');
    }

    /**
     * Register .
     */
    public function store(Request $request)
    {
        $validated = Validator::make($request->all(), [
            'name'     => 'required|string|min:3',
            'email'    => 'required|email|unique:users',
            'password' => 'required|confirmed|min:8',
        ]);

        if ($validated->fails()) {
            return redirect()->back()
                ->withErrors($validated)
                ->withInput();
        }

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('success', 'Registration successful. Please wait for approval!');
    }

    public function show(User $user)
    {
        dd(Job::where('id', 1)->get());
        return view('backend.layouts.users.show', compact('user'));
    }

    public function updateAccountStatus(Request $request, User $user)
    {
        $request->validate(['is_active' => 'required|boolean']);
        $user->update(['is_active' => (bool) $request->is_active]);
        return response()->json(['status' => 'success']);
    }

    public function destroy(User $user)
    {
        deleteFile($user->avatar_path);
        $user->delete();
        return response()->json(['status' => 'success']);
    }
}
