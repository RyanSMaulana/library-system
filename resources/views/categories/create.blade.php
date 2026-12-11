@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
    <h3>Tambah kategori baru</h3>
    <form action="{{ route('categories.store') }}" method="POST">
        @csrf

        <div style="margin-bottom: 12px;">
            <label>Nama kategori</label><br>
            <input type="text" name="name" placeholder="Nama kategori"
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
