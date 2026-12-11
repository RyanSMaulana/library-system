@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <p>{{ $description }}</p>

    <p>Jumlah buku: {{ $bookCount }}</p>

    <p>Jumlah member: {{ $memberCount }}</p>

    <p>Jumlah kategori: {{ $categoriesCount }}</p>

    <p>Jumlah peminjaman aktif: {{ $borrowingCount }}</p>

    <p>Total stok buku: {{ $stockCount }}</p>
@endsection