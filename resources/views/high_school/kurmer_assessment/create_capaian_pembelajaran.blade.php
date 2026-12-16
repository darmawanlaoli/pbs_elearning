@extends('layout.' . strtolower(session('role')))

@section('content')

<link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">

<div class="container-fluid">
    <div class="card bg-light-info shadow-none position-relative overflow-hidden">
        <div class="card-body px-4 py-3">
            <div class="row align-items-center">
                <div class="col-9">
                    <h4 class="fw-semibold mb-8">{{ $title }}</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a class="text-muted" href="./index.html">{{ $path }}</a></li>
                            <li class="breadcrumb-item" aria-current="page">{{ $title }}</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-3">
                    <div class="text-center mb-n5">
                        <img src="../../dist/images/breadcrumb/ChatBc.png" alt="" class="img-fluid mb-n4">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="widget-content searchable-container list">
        <div class="card col-md-8 col-lg-8 mx-auto">
            <div class="card-body">

                <form action="{{ route('high_school.kurmer_assessment.cp.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="control-label col-form-label">Academic Year</label>
                        <input type="text" name="academic_year"
                            class="form-control @error('academic_year') is-invalid @enderror"
                            value="{{ $academicyears->academic_year }}" />
                        @error('academic_year')
                        <div class="invalid-feedback">{{$message}}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="control-label col-form-label">Term</label>
                        <input type="text" name="term" class="form-control @error('term') is-invalid @enderror"
                            value="{{ $academicyears->term }}" />
                        @error('term')
                        <div class="invalid-feedback">{{$message}}</div>
                        @enderror
                    </div>

                    <!-- Class Dropdown -->
                    <div class="mb-3 position-relative">
                        <label class="control-label col-form-label">Class</label>
                        <div class="input-group">
                            <select name="class" class="form-control @error('class') is-invalid @enderror">
                                <option value="" disabled selected>Choose Class</option>
                                <option value="Y7">Y7</option>
                                <option value="Y8">Y8</option>
                                <option value="Y9">Y9</option>
                                <option value="Y10">Y10</option>
                                <option value="Y11">Y11</option>
                                <option value="Y12">Y12</option>
                            </select>
                            @error('class')
                            <div class="invalid-feedback">{{$message}}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Subject Dropdown -->
                    <div class="mb-3 position-relative">
                        <label class="control-label col-form-label">Subject</label>
                        <div class="input-group">
                            <select name="subject" id="subjectSelect"
                                class="form-control @error('subject') is-invalid @enderror">
                                <option value="" disabled selected>Select Subject</option>
                                <option value="PENDIDIKAN AGAMA ISLAM DAN BUDI PEKERTI" {{ old('subject') == 'PENDIDIKAN AGAMA ISLAM DAN BUDI PEKERTI' ? 'selected' : '' }}>PENDIDIKAN AGAMA ISLAM DAN BUDI PEKERTI</option>
                                <option value="PENDIDIKAN AGAMA KRISTEN DAN BUDI PEKERTI" {{ old('subject') == 'PENDIDIKAN AGAMA KRISTEN DAN BUDI PEKERTI' ? 'selected' : '' }}>PENDIDIKAN AGAMA KRISTEN DAN BUDI PEKERTI</option>
                                <option value="PENDIDIKAN AGAMA KATOLIK DAN BUDI PEKERTI" {{ old('subject') == 'PENDIDIKAN AGAMA KATOLIK DAN BUDI PEKERTI' ? 'selected' : '' }}>PENDIDIKAN AGAMA KATOLIK DAN BUDI PEKERTI</option>
                                <option value="PENDIDIKAN AGAMA HINDU DAN BUDI PEKERTI" {{ old('subject') == 'PENDIDIKAN AGAMA HINDU DAN BUDI PEKERTI' ? 'selected' : '' }}>PENDIDIKAN AGAMA HINDU DAN BUDI PEKERTI</option>

                                <option value="PENDIDIKAN AGAMA BUDHA DAN BUDI PEKERTI" {{ old('subject') == 'PENDIDIKAN AGAMA BUDHA DAN BUDI PEKERTI' ? 'selected' : '' }}>PENDIDIKAN AGAMA BUDHA DAN BUDI PEKERTI</option>

                                <option value="PENDIDIKAN AGAMA KONGHUCU DAN BUDI PEKERTI" {{ old('subject') == 'PENDIDIKAN AGAMA KONGHUCU DAN BUDI PEKERTI' ? 'selected' : '' }}>PENDIDIKAN AGAMA KONGHUCU DAN BUDI PEKERTI</option>

                                <option value="PENDIDIKAN AGAMA BUDHA DAN BUDI PEKERTI" {{ old('subject')=='PENDIDIKAN AGAMA BUDHA DAN BUDI PEKERTI'
                                    ? 'selected' : '' }}>PENDIDIKAN AGAMA BUDHA DAN BUDI PEKERTI</option>

                                <option value="PENDIDIKAN PANCASILA DAN KEWARGANEGARAAN" {{
                                    old('subject')=='PENDIDIKAN PANCASILA DAN KEWARGANEGARAAN' ? 'selected' : '' }}>PENDIDIKAN PANCASILA DAN KEWARGANEGARAAN</option>

                                <option value="BAHASA INDONESIA" {{ old('subject')=='BAHASA INDONESIA' ? 'selected' : '' }}>BAHASA INDONESIA</option>

                                <option value="BAHASA JEPANG" {{ old('subject')=='BAHASA JEPANG' ? 'selected' : '' }}>BAHASA JEPANG</option>

                                <option value="ILMU PENGETAHUAN ALAM" {{ old('subject')=='ILMU PENGETAHUAN ALAM' ? 'selected' : '' }}>ILMU PENGETAHUAN ALAM</option>

                                <option value="BIOLOGI" {{ old('subject')=='BIOLOGI' ? 'selected' : '' }}>BIOLOGI</option>

                                <option value="KIMIA" {{ old('subject')=='KIMIA' ? 'selected' : '' }}>KIMIA</option>

                                <option value="FISIKA" {{ old('subject')=='FISIKA' ? 'selected' : '' }}>FISIKA</option>

                                <option value="ILMU PENGETAHUAN SOSIAL" {{ old('subject')=='ILMU PENGETAHUAN SOSIAL' ? 'selected' : '' }}>ILMU PENGETAHUAN SOSIAL</option>

                                <option value="SEJARAH" {{ old('subject')=='SEJARAH' ? 'selected' : '' }}>SEJARAH</option>

                                <option value="GEOGRAFI" {{ old('subject')=='GEOGRAFI' ? 'selected' : '' }}>GEOGRAFI</option>

                                <option value="SOSIOLOGI" {{ old('subject')=='SOSIOLOGI' ? 'selected' : '' }}>SOSIOLOGI</option>

                                <option value="EKONOMI" {{ old('subject')=='EKONOMI' ? 'selected' : '' }}>EKONOMI</option>

                                <option value="MATEMATIKA" {{ old('subject')=='MATEMATIKA' ? 'selected' : '' }}>MATEMATIKA</option>
                                <option value="BAHASA INGGRIS" {{ old('subject')=='BAHASA INGGRIS' ? 'selected' : '' }}>BAHASA INGGRIS</option>

                                <option value="SENI BUDAYA DAN PRAKARYA " {{ old('subject')=='SENI BUDAYA DAN PRAKARYA ' ? 'selected' : '' }}>SENI BUDAYA DAN PRAKARYA </option>

                                <option value="PENDIDIKAN JASMANI, OLAHRAGA DAN KESEHATAN" {{ old('subject')=='PENDIDIKAN JASMANI, OLAHRAGA DAN KESEHATAN' ? 'selected' : '' }}>PENDIDIKAN JASMANI, OLAHRAGA DAN KESEHATAN</option>

                                <option value="INFORMATIKA" {{ old('subject')=='INFORMATIKA' ? 'selected' : '' }}>INFORMATIKA</option>

                            </select>
                            @error('subject')
                            <div class="invalid-feedback">{{$message}}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Religion Dropdown (Tersembunyi secara default) -->
                    <div class="mb-3 position-relative" id="religionContainer" style="display: none;">
                        <label class="control-label col-form-label">Religion</label>
                        <div class="input-group">
                            <select name="religion" id="religionSelect"
                                class="form-control @error('religion') is-invalid @enderror">
                                <option value="">Choose by Religion</option>
                                <option value="Islam">Islam</option>
                                <option value="Christian">Christian</option>
                                <option value="Catholic">Catholic</option>
                                <option value="Buddha">Buddha</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Konghucu">Konghucu</option>
                            </select>
                            @error('religion')
                            <div class="invalid-feedback">{{$message}}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="control-label col-form-label">Capaian Pembelajaran</label>
                        <small class="text-info">
                            <ul>
                                <li>- Awali dengan huruf kapital dan diakhiri dengan titik.</li>
                                <li>- Awali dengan "kata kerja transitif (contoh: Merancang, Mempraktikkan, Membuat, dll)</li>
                            </ul>
                        </small>
                        <textarea name="cp" class="form-control @error('cp') is-invalid @enderror" cols="20" rows="5">{{ old('cp') }}</textarea>
                        @error('cp')
                        <div class="invalid-feedback">{{$message}}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary mt-4">Create</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const subjectSelect = document.getElementById('subjectSelect');
        const religionContainer = document.getElementById('religionContainer');
        const religionSelect = document.getElementById('religionSelect');

        function toggleReligionField() {
            // Sesuaikan string 'Religious Education' dengan value pasti yang ada di database Anda
            if (subjectSelect.value.trim().toLowerCase() === 'religious education') {
                religionContainer.style.display = 'block';
            } else {
                religionContainer.style.display = 'none';
                religionSelect.value = ''; // Reset nilai jika disembunyikan
            }
        }

        // Jalankan saat pertama kali dimuat (jika ada error validation / form reload)
        toggleReligionField();

        // Jalankan saat pilihan subject berubah
        subjectSelect.addEventListener('change', toggleReligionField);
    });
</script>

@endsection
