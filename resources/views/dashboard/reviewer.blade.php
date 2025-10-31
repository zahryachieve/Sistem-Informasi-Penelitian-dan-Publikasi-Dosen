@extends('layouts.app')
@section('title','Dashboard Reviewer')
@section('content')
<div class="container-fluid">
    <h4 class="mb-4"><i class="bi bi-clipboard-check"></i> Dashboard Reviewer</h4>
    <div class="row">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Penelitian Belum Direview</h5>
                    <h2>{{ $pendingReview }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Penelitian Sudah Direview</h5>
                    <h2>{{ $completedReview }}</h2>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
