<?php

namespace App\Http\Controllers;

use App\Exceptions\ConflictException;
use App\Http\Requests\users\UserRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class UserAccessController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $search = $request->string('search');

        $users = User::whereLike('name', "%{$search}%")->orderByDesc('id')->paginate(10);

        return response()->json([
            'total' => $users->total(),
            'users' => $users->map(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'surname' => $user->surname,
                'phone' => $user->phone,
                'type_document' => $user->type_document,
                'n_document' => $user->n_document,
                'address' => $user->address,
                'avatar' => $user->avatar,
                'gender' => $user->gender,
            ]),
        ]);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request): JsonResponse
    {
        $existsUserName = User::where('name', $request->name)->first();

        if ($existsUserName) {
            throw new ConflictException("El usuario con el nombre {$request->name} ya existe");
        }

        $existsUserSurname = User::where('surname', $request->surname)->first();

        Log::info($existsUserSurname);

        if ($existsUserSurname) {
            throw new ConflictException("El usuario con el apellido {$request->surname} ya existe");
        }

        $newUser = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'surname' => $request->surname,
            'phone' => $request->phone,
            'type_document' => $request->type_document,
            'n_document' => $request->n_document,
            'address' => $request->address,
            'avatar' => $request->avatar,
            'gender' => $request->gender,
        ]);

        return response()->json([
            'user' => $newUser
        ]);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
