@extends('layouts.kepala-sekolah')

@section('title', 'Dashboard Kepala Sekolah')

@section('content')

<div class="row g-3">

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted">Total Guru</div>
                <h3 class="mb-0">32</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted">Absensi Hari Ini</div>
                <h3 class="mb-0">28</h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="text-muted">Kelas Aktif</div>
                <h3 class="mb-0">12</h3>
            </div>
        </div>
    </div>

</div>

@endsection
