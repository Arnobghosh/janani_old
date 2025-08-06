<?php

namespace App\Http\Controllers;

use Session;
use App\Models\User;
use App\Models\Branch;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Yajra\Datatables\Datatables;
use App\Models\PermissionCategory;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;


class UserPermissionController extends Controller
{

    public $branch_id;
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $this->branch_id = Auth::user()->branch_id;
            return $next($request);
        });
    }
    // Function for data view page
    public function User()
    {
        $all_branch = Branch::when($this->branch_id > 0, function ($query) {
            return $query->where('id', $this->branch_id);
        })->get();
        $role_permissions = Role::with('permissions')->get();
        return view('admin.user', compact('role_permissions', 'all_branch'));
    }

    public function DatatableData()
    {
        $posts = User::get();
        return DataTables::of($posts)
            ->addIndexColumn()
            ->addColumn('permissions', function ($data) {
                // Get all permission names for the user
                $permissions = $data->getPermissionNames();
                if ($permissions->isEmpty()) {
                    return '<span class="badge bg-secondary">No Permission</span>';
                }
                // Display each permission as a badge
                return $permissions->map(function ($perm) {
                    return '<span class="badge bg-success" style="margin:1px;">' . e($perm) . '</span>';
                })->implode(' ');
            })
            ->addColumn('action', function ($data) {
                $htmlData = '';
                $htmlData .= '<a href="' . route('user-restriction', ['id' => "$data->id"]) . '" data-id="' . $data->id . '" class="btn btn-primary btn-sm" title="Permission"><i class="fa fa-lock"></i></a>&nbsp;';
                $htmlData .= '<a href="javascript:void(0)" data-id="' . $data->id . '" class="btn btn-info btn-sm tableEdit" title="Edit"><i class="fa fa-edit"></i></a>&nbsp;';
                $htmlData .= '<a href="javascript:void(0)" data-id="' . $data->id . '" class="btn btn-danger btn-sm tableDelete" title="Delete"><i class="fa fa-trash"></i></a>';
                return $htmlData;
            })
            ->rawColumns(['action', 'permissions'])
            ->toJson();
    }

    public function UserInsert(Request $request)
    {
        if ($request->has('delete')) {
            $query = User::find($request->delete);
            $query->delete();

            $message = 'User Deleted Successfully!';
        } else {
            $request->validate([
                'name' => 'required',
                'email' => 'required',
            ]);

            $message = 'User Create Successfully!';

            if ($request->has('id')) {
                $query = User::find($request->id);
                $message = 'User Updated Successfully!';

                if (!$query) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Not Found, Please Try Again...',
                    ], 422);
                }
            } else {
                $query = new User();
            }


            $query->name  = $request->name;
            $query->email = $request->email;
            $query->branch_id = $request->branch_id;
            $query->type  = $request->user_role;
            if (!empty($request->password)) {
                $query->password = Hash::make($request->password);
            }
            $query->save();
            $query->assignRole($request->user_role);
            // $query->syncRoles($request->user_role);
        }

        return response()->json([
            'status' => 'success',
            'message' => $message
        ]);
    }

    public function UserEdit(Request $request)
    {
        $query = User::find($request->id);
        if (!$query) {
            return response()->json([
                'status' => 'error',
                'message' => 'Not Found, Please Try Again...',
            ], 422);
        }

        return response()->json([
            'status' => 'success',
            'data' => $query,
        ]);
    }

    public function UserRestriction($id)
    {
        $user = User::find($id);
        $permissions = $user->getPermissionNames()->toArray();
        $permissionCategory = PermissionCategory::orderBy('type')->get();
        $permissionCategorys = $permissionCategory->groupBy('type');

        return view('admin.user_restictions', compact('permissionCategorys', 'user', 'permissions'));
    }

    public function UserRectictionsUpdate(Request $request)
    {
        $user = User::find($request->id);
        $user->syncPermissions($request->permission);
        Session::put('success', 'Permission Assign Successfully');
        return redirect('view');
    }

    // Function for add user role
    public function userRoleLists()
    {
        $role_permissions = Role::with('permissions')->get();
        // return $role_permissions;
        return view('admin.user_role_list', compact('role_permissions'));
    }

    public function userRole(Request $request)
    {
        if ($request->role) {
            $role = Role::findByName($request->role);
            $permissions = $role->getPermissionNames()->toArray();
        } else {
            $role = [];
            $permissions = [];
        }

        $permissionCategory     = PermissionCategory::orderBy('type')->get();
        $permissionCategorys = $permissionCategory->groupBy('type');

        return view('admin.user_role', compact('permissionCategorys', 'permissions', 'role'));
    }

    public function UserRoleUpdate(Request $request)
    {
        // return true;
        $role           = Role::where('name', $request->role)->firstOrNew();
        $role->name    = $request->role;
        $role->save();

        $role->syncPermissions($request->permission);

        Session::put('success', 'User Role Assign Successfully');
        return redirect()->route('user_role_list');
    }

    public function Language()
    {
        return view('language');
    }
}
