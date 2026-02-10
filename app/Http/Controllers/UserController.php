<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Resources\UserResource;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Requests\StoreUserRequest;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $trashed = $request->query('trashed');
        if ($trashed === 'true') {
            $users = User::onlyTrashed()->get();
        } else {
            $users = User::all();
        }
        return UserResource::collection($users);
    }

    public function show(User $user)
    {
        return UserResource::make($user);
    }

    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Str::random(8);
        if (empty($data['hiring_date'])) {
            $data['hiring_date'] = now()->toDateString();
        }
        $user = User::create($data);
        return response()->json(UserResource::make($user), 201);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->all();
        $user->update($data);
        return response()->json(UserResource::make($user));
    }

        public function destroy(User $user)
        {
            $user->delete(); // Soft delete
            return response()->json(['message' => 'Usuario eliminado correctamente']);
        }

        public function restore($id)
    {
        $user = User::onlyTrashed()->find($id);
        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado entre los eliminados.'], 404);
        }
        $user->restore();
        return response()->json(['message' => 'Usuario restaurado correctamente.']);
    }
}
