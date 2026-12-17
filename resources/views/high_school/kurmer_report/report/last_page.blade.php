<table class="tabel mt-4" style="font-weight: bold;">
    <tr class="tr header">
        <th class="header th" style="width: 20px">NO</th>
        <th class="header th" style="width: 250px">EKSTRAKURIKULAR</th>
        <th class="header th">KETERANGAN</th>
    </tr>
    <tr>
        <td class="th">1</td>
        <td class="th">{{ $reportData?->club1 ?? '-' }}</td>
        <td class="th">{{ $reportData?->grade_club1 ?? '-' }}</td>
    </tr>

    <tr>
        <td class="th">2</td>
        <td class="th">{{ $reportData?->club2 ?? '-' }}</td>
        <td class="th">{{ $reportData?->grade_club2 ?? '-' }}</td>
    </tr>

    <tr>
        <td class="th">3</td>
        <td class="th">{{ $reportData?->club3 ?? '-' }}</td>
        <td class="th">{{ $reportData?->grade_club3 ?? '-' }}</td>
    </tr>
</table>

<table class="tabel mt-4" style="font-weight: bold; width: 50%">
    <tr class="tr header">
        <th class="header th" colspan="2">KETIDAKHADIRAN</th>
    </tr>

    <tr>
        <td class="th" style="width: 50%">Sakit</td>
        <td class="th">{{ $reportData?->sakit ?? '-' }}</td>
    </tr>

    <tr>
        <td class="th">Izin</td>
        <td class="th">{{ $reportData?->izin ?? '-' }}</td>
    </tr>

    <tr>
        <td class="th">Tanpa Keterangan</td>
        <td class="th">{{ $reportData?->alpa ?? '-' }}</td>
    </tr>
</table>

<table style="font-weight: bold; text-align: center; margin-top: 50px; width: 100%">
    <tr>
        <th style="width: 33%">Orangtua/Wali</th>
        <th style="width: 33%">Kepala Sekolah</th>
        <th style="width: 33%">Bekasi, 18 Desember 2026 <br> Wali Kelas</th>
    </tr>

    <tr>
        <th style="height: 200px;">(_______________)</th>
        <th>Ancilla Dewi Ruspati</th>
        <th>{{ session('name') }}</th>
    </tr>
</table>
