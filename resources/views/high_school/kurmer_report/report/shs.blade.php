{{-- halaman 1 --}}
<div class="page">

    <div style=" display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px">

        <div class="logo">
            <img style="margin: auto; display: block; width: 100px"
                src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRKZ9sqZDLi7WsSFsEVPnik9AtIWr-H1HpofrBmrZf47w&s" alt="">
        </div>

        <div class="judul">
            <h3 class="text-center mt-2 mb-3"><b>RAPOR DAN PROFIL PESERTA DIDIK</b>
            </h3>
        </div>

        <div class="logo">
            <img style="margin: auto; display: block; width: 100px"
                src="https://elearning.peachblossomsschool.sch.id/assets/images/logos/logo.png" alt="">
        </div>

    </div>

    <?php
        $page = 1;

        if($murid->grade == 'Y7') {
            $grade = 'VII';
            $fase = 'D';
        }elseif($murid->grade == 'Y8') {
            $grade = 'VIII';
            $fase = 'D';
        }elseif($murid->grade == 'Y9') {
            $grade = 'XI';
            $fase = 'D';
        }elseif($murid->grade == 'Y10') {
            $grade = 'X';
            $fase = 'E';
        }elseif($murid->grade == 'Y11') {
            $grade = 'XI';
            $fase = 'F';
        }elseif($murid->grade == 'Y12') {
            $grade = 'XII';
            $fase = 'F';
        }

        // penentuan untuk CP agama
        if($murid->religion == 'Islam') {
            $cpAgama = $CpIslam?->cp;
        }elseif($murid->religion == 'Christian') {
            $cpAgama = $CpChristian?->cp;
        }elseif($murid->religion == 'Catholic') {
            $cpAgama = $CpCatholic?->cp;
        }elseif($murid->religion == 'Buddha') {
            $cpAgama = $CpBuddha?->cp;
        }elseif($murid->religion == 'Hindu') {
            $cpAgama = $CpHindu?->cp;
        }else {
            $cpAgama = '';
        }
    ?>

    {{-- @php
    $page++
    @endphp --}}

    <div style="font-size: 12px; display: flex; justify-content: space-between; align-items: flex-start; gap: 24px; margin-bottom: 20px;">
        <div style="width: 58%;">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="vertical-align: top; width: 40%;">Nama Peserta Didik</td>
                    <td style="vertical-align: top;">{{ $murid->name }}</td>
                </tr>
                <tr>
                    <td style="vertical-align: top;">NIS/NISN</td>
                    <td style="vertical-align: top;">{{ $murid->reg_number }}</td>
                </tr>
                <tr>
                    <td style="vertical-align: top;">Nama Sekolah</td>
                    <td style="vertical-align: top;">{{ 'SMA Peachblossoms' }}</td>
                </tr>
                <tr>
                    <td style="vertical-align: top;">Alamat Sekolah</td>
                    <td style="vertical-align: top;">Jl. Mutiara Gading City 93 <br>Pulo Kendal, Kab. Bekasi</td>
                </tr>
            </table>
        </div>

        <div style="width: 38%;">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="vertical-align: top; width: 40%;">Kelas</td>
                    <td style="vertical-align: top;">{{ $grade }}</td>
                </tr>
                <tr>
                    <td style="vertical-align: top;">Fase</td>
                    <td style="vertical-align: top;">{{ $fase }}</td>
                </tr>
                <tr>
                    <td style="vertical-align: top;">Semester</td>
                    <td style="vertical-align: top;">{{ 'I' }}</td>
                </tr>
                <tr>
                    <td style="vertical-align: top;">Tahun Ajaran</td>
                    <td style="vertical-align: top;">{{ '2026/2027' }}</td>
                </tr>
            </table>
        </div>
    </div>

    {{-- Religious --}}
    <table class="tabel" style="font-weight: bold; text-align: center">
        <tr class="tr header">
            <th class="header th" style="width: 180px">MATA PELAJARAN</th>
            <th class="header th" style="width: 20px">NILAI <br> AKHIR</th>
            <th class="header th">CAPAIAN KOMPETENSI</th>
        </tr>

        <tr>
            <th style="text-align: left" class="th" colspan="3">Kelompok Umum</th>
        </tr>

        {{-- AGAMA --}}
        <tr class="tr">
            <th class="th">PENDIDIKAN AGAMA DAN BUDI PEKERTI</th>
            <th class="th"></th>
            <th class="th cp">{{ $cpAgama ?? 0 }}</th>
        </tr>

        {{-- PKN --}}
        <tr class="tr">
            <th class="th">PENDIDIKAN PANCASILA DAN KEWARGANEGARAAN</th>
            <th class="th">{{ $pkn?->kurmer_total }}</th>
            <th class="th cp">{{ $CpPKN->cp ?? 0 }}</th>
        </tr>

        {{-- IND --}}
        <tr class="tr">
            <th class="th">BAHASA INDONESIA</th>
            <th class="th">{{ $indonesia?->kurmer_total }}</th>
            <th class="th cp">{{ $CpIndonesia->cp ?? 0 }}</th>
        </tr>

        {{-- ENG --}}
        <tr class="tr">
            <th class="th">BAHASA INGGRIS</th>
            <th class="th">{{ $english?->kurmer_total ?? 0 }}</th>
            <th class="th cp">{{ $CpEnglish->cp ?? '' }}</th>
        </tr>

        {{-- BAHASA JEPANG --}}
        <tr class="tr">
            <th class="th">BAHASA JEPANG</th>
            <th class="th">{{ $japanese?->kurmer_total ?? 0 }}</th>
            <th class="th cp">{{ $CpJapanese->cp ?? 0 }}</th>
        </tr>

        {{-- MATEMATIKA --}}
        <tr class="tr">
            <th class="th">MATEMATIKA</th>
            <th class="th">{{ $math?->kurmer_total ?? 0 }}</th>
            <th class="th cp">{{ $CpMath->cp ?? 0 }}</th>
        </tr>

    </table>

    <div class="footer">
        <span class="left">{{ $murid->name .'/'.$murid->class.'/2026-2027' }}</span>
        <span class="right"></span>
    </div>
