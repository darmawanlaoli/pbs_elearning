<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css"
        integrity="sha512-QeR2VH+lsBE5LSAe1Q5EnTBbe7XTBubt8dG93Y7gidSgdMCr8nVqKcfKAMyN96SV8KDbZVTDXChatu5G2KQGzg=="
        crossorigin="anonymous" referrerpolicy="no-referrer">
    <style>
        * {
            box-sizing: border-box;
        }

        .total {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        /* Container dengan scroll internal agar sticky berfungsi */
        .table-container {
            max-width: 100%;
            max-height: 80vh;
            /* Tinggi maksimum tabel sebelum scroll muncul */
            overflow: auto;
            /* Mengaktifkan scroll horizontal & vertikal */
            border: 1px solid #ccc;
        }

        table {
            border-collapse: separate;
            /* Ubah dari collapse agar posisi border sticky tidak glitch */
            border-spacing: 0;
            width: 100%;
            white-space: nowrap;
            font-size: 12px;
        }

        th,
        td {
            padding: 2px 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            border-right: 1px solid #ddd;
            background-color: #fff;
        }

        th {
            text-align: center;
            background-color: #0182cd;
            color: white;
        }

        .text-center {
            text-align: center;
        }

        .score-input {
            width: 50px;
        }

        /* =========================================
           PENGATURAN STICKY HEADER (ATAS)
        ========================================= */
        /* Baris ke-1 Header (Judul Kolom Utama) */
        /* Baris ke-1 Header */
        thead tr:nth-child(1) th {
            position: sticky;
            top: 0;
            height: 25px;
            /* Mengunci tinggi baris pertama */
            z-index: 10;
            background-clip: padding-box;
        }

        /* Baris ke-2 Header */
        thead tr:nth-child(2) th {
            position: sticky;
            top: 25px;
            /* Sama dengan tinggi baris ke-1 */
            height: 25px;
            /* WAJIB DITAMBAHKAN agar kalkulasi baris ke-3 presisi */
            z-index: 10;
            background-clip: padding-box;
        }

        /* Baris ke-3 Header (Baru) */
        thead tr:nth-child(3) th {
            position: sticky;
            top: 50px;
            /* Hasil penjumlahan tinggi baris ke-1 (25px) + baris ke-2 (25px) */
            z-index: 10;
            background-clip: padding-box;
        }

        /* =========================================
           PENGATURAN STICKY COLUMNS (KIRI)
        ========================================= */
        /* Kolom 1: No */
        thead tr:first-child th:nth-child(1),
        tbody td:nth-child(1) {
            width: 50px;
            min-width: 50px;
            max-width: 50px;
            position: sticky;
            left: 0;
            background-color: #fff;
            z-index: 5;
        }

        /* Kolom 2: Student Name */
        thead tr:first-child th:nth-child(2),
        tbody td:nth-child(2) {
            width: 180px;
            min-width: 180px;
            position: sticky;
            left: 50px;
            /* Offset posisinya sebesar lebar kolom pertama (50px) */
            background-color: #fff;
            z-index: 5;
        }

        /* =========================================
           INTERSECTION KIRI ATAS (Supaya tidak tertimpa)
        ========================================= */
        /* Memastikan judul "No" dan "Student Name" selalu berada di tumpukan paling atas */
        thead tr:first-child th:nth-child(1),
        thead tr:first-child th:nth-child(2) {
            background-color: #0182cd;
            /* Kembalikan ke warna biru header */
            z-index: 20;
            /* Z-index tertinggi */
        }
    </style>

</head>

<body>

    <div class="container-fluid">
        <!-- 1. FORM SUBMIT DIPINDAH KE ATAS / LUAR (TIDAK TERLIHAT DI LAYOUT) -->
        @if (session('role') == 'hsteacher')
        @if ($assessment->submitted_at == null)
        <form id="form-submit-assessment" action="{{ route('high_school.assessment_record.submit', $assessment->id) }}"
            method="POST" style="display: none;">
            @csrf
            @method('PUT')
        </form>
        @endif
        @endif

        <!-- 2. FORM UTAMA (SAVE) -->
        <form action="{{ route('high_school.kurmer_assessment.input_action') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="m-2 d-flex align-items-center gap-2">
                @include('high_school.kurmer_assessment.moduls.back_btn')


                @if(session('role') == 'hsteacher' && session('homeroom') == null)
                @if ($assessment->submitted_at == null)
                <button type="submit" class="btn btn-primary">
                    <i class="fa-regular fa-floppy-disk"></i> Save
                </button>
                @endif
                @else
                <button type="submit" class="btn btn-primary">
                    <i class="fa-regular fa-floppy-disk"></i> Save
                </button>
                @endif

                @include('high_school.kurmer_assessment.moduls.assessment_list_btn')

                <!-- Teks ini otomatis terdorong ke paling kanan -->
                <span class="ms-auto fw-bold text-primary">
                    {{ $assessment->class . ' - ' . $assessment->subject }}

                    {{-- @if (session('role') == 'hsteacher') --}}


                    <!-- TAMPILAN TOMBOL SUBMIT TETAP DI SINI -->
                    {{-- @if ($assessment->submitted_at == null)
                    <button type="submit" form="form-submit-assessment" class="btn btn-success">
                        <i class="fa-solid fa-circle-arrow-right"></i> Submit
                    </button>
                    @else
                    <i>Sudah submit pada {{ $assessment->submitted_at }}</i>
                    @endif

                    @elseif (session('role') == 'hsadmin')
                    <i>Disubmit pada {{ $assessment->submitted_at }}</i>
                    @endif --}}
                </span>
            </div>

            <div class="container-fluid">
                <small>
                    Pada saat menginput assessment record, pastikan tombol "Save" diklik secara berkala
                    agar data tidak hilang.
                    Jika Anda ingin menutup halaman ini, pastikan semua data sudah tersimpan.
                </small>

                @if (
                $assessment->subject == 'Physical Education' ||
                $assessment->subject == 'Music' ||
                $assessment->subject == 'Performing Arts' ||
                $assessment->subject == 'Digital Marketing' ||
                $assessment->subject == 'Art' ||
                $assessment->subject == 'Visual Art' ||
                $assessment->subject == 'Design and Technology')
                <div class="text-white card col-6 mx-auto text-center bg-success fw-bold mt-5">
                    <div class="card-body">
                        Santai, subject {{ $assessment->subject }} tidak perlu mengisi assessment record KURMER, karena sudah otomatis dihitung oleh sistem 😊. <br> Cukup isi Capaian Pembelajaran saja yaa.
                    </div>
                </div>
                {{-- @include('high_school.assessment_record.moduls.non_ct') --}}
                @elseif ($assessment->subject == 'IMYC')
                <div class="text-white card col-6 mx-auto text-center bg-success fw-bold mt-5">
                    <div class="card-body">
                        Subject {{ $assessment->subject }} tidak perlu mengisi assessment record KURMER 😊.
                    </div>
                </div>
                @elseif ($assessment->subject == 'Entrepreneurship')
                <div class="text-white card col-6 mx-auto text-center bg-success fw-bold mt-5">
                    <div class="card-body">
                        Subject {{ $assessment->subject }} tidak perlu mengisi assessment record KURMER 😊.
                    </div>
                </div>
                @elseif ($assessment->subject == 'PKN' ||
                $assessment->subject == 'IPA' ||
                $assessment->subject == 'IPS' ||
                $assessment->subject == 'Religious Education' ||
                $assessment->subject == 'Sosiologi' ||
                $assessment->subject == 'Sejarah' ||
                $assessment->subject == 'Ekonomi' ||
                $assessment->subject == 'Geografi' ||
                $assessment->subject == 'Biologi' ||
                $assessment->subject == 'Kimia' ||
                $assessment->subject == 'Fisika' ||
                $assessment->subject == 'Japanese'
                )
                @include('high_school.kurmer_assessment.moduls.ct')
                @elseif ($assessment->subject == 'English' ||
                $assessment->subject == 'Bahasa Indonesia')
                @include('high_school.kurmer_assessment.moduls.language')
                @elseif ($assessment->subject == 'Math' ||
                $assessment->subject == 'Matematika')
                <div class="text-white card col-6 mx-auto text-center bg-success fw-bold mt-5">
                    <div class="card-body">
                        Form assessment KURMER untuk Subject {{ $assessment->subject }} belum tersedia, cek lagi nanti ya 😊.
                    </div>
                </div>
                @elseif ($assessment->subject == 'Unit of Inquiry')
                <div class="text-white card col-6 mx-auto text-center bg-success fw-bold mt-5">
                    <div class="card-body">
                        Subject {{ $assessment->subject }} tidak perlu mengisi assessment record KURMER 😊.
                    </div>
                </div>
                @else
                <div class="card col-6 mx-auto text-center bg-warning fw-bold mt-5">
                    <div class="card-body">
                        Form Assessment Record {{ $assessment->subject }} belum tersedia. <br> Silahkan coba beberapa
                        saat lagi
                    </div>
                </div>
                @endif
            </div>
        </form>

    </div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous">
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const inputs = document.querySelectorAll('.score-input');

            inputs.forEach(input => {

                input.addEventListener('paste', function(e) {

                    e.preventDefault();

                    const clipboardData = e.clipboardData || window.clipboardData;
                    const text = clipboardData.getData('text');

                    // Ambil data dari clipboard
                    const values = text
                        .split(/\r?\n/)
                        .map(value => value.trim())
                        .filter(value => value !== '');

                    // Cari posisi input yang sedang aktif
                    const currentRow = this.closest('tr');

                    if (!currentRow) {
                        return;
                    }

                    // Cari index kolom input
                    const currentInput = this;

                    // Ambil semua row
                    const rows = Array.from(
                        document.querySelectorAll('tbody tr')
                    );

                    // Posisi row saat ini
                    let rowIndex = rows.indexOf(currentRow);

                    // Untuk setiap value dari clipboard
                    values.forEach(value => {

                        if (rowIndex >= rows.length) {
                            return;
                        }

                        // Cari input dengan posisi kolom yang sama
                        const targetRow = rows[rowIndex];

                        const inputsInRow = Array.from(
                            targetRow.querySelectorAll('.score-input')
                        );

                        const inputsInCurrentRow = Array.from(
                            currentRow.querySelectorAll('.score-input')
                        );

                        const columnIndex = inputsInCurrentRow.indexOf(currentInput);

                        if (
                            columnIndex !== -1 &&
                            inputsInRow[columnIndex]
                        ) {
                            inputsInRow[columnIndex].value = value;

                            // Trigger event input
                            inputsInRow[columnIndex].dispatchEvent(
                                new Event('input', {
                                    bubbles: true
                                })
                            );
                        }

                        rowIndex++;
                    });

                });

            });

        });
    </script>


    {{-- cegah maksimal 5 --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const attInputs = document.querySelectorAll('.att-input');

            attInputs.forEach(input => {

                input.addEventListener('input', function() {

                    let value = parseFloat(this.value);

                    if (isNaN(value)) {
                        return;
                    }

                    // Maksimal 5
                    if (value > 5) {
                        this.value = 5;
                    }

                    // Minimal 0
                    if (value < 0) {
                        this.value = 0;
                    }

                });

            });

        });
    </script>

</body>

</html>
