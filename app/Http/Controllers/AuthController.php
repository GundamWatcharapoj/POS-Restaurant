<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // เพิ่มเพื่อดึง members

class AuthController extends Controller
{
    // แสดงหน้า register
    public function showRegister()
    {
        return view('register');
    }

    // Register user
    public function register(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:50',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:6',
            ]);

            User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),

            ]);

            return redirect()->route('register')->with('success', 'Register successfully!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->route('register')
                ->withErrors($e->errors())
                ->withInput()
                ->with('error', 'Register failed! Please check your input.');
        } catch (\Exception $e) {
            return redirect()->route('register')
                ->with('error', 'Something went wrong! Please try again.');
        }
    }

    // แสดงหน้า login
    public function showLogin()
    {
        return view('login');
    }

    // Login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('main');
        }

        return back()->with('error', 'Email or password not correct')->withInput();
    }

    // Main
    public function main()
    {
        $user = Auth::user();
        $products = Product::where('status', 'available')->get();
        return view('main', compact('user', 'products'));
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('welcome');
    }

    // ฟังก์ชัน order (POS) - แก้ไขเพื่อรองรับ member
    public function order()
    {
        $user = Auth::user();

        // สินค้าที่ขายได้
        $products = Product::where('status', 'available')->get();

        // ดึงสมาชิกจากตาราง members
        $members = DB::table('members')->select('id', 'name')->get();

        // ส่งตัวแปรไป view
        return view('order', compact('user', 'products', 'members'));
    }

    public function history()
    {
        $user = Auth::user();
        return view('history', compact('user'));
    }

    public function registerMember()
    {
        $user = Auth::user();
        return view('registermember', compact('user'));
    }

    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'image' => 'required|image'
        ]);

        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('images'), $imageName);

        Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'image' => $imageName
        ]);

        return "บันทึกสินค้าเรียบร้อยแล้ว!";
    }
}
