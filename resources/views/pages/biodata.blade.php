@extends('layouts.master')

@section('title')
    Biodata Saya (My Gweh)
@endsection

@section('content')
    <p>Panggil Aku Babang Tamfan</p>

    <form action="/submit" method="POST">
        @csrf
        <label for="name">Nama:</label><br>
        <input type="text" id="name" name="name"> <br><br>

        <label for="bio">Usia:</label><br>
        <textarea id="bio" name="bio" cols="30" rows="10"></textarea><br><br>

        <button type="submit">Simpan</button> <br><br>
    </form>
    <a href="/">Kembali</a>
@endsection
