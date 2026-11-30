<?php

namespace App\Http\Controllers\Api\Spa;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Session;

class AuthController extends Controller
{
    public function csrf()
    {
        return response()->json([
            'result' => true,
            'csrf_token' => csrf_token(),
        ]);
    }

    public function me(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'result' => false,
                'user' => null,
            ]);
        }

        return response()->json([
            'result' => true,
            'user' => $this->transformUser($user),
        ]);
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string',
            'password' => 'required|string',
            'user_type' => ['nullable', Rule::in(['customer', 'seller', 'admin', 'staff', 'delivery_boy'])],
            'remember' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'result' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $login = $request->email;
        $userType = $request->input('user_type', 'customer');

        $query = User::query()->where(function ($q) use ($login) {
            $q->where('email', $login)->orWhere('phone', $login);
        });

        if ($userType === 'admin') {
            $query->whereIn('user_type', ['admin', 'staff']);
        } elseif ($userType === 'staff') {
            $query->where('user_type', 'staff');
        } else {
            $query->where('user_type', $userType);
        }

        $user = $query->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'result' => false,
                'message' => translate('Invalid login credentials'),
            ], 401);
        }

        if ($user->banned) {
            return response()->json([
                'result' => false,
                'message' => translate('User is banned'),
            ], 403);
        }

        if ($user->user_type === 'seller' && optional($user->shop)->registration_approval == 0) {
            return response()->json([
                'result' => false,
                'message' => translate('Your seller account is under review. We will notify you once approved.'),
            ], 403);
        }

        Auth::login($user, (bool) $request->boolean('remember'));
        $request->session()->regenerate();

        if (session('temp_user_id') != null) {
            Cart::where('user_id', $user->id)->delete();
            Cart::where('temp_user_id', session('temp_user_id'))
                ->update([
                    'user_id' => $user->id,
                    'temp_user_id' => null,
                ]);
            Session::forget('temp_user_id');
        }

        $token = $user->createToken('SPA Token')->plainTextToken;

        return response()->json([
            'result' => true,
            'message' => translate('Successfully logged in'),
            'access_token' => $token,
            'token_type' => 'Bearer',
            'redirect' => $this->redirectFor($user),
            'user' => $this->transformUser($user),
        ]);
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'result' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->user_type = 'customer';
        $user->email_verified_at = now();
        $user->save();

        Auth::login($user);
        $request->session()->regenerate();
        $token = $user->createToken('SPA Token')->plainTextToken;

        return response()->json([
            'result' => true,
            'message' => translate('Registration successful'),
            'access_token' => $token,
            'token_type' => 'Bearer',
            'redirect' => '/',
            'user' => $this->transformUser($user),
        ]);
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        if ($user) {
            optional($user->currentAccessToken())->delete();
        }

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'result' => true,
            'message' => translate('Successfully logged out'),
        ]);
    }

    protected function transformUser(User $user): array
    {
        $permissions = [];
        try {
            if (method_exists($user, 'getAllPermissions')) {
                $permissions = $user->getAllPermissions()->pluck('name')->values()->all();
            }
        } catch (\Throwable $e) {
            $permissions = [];
        }

        return [
            'id' => $user->id,
            'type' => $user->user_type,
            'user_type' => $user->user_type,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'avatar' => $user->avatar,
            'avatar_original' => uploaded_asset($user->avatar_original),
            'email_verified' => $user->email_verified_at != null,
            'banned' => (bool) $user->banned,
            'permissions' => $permissions,
        ];
    }

    protected function redirectFor(User $user): string
    {
        return match ($user->user_type) {
            'admin', 'staff' => '/admin',
            'seller' => '/seller',
            'delivery_boy' => '/deliveryboy',
            default => '/dashboard',
        };
    }
}
