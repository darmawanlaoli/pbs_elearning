<div class="table-container">
    <table>
        <thead>
            <tr class="text-center">
                <th rowspan="2" style="min-width: 50px;">No</th>
                <th rowspan="2" style="min-width: 180px;">Student Name</th>
                <th colspan="5">FORMATIVE ASSESSEMENT (FA)</th>
                <th colspan="3">SUMMATIVE ASSESSEMENT (SA)</th>
                <th rowspan="2">STS</th>
                <th rowspan="2">PROJECT</th>
                <th rowspan="2">TOTAL</th>
            </tr>
            <tr class="text-center">
                {{-- Formative --}}
                <th>FA 1</th>
                <th>FA 2</th>
                <th>FA 3</th>
                <th>FA 4</th>
                <th class="bg-success">AVG FA</th>

                {{-- SUMMATIVE --}}
                <th>HW</th>
                <th>WS</th>
                <th class="bg-success">AVG SA</th>
            </tr>
        </thead>
        <tbody>
            @foreach($assessments as $ass)
            @php
            // Hitung rata-rata untuk SUMMATIVE ASSESSMENT (SA)
            $summative_hw = collect([$ass->hw1, $ass->lang_reading_hw1, $ass->lang_writing_hw1])->avg();

            $summative_ws = collect([$ass->ku1, $ass->ku2, $ass->lang_reading_exer1, $ass->lang_reading_exer2,
            $ass->lang_listening_exer1, $ass->lang_writing_exer1, $ass->lang_speaking_exer1 ])->avg();

            $sts = collect([$ass->ct, $ass->lang_reading_ct, $ass->lang_listening_ct, $ass->lang_writing_ct,
            $ass->lang_speaking_ct ])->avg();

            // Ambil semua komponen nilai
            $komponen_nilai = [$summative_hw, $summative_ws];

            // Filter hanya yang berisi angka (mengabaikan null, string kosong, atau teks)
            $nilai_terisi = array_filter($komponen_nilai, 'is_numeric');

            // Hitung rata-rata hanya berdasarkan tugas yang sudah ada nilainya
            $total_tugas = count($nilai_terisi);
            $rata_rata_sa = $total_tugas > 0 ? round(array_sum($nilai_terisi) / $total_tugas) : '-';
            @endphp

            <tr data-student-id="{{ $ass->id }}" data-avg-sa="{{ $rata_rata_sa == '-' ? '' : $rata_rata_sa }}"
                data-sts="{{ $ass->ku_total ?? '' }}" data-project="{{ $ass->dk_total ?? '' }}">
                <td>{{ $loop->iteration }}</td>
                <td>{{ $ass->name }}</td>

                <td>
                    <input type="number" value="{{ $ass->kurmer_fa1 ?? '' }}" class="score-input fa-input"
                        name="students[{{ $ass->id }}][kurmer_fa1]" min="0" max="100" step="0.01">
                </td>

                <td>
                    <input type="number" value="{{ $ass->kurmer_fa2 ?? '' }}" class="score-input fa-input"
                        name="students[{{ $ass->id }}][kurmer_fa2]" min="0" max="100" step="0.01">
                </td>

                <td>
                    <input type="number" value="{{ $ass->kurmer_fa3 ?? '' }}" class="score-input fa-input"
                        name="students[{{ $ass->id }}][kurmer_fa3]" min="0" max="100" step="0.01">
                </td>

                <td>
                    <input type="number" value="{{ $ass->kurmer_fa4 ?? '' }}" class="score-input fa-input"
                        name="students[{{ $ass->id }}][kurmer_fa4]" min="0" max="100" step="0.01">
                </td>

                <td class="total_fa">
                    <input type="number" value="{{ $ass->kurmer_total_fa ?? '' }}" class="score-input ku-final-input"
                        name="students[{{ $ass->id }}][kurmer_total_fa]" readonly>
                </td>


                {{-- WS --}}

                <td class="text-center">{{ round($summative_hw, 0) ?? '-' }}</td>
                <td class="text-center">{{ round($summative_ws, 0) ?? '-' }}</td>

                {{-- Total Summative (Dinamis & Aman) --}}
                <td class="text-center">
                    <strong>{{ $rata_rata_sa }}</strong>
                </td>

                <td class="text-center">{{ round($sts, 0) ?? '-' }}</td>
                <td class="text-center">{{ $ass->dk1 ?? '-' }}</td>
                <td>
                    <input type="number" value="{{ $ass->kurmer_total ?? '' }}" class="score-input total-kurmer-input"
                        name="students[{{ $ass->id }}][kurmer_total]" readonly>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

    function calculateTotalFA(row) {
        const inputs = row.querySelectorAll('.fa-input');
        const totalInput = row.querySelector('.ku-final-input');

        let total = 0;
        let count = 0;

        inputs.forEach(input => {
            const value = input.value.trim();

            if (value !== '' && !isNaN(value)) {
                total += parseFloat(value);
                count++;
            }
        });

        let avgFA = '';

        if (count > 0) {
            avgFA = total / count;
            totalInput.value = avgFA.toFixed(0);
        } else {
            totalInput.value = '';
        }

        calculateTotalKurmer(row);
    }

    function calculateTotalKurmer(row) {

        const avgFAInput = row.querySelector('.ku-final-input');
        const totalKurmerInput = row.querySelector('.total-kurmer-input');

        const avgFA = parseFloat(avgFAInput.value);
        const avgSA = parseFloat(row.dataset.avgSa);
        const sts = parseFloat(row.dataset.sts);
        const project = parseFloat(row.dataset.project);

        const values = [avgFA, avgSA, sts, project];

        // Pastikan seluruh komponen nilai sudah tersedia
        if (values.every(value => !isNaN(value))) {

            const total = (avgFA + avgSA + sts + project) / 4;

            totalKurmerInput.value = total.toFixed(0);

        } else {
            totalKurmerInput.value = '';
        }
    }

    document.querySelectorAll('tr[data-student-id]').forEach(row => {

        row.querySelectorAll('.fa-input').forEach(input => {
            input.addEventListener('input', function () {
                calculateTotalFA(row);
            });
        });

        calculateTotalFA(row);

    });

});

</script>
