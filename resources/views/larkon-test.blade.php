@extends('layouts.larkon')

@section('title', 'Welcome, ' . (auth()->user()->name ?? 'User') . '!')

@section('content')

    <div class="card">
        <div class="card-body">
            <h4 class="card-title">Larkon Berhasil Dimuat</h4>
            <p class="text-muted mb-0">
                Ini adalah halaman pengujian layout Larkon.
            </p>
        </div>
    </div>

@endsection