</div>


{{-- halaman 2 --}}
<div class="page">

    <table class="tabel" style="font-weight: bold; text-align: center">
        <tr class="tr header">
            <th class="header th" style="width: 180px">MATA PELAJARAN</th>
            <th class="header th" style="width: 20px">NILAI <br> AKHIR</th>
            <th class="header th">CAPAIAN KOMPETENSI</th>
        </tr>

        {{-- PJOK --}}
        <tr class="tr">
            <th class="th">PENDIDIKAN JASMANI, OLAHRAGA DAN KESEHATAN</th>
            <th class="th">{{ $pe?->kurmer_total }}</th>
            <th class="th cp">{{ $CpPJOK->cp ?? 0 }}</th>
        </tr>

        {{-- INFORMATIKA --}}
        <tr class="tr">
            <th class="th">INFORMATIKA</th>
            <th class="th">{{ $pkn?->kurmer_total }}</th>
            <th class="th cp">{{ $CpPKN->cp ?? 0 }}</th>
        </tr>

        {{-- SENI --}}
        <tr class="tr">
            <th class="th">SENI</th>
            <th class="th">{{ $pkn?->kurmer_total }}</th>
            <th class="th cp">{{ $CpPKN->cp ?? 0 }}</th>
        </tr>

        <tr style="padding: 0px">
            <th style="text-align: left" class="th" colspan="3">Kelompok Pilihan</th>
        </tr>

        {{-- BIOLOGI --}}
        @if($biologi->ku_total != null)
        <tr class="tr">
            <th class="th">BIOLOGI</th>
            <th class="th">{{ $biologi->kurmer_total }}</th>
            <th class="th cp">{{ $CpBiologi->cp ?? 0 }}</th>
        </tr>
        @endif

        {{-- KIMIA --}}
        @if($biologi->ku_total != null)
        <tr class="tr">
            <th class="th">KIMIA</th>
            <th class="th">{{ $biologi->kurmer_total }}</th>
            <th class="th cp">{{ $CpBiologi->cp ?? 0 }}</th>
        </tr>
        @endif

        {{-- FISIKA --}}
        @if($biologi->ku_total != null)
        <tr class="tr">
            <th class="th">FISIKA</th>
            <th class="th">{{ $biologi->kurmer_total }}</th>
            <th class="th cp">{{ $CpBiologi->cp ?? 0 }}</th>
        </tr>
        @endif

        {{-- EKONOMI --}}
        @if($biologi->ku_total != null)
        <tr class="tr">
            <th class="th">EKONOMI</th>
            <th class="th">{{ $biologi->kurmer_total }}</th>
            <th class="th cp">{{ $CpBiologi->cp ?? 0 }}</th>
        </tr>
        @endif

        {{-- SEJARAH --}}
        @if($biologi->ku_total != null)
        <tr class="tr">
            <th class="th">SEJARAH</th>
            <th class="th">{{ $biologi->kurmer_total }}</th>
            <th class="th cp">{{ $CpBiologi->cp ?? 0 }}</th>
        </tr>
        @endif

    </table>

    <div class="footer">
        <span class="left">{{ $murid->name .'/'.$murid->class.'/2026-2027' }}</span>
        <span class="right"></span>
    </div>
