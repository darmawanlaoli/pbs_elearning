<div class="table-container">
    <table>
        <thead>
            <tr class="text-center">
                <th rowspan="2" style="min-width: 50px;">No</th>
                <th rowspan="2" style="min-width: 200px;">Nama Siswa</th>
                <th colspan="3">Ketidakhadiran</th>
                <th colspan="2">Extracurricular 1</th>
                <th colspan="2">Extracurricular 2</th>
                <th colspan="2">Extracurricular 3</th>
                <th colspan="2">Extracurricular 4</th>
            </tr>

            <tr class="text-center">
                {{-- ATTENANCE --}}
                <th>Sakit</th>
                <th>Izin</th>
                <th>Alpa</th>

                {{-- club --}}
                <th>Club</th>
                <th>Nilai</th>
                <th>Club</th>
                <th>Nilai</th>
                <th>Club</th>
                <th>Nilai</th>
                <th>Club</th>
                <th>Nilai</th>

            </tr>

        </thead>

        <tbody>
            @foreach ($reportDataDetails as $ass)
                <tr data-student-id="{{ $ass->id }}">

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $ass->name }}</td>

                    <td>
                        <input type="number" value="{{ $ass->sakit ?? '' }}" class="score-input ct-avg-input"
                            name="students[{{ $ass->id }}][sakit]">
                    </td>

                    <td>
                        <input type="number" value="{{ $ass->izin ?? '' }}" class="score-input ku-input"
                            name="students[{{ $ass->id }}][izin]" min="0" max="100" step="0.01">
                    </td>

                    <td>
                        <input type="number" value="{{ $ass->alpa ?? '' }}" class="score-input ku-input"
                            name="students[{{ $ass->id }}][alpa]" min="0" max="100" step="0.01">
                    </td>

                    <td>
                        <select name="students[{{ $ass->id }}][club1]" class="score-input">
                            <option value="">Club</option>
                            @foreach ($clubs as $club)
                                <option value="{{ $club->name }}"
                                    {{ $ass->club1 == $club->name ? 'selected' : '' }}>{{ $club->name }}
                                </option>
                            @endforeach
                        </select>
                    </td>

                    <td>
                        <select name="students[{{ $ass->id }}][grade_club1]" class="score-input">
                            <option value="">Grade</option>
                            <option value="SANGAT BAIK" {{ $ass->grade_club1 == 'SANGAT BAIK' ? 'selected' : '' }}>SANGAT BAIK</option>
                            <option value="BAIK" {{ $ass->grade_club1 == 'BAIK' ? 'selected' : '' }}>BAIK</option>
                            <option value="CUKUP BAIK" {{ $ass->grade_club1 == 'CUKUP BAIK' ? 'selected' : '' }}>CUKUP BAIK</option>
                        </select>
                    </td>

                    <td>
                        <select name="students[{{ $ass->id }}][club2]" class="score-input">
                            <option value="">Club</option>
                            @foreach ($clubs as $club)
                                <option value="{{ $club->name }}"
                                    {{ $ass->club2 == $club->name ? 'selected' : '' }}>{{ $club->name }}
                                </option>
                            @endforeach
                        </select>
                    </td>

                    <td>
                        <select name="students[{{ $ass->id }}][grade_club2]" class="score-input">
                            <option value="">Grade</option>
                            <option value="SANGAT BAIK" {{ $ass->grade_club2 == 'SANGAT BAIK' ? 'selected' : '' }}>SANGAT BAIK</option>
                            <option value="BAIK" {{ $ass->grade_club2 == 'BAIK' ? 'selected' : '' }}>BAIK</option>
                            <option value="CUKUP BAIK" {{ $ass->grade_club2 == 'CUKUP BAIK' ? 'selected' : '' }}>CUKUP BAIK</option>
                        </select>
                    </td>

                    <td>
                        <select name="students[{{ $ass->id }}][club3]" class="score-input">
                            <option value="">Club</option>
                            @foreach ($clubs as $club)
                                <option value="{{ $club->name }}"
                                    {{ $ass->club3 == $club->name ? 'selected' : '' }}>{{ $club->name }}
                                </option>
                            @endforeach
                        </select>
                    </td>

                    <td>
                        <select name="students[{{ $ass->id }}][grade_club3]" class="score-input">
                            <option value="">Grade</option>
                            <option value="SANGAT BAIK" {{ $ass->grade_club3 == 'SANGAT BAIK' ? 'selected' : '' }}>SANGAT BAIK</option>
                            <option value="BAIK" {{ $ass->grade_club3 == 'BAIK' ? 'selected' : '' }}>BAIK</option>
                            <option value="CUKUP BAIK" {{ $ass->grade_club3 == 'CUKUP BAIK' ? 'selected' : '' }}>CUKUP BAIK</option>
                        </select>
                    </td>

                    <td>
                        <select name="students[{{ $ass->id }}][club4]" class="score-input">
                            <option value="">Club</option>
                            @foreach ($clubs as $club)
                                <option value="{{ $club->name }}"
                                    {{ $ass->club4 == $club->name ? 'selected' : '' }}>{{ $club->name }}
                                </option>
                            @endforeach
                        </select>
                    </td>

                    <td>
                        <select name="students[{{ $ass->id }}][grade_club4]" class="score-input">
                            <option value="">Grade</option>
                            <option value="SANGAT BAIK" {{ $ass->grade_club4 == 'SANGAT BAIK' ? 'selected' : '' }}>SANGAT BAIK</option>
                            <option value="BAIK" {{ $ass->grade_club4 == 'BAIK' ? 'selected' : '' }}>BAIK</option>
                            <option value="CUKUP BAIK" {{ $ass->grade_club4 == 'CUKUP BAIK' ? 'selected' : '' }}>CUKUP BAIK</option>
                        </select>
                    </td>

                </tr>
            @endforeach
        </tbody>
    </table>
</div>
