@extends('layouts.main')

@section('title', 'Dashboard')

@section('content')
    <h2 class="text-2xl font-bold">Selamat Datang, {{ Auth::user()->name }}!</h2>
    <p class="mt-2">Anda login sebagai: <strong>{{ Auth::user()->role }}</strong></p>
@endsection