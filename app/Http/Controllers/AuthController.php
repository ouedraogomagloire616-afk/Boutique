<?php

namespace App\Http\Controllers;

use App\Models\Connecteurs;
use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function index()
    {
        return view('/Bazarhd/connection');
    }
  // POST /api/auth/register
    public function register(Request $request): JsonResponse {
        $data = $request->validate([
            'first_name' => 'required|string|max:60',
            'last_name'  => 'required|string|max:60',
            'email'      => 'required|email|unique:users,email',
            'phone'      => 'required|string|max:25|unique:users,phone',
            'password'   => 'required|string|min:8',
            'role'       => 'required|in:buyer,seller',
            'shop_name'  => 'required_if:role,seller|string|max:100|nullable',
            'category_id'=> 'required_if:role,seller|integer|exists:categories,id|nullable',
        ]);

        $user = Connecteurs::create([
            'first_name' => $data['first_name'],
            'last_name'  => $data['last_name'],
            'email'      => strtolower($data['email']),
            'phone'      => $data['phone'],
            'password'   => $data['password'],
            'role'       => $data['role'],
            'initials'   => strtoupper(mb_substr($data['first_name'],0,1).mb_substr($data['last_name'],0,1)),
        ]);

        if ($data['role'] === 'seller' && !empty($data['shop_name'])) {
            Shop::create([
                'owner_id'    => $user->id,
                'category_id' => $data['category_id'],
                'name'        => $data['shop_name'],
                'slug'        => Str::slug($data['shop_name']).'-'.Str::random(4),
                'phone'       => $data['phone'],
                'email'       => strtolower($data['email']),
            ]);
        }

        $token = $user->createToken('bazarhub-token', ['*'], now()->addDays(30))->plainTextToken;

        return $this->success([
            'token' => $token,
            'Connecteurs'  => $user->only('id','first_name','last_name','email','role','initials'),
        ], 'Compte créé avec succès.', 201);
    }

    // POST /api/auth/login
    public function login(Request $request): JsonResponse {
        $data = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        $user = Connecteurs::where('email', strtolower($data['email']))->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return $this->error('Email ou mot de passe incorrect.', 401);
        }
        if (!$user->is_active) {
            return $this->error('Ce compte est désactivé. Contactez le support.', 403);
        }

        $user->update(['last_login_at' => now()]);
        $user->tokens()->where('name', 'bazarhub-token')->delete(); // invalider anciens tokens

        $token = $user->createToken('bazarhub-token', ['*'], now()->addDays(30))->plainTextToken;
        $shop  = $user->isSeller() ? $user->shop : null;

        return $this->success([
            'token' => $token,
            'connecteurs'  => $user->makeHidden(['password','remember_token']),
            'shop'  => $shop,
        ], 'Connexion réussie.');
    }

    // POST /api/auth/logout
    public function logout(Request $request): JsonResponse {
        $request->user()->currentAccessToken()->delete();
        return $this->success(null, 'Déconnexion réussie.');
    }

    // GET /api/auth/me
    public function me(Request $request): JsonResponse {
        $user = $request->user()->load('shop');
        return $this->success($user->makeHidden(['password','remember_token']));
    }

    // POST /api/auth/forgot-password
    public function forgotPassword(Request $request): JsonResponse {
        $request->validate(['email' => 'required|email']);
        Password::sendResetLink($request->only('email'));
        // Réponse identique qu'il existe ou non (sécurité)
        return $this->success(null, 'Si cet email existe, un lien de réinitialisation a été envoyé.');
    }

    // POST /api/auth/reset-password
    public function resetPassword(Request $request): JsonResponse {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $status = Password::reset($request->only('email','password','password_confirmation','token'),
            function (User $user, string $password) {
                $user->forceFill(['password' => $password])->save();
                $user->tokens()->delete();
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return $this->error('Token invalide ou expiré.', 401);
        }
        return $this->success(null, 'Mot de passe réinitialisé. Veuillez vous reconnecter.');
    }
}
