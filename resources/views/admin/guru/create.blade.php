@extends('layouts.admin')

@section('title', 'Tambah Guru')

@section('content')

<div class="card border-0 shadow-sm">

    <div class="card-body">

        <h4 class="mb-3">Tambah Guru</h4>

        <form method="POST" action="{{ route('admin.guru.store') }}">
            @csrf

            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>NIP</label>
                <input type="text" name="nip" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            {{-- SWITCH AKTIF --}}
            <div class="form-check form-switch mb-3">
                <input class="form-check-input"
                       type="checkbox"
                       name="is_active"
                       value="1"
                       checked>

                <label class="form-check-label">
                    Aktif sebagai Guru
                </label>
            </div>

            <button class="btn btn-primary">
                Simpan
            </button>

        </form>

    </div>

</div>

@endsection
