<?php

namespace App\Http\Controllers;

use App\Http\Requests\RolePermission\RoleRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $search = $request->string('search');

        $roles = Role::with('permissions')->whereLike('name', "%{$search}%")->orderByDesc('id')->paginate(10);

        return response()->json([
            'total' => $roles->total(),
            'roles' => $roles->map(fn (Role $rol) => [
                'id' => $rol->id,
                'name' => $rol->name,
                'permission_pluck' => $rol->permissions->pluck('name'),
                'created_at' => $rol->created_at->format('Y-m-d h:i A'),
            ]),
        ]);
    }

    public function index_permissions(): JsonResponse
    {
        $permissions = Permission::select(['id', 'name'])->get();

        return response()->json([
            'permissions' => $permissions,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(RoleRequest $request): JsonResponse
    {
        $newRole = Role::create([
            'guard_name' => 'api',
            'name' => $request->name,
        ]);

        $newRole->givePermissionTo($request->permissions);

        return response()->json([
            'role' => [
                'id' => $newRole->id,
                'name' => $newRole->name,
                'permission_pluck' => $newRole->permissions->pluck('name'),
                'created_at' => $newRole->created_at->format('Y-m-d h:i A'),
            ],
        ], 201);

    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): JsonResponse
    {
        $role = Role::select(['id', 'name'])
            ->with('permissions:id,name')
            ->where('id', $id)
            ->first();

        $role->permissions->makeHidden('pivot');

        return response()->json([
            'role' => $role
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
