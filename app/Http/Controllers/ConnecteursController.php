<?php

namespace App\Http\Controllers;

use App\Models\Connecteurs;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class ConnecteursController extends Controller
{

     public function show(Request $request): JsonResponse {
        return $this->success($request->user()->makeHidden(['password','remember_token']));
    }

    public function update(Request $request): JsonResponse {
        $data = $request->validate([
            'first_name' => 'sometimes|string|max:60',
            'last_name'  => 'sometimes|string|max:60',
            'phone'      => 'sometimes|string|max:25|unique:users,phone,'.$request->user()->id,
            'avatar_url' => 'sometimes|nullable|url|max:500',
        ]);
        $request->user()->update($data);
        return $this->success(null, 'Profil mis à jour.');
    }

    public function changePassword(Request $request): JsonResponse {
        $data = $request->validate([
            'current_password' => 'required|string',
            'password'         => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($data['current_password'], $request->user()->password)) {
            return $this->error('Mot de passe actuel incorrect.', 401);
        }

        $request->user()->update(['password' => $data['password']]);
        $request->user()->tokens()->where('id','!=',$request->user()->currentAccessToken()->id)->delete();
        return $this->success(null, 'Mot de passe modifié.');
    }
}
