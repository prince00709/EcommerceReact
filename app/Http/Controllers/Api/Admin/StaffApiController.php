<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission as AppPermission;
use App\Models\RoleTranslation;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role as SpatieRole;

class StaffApiController extends Controller
{
    protected function assertAdmin(Request $request)
    {
        $user = $request->user();
        if (!$user || !in_array($user->user_type, ['admin', 'staff'], true)) {
            return response()->json(['result' => false, 'message' => 'Unauthorized'], 403);
        }

        return null;
    }

    public function staffIndex(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $q = Staff::with(['user', 'role'])->latest();
        if ($search = $request->query('search')) {
            $q->whereHas('user', function ($uq) use ($search) {
                $uq->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $items = $q->paginate((int) $request->query('per_page', 15));

        return response()->json(['result' => true, 'data' => $items]);
    }

    public function staffStore(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'mobile' => 'nullable|string|max:50',
            'password' => 'required|string|min:6',
            'role_id' => 'required|integer|exists:roles,id',
        ]);

        if ((int) $data['role_id'] === 1) {
            return response()->json(['result' => false, 'message' => 'Invalid role selected'], 422);
        }

        try {
            $staff = DB::transaction(function () use ($data) {
                $user = new User();
                $user->name = $data['name'];
                $user->email = $data['email'];
                $user->phone = $data['mobile'] ?? null;
                $user->user_type = 'staff';
                $user->password = Hash::make($data['password']);
                $user->email_verified_at = now();
                $user->save();

                $staff = new Staff();
                $staff->user_id = $user->id;
                $staff->role_id = $data['role_id'];
                $staff->save();

                $role = SpatieRole::findOrFail($data['role_id']);
                $user->syncRoles([$role->name]);

                return $staff->load(['user', 'role']);
            });

            return response()->json([
                'result' => true,
                'message' => 'Staff has been inserted successfully',
                'data' => $staff,
            ]);
        } catch (\Throwable $e) {
            return response()->json(['result' => false, 'message' => $e->getMessage() ?: 'Something went wrong'], 500);
        }
    }

    public function staffUpdate(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $staff = Staff::with('user')->findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($staff->user_id)],
            'mobile' => 'nullable|string|max:50',
            'password' => 'nullable|string|min:6',
            'role_id' => 'required|integer|exists:roles,id',
        ]);

        if ((int) $data['role_id'] === 1) {
            return response()->json(['result' => false, 'message' => 'Invalid role selected'], 422);
        }

        try {
            DB::transaction(function () use ($staff, $data) {
                $user = $staff->user;
                $user->name = $data['name'];
                $user->email = $data['email'];
                $user->phone = $data['mobile'] ?? null;
                if (!empty($data['password'])) {
                    $user->password = Hash::make($data['password']);
                }
                $user->save();

                $staff->role_id = $data['role_id'];
                $staff->save();

                $role = SpatieRole::findOrFail($data['role_id']);
                $user->syncRoles([$role->name]);
            });

            return response()->json([
                'result' => true,
                'message' => 'Staff has been updated successfully',
                'data' => $staff->fresh(['user', 'role']),
            ]);
        } catch (\Throwable $e) {
            return response()->json(['result' => false, 'message' => $e->getMessage() ?: 'Something went wrong'], 500);
        }
    }

    public function staffDestroy(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        if (env('DEMO_MODE') === 'On') {
            return response()->json(['result' => false, 'message' => 'Data can not change in demo mode.'], 403);
        }

        $staff = Staff::with('user')->findOrFail($id);
        $userId = $staff->user_id;
        Staff::destroy($staff->id);
        if ($userId) {
            User::destroy($userId);
        }

        return response()->json(['result' => true, 'message' => 'Staff has been deleted successfully']);
    }

    public function rolesIndex(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $roles = SpatieRole::with('permissions')
            ->where('id', '!=', 1)
            ->orderByDesc('id')
            ->get()
            ->map(fn ($role) => $this->formatRole($role));

        return response()->json(['result' => true, 'data' => $roles]);
    }

    public function roleShow(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $role = SpatieRole::with('permissions')->findOrFail($id);
        if ((int) $role->id === 1) {
            return response()->json(['result' => false, 'message' => 'Forbidden'], 403);
        }

        return response()->json(['result' => true, 'data' => $this->formatRole($role)]);
    }

    public function roleStore(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $data = $request->validate([
            'name' => 'required|string|max:255|unique:roles,name',
            'permissions' => 'nullable|array',
            'permissions.*' => 'integer|exists:permissions,id',
        ]);

        $role = SpatieRole::create(['name' => $data['name'], 'guard_name' => 'web']);
        if (!empty($data['permissions'])) {
            $role->syncPermissions($data['permissions']);
        }

        $role_translation = RoleTranslation::firstOrNew([
            'lang' => env('DEFAULT_LANGUAGE', 'en'),
            'role_id' => $role->id,
        ]);
        $role_translation->name = $data['name'];
        $role_translation->save();

        return response()->json([
            'result' => true,
            'message' => 'New Role has been added successfully',
            'data' => $this->formatRole($role->load('permissions')),
        ]);
    }

    public function roleUpdate(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $role = SpatieRole::findOrFail($id);
        if ((int) $role->id === 1) {
            return response()->json(['result' => false, 'message' => 'Forbidden'], 403);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('roles', 'name')->ignore($role->id)],
            'permissions' => 'nullable|array',
            'permissions.*' => 'integer|exists:permissions,id',
            'lang' => 'nullable|string',
        ]);

        $lang = $data['lang'] ?? env('DEFAULT_LANGUAGE', 'en');
        if ($lang === env('DEFAULT_LANGUAGE', 'en')) {
            $role->name = $data['name'];
            $role->save();
        }

        $role->syncPermissions($data['permissions'] ?? []);

        $role_translation = RoleTranslation::firstOrNew(['lang' => $lang, 'role_id' => $role->id]);
        $role_translation->name = $data['name'];
        $role_translation->save();

        return response()->json([
            'result' => true,
            'message' => 'Role has been updated successfully',
            'data' => $this->formatRole($role->load('permissions')),
        ]);
    }

    public function roleDestroy(Request $request, $id)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        if (env('DEMO_MODE') === 'On') {
            return response()->json(['result' => false, 'message' => 'Data can not change in demo mode.'], 403);
        }

        if ((int) $id === 1) {
            return response()->json(['result' => false, 'message' => 'Forbidden'], 403);
        }

        if (Staff::where('role_id', $id)->exists()) {
            return response()->json(['result' => false, 'message' => 'Role is assigned to staff members. Reassign them first.'], 422);
        }

        RoleTranslation::where('role_id', $id)->delete();
        SpatieRole::destroy($id);

        return response()->json(['result' => true, 'message' => 'Role has been deleted successfully']);
    }

    public function permissionsGrouped(Request $request)
    {
        if ($res = $this->assertAdmin($request)) {
            return $res;
        }

        $addons = [
            'offline_payment', 'club_point', 'pos_system', 'paytm', 'seller_subscription',
            'otp_system', 'refund_request', 'affiliate_system', 'african_pg', 'delivery_boy',
            'auction', 'wholesale',
        ];

        $groups = AppPermission::query()
            ->orderBy('section')
            ->orderBy('name')
            ->get()
            ->groupBy('section')
            ->filter(function ($perms, $section) use ($addons) {
                if (in_array($section, $addons, true)) {
                    return function_exists('addon_is_activated') ? addon_is_activated($section) : true;
                }

                return true;
            })
            ->map(function ($perms, $section) {
                return [
                    'section' => $section,
                    'label' => Str::headline((string) $section),
                    'permissions' => $perms->map(fn ($p) => [
                        'id' => $p->id,
                        'name' => $p->name,
                        'label' => Str::headline($p->name),
                    ])->values(),
                ];
            })
            ->values();

        return response()->json(['result' => true, 'data' => $groups]);
    }

    protected function formatRole(SpatieRole $role): array
    {
        return [
            'id' => $role->id,
            'name' => $role->name,
            'permissions_count' => $role->permissions->count(),
            'permission_ids' => $role->permissions->pluck('id')->values(),
            'permissions' => $role->permissions->map(fn ($p) => [
                'id' => $p->id,
                'name' => $p->name,
                'section' => $p->section ?? null,
            ])->values(),
        ];
    }
}
