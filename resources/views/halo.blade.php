@extends('layouts.main')

@section('title', 'Halo')

@section('content')
    @if ($nama === 'Admin')
        <h1>Halo {{ $nama }}!</h1>
    @else
        <h1>Halo Pengunjung!</h1>
    @endif
@endsection
