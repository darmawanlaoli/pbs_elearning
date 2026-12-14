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

                <form action="{{ route('high_school.kurmer_assessment.cp.update', $data->id) }}" method="POST">
                    @csrf
                    @method('PUT')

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
                                @foreach ($classes as $class)
                                <option value="{{ $class->class }}" {{ old('class', $data->class ?? '') == $class->class ? 'selected' : '' }}>
                                    {{ $class->class }}
                                </option>
                                @endforeach
                            </select>
                            @error('class')
                            <div class="invalid-feedback">{{ $message }}</div>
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
                                @foreach ($subjects as $subject)
                                <option value="{{ $subject->subject }}" {{ old('subject', $data->subject ?? '') == $subject->subject ? 'selected' : '' }}>
                                    {{ $subject->subject }}
                                </option>
                                @endforeach
                            </select>
                            @error('subject')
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
                        <textarea name="cp" class="form-control @error('cp') is-invalid @enderror" cols="20" rows="5">{{ old('cp', $data->cp) }}</textarea>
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
