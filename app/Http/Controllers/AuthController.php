<?php

namespace App\Http\Controllers;

use App\Models\Beneficiary;
use App\Models\Camp;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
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
            'password' => 'required|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user'
        ]);

        return redirect('/login')->with('success', 'تم إنشاء الحساب بنجاح');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect('/projects');
        }

        return back()->withErrors(['email' => 'بيانات الدخول غير صحيحة']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
    public function dashboard()
    {
$activeProjects = Project::where('PROJECT_STATUS', '1')->count();
    $inactiveProjects = Project::where('PROJECT_STATUS', '2')->count();
    $campsCount = Camp::count();
    $beneficiariesCount = Beneficiary::count();

      $projectStats = [
        'active' => $activeProjects,
        'inactive' => $inactiveProjects
    ];

    // بيانات المخيمات والمستفيدين للرسم البياني الصغير
    $campBeneficiaryStats = [
        'camps' => $campsCount,
        'beneficiaries' => $beneficiariesCount
    ];

    return view('dashboard', compact('activeProjects', 'inactiveProjects', 'campsCount', 'beneficiariesCount', 'projectStats', 'campBeneficiaryStats'));
    }
}
