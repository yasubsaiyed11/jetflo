<?php
namespace App\Http\Controllers;
use App\Models\{ActivityLog, User};
use App\Support\Demo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash};

class AuthController extends Controller
{
    private function start(Request $r, User $u)
    {
        $r->session()->regenerate();
        session(['user' => ['name' => $u->name, 'email' => $u->email, 'role' => $u->role]]);
        ActivityLog::create(['user_id' => $u->id, 'action' => 'Logged in']);
        return redirect()->intended(Demo::home($u->role));
    }

    public function login(Request $r)
    {
        $c = $r->validate(['email' => 'required|email', 'password' => 'required']);
        if (!Auth::attempt($c + ['is_active' => true], $r->boolean('remember'))) return back()->withErrors(['email' => 'These credentials do not match our records.'])->onlyInput('email');
        return $this->start($r, Auth::user());
    }

    public function register(Request $r)
    {
        $d = $r->validate(['name' => 'required|max:120', 'company' => 'nullable|max:120', 'email' => 'required|email|unique:users', 'password' => 'required|min:8|confirmed']);
        $u = User::create($d + ['role' => 'purchaser']);
        $u->update(['password' => Hash::make($d['password'])]);
        Auth::login($u);
        return $this->start($r, $u);
    }

    public function logout(Request $r)
    {
        Auth::logout(); $r->session()->invalidate(); $r->session()->regenerateToken();
        return redirect()->route('home');
    }
}
