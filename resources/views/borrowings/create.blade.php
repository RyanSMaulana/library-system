@extends('layouts.app')

@section('content')

<div class="container">
    <h2>Tambah Peminjaman</h2>

    <form action="{{ route('borrowings.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Anggota</label>

            <select name="member_id" class="form-control">
                <option value="">Pilih Anggota</option>

                @foreach($members as $member)
                    <option value="{{ $member->id }}">
                        {{ $member->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Buku</label>

            <select name="book_id" class="form-control">
                <option value="">Pilih Buku</option>

                @foreach($books as $book)
                    <option value="{{ $book->id }}">
                        {{ $book->title }} (Stok: {{ $book->stock }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Jumlah</label>

            <input
                type="number"
                name="quantity"
                class="form-control"
                min="1"
                value="1"
            >
        </div>

        <button type="submit" class="btn btn-primary">
            Simpan Peminjaman
        </button>
    </form>
</div>

@endsection