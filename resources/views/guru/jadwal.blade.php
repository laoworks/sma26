@extends('layouts.guru')

@section('title', 'Jadwal Mengajar')

@section('content')

<div class="flex-wrap gap-2 mb-4 d-flex justify-content-between align-items-center">
    <div>
        <h4 class="mb-0">Jadwal Mengajar</h4>
        <p class="mt-1 mb-0 text-muted small">Jadwal mengajar Anda</p>
    </div>
    <div class="text-muted">
        <i class="bi bi-calendar3 me-1"></i> {{ Carbon\Carbon::now()->format('l, d F Y') }}
    </div>
</div>

<div class="border-0 shadow-sm card rounded-4">
    <div class="py-3 bg-white card-header">
        <ul class="nav nav-tabs card-header-tabs" id="jadwalTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#senin" type="button" role="tab">Senin</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#selasa" type="button" role="tab">Selasa</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#rabu" type="button" role="tab">Rabu</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#kamis" type="button" role="tab">Kamis</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#jumat" type="button" role="tab">Jumat</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#sabtu" type="button" role="tab">Sabtu</button>
            </li>
        </ul>
    </div>
    <div class="p-0 card-body">
        <div class="tab-content">
            @php
                $user = Auth::user();
                $jadwal = App\Models\Jadwal::with(['kelas', 'mapel'])
                    ->where('guru_id', $user->id)
                    ->orderBy('jam_mulai')
                    ->get();
                $groupedJadwal = $jadwal->groupBy('hari');
            @endphp

            @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="{{ strtolower($hari) }}" role="tabpanel">
                <div class="table-responsive">
                    <table class="table mb-0 align-middle table-hover">
                        <thead class="bg-light">
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th>Mata Pelajaran</th>
                                <th>Kelas</th>
                                <th>Jam</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $jadwalHari = $groupedJadwal->get($hari, collect());
                            @endphp
                            @if($jadwalHari->count() > 0)
                                @foreach($jadwalHari as $index => $j)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td class="fw-medium">{{ $j->mapel->nama_mapel }}</td>
                                    <td>{{ $j->kelas->nama_kelas }} - {{ $j->kelas->jurusan }}</td>
                                    <td>{{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') }}</td>
                                </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="4" class="py-5 text-center text-muted">
                                        <i class="mb-2 bi bi-calendar-x fa-3x d-block"></i>
                                        Tidak ada jadwal di hari {{ $hari }}
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@endsection
