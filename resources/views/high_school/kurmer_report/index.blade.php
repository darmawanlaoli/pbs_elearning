@extends('layout.' . strtolower(session('role')))

@section('content')
    <div class="container-fluid">
        <div class="card bg-light-info shadow-none position-relative overflow-hidden">
            <div class="card-body px-4 py-3">
                <div class="row align-items-center">
                    <div class="col-9">
                        <h4 class="fw-semibold mb-8">{{ $title }}</h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a class="text-muted " href="./index.html">{{ $path }}</a>
                                </li>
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


            <div class="card card-custome">

                <div class="card-body">

                    <div class="table-responsive mt-3">
                        <table class="table search-table align-middle text-nowrap">
                            <thead class="header-item">
                                <th>No.</th>
                                <th>Class</th>
                                <th>Homeroom</th>
                                <th>Action</th>
                            </thead>
                            <tbody>
                                @forelse ($classes as $class)
                                    <tr class="bg-danger">
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $class->class }}</td>
                                        <td>{{ $class->homeroom }}</td>

                                        <td class="d-flex">

                                            {{-- <div class="d-flex justify-content-center gap-1 flex-wrap">
                                                <a href="{{ route('high_school.kurmer_report.print', $class->class) }}"
                                                    class="btn btn-sm btn-primary m-1">
                                                    <i class="ti ti-printer"></i> Print Report
                                                </a>
                                            </div> --}}

                                            <div class="d-flex justify-content-center gap-1 flex-wrap">

                                                <a href="{{ route('high_school.kurmer_report.create_kurmer_report', $class->class) }}"
                                                    class="btn btn-sm btn-info m-1">
                                                    <i class="ti ti-database"></i> Report Data</a>
                                                </a>
                                            </div>

                                            {{-- <div class="d-flex justify-content-center gap-1 flex-wrap">
                                                <a href="{{ route('high_school.internal_report.accumulated', $class->class) }}"
                                                    class="btn btn-sm btn-success m-1">
                                                    <i class="ti ti-report-search"></i> Assessment Record</a>
                                                </a>
                                            </div>

                                            <div class="d-flex justify-content-center gap-1 flex-wrap">
                                                <a href="{{ route('high_school.kurmer_report.accumulated', $class->class) }}" class="btn btn-sm btn-warning m-1">
                                                    <i class="ti ti-current-location"></i> Capaian Pembelajaran</a>
                                                </a>
                                            </div> --}}

                                        </td>

                                    <tr>

                                    @empty
                                    <tr>
                                        <td colspan="6">No data available</td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
