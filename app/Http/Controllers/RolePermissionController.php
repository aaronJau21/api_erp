<?php

namespace App\Http\Controllers;

use App\Exceptions\NotFoundException;
use App\Http\Requests\RolePermission\RoleRequest;
use App\Http\Requests\RolePermission\RoleUpdateRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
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

        $perPage = min(max($request->integer('per_page', 10), 1), 100);

        $roles = Role::with('permissions')->whereLike('name', "%{$search}%")->orderByDesc('id')->paginate($perPage);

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

        if (! $role) {
            throw new NotFoundException('No se encontro el Permiso');
        }

        $role->permissions->makeHidden('pivot');

        return response()->json([
            'role' => $role,
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(RoleUpdateRequest $request, int $id): JsonResponse
    {
        $role = Role::findOrFail($id);

        $role->update(['name' => $request->name]);
        $role->syncPermissions($request->permissions);

        return response()->json([
            'role' => [
                'id' => $role->id,
                'name' => $role->name,
                'permission_pluck' => $role->permissions->pluck('name'),
                'created_at' => $role->created_at->format('Y-m-d h:i A'),
            ],
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): Response
    {

        $role = Role::where('id', $id)->first();

        if (! $role) {
            throw new NotFoundException('No se encontro el Permiso');
        }

        $role->delete();

        return response()->noContent();
    }
}
