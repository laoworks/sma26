<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Absensi {{ $bulan }}/{{ $tahun }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h3 {
            margin: 0;
        }
        .header p {
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 20px;
            text-align: right;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h3>LAPORAN REKAP ABSENSI GURU</h3>
        <p>
            Bulan:
            @php
                $bulanAngka = (int)$bulan;
                $namaBulan = '';
                switch($bulanAngka) {
                    case 1: $namaBulan = 'Januari'; break;
                    case 2: $namaBulan = 'Februari'; break;
                    case 3: $namaBulan = 'Maret'; break;
                    case 4: $namaBulan = 'April'; break;
                    case 5: $namaBulan = 'Mei'; break;
                    case 6: $namaBulan = 'Juni'; break;
                    case 7: $namaBulan = 'Juli'; break;
                    case 8: $namaBulan = 'Agustus'; break;
                    case 9: $namaBulan = 'September'; break;
                    case 10: $namaBulan = 'Oktober'; break;
                    case 11: $namaBulan = 'November'; break;
                    case 12: $namaBulan = 'Desember'; break;
                    default: $namaBulan = 'Januari';
                }
            @endphp
            {{ $namaBulan }} {{ $tahun }}
        </p>
        @if($guru)
        <p>Guru: {{ $guru->name }} ({{ $guru->nip ?? '-' }})</p>
        @else
        <p>Semua Guru</p>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>Tanggal</th>
                <th>Nama Guru</th>
                <th>NIP</th>
                <th class="text-center">Jam Masuk</th>
                <th class="text-center">Status Masuk</th>
                <th class="text-center">Jam Pulang</th>
                <th class="text-center">Status Pulang</th>
            </tr>
        </thead>
        <tbody>
            @forelse($absensi as $index => $a)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>
                    @php
                        $tanggal = $a->tanggal ? date('d/m/Y', strtotime($a->tanggal)) : '-';
                    @endphp
                    {{ $tanggal }}
                </td>
                <td>{{ $a->user->name }}</td>
                <td>{{ $a->user->nip ?? '-' }}</td>
                <td class="text-center">
                    @php
                        $jamMasuk = $a->waktu_masuk ? date('H:i:s', strtotime($a->waktu_masuk)) : '-';
                    @endphp
                    {{ $jamMasuk }}
                </td>
                <td class="text-center">
                    @if($a->status_masuk == 'tepat_waktu')
                        Tepat Waktu
                    @elseif($a->status_masuk == 'terlambat')
                        Terlambat
                    @else
                        -
                    @endif
                </td>
                <td class="text-center">
                    @php
                        $jamPulang = $a->waktu_pulang ? date('H:i:s', strtotime($a->waktu_pulang)) : '-';
                    @endphp
                    {{ $jamPulang }}
                </td>
                <td class="text-center">
                    @if($a->status_pulang == 'tepat_waktu')
                        Tepat Waktu
                    @elseif($a->status_pulang == 'lebih_awal')
                        Lebih Awal
                    @else
                        -
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak:
            @php
                date_default_timezone_set('Asia/Jayapura');
                echo date('d/m/Y H:i:s');
            @endphp
        </p>
    </div>

    <div class="no-print" style="text-align: center; margin-top: 20px;">
        <button onclick="window.print()" style="padding: 8px 16px; margin-right: 10px; cursor: pointer;">Print</button>
        <button onclick="window.close()" style="padding: 8px 16px; cursor: pointer;">Tutup</button>
    </div>
</body>
</html>
