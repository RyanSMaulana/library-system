@extends('layouts.app')

@section('title', 'Daftar Peminjaman')

@section('content')
    <h3>Daftar Peminjaman</h3>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p style="color: red; margin: 4px 0;">{{ $error }}</p>
        @endforeach
    @endif

    <p><a href="{{ route('borrowings.create') }}"><button>+ Tambah peminjaman</button></a></p>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Anggota</th>
                <th>Petugas</th>
                <th>Tanggal Pinjam</th>
                <th>Jatuh Tempo</th>
                <th>Tanggal Kembali</th>
                <th>Buku</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($borrowings as $borrowing)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $borrowing->member?->name }}</td>
                    <td>{{ $borrowing->user?->name }}</td>
                    <td>{{ $borrowing->borrowing_date }}</td>
                    <td>{{ $borrowing->due_date }}</td>
                    <td>{{ $borrowing->return_date ?? '-' }}</td>
                    <td>
                        @foreach($borrowing->details as $detail)
                            <p>{{ $detail->book?->title }} ({{ $detail->quantity }})</p>
                        @endforeach
                    </td>
                    <td>{{ $borrowing->status }}</td>
                    <td>
                        @if($borrowing->status === 'borrowed')
                            <form
                                action="{{ route('borrowings.return', $borrowing) }}"
                                method="POST"
                                style="display:inline"
                            >
                                @csrf
                                @method('PATCH')

                                <button type="submit" onclick="return confirm('kembalikan peminjaman ini?')">
                                    Kembalikan
                                </button>
                            </form>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
