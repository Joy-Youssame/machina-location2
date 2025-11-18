<?php
namespace App\Http\Controllers;

use App\Services\PasswordService;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    protected $passwordService;
    
    public function __construct(PasswordService $passwordService)
    {
        $this->passwordService = $passwordService;
    }
    
    public function showRegister()
    {
        return view('auth.register');
    }
    
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string'
        ]);
        
        $errors = $this->passwordService->validatePassword($request->password);
        
        if (!empty($errors)) {
            return back()->withErrors(['password' => $errors])->withInput();
        }
        
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);
        
        return redirect('/login')->with('success', 'Compte créé avec succès');
    }
    
    public function showLogin()
    {
        return view('auth.login');
    }
    
    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();
        
        // Vérifier si le compte est bloqué
        if ($user && $user->locked_until && Carbon::now()->lt($user->locked_until)) {
            $remaining = Carbon::now()->diffInSeconds($user->locked_until);
            return back()->withErrors([
                'email' => "Compte bloqué. Temps restant : {$remaining} secondes"
            ])->with('lockout', $remaining);
        }
        
        if ($user && $user->login_attempts >= 3) {
            return back()->withErrors([
                'email' => 'Compte bloqué. Veuillez contacter le support.'
            ]);
        }
        
        if (Auth::attempt($request->only('email', 'password'))) {
            $user->update(['login_attempts' => 0, 'locked_until' => null]);
            return redirect()->intended('/dashboard');
        }
        
        if ($user) {
            $user->increment('login_attempts');
            
            if ($user->login_attempts == 2) {
                $user->update(['locked_until' => Carbon::now()->addSeconds(30)]);
                return back()->withErrors([
                    'email' => 'Tentative échouée. Attente de 30 secondes.'
                ])->with('lockout', 30);
            } elseif ($user->login_attempts >= 3) {
                $user->update(['locked_until' => Carbon::now()->addSeconds(45)]);
                return back()->withErrors([
                    'email' => 'Compte bloqué après 3 tentatives.'
                ])->with('lockout', 45);
            }
        }
        
        $attemptsLeft = 3 - ($user->login_attempts ?? 0);
        return back()->withErrors([
            'email' => "Identifiants incorrects. Tentatives restantes: {$attemptsLeft}"
        ]);
    }
    
    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
}
  
    