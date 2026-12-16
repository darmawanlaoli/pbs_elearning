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
                            <li class="breadcrumb-item"><a class="text-muted " href="./index.html">{{ $path }}</a></li>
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

                <a href="{{ route('high_school.kurmer_assessment.capaian_pembelajaran.create', ['class' => null]) }}" class="btn btn-primary m-1">
                    <i class="ti ti-plus"></i> Add Capaian Pembelajaran
                </a>

                    <table class="table">
                        <thead class="header-item">
                            <th>No.</th>
                            <th>Class</th>
                            <th>Subject</th>
                            <th>Capaian Pembelajaran</th>
                            <th>Action</th>
                        </thead>
                        <tbody>
                            @forelse ($datas as $data)
                            <tr class="bg-danger">
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $data->class}} </td>
                                <td>{{ $data->subject}} </td>
                                <td>{{ $data->cp }}</td>
                                <td class="text-center">
                                    <a href="{{ route('high_school.kurmer_assessment.cp.edit', $data->id) }}" class="btn btn-sm btn-primary">
                                        <i class="ti ti-pencil"></i> Edit
                                    </a>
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

@endsection
