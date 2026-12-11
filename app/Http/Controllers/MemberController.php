<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;

class MemberController extends Controller
{
    public function index() {
        $title = 'Daftar Member';
        $description = 'Daftar member yang terdaftar di perpustakaan:';

        $members = Member::all();

        return view('members.index', compact(
            'title',
            'description',
            'members'
        ));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Member::create($validated);

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil disimpan.');
    }
}
    