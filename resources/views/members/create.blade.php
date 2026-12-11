@extends('layouts.app')

@section('title', 'Tambah Anggota')

@section('content')
    <h3>Tambah anggota baru</h3>
    <form action="{{ route('members.store') }}" method="POST">
        @csrf

        <div style="margin-bottom: 12px;">
            <label>Nama anggota</label><br>
            <input type="text" name="name" placeholder="Nama anggota"
            value="{{ old('name') }}">

            @error('name')
                <p style="color: red; margin: 4px 0;">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">
            Simpan
        </button>
    </form>
@endsection
