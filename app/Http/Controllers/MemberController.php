<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:members,email',
            'address' => 'required|string',
        ]);

        Member::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
        ]);

        return redirect()->route('members.index')->with('success', 'บันทึกข้อมูลสมาชิกเรียบร้อยแล้ว');
    }

    public function index()
    {
        $members = Member::all();
        return view('members.index', compact('members'));
    }


}
