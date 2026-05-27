@extends('layouts.admin')

@section('title', 'Edit Guru')

@section('content')

<div class="card border-0 shadow-sm">

    <div class="card-body">

        <h4 class="mb-3">Edit Guru</h4>

        <form method="POST" action="{{ route('admin.guru.update', $guru->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="name" value="{{ $guru->name }}" class="form-control">
            </div>

            <div class="mb-3">
                <label>NIP</label>
                <input type="text" name="nip" value="{{ $guru->nip }}" class="form-control">
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" value="{{ $guru->email }}" class="form-control">
            </div>

            <div class="form-check form-switch mb-3">

                <input class="form-check-input"
                       type="checkbox"
                       name="is_active"
                       value="1"
                       {{ $guru->is_active ? 'checked' : '' }}>

                <label class="form-check-label">
                    Aktif sebagai Guru
                </label>

            </div>

            <button class="btn btn-primary">
                Update
            </button>

        </form>

    </div>

</div>

@endsection
