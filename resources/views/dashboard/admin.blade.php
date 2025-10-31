@extends('layouts.app')
@section('title','Dashboard Admin')
@section('content')
<div class="container-fluid">
    <h4 class="mb-4"><i class="bi bi-speedometer2"></i> Dashboard Admin</h4>
    <div class="row">
        <div class="col-md-4">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5>Total Penelitian</h5>
                    <h2>{{ $totalResearch }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5>Penelitian Selesai</h5>
                    <h2>{{ $completedResearch }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5>Total Dosen</h5>
                    <h2>{{ $totalDosen }}</h2>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
