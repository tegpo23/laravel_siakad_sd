<!DOCTYPE html>
<html>
<head>
    <title>Rapor Siswa</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid black; padding-bottom: 10px; }
        
        /* Style Tabel Nilai */
        table.nilai { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.nilai th, table.nilai td { border: 1px solid black; padding: 6px; text-align: center; }
        table.nilai th { background-color: #e0e0e0; }
        .text-left { text-align: left !important; padding-left: 10px; }
        
        /* Style Tanda Tangan */
        .ttd { margin-top: 40px; width: 100%; }
        .ttd td { text-align: center; vertical-align: bottom; }
    </style>
</head>
<body>

    <div class="header">
        <h2 style="margin:0;">SD NEGERI 5 JURUG</h2>
        <p style="margin:5px;">Jl.Sidowayah, Ponorogo</p>
        <h3 style="margin-top:10px; text-decoration: underline;">LAPORAN HASIL BELAJAR SISWA</h3>
    </div>

    <table width="100%" style="margin-bottom: 20px;">
        <tr>
            <td width="70%" valign="top">
                <table width="100%" style="border-collapse: collapse;">
                    <tr>
                        <td width="25%" style="padding: 5px;">Nama Siswa</td>
                        <td width="5%" style="padding: 5px;">:</td>
                        <td width="70%" style="padding: 5px;"><b>{{ $student->name }}</b></td>
                    </tr>
                    <tr>
                        <td style="padding: 5px;">NISN</td>
                        <td style="padding: 5px;">:</td>
                        <td style="padding: 5px;">{{ $student->nisn }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 5px;">Kelas</td>
                        <td style="padding: 5px;">:</td>
                        <td style="padding: 5px;">{{ $student->classroom->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 5px;">Semester</td>
                        <td style="padding: 5px;">:</td>
                        <td style="padding: 5px;">{{ ucfirst($semester) }}</td>
                    </tr>
                </table>
            </td>

            <td width="30%" align="center" valign="top">
                @if($student->photo)
                    <img src="{{ public_path('storage/' . $student->photo) }}" 
                         style="width: 3cm; height: 4cm; object-fit: cover; border: 1px solid #000; padding: 2px;">
                @else
                    <div style="width: 3cm; height: 4cm; border: 1px solid #000; display: flex; align-items: center; justify-content: center; text-align: center; line-height: 4cm; font-size: 10px; color: #555;">
                        FOTO 3x4
                    </div>
                @endif
            </td>
        </tr>
    </table>

    <h4 style="margin-bottom: 5px;">A. Nilai Akademik</h4>
    <table class="nilai">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Mata Pelajaran</th>
                <th>Tugas</th>
                <th>UTS</th>
                <th>UAS</th>
                <th>Nilai Akhir</th>
            </tr>
        </thead>
        <tbody>
            @forelse($grades as $index => $grade)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td class="text-left">{{ $grade->subject->name }}</td>
                <td>{{ $grade->tugas }}</td>
                <td>{{ $grade->uts }}</td>
                <td>{{ $grade->uas }}</td>
                <td><b>{{ $grade->nilai_akhir }}</b></td>
            </tr>
            @empty
            <tr>
                <td colspan="6">Belum ada nilai yang diinput untuk semester ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <br>

    <h4 style="margin-bottom: 5px;">B. Catatan Wali Kelas</h4>
    <div style="border: 1px solid black; padding: 10px; min-height: 50px;">
        {{ $attendance->catatan ?? '-' }}
    </div>

    <br>

    <h4 style="margin-bottom: 5px;">C. Ketidakhadiran</h4>
    <table class="nilai" style="width: 50%;"> 
        <tr>
            <td width="60%" class="text-left">Sakit</td>
            <td width="40%"> {{ $attendance->sakit ?? 0 }} Hari</td>
        </tr>
        <tr>
            <td class="text-left">Izin</td>
            <td> {{ $attendance->izin ?? 0 }} Hari</td>
        </tr>
        <tr>
            <td class="text-left">Tanpa Keterangan</td>
            <td> {{ $attendance->alpa ?? 0 }} Hari</td>
        </tr>
    </table>

    <br><br>

    <table class="ttd">
        <tr>
            <td width="50%">
                Mengetahui,<br>Orang Tua Wali
                <br><br><br><br><br>
                (................................)
            </td>
            <td width="50%">
                Jakarta, {{ date('d F Y') }}<br>Wali Kelas
                <br><br><br><br><br>
                <b><u>{{ $student->classroom->teacher->name ?? '................................' }}</u></b>
            </td>
        </tr>
    </table>

</body>
</html>