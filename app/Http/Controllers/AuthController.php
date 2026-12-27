<?php
// app/Http/Controllers/AuthController.php
namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'company_name' => 'required|string|max:200',
            'phone'        => 'nullable|string|max:20',
            'name'         => 'required|string|max:150',
            'email'        => 'required|email|max:190|unique:users,email',
            'password'     => 'required|min:8|confirmed',
        ]);

        $user = DB::transaction(function () use ($data) {
            $company = Company::create(['name' => $data['company_name'], 'phone' => $data['phone'] ?? null]);

            return User::create([
                'company_id' => $company->id,
                'name'       => $data['name'],
                'email'      => $data['email'],
                'password'   => $data['password'],
            ]);
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function login(Request $request)
    {
        $cred = $request->validate(['email' => 'required|email', 'password' => 'required']);

        if (! Auth::attempt($cred, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email or password is wrong'])->onlyInput('email');
        }

        if (! Auth::user()->company->is_active) {
            Auth::logout();
            return back()->withErrors(['email' => 'Company account is inactive']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
