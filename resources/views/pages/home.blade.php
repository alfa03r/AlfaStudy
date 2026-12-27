@extends('layouts.master')

@section('title')
    Home Page
@endsection

@section('content')
    <h1>Selamat Datang User <b><i>{{ $name }}</i></b></h1>

    <p>Bio Anda {{ $bio }}</p>
@endsection