</div>

{{-- halaman 3 --}}
<div class="page">

    <table class="tabel" style="font-weight: bold; text-align: center">
        <tr class="tr header">
            <th class="header th" style="width: 180px">MATA PELAJARAN</th>
            <th class="header th" style="width: 20px">NILAI <br> AKHIR</th>
            <th class="header th">CAPAIAN KOMPETENSI</th>
        </tr>


        {{-- GEOGRAFI --}}
        @if($biologi->ku_total != null)
        <tr class="tr">
            <th class="th">GEOGRAFI</th>
            <th class="th">{{ $biologi->kurmer_total }}</th>
            <th class="th cp">{{ $CpBiologi->cp ?? 0 }}</th>
        </tr>
        @endif

        {{-- SOSIOLOGI --}}
        @if($biologi->ku_total != null)
        <tr class="tr">
            <th class="th">SOSIOLOGI</th>
            <th class="th">{{ $biologi->kurmer_total }}</th>
            <th class="th cp">{{ $CpBiologi->cp ?? 0 }}</th>
        </tr>
        @endif
    </table>

    <table class="tabel mt-5" style="font-weight: bold;">
        <tr class="tr header">
            <th class="header th" style="width: 20px">NO</th>
            <th class="header th" style="width: 120px">EKSTRAKURIKULAR</th>
            <th class="header th">KETERANGAN</th>
        </tr>
        <tr>
            <td class="th">1</td>
            <td class="th"></td>
            <td class="th"></td>
        </tr>
    </table>

    <table class="tabel mt-5" style="font-weight: bold; width: 50%">
        <tr class="tr header">
            <th class="header th" colspan="2">KETIDAKHADIRAN</th>
        </tr>

        <tr>
            <td class="th" style="width: 50%">Sakit</td>
            <td class="th"></td>
        </tr>

        <tr>
            <td class="th">Izin</td>
            <td class="th"></td>
        </tr>

        <tr>
            <td class="th">Tanpa Keterangan</td>
            <td class="th"></td>
        </tr>
    </table>

    <table style="font-weight: bold; text-align: center; margin-top: 80px; width: 100%">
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



    <div class="footer">
        <span class="left">{{ $murid->name .'/'.$murid->class.'/2026-2027' }}</span>
        <span class="right"></span>
    </div>
</div>
