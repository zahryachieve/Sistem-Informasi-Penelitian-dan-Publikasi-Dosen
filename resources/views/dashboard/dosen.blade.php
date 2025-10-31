@extends('layouts.app')
@section('title','Dashboard Dosen')
@section('content')
<div class="container-fluid">
    <h4 class="mb-4"><i class="bi bi-house-door"></i> Dashboard Dosen</h4>
    <div class="alert alert-info">
        Selamat datang, <strong>{{ Auth::user()->name }}</strong>!  
        Ini adalah rekap penelitian dan publikasi Anda.
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Total Penelitian Saya</h5>
                    <h2>{{ $myResearch }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Publikasi Tersimpan</h5>
                    <h2>{{ $myPublication }}</h2>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
