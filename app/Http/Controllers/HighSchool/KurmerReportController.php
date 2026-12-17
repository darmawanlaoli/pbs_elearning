<?php

namespace App\Http\Controllers\HighSchool;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\HsKurmerReportData;
use App\Models\HsStudent;
use App\Models\HsClass;
use App\Models\HsImycStage;
use App\Models\HsKurmerReportDataDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;


class KurmerReportController extends Controller
{
    public function index()
    {
        $title = 'Kurmer Report';
        $path = 'Report';
        if (session('role') == 'hsadmin') {
            $classes = DB::table('hs_classes')
                ->orderBy('class', 'ASC')
                ->get();
        } else {
            $classes = DB::table('hs_classes')
                ->where('class', session('homeroom'))
                ->orderBy('class', 'ASC')
                ->get();
        }

        return view('high_school/kurmer_report/index', compact('title', 'path', 'classes'));
    }

    public function accumulated(string $class)
    {
        $title = 'Kurmer Accumulated';
        $path = 'Report';
        $classes = HsClass::get();

        if (str_contains($class, 'Y7') || str_contains($class, 'Y8') || str_contains($class, 'Y9')) {
            $u = 'jhs';
        } else {
            $u = 'shs';
        }
        $unit = $u;

        $subjects = DB::table('hs_report_subjects')
            ->where('sequence', '!=', 0)
            ->where(function ($query) use ($unit) {
                $query->where('unit', 'all')
                    ->orWhere('unit', $unit);
            })
            ->orderBy('sequence')
            ->get(['id', 'subject', 'initial', 'kkm', 'sequence']);

        // 2. Query Raw Data (Untuk mapel reguler & bahasa)
        $rawData = DB::table('hs_assessment_record_details as detail')
            ->join('hs_assessment_records as record', 'detail.id_assesment', '=', 'record.id')
            ->join('hs_report_subjects as subject', 'record.subject', '=', 'subject.subject')
            ->select(
                'detail.name',
                'subject.subject as subject_name',
                'subject.initial',
                'subject.kkm',
                'detail.ku_total',
                'detail.dk_total',
                'detail.lang_total_ku',
                'detail.lang_total_dk'
            )
            ->where('record.class', $class)
            ->orderBy('detail.name')
            ->get();

        // Query khusus Entrepreneurship
        $entrepreneurQuery = DB::table('hs_assessment_record_details as detail')
            ->join('hs_assessment_records as record', 'detail.id_assesment', '=', 'record.id')
            ->select(
                'detail.name',
                'detail.entrepreneur_ku',
                'detail.entrepreneur_communication',
                'detail.entrepreneur_application',
                'detail.entrepreneur_thinking'
            )
            ->where('record.class', $class)
            ->where('record.subject', 'Entrepreneurship')
            ->get()
            ->keyBy('name');

        // Query khusus Unit of Inquiry (UOI)
        $uoiQuery = DB::table('hs_assessment_record_details as detail')
            ->join('hs_assessment_records as record', 'detail.id_assesment', '=', 'record.id')
            ->select(
                'detail.name',
                DB::raw('MAX(detail.total_uoi_ips) as total_uoi_ips'),
                DB::raw('MAX(detail.total_uoi_ipa) as total_uoi_ipa')
            )
            ->where('record.class', $class)
            ->where('record.subject', 'Unit of Inquiry')
            ->groupBy('detail.name')
            ->get()
            ->keyBy('name');

        // Query khusus IMYC (Menggabungkan record dari 6 guru/komponen)
        $imycQuery = DB::table('hs_assessment_record_details as detail')
            ->join('hs_assessment_records as record', 'detail.id_assesment', '=', 'record.id')
            ->select(
                'detail.name',
                DB::raw('MAX(detail.imyc_geo_total) as imyc_geo_total'),
                DB::raw('MAX(detail.imyc_science_total) as imyc_science_total'),
                DB::raw('MAX(detail.imyc_history_total) as imyc_history_total'),
                DB::raw('MAX(detail.imyc_tech_total) as imyc_tech_total'),
                DB::raw('MAX(detail.imyc_lang_total) as imyc_lang_total'),
                DB::raw('MAX(detail.imyc_art_total) as imyc_art_total')
            )
            ->where('record.class', $class)
            ->where('record.subject', 'IMYC')
            ->groupBy('detail.name')
            ->get()
            ->keyBy('name');

        // 3. Pivot data & hitung total nilai
        // 3. Pivot data & hitung total nilai
        // 3. Pivot data & hitung total nilai
        $students = $rawData->groupBy('name')->map(function ($items, $studentName) use ($entrepreneurQuery, $uoiQuery, $imycQuery) {
            $kuScores = [];
            $dkScores = [];
            $langKuScores = [];
            $langDkScores = [];

            $languageSubjects = ['Bahasa Indonesia', 'English'];

            $totalLangKu = 0;
            $totalLangDk = 0;

            foreach ($items as $item) {
                if (in_array($item->subject_name, $languageSubjects)) {
                    // Simpan ke array bahasa
                    $langKuScores[$item->subject_name] = $item->lang_total_ku;
                    $langDkScores[$item->subject_name] = $item->lang_total_dk;

                    // Akumulasikan nilai bahasa
                    $totalLangKu += ($item->lang_total_ku ?? 0);
                    $totalLangDk += ($item->lang_total_dk ?? 0);
                } else {
                    // Simpan ke array reguler
                    $kuScores[$item->subject_name] = $item->ku_total;
                    $dkScores[$item->subject_name] = $item->dk_total;
                }
            }

            // Hitung total nilai mapel reguler
            $totalKu = $items->whereNotIn('subject_name', $languageSubjects)->sum('ku_total');
            $totalDk = $items->whereNotIn('subject_name', $languageSubjects)->sum('dk_total');

            // Olah Entrepreneurship
            $entDetails = null;
            $entTotalScore = 0;
            if (isset($entrepreneurQuery[$studentName])) {
                $entData = $entrepreneurQuery[$studentName];
                $entDetails = [
                    'ku'            => $entData->entrepreneur_ku,
                    'communication' => $entData->entrepreneur_communication,
                    'application'   => $entData->entrepreneur_application,
                    'thinking'      => $entData->entrepreneur_thinking,
                ];
                $entTotalScore = ($entData->entrepreneur_ku ?? 0)
                    + ($entData->entrepreneur_communication ?? 0)
                    + ($entData->entrepreneur_application ?? 0)
                    + ($entData->entrepreneur_thinking ?? 0);
            }

            // Olah UOI
            $uoiDetails = null;
            $uoiTotalScore = 0;
            if (isset($uoiQuery[$studentName])) {
                $uoiData = $uoiQuery[$studentName];
                $uoiDetails = [
                    'ips' => $uoiData->total_uoi_ips,
                    'ipa' => $uoiData->total_uoi_ipa,
                ];
                $uoiTotalScore = ($uoiData->total_uoi_ips ?? 0)
                    + ($uoiData->total_uoi_ipa ?? 0);
            }

            // Olah IMYC
            $imycDetails = null;
            $imycTotalScore = 0;
            if (isset($imycQuery[$studentName])) {
                $imycData = $imycQuery[$studentName];
                $imycDetails = [
                    'geo'     => $imycData->imyc_geo_total,
                    'science' => $imycData->imyc_science_total,
                    'history' => $imycData->imyc_history_total,
                    'tech'    => $imycData->imyc_tech_total,
                    'lang'    => $imycData->imyc_lang_total,
                    'art'     => $imycData->imyc_art_total,
                ];
                $imycTotalScore = ($imycData->imyc_geo_total ?? 0)
                    + ($imycData->imyc_science_total ?? 0)
                    + ($imycData->imyc_history_total ?? 0)
                    + ($imycData->imyc_tech_total ?? 0)
                    + ($imycData->imyc_lang_total ?? 0)
                    + ($imycData->imyc_art_total ?? 0);
            }

            // PERHITUNGAN GRAND TOTAL AKURAT:
            // Mapel Reguler (KU+DK) + Mapel Bahasa (KU+DK) + Entrepreneurship + UOI + IMYC
            $grandTotal = $totalKu + $totalDk + $totalLangKu + $totalLangDk + $entTotalScore + $uoiTotalScore + $imycTotalScore;

            return [
                'name'                 => $studentName,
                'ku_total'             => $kuScores,
                'dk_total'             => $dkScores,
                'lang_total_ku'        => $langKuScores,
                'lang_total_dk'        => $langDkScores,
                'entrepreneur_details' => $entDetails,
                'uoi_details'          => $uoiDetails,
                'imyc_details'         => $imycDetails,
                'total_ku'             => $totalKu,
                'total_dk'             => $totalDk,
                'grand_total'          => $grandTotal,
            ];
        })->values();

        // 4. Ranking
        $rankedStudents = $students->sortByDesc('grand_total')->values();

        // 5. Berikan nomor rank
        $studentsWithRank = $rankedStudents->map(function ($student, $index) {
            $student['rank'] = $index + 1;
            return $student;
        });

        // 6. Urutkan nama A-Z
        $students = $studentsWithRank->sortBy('name')->values();

        if (session('role') == 'hsteacher') {
            if (session('homeroom') != null) {
                $assessmentLists = DB::table('hs_assessment_records')
                    ->where('class', $class)
                    ->orderBy('subject', 'ASC')
                    ->get();
            } else {
                $assessmentLists = DB::table('hs_assessment_records')
                    ->where('teacher', session('name'))
                    ->get();
            }
        } else {
            $assessmentLists = DB::table('hs_assessment_records')
                ->where('class', $class)
                ->orderBy('subject', 'ASC')
                ->get();
        }

        return view('high_school.assessment_record.internal_accumulated', compact('title', 'path', 'subjects', 'assessmentLists', 'class', 'students', 'classes'));
    }

    public function print(Request $request)
    {
        $title = 'Report';
        $path = 'Report Data';
        $students = DB::table('hs_students')->where('class', session('homeroom'))->orderBy('name', 'ASC')->get();
        $academicyears = AcademicYear::first();
        $current_term = $academicyears->term;

        $student = $request->student;
        $siswa = $request->student;
        $class_admin = $request->class;
        $homeroom = DB::table('primary_teachers')->where('homeroom_class', $class_admin)->orderBy('name', 'ASC')->first();
        $murid = DB::table('hs_students')->where('name', $siswa)->first();

        // ambil semua kelas homeroom
        $classes = DB::table('primary_teachers')->where('is_homeroom', 1)->orderBy('homeroom_class', 'ASC')->get();

        $students_request = [];

        if ($student) {
            $academicyears = AcademicYear::first();
            $current_term = $academicyears->term;
            $current_year = $academicyears->academic_year;

            $class = $class_admin;

            $assesments = DB::table('primary_assesment_records')
                ->where('teacher', session('name'))
                ->get();

            $religious = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('name', $student)
                ->where('subject', 'RELIGIOUS EDUCATION')
                ->where('academic_year', $current_year)
                ->where('class', $murid->grade)
                ->first();


            $CpIslam = DB::table('capaian_pembelajaran')
                // ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('academic_year', $current_year)
                ->where('term', $current_term)
                ->where('subject', 'PENDIDIKAN AGAMA ISLAM DAN BUDI PEKERTI')
                ->where('class', $murid->grade)
                ->first();

            $CpChristian = DB::table('capaian_pembelajaran')
                // ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('academic_year', $current_year)
                ->where('term', $current_term)
                ->where('subject', 'PENDIDIKAN AGAMA KRISTEN DAN BUDI PEKERTI')
                ->where('class', $murid->grade)
                ->first();

            $CpBuddha = DB::table('capaian_pembelajaran')
                // ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('academic_year', $current_year)
                ->where('term', $current_term)
                ->where('subject', 'PENDIDIKAN AGAMA BUDHA DAN BUDI PEKERTI')
                ->where('class', $murid->grade)
                ->first();

            $CpHindu = DB::table('capaian_pembelajaran')
                // ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('academic_year', $current_year)
                ->where('term', $current_term)
                ->where('subject', 'PENDIDIKAN AGAMA HINDU DAN BUDI PEKERTI')
                ->where('class', $murid->grade)
                ->first();

            $CpCatholic = DB::table('capaian_pembelajaran')
                // ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('academic_year', $current_year)
                ->where('term', $current_term)
                ->where('subject', 'PENDIDIKAN AGAMA KATOLIK DAN BUDI PEKERTI')
                ->where('class', $murid->grade)
                ->first();


            $CpIndonesia = DB::table('capaian_pembelajaran')
                // ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('academic_year', $current_year)
                ->where('term', $current_term)
                ->where('subject', 'Bahasa Indonesia')
                ->where('class', $murid->grade)
                ->first();

            $pkn = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('name', $student)
                ->where('term', $current_term)
                ->where('subject', 'PKN')
                ->first();

            $CpPKN = DB::table('capaian_pembelajaran')
                ->where('academic_year', $current_year)
                ->where('term', $current_term)
                ->where('subject', 'PENDIDIKAN PANCASILA DAN KEWARGANEGARAAN')
                ->where('class', $murid->grade)
                ->first();

            $ReligiousService = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('hs_assessment_record_details.name', $student)
                ->whereIn('hs_assessment_records.term', ['Term 1', 'Term 2'])
                ->where('hs_assessment_records.subject', 'Religious Education')
                ->select(
                    'hs_assessment_records.term',
                    'hs_assessment_record_details.kurmer_total'
                )
                ->get()
                ->keyBy('term');

            $t1 = $ReligiousService->get('Term 1')?->kurmer_total;
            $t2 = $ReligiousService->get('Term 2')?->kurmer_total;

            $agamaSemester = (!is_null($t1) && !is_null($t2))
                ? round(($t1 + $t2) / 2, 0)
                : ($t1 ?? $t2);

            $IndonesiaRecords = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('hs_assessment_record_details.name', $student)
                ->whereIn('hs_assessment_records.term', ['Term 1', 'Term 2'])
                ->where('hs_assessment_records.subject', 'Bahasa Indonesia')
                ->select(
                    'hs_assessment_records.term',
                    'hs_assessment_record_details.kurmer_total'
                )
                ->get()
                ->keyBy('term');

            $t1 = $IndonesiaRecords->get('Term 1')?->kurmer_total;
            $t2 = $IndonesiaRecords->get('Term 2')?->kurmer_total;

            $indonesiaSemester = (!is_null($t1) && !is_null($t2))
                ? round(($t1 + $t2) / 2, 0)
                : ($t1 ?? $t2);

            // PKN
            $PknRecords = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('hs_assessment_record_details.name', $student)
                ->whereIn('hs_assessment_records.term', ['Term 1', 'Term 2'])
                ->where('hs_assessment_records.subject', 'PKN')
                ->select(
                    'hs_assessment_records.term',
                    'hs_assessment_record_details.kurmer_total'
                )
                ->get()
                ->keyBy('term');

            $t1 = $PknRecords->get('Term 1')?->kurmer_total;
            $t2 = $PknRecords->get('Term 2')?->kurmer_total;

            $pknSemester = (!is_null($t1) && !is_null($t2))
                ? round(($t1 + $t2) / 2, 0)
                : ($t1 ?? $t2);

            // ENGLISH
            $EnglishRecords = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('hs_assessment_record_details.name', $student)
                ->whereIn('hs_assessment_records.term', ['Term 1', 'Term 2'])
                ->where('hs_assessment_records.subject', 'English')
                ->select(
                    'hs_assessment_records.term',
                    'hs_assessment_record_details.kurmer_total'
                )
                ->get()
                ->keyBy('term');

            $t1 = $EnglishRecords->get('Term 1')?->kurmer_total;
            $t2 = $EnglishRecords->get('Term 2')?->kurmer_total;

            $englishSemester = (!is_null($t1) && !is_null($t2))
                ? round(($t1 + $t2) / 2, 0)
                : ($t1 ?? $t2);

            // JAPANESE
            $JepangRecord = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('hs_assessment_record_details.name', $student)
                ->whereIn('hs_assessment_records.term', ['Term 1', 'Term 2'])
                ->where('hs_assessment_records.subject', 'Japanese')
                ->select(
                    'hs_assessment_records.term',
                    'hs_assessment_record_details.kurmer_total'
                )
                ->get()
                ->keyBy('term');

            $t1 = $JepangRecord->get('Term 1')?->kurmer_total;
            $t2 = $JepangRecord->get('Term 2')?->kurmer_total;

            $jepangSemester = (!is_null($t1) && !is_null($t2))
                ? round(($t1 + $t2) / 2, 0)
                : ($t1 ?? $t2);

            // Math
            $MathRecord = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('hs_assessment_record_details.name', $student)
                ->whereIn('hs_assessment_records.term', ['Term 1', 'Term 2'])
                ->where('hs_assessment_records.subject', 'Math')
                ->select(
                    'hs_assessment_records.term',
                    'hs_assessment_record_details.kurmer_total'
                )
                ->get()
                ->keyBy('term');

            $mathT1 = $MathRecord->get('Term 1')?->kurmer_total;
            $mathT2 = $MathRecord->get('Term 2')?->kurmer_total;

            // Math
            $MatematikaRecord = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('hs_assessment_record_details.name', $student)
                ->whereIn('hs_assessment_records.term', ['Term 1', 'Term 2'])
                ->where('hs_assessment_records.subject', 'Matematika')
                ->select(
                    'hs_assessment_records.term',
                    'hs_assessment_record_details.kurmer_total'
                )
                ->get()
                ->keyBy('term');

            $mtkT1 = $MatematikaRecord->get('Term 1')?->kurmer_total;
            $mtkT2 = $MatematikaRecord->get('Term 2')?->kurmer_total;

            $mathSemester = ($mathT1 + $mathT2 + $mtkT1 + $mtkT2)/4;
            $mathHsSemester = ($mathT1 + $mathT2) / 2;

            // BIOLOGI
            $BiologiRecord = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('hs_assessment_record_details.name', $student)
                ->whereIn('hs_assessment_records.term', ['Term 1', 'Term 2'])
                ->where('hs_assessment_records.subject', 'Biologi')
                ->select(
                    'hs_assessment_records.term',
                    'hs_assessment_record_details.kurmer_total'
                )
                ->get()
                ->keyBy('term');

            $t1 = $BiologiRecord->get('Term 1')?->kurmer_total;
            $t2 = $BiologiRecord->get('Term 2')?->kurmer_total;

            $biologiSemester = (!is_null($t1) && !is_null($t2))
                ? round(($t1 + $t2) / 2, 0)
                : ($t1 ?? $t2);

            // FISIKA
            $FisikaRecord = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('hs_assessment_record_details.name', $student)
                ->whereIn('hs_assessment_records.term', ['Term 1', 'Term 2'])
                ->where('hs_assessment_records.subject', 'Fisika')
                ->select(
                    'hs_assessment_records.term',
                    'hs_assessment_record_details.kurmer_total'
                )
                ->get()
                ->keyBy('term');

            $t1 = $FisikaRecord->get('Term 1')?->kurmer_total;
            $t2 = $FisikaRecord->get('Term 2')?->kurmer_total;

            $fisikaSemester = (!is_null($t1) && !is_null($t2))
                ? round(($t1 + $t2) / 2, 0)
                : ($t1 ?? $t2);


            // KIMIA
            $KimiaRecord = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('hs_assessment_record_details.name', $student)
                ->whereIn('hs_assessment_records.term', ['Term 1', 'Term 2'])
                ->where('hs_assessment_records.subject', 'Kimia')
                ->select(
                    'hs_assessment_records.term',
                    'hs_assessment_record_details.kurmer_total'
                )
                ->get()
                ->keyBy('term');

            $t1 = $KimiaRecord->get('Term 1')?->kurmer_total;
            $t2 = $KimiaRecord->get('Term 2')?->kurmer_total;

            $kimiaSemester = (!is_null($t1) && !is_null($t2))
                ? round(($t1 + $t2) / 2, 0)
                : ($t1 ?? $t2);

            // EKONOMI
            $EkonomiRecord = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('hs_assessment_record_details.name', $student)
                ->whereIn('hs_assessment_records.term', ['Term 1', 'Term 2'])
                ->where('hs_assessment_records.subject', 'Ekonomi')
                ->select(
                    'hs_assessment_records.term',
                    'hs_assessment_record_details.kurmer_total'
                )
                ->get()
                ->keyBy('term');

            $t1 = $EkonomiRecord->get('Term 1')?->kurmer_total;
            $t2 = $EkonomiRecord->get('Term 2')?->kurmer_total;

            $ekonomiSemester = (!is_null($t1) && !is_null($t2))
                ? round(($t1 + $t2) / 2, 0)
                : ($t1 ?? $t2);

            // SOSIOLOGI
            $SosiologiRecord = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('hs_assessment_record_details.name', $student)
                ->whereIn('hs_assessment_records.term', ['Term 1', 'Term 2'])
                ->where('hs_assessment_records.subject', 'Sosiologi')
                ->select(
                    'hs_assessment_records.term',
                    'hs_assessment_record_details.kurmer_total'
                )
                ->get()
                ->keyBy('term');

            $t1 = $SosiologiRecord->get('Term 1')?->kurmer_total;
            $t2 = $SosiologiRecord->get('Term 2')?->kurmer_total;

            $sosiologiSemester = (!is_null($t1) && !is_null($t2))
                ? round(($t1 + $t2) / 2, 0)
                : ($t1 ?? $t2);

            // GEOGRAFI
            $GeografiRecord = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('hs_assessment_record_details.name', $student)
                ->whereIn('hs_assessment_records.term', ['Term 1', 'Term 2'])
                ->where('hs_assessment_records.subject', 'Geografi')
                ->select(
                    'hs_assessment_records.term',
                    'hs_assessment_record_details.kurmer_total'
                )
                ->get()
                ->keyBy('term');

            $t1 = $GeografiRecord->get('Term 1')?->kurmer_total;
            $t2 = $GeografiRecord->get('Term 2')?->kurmer_total;

            $geografiSemester = (!is_null($t1) && !is_null($t2))
                ? round(($t1 + $t2) / 2, 0)
                : ($t1 ?? $t2);


            // SEJARAH
            $SejarahRecord = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('hs_assessment_record_details.name', $student)
                ->whereIn('hs_assessment_records.term', ['Term 1', 'Term 2'])
                ->where('hs_assessment_records.subject', 'Sejarah')
                ->select(
                    'hs_assessment_records.term',
                    'hs_assessment_record_details.kurmer_total'
                )
                ->get()
                ->keyBy('term');

            $t1 = $SejarahRecord->get('Term 1')?->kurmer_total;
            $t2 = $SejarahRecord->get('Term 2')?->kurmer_total;

            $sejarahSemester = (!is_null($t1) && !is_null($t2))
                ? round(($t1 + $t2) / 2, 0)
                : ($t1 ?? $t2);

            // IPA
            $IpaRecord = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('hs_assessment_record_details.name', $student)
                ->whereIn('hs_assessment_records.term', ['Term 1', 'Term 2'])
                ->where('hs_assessment_records.subject', 'IPA')
                ->select(
                    'hs_assessment_records.term',
                    'hs_assessment_record_details.kurmer_total'
                )
                ->get()
                ->keyBy('term');

            $t1 = $IpaRecord->get('Term 1')?->kurmer_total;
            $t2 = $IpaRecord->get('Term 2')?->kurmer_total;

            $ipaSemester = (!is_null($t1) && !is_null($t2))
                ? round(($t1 + $t2) / 2, 0)
                : ($t1 ?? $t2);

            // IPS
            $IpsRecord = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('hs_assessment_record_details.name', $student)
                ->whereIn('hs_assessment_records.term', ['Term 1', 'Term 2'])
                ->where('hs_assessment_records.subject', 'IPS')
                ->select(
                    'hs_assessment_records.term',
                    'hs_assessment_record_details.kurmer_total'
                )
                ->get()
                ->keyBy('term');

            $t1 = $IpsRecord->get('Term 1')?->kurmer_total;
            $t2 = $IpsRecord->get('Term 2')?->kurmer_total;

            $ipsSemester = (!is_null($t1) && !is_null($t2))
                ? round(($t1 + $t2) / 2, 0)
                : ($t1 ?? $t2);

            // PJOK
            $PjokRecord = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('hs_assessment_record_details.name', $student)
                ->whereIn('hs_assessment_records.term', ['Term 1', 'Term 2'])
                ->where('hs_assessment_records.subject', 'Physical Education')
                ->select(
                    'hs_assessment_records.term',
                    'hs_assessment_record_details.ku_total',
                    'hs_assessment_record_details.dk_total'
                )
                ->get()
                ->keyBy('term');

            $t1Ku = $PjokRecord->get('Term 1')?->ku_total;
            $t2Ku = $PjokRecord->get('Term 2')?->ku_total;
            $t1Dk = $PjokRecord->get('Term 1')?->dk_total;
            $t2Dk = $PjokRecord->get('Term 2')?->dk_total;

            $pjokSemester = (!is_null($t1Ku) && !is_null($t2Ku) && !is_null($t1Dk) && !is_null($t2Dk))
                ? round(($t1Ku + $t2Ku + $t1Dk + $t2Dk) / 4, 0)
                : ($t1Ku ?? $t2Ku ?? $t1Dk ?? $t2Dk);


            // INFOMATIKA
            $InformatikaRecord = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('hs_assessment_record_details.name', $student)
                ->whereIn('hs_assessment_records.term', ['Term 1', 'Term 2'])
                ->where('hs_assessment_records.subject', 'Digital Marketing')
                ->select(
                    'hs_assessment_records.term',
                    'hs_assessment_record_details.ku_total',
                    'hs_assessment_record_details.dk_total'
                )
                ->get()
                ->keyBy('term');

            $t1Ku = $InformatikaRecord->get('Term 1')?->ku_total;
            $t2Ku = $InformatikaRecord->get('Term 2')?->ku_total;
            $t1Dk = $InformatikaRecord->get('Term 1')?->dk_total;
            $t2Dk = $InformatikaRecord->get('Term 2')?->dk_total;

            $informatikaSemester = (!is_null($t1Ku) && !is_null($t2Ku) && !is_null($t1Dk) && !is_null($t2Dk))
                ? round(($t1Ku + $t2Ku + $t1Dk + $t2Dk) / 4, 0)
                : ($t1Ku ?? $t2Ku ?? $t1Dk ?? $t2Dk);

            // INFOMATIKA/DT
            $dTRecord = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('hs_assessment_record_details.name', $student)
                ->whereIn('hs_assessment_records.term', ['Term 1', 'Term 2'])
                ->where('hs_assessment_records.subject', 'Design and Technology')
                ->select(
                    'hs_assessment_records.term',
                    'hs_assessment_record_details.ku_total',
                    'hs_assessment_record_details.dk_total'
                )
                ->get()
                ->keyBy('term');

            $t1Ku = $dTRecord->get('Term 1')?->ku_total;
            $t2Ku = $dTRecord->get('Term 2')?->ku_total;
            $t1Dk = $dTRecord->get('Term 1')?->dk_total;
            $t2Dk = $dTRecord->get('Term 2')?->dk_total;

            $dTSemester = (!is_null($t1Ku) && !is_null($t2Ku) && !is_null($t1Dk) && !is_null($t2Dk))
                ? round(($t1Ku + $t2Ku + $t1Dk + $t2Dk) / 4, 0)
                : ($t1Ku ?? $t2Ku ?? $t1Dk ?? $t2Dk);


            // Seni
            $SeniRecord = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('hs_assessment_record_details.name', $student)
                ->whereIn('hs_assessment_records.term', ['Term 1', 'Term 2'])
                ->where('hs_assessment_records.subject', 'Art')
                ->select(
                    'hs_assessment_records.term',
                    'hs_assessment_record_details.ku_total',
                    'hs_assessment_record_details.dk_total'
                )
                ->get()
                ->keyBy('term');

            $t1Ku = $SeniRecord->get('Term 1')?->ku_total;
            $t2Ku = $SeniRecord->get('Term 2')?->ku_total;
            $t1Dk = $SeniRecord->get('Term 1')?->dk_total;
            $t2Dk = $SeniRecord->get('Term 2')?->dk_total;

            $seniSemester = (!is_null($t1Ku) && !is_null($t2Ku) && !is_null($t1Dk) && !is_null($t2Dk))
                ? round(($t1Ku + $t2Ku + $t1Dk + $t2Dk) / 4, 0)
                : ($t1Ku ?? $t2Ku ?? $t1Dk ?? $t2Dk);

            // Performing Arts
            $PerformingArts = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('hs_assessment_record_details.name', $student)
                ->whereIn('hs_assessment_records.term', ['Term 1', 'Term 2'])
                ->where('hs_assessment_records.subject', 'Performing Arts')
                ->select(
                    'hs_assessment_records.term',
                    'hs_assessment_record_details.ku_total',
                    'hs_assessment_record_details.dk_total'
                )
                ->get()
                ->keyBy('term');

            $t1Ku = $PerformingArts->get('Term 1')?->ku_total;
            $t2Ku = $PerformingArts->get('Term 2')?->ku_total;
            $t1Dk = $PerformingArts->get('Term 1')?->dk_total;
            $t2Dk = $PerformingArts->get('Term 2')?->dk_total;

            $performingArtSemester = (!is_null($t1Ku) && !is_null($t2Ku) && !is_null($t1Dk) && !is_null($t2Dk))
                ? round(($t1Ku + $t2Ku + $t1Dk + $t2Dk) / 4, 0)
                : ($t1Ku ?? $t2Ku ?? $t1Dk ?? $t2Dk);

            // Art
            $VisualArtRecord = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('hs_assessment_record_details.name', $student)
                ->whereIn('hs_assessment_records.term', ['Term 1', 'Term 2'])
                ->where('hs_assessment_records.subject', 'Visual Art')
                ->select(
                    'hs_assessment_records.term',
                    'hs_assessment_record_details.ku_total',
                    'hs_assessment_record_details.dk_total'
                )
                ->get()
                ->keyBy('term');

            $t1Ku = $VisualArtRecord->get('Term 1')?->ku_total;
            $t2Ku = $VisualArtRecord->get('Term 2')?->ku_total;
            $t1Dk = $VisualArtRecord->get('Term 1')?->dk_total;
            $t2Dk = $VisualArtRecord->get('Term 2')?->dk_total;

            $visualArtSemester = (!is_null($t1Ku) && !is_null($t2Ku) && !is_null($t1Dk) && !is_null($t2Dk))
                ? round(($t1Ku + $t2Ku + $t1Dk + $t2Dk) / 4, 0)
                : ($t1Ku ?? $t2Ku ?? $t1Dk ?? $t2Dk);

            // Music
            $MusicRecord = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('hs_assessment_record_details.name', $student)
                ->whereIn('hs_assessment_records.term', ['Term 1', 'Term 2'])
                ->where('hs_assessment_records.subject', 'Music')
                ->select(
                    'hs_assessment_records.term',
                    'hs_assessment_record_details.ku_total',
                    'hs_assessment_record_details.dk_total'
                )
                ->get()
                ->keyBy('term');

            $t1Ku = $MusicRecord->get('Term 1')?->ku_total;
            $t2Ku = $MusicRecord->get('Term 2')?->ku_total;
            $t1Dk = $MusicRecord->get('Term 1')?->dk_total;
            $t2Dk = $MusicRecord->get('Term 2')?->dk_total;

            $musicSemester = (!is_null($t1Ku) && !is_null($t2Ku) && !is_null($t1Dk) && !is_null($t2Dk))
                ? round(($t1Ku + $t2Ku + $t1Dk + $t2Dk) / 4, 0)
                : ($t1Ku ?? $t2Ku ?? $t1Dk ?? $t2Dk);




            $CpIndonesia = DB::table('capaian_pembelajaran')
                // ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('academic_year', $current_year)
                ->where('term', $current_term)
                ->where('subject', 'BAHASA INDONESIA')
                ->where('class', $murid->grade)
                ->first();

            // english
            $english = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('name', $student)
                ->where('term', $current_term)
                ->where('subject', 'English')
                ->first();

            $CpEnglish = DB::table('capaian_pembelajaran')
                // ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('academic_year', $current_year)
                ->where('term', $current_term)
                ->where('subject', 'BAHASA INGGRIS')
                ->where('class', $murid->grade)
                ->first();

            $japanese = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('name', $student)
                ->where('term', $current_term)
                ->where('subject', 'Japanese')
                ->first();

            $CpJapanese = DB::table('capaian_pembelajaran')
                // ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('academic_year', $current_year)
                ->where('term', $current_term)
                ->where('subject', 'BAHASA JEPANG')
                ->where('class', $murid->grade)
                ->first();

            // MTK
            $mtk = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('name', $student)
                ->where('term', $current_term)
                ->where('subject', 'Matematika')
                ->first();

            $math = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('name', $student)
                ->where('term', $current_term)
                ->where('subject', 'Math')
                ->first();

            $CpMath = DB::table('capaian_pembelajaran')
                // ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('academic_year', $current_year)
                ->where('term', $current_term)
                ->where('class', $murid->grade)
                ->where('subject', 'MATEMATIKA')
                ->first();

            $pe = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('name', $student)
                ->where('term', $current_term)
                ->where('subject', 'Physical Education')
                ->first();

            $CpPJOK = DB::table('capaian_pembelajaran')
                // ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('academic_year', $current_year)
                ->where('term', $current_term)
                ->where('class', $murid->grade)
                ->where('subject', 'PENDIDIKAN JASMANI, OLAHRAGA DAN KESEHATAN')
                ->first();

            $ipa = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('name', $student)
                ->where('term', $current_term)
                ->where('subject', 'IPA')
                ->first();

            $CpIpa = DB::table('capaian_pembelajaran')
                // ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('academic_year', $current_year)
                ->where('term', $current_term)
                ->where('subject', 'ILMU PENGETAHUAN ALAM')
                ->where('class', $murid->grade)
                ->first();

            $fisika = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('name', $student)
                ->where('term', $current_term)
                ->where('subject', 'Fisika')
                ->first();

            $CpFisika = DB::table('capaian_pembelajaran')
                // ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('academic_year', $current_year)
                ->where('term', $current_term)
                ->where('subject', 'FISIKA')
                ->where('class', $murid->grade)
                ->first();

            // KIMIA
            $kimia = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('name', $student)
                ->where('term', $current_term)
                ->where('subject', 'Kimia')
                ->first();

            $CpKimia = DB::table('capaian_pembelajaran')
                // ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('academic_year', $current_year)
                ->where('term', $current_term)
                ->where('subject', 'KIMIA')
                ->where('class', $murid->grade)
                ->first();

            $biologi = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('name', $student)
                ->where('term', $current_term)
                ->where('subject', 'Biologi')
                ->first();

            $CpBiologi = DB::table('capaian_pembelajaran')
                // ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('academic_year', $current_year)
                ->where('term', $current_term)
                ->where('subject', 'BIOLOGI')
                ->where('class', $murid->grade)
                ->first();

            $sejarah = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('name', $student)
                ->where('term', $current_term)
                ->where('subject', 'Sejarah')
                ->first();

            $CpSejarah = DB::table('capaian_pembelajaran')
                // ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('academic_year', $current_year)
                ->where('term', $current_term)
                ->where('subject', 'SEJARAH')
                ->where('class', $murid->grade)
                ->first();

            $ekonomi = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('name', $student)
                ->where('term', $current_term)
                ->where('subject', 'Ekonomi')
                ->first();

            $CpEkonomi = DB::table('capaian_pembelajaran')
                // ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('academic_year', $current_year)
                ->where('term', $current_term)
                ->where('subject', 'EKONOMI')
                ->where('class', $murid->grade)
                ->first();

            $sosiologi = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('name', $student)
                ->where('term', $current_term)
                ->where('subject', 'Sosiologi')
                ->first();

            $CpSosiologi = DB::table('capaian_pembelajaran')
                // ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('academic_year', $current_year)
                ->where('term', $current_term)
                ->where('subject', 'SOSIOLOGI')
                ->where('class', $murid->grade)
                ->first();

            $geografi = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('name', $student)
                ->where('term', $current_term)
                ->where('subject', 'Geografi')
                ->first();

            $CpGeografi = DB::table('capaian_pembelajaran')
                // ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('academic_year', $current_year)
                ->where('term', $current_term)
                ->where('subject', 'GEOGRAFI')
                ->where('class', $murid->grade)
                ->first();

            // IPS
            $ips = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('name', $student)
                ->where('term', $current_term)
                ->where('subject', 'IPS')
                ->first();

            $CpIps = DB::table('capaian_pembelajaran')
                // ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('academic_year', $current_year)
                ->where('term', $current_term)
                ->where('subject', 'ILMU PENGETAHUAN SOSIAL')
                ->where('class', $murid->grade)
                ->first();



            $dt = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('name', $student)
                ->where('term', $current_term)
                ->where('subject', 'Design and Technology')
                ->first();

            $CpInformatika = DB::table('capaian_pembelajaran')
                // ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('academic_year', $current_year)
                ->where('term', $current_term)
                ->where('subject', 'INFORMATIKA')
                ->where('class', $murid->grade)
                ->first();

            // dt
            $dm = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('name', $student)
                ->where('term', $current_term)
                ->where('subject', 'Digital Marketing')
                ->first();


            $visualArt = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('name', $student)
                ->where('term', $current_term)
                ->where('subject', 'Visual Art')
                ->first();

            $CpSeni = DB::table('capaian_pembelajaran')
                // ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('academic_year', $current_year)
                ->where('term', $current_term)
                ->where('subject', 'SENI BUDAYA DAN PRAKARYA')
                ->where('class', $murid->grade)
                ->first();

            $music = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('name', $student)
                ->where('term', $current_term)
                ->where('subject', 'Music')
                ->first();

            $meanMusic = DB::table('hs_assessment_record_details as d')
                ->join('hs_assessment_records as r', 'r.id', '=', 'd.id_assesment')
                ->where('r.class', $class)
                ->where('r.subject', 'Music')
                ->where('term', $current_term)
                ->select(
                    'r.subject',
                    DB::raw('AVG(d.ku_total) as mean_ku'),
                    DB::raw('AVG(d.dk_total) as mean_dk'),
                )
                ->groupBy('r.subject')
                ->first() ?? (object)[
                    'subject' => 'Music',
                    'mean_ku' => 0,
                    'mean_dk' => 0,
                ];

            $pe = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('name', $student)
                ->where('term', $current_term)
                ->where('subject', 'Physical Education')
                ->first();

            $entrepreneurship = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('name', $student)
                ->where('term', $current_term)
                ->where('subject', 'Entrepreneurship')
                ->first();

            $art = DB::table('hs_assessment_record_details')
                ->join('hs_assessment_records', 'hs_assessment_records.id', '=', 'hs_assessment_record_details.id_assesment')
                ->where('name', $student)
                ->where('term', $current_term)
                ->where('subject', 'Art')
                ->first();

            $grade = substr($class, 0, 2);
            $imyc_stage = DB::table('hs_imyc_stages')
                ->where('term', $current_term)
                ->where('academic_year', $current_year)
                ->where('class', $grade)
                ->first();

            $reportData = DB::table('hs_kurmer_report_data_details')
                ->join('hs_kurmer_report_data', 'hs_kurmer_report_data.id', '=', 'hs_kurmer_report_data_details.id_report_data')
                ->where('name', $student)
                ->where('hs_kurmer_report_data.class', $class)
                ->where('hs_kurmer_report_data.academic_year', $current_year)
                ->where('term', $current_term)
                ->first();

            $records = DB::table('primary_assesment_record_details as d')
                ->join('primary_assesment_records as r', 'r.id', '=', 'd.id_assesment')
                ->where('d.name', $student)
                ->where('term', $current_term)
                ->select(
                    'r.subject',
                    'r.term',
                    'd.concept',
                    'd.demonstrate',
                    'd.pe_understand_rules',
                    'd.pe_locomotors_movement'
                )
                ->get()
                ->groupBy('subject');


            $subjects = $records->map(function ($rows, $subject) {
                $indicators = [];

                foreach (['concept', 'demonstrate', 'pe_understand_rules', 'pe_locomotors_movement'] as $indicator) {
                    // ambil nilai (null kalau tidak dipakai di subject tsb)
                    $scores = $rows->pluck($indicator)->filter();
                    if ($scores->isNotEmpty()) {
                        $indicators[$indicator] = [
                            'scores' => $scores,
                            'mean' => $scores->avg()
                        ];
                    }
                }

                return $indicators;
            });

            $class = session('homeroom_class');
            $means = DB::table('primary_assesment_record_details as d')
                ->join('primary_assesment_records as r', 'r.id', '=', 'd.id_assesment')
                ->where('r.class', $class)
                ->where('term', $current_term)
                ->select(
                    'r.subject',
                    DB::raw('AVG(d.concept) as mean_concept'),
                    DB::raw('AVG(d.demonstrate) as mean_demonstrate'),
                    DB::raw('AVG(d.pe_understand_rules) as mean_pe_understand_rules'),
                    DB::raw('AVG(d.pe_locomotors_movement) as mean_pe_locomotors_movement')
                )
                ->groupBy('r.subject')
                ->get()
                ->keyBy('subject');

        } else {
            $assesments = [];

            $indonesiaSemester = null;
            $pknSemester = null;
            $englishSemester = null;
            $jepangSemester = null;
            $biologiSemester = null;
            $kimiaSemester = null;
            $fisikaSemester = null;
            $sejarahSemester = null;
            $ekonomiSemester = null;
            $sosiologiSemester = null;
            $geografiSemester = null;
            $mathSemester = null;
            $mathHsSemester = null;
            $agamaSemester = null;
            $pjokSemester = null;
            $informatikaSemester= null;
            $seniSemester = null;
            $visualArtSemester= null;
            $musicSemester = null;
            $performingArtSemester = null;
            $dTSemester = null;

            $religious = null;
            $fisika = null;
            $CpFisika = [];
            $biologi = null;
            $CpBiologi = [];
            $kimia = null;
            $CpKimia = [];
            $sejarah = null;
            $CpSejarah = [];
            $ekonomi = null;
            $CpEkonomi = [];
            $sosiologi = null;
            $CpSosiologi = [];
            $geografi = null;
            $CpGeografi = [];
            $pkn = null;
            $CpPKN = [];
            $ipa = null;
            $visualArt = null;
            $ips = null;
            $pe = null;
            $dm = null;
            $math = null;
            $mtk = null;
            $japanese = null;
            $CpJapanese = [];
            $CpIslam = [];
            $CpChristian = [];
            $CpBuddha = [];
            $CpHindu = [];
            $CpCatholic = [];
            $CpPJOK = [];
            $CpMath = [];
            $CpIpa = [];
            $CpIps = [];

            $indonesiaSemester = null;
            $ipaSemester = null;
            $ipsSemester = null;
            $CpIndonesia = [];
            $visualArt = null;
            $CpSeni = [];
            $english = null;
            $CpEnglish = [];
            $dt = null;
            $CpInformatika = [];
            $music = null;
            $records = [];
            $subjects = [];
            $means = [];
            $reportData = null;
        }

        $data = compact(
            'title',
            'path',
            'assesments',
            'students',
            'indonesiaSemester',
            'agamaSemester',
            'pknSemester',
            'englishSemester',
            'jepangSemester',
            'mathSemester',
            'mathHsSemester',
            'biologiSemester',
            'fisikaSemester',
            'kimiaSemester',
            'ekonomiSemester',
            'sosiologiSemester',
            'sejarahSemester',
            'geografiSemester',
            'pjokSemester',
            'informatikaSemester',
            'seniSemester',
            'visualArtSemester',
            'musicSemester',
            'ipaSemester',
            'ipsSemester',
            'performingArtSemester',
            'dTSemester',

            'religious',
            'CpIslam',
            'CpChristian',
            'CpBuddha',
            'CpHindu',
            'CpCatholic',
            'pkn',
            'CpPKN',
            'CpPJOK',
            'fisika',
            'CpFisika',
            'japanese',
            'CpJapanese',
            'biologi',
            'CpBiologi',
            'visualArt',
            'CpSeni',
            'CpIpa',
            'CpIps',
            'kimia',
            'CpKimia',
            'sejarah',
            'CpSejarah',
            'ekonomi',
            'CpEkonomi',
            'sosiologi',
            'CpSosiologi',
            'geografi',
            'CpGeografi',
            'pe',
            'math',
            'CpMath',
            'mtk',
            'ipa',
            'ips',
            'dt',
            'dm',
            'music',

            'CpIndonesia',
            'CpInformatika',
            'english',
            'CpEnglish',
            'records',
            'subjects',
            'means',
            'reportData',
            'siswa',
            'classes',
            'students_request',
            'class_admin',
            'homeroom',
            'current_term',
            'murid'
        );

        return view('high_school.kurmer_report.report.index', $data);
    }

    public function createReportData($class)
    {
        $title = 'Create Report Data';
        $path = 'Report Data';

        $academic_year = AcademicYear::first();

        $subjects = DB::table('hs_report_subjects')
            ->orderBy('subject', 'ASC')
            ->get();

        $students = DB::table('hs_students')
            ->where('class', $class)
            ->orderBy('name', 'ASC')
            ->get();
        $reportDataDetails = DB::table('hs_kurmer_report_data_details')
            ->where('class', $class)
            ->orderBy('name', 'ASC')
            ->get();
        $reportData = DB::table('hs_kurmer_report_data')
            ->where('class', $class)
            ->first();
        $clubs = DB::table('hs_clubs')
            ->orderBy('name', 'ASC')
            ->get();

        if ($reportDataDetails->isNotEmpty()) {
            return view('high_school.kurmer_report.input_report_data', compact('title', 'path', 'academic_year', 'subjects', 'class', 'students', 'reportData', 'reportDataDetails', 'clubs'));
        } else {
            return view('high_school.kurmer_report.create_report_data', compact('title', 'path', 'academic_year', 'subjects', 'class', 'students'));
        }
    }

    public function storeReportData(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'academic_year' => 'required',
            'term' => 'required',
            'class' => 'required',
            'homeroom' => 'required',
            'is_confirmed' => 'accepted',
        ]);

        // 2. CEK DATA SISWA TERLEBIH DAHULU (Sebelum melakukan aksi database apapun)
        $students = HsStudent::where('class', $request->class)->get();
        // Cegah proses jika tidak ada siswa, sehingga kita tidak perlu membatalkan transaksi
        if ($students->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data siswa di kelas tersebut untuk disimpan.');
        }

        // 3. Mulai Database Transaction
        DB::beginTransaction();

        try {
            // 4. Simpan ke tabel Induk (kindergarten_assesment_records)
            $record = HsKurmerReportData::create([
                'class' => $request->class,
                'term' => $request->term,
                'academic_year' => $request->academic_year,
                'homeroom' => $request->homeroom,
            ]);

            // 5. Siapkan data untuk tabel Detail (kindergarten_assesment_record_details)
            $details = [];
            foreach ($students as $student) {
                $details[] = [
                    'id_report_data' => $record->id,
                    'name' => $student->name,
                    'class' => $request->class,
                    'homeroom' => $request->homeroom,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            // Gunakan insert() untuk bulk insert (lebih cepat dari create di dalam loop)
            HsKurmerReportDataDetail::insert($details);

            // 6. Commit transaksi jika semuanya sukses
            DB::commit();

            return redirect()->route('high_school.kurmer_report')
                ->with('success', 'Report Data berhasil disimpan!');
        } catch (\Exception $e) {
            // 7. Rollback jika terjadi error
            DB::rollBack();
            return redirect()->route('high_school.kurmer_report')
                ->with('error', 'Gagal menyimpan data assessment. ' . $e->getMessage());
        }
    }

    public function reportData($class)
    {
        $title = 'Generate Report Data';
        $path = 'Assessment Record';

        $students = DB::table('hs_students')
            ->where('class', $class)
            ->orderBy('name', 'ASC')
            ->get();


        return view('high_school.internal_report.generate', compact('title', 'path', 'students'));
    }

    public function generateAction($id)
    {
        $assessment = DB::table('hs_assessment_records')
            ->where('id', $id)
            ->first();
        $class = $assessment->class;
        $students = DB::table('hs_students')
            ->where('class', $class)
            ->orderBy('name', 'ASC')
            ->get();

        // Cegah proses jika tidak ada siswa, sehingga kita tidak perlu membatalkan transaksi
        if ($students->isEmpty()) {
            return redirect()->back()->with('error', 'Tidak ada data siswa di kelas tersebut untuk disimpan.');
        }

        // 3. Mulai Database Transaction
        DB::beginTransaction();

        try {
            $details = [];
            foreach ($students as $student) {
                $details[] = [
                    'id_assesment' => $id,
                    'name' => $student->name,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            // Gunakan insert() untuk bulk insert (lebih cepat dari create di dalam loop)
            HsAssessmentRecordDetail::insert($details);

            // 6. Commit transaksi jika semuanya sukses
            DB::commit();

            return redirect()->route('high_school.assessment_record')
                ->with('success', 'Data assessment berhasil disimpan!');
        } catch (\Exception $e) {
            // 7. Rollback jika terjadi error
            DB::rollBack();
            return redirect()->route('high_school.assessment_record')
                ->with('success', 'Data assessment berhasil disimpan!' . $e->getMessage());
        }
    }

    public function input($id)
    {
        $title = 'Generate Student Data';
        $path = 'Assessment Record';
        $assessment = DB::table('hs_assessment_records')
            ->where('id', $id)
            ->first();
        $assessmentLists = DB::table('hs_assessment_records')
            ->get();
        $assessments = DB::table('hs_assessment_record_details')
            ->where('id_assesment', $id)
            ->get();

        if (!$assessments || $assessments->isEmpty()) {
            return redirect()->back()->with('info', 'Silahkan generate data siswa terlebih dahulu sebelum menginput nilai.');
        }

        $class = $assessment->class;
        $subject = $assessment->subject;
        $students = DB::table('hs_students')
            ->where('class', $class)
            ->orderBy('name', 'ASC')
            ->get();

        return view('high_school.assessment_record.input', compact('title', 'path', 'subject', 'class', 'subject', 'students', 'assessment', 'assessments', 'assessmentLists'));
    }

    public function updateReportData(Request $request)
    {
        $students = $request->input('students', []);

        DB::transaction(function () use ($students) {

            foreach ($students as $assessmentId => $data) {

                HsKurmerReportDataDetail::where('id', $assessmentId)

                    ->update([
                        'sakit' => $data['sakit'] ?? null,

                        'izin' => $data['izin'] ?? null,
                        'alpa' => $data['alpa'] ?? null,

                        'club1' => $data['club1'] ?? null,
                        'grade_club1' => $data['grade_club1'] ?? null,

                        'club2' => $data['club2'] ?? null,
                        'grade_club2' => $data['grade_club2'] ?? null,

                        'club3' => $data['club3'] ?? null,
                        'grade_club3' => $data['grade_club3'] ?? null,

                        'club4' => $data['club4'] ?? null,
                        'grade_club4' => $data['grade_club4'] ?? null,

                    ]);
            }
        });

        return back()->with('success', 'Report data berhasil disimpan.');
    }

    public function inputAction(Request $request)
    {
        $students = $request->input('students', []);

        DB::transaction(function () use ($students) {

            foreach ($students as $assessmentId => $data) {

                HsAssessmentRecordDetail::where('id', $assessmentId)

                    ->update([
                        'ct' => $data['ct'] ?? null,
                        'avg_ct' => $data['avg_ct'] ?? null,

                        'hw1' => $data['hw1'] ?? null,
                        'hw2' => $data['hw2'] ?? null,
                        'hw3' => $data['hw3'] ?? null,

                        'ku1' => $data['ku1'] ?? null,
                        'ku2' => $data['ku2'] ?? null,
                        'ku3' => $data['ku3'] ?? null,
                        'ku4' => $data['ku4'] ?? null,
                        'ku_avg' => $data['ku_avg'] ?? null,
                        'ku_total' => $data['ku_total'] ?? null,

                        'dk1' => $data['dk1'] ?? null,
                        'dk_avg' => $data['dk_avg'] ?? null,
                        'dk_total' => $data['dk_total'] ?? null,

                        'attendance' => $data['attendance'] ?? null,

                        'management_skill' => $data['management_skill'] ?? null,
                        'active_participation' => $data['active_participation'] ?? null,
                        'social_responsibility' => $data['social_responsibility'] ?? null,

                        // IMYC
                        'imyc_geo' => $data['imyc_geo'] ?? null,
                        'imyc_geo_att' => $data['imyc_geo_att'] ?? null,
                        'imyc_geo_total' => $data['imyc_geo_total'] ?? null,
                        'imyc_science' => $data['imyc_science'] ?? null,
                        'imyc_science_att' => $data['imyc_science_att'] ?? null,
                        'imyc_science_total' => $data['imyc_science_total'] ?? null,
                        'imyc_history' => $data['imyc_history'] ?? null,
                        'imyc_history_att' => $data['imyc_history_att'] ?? null,
                        'imyc_history_total' => $data['imyc_history_total'] ?? null,
                        'imyc_tech' => $data['imyc_tech'] ?? null,
                        'imyc_tech_att' => $data['imyc_tech_att'] ?? null,
                        'imyc_tech_total' => $data['imyc_tech_total'] ?? null,
                        'imyc_lang' => $data['imyc_lang'] ?? null,
                        'imyc_lang_att' => $data['imyc_lang_att'] ?? null,
                        'imyc_lang_total' => $data['imyc_lang_total'] ?? null,

                        'imyc_geo_management_skill' => $data['imyc_geo_management_skill'] ?? null,
                        'imyc_geo_active_participation' => $data['imyc_geo_active_participation'] ?? null,
                        'imyc_geo_social_responsibility' => $data['imyc_geo_social_responsibility'] ?? null,
                        'imyc_science_management_skill' => $data['imyc_science_management_skill'] ?? null,
                        'imyc_science_active_participation' => $data['imyc_science_active_participation'] ?? null,
                        'imyc_science_social_responsibility' => $data['imyc_science_social_responsibility'] ?? null,
                        'imyc_history_management_skill' => $data['imyc_history_management_skill'] ?? null,
                        'imyc_history_active_participation' => $data['imyc_history_active_participation'] ?? null,
                        'imyc_history_social_responsibility' => $data['imyc_history_social_responsibility'] ?? null,
                        'imyc_tech_management_skill' => $data['imyc_tech_management_skill'] ?? null,
                        'imyc_tech_active_participation' => $data['imyc_tech_active_participation'] ?? null,
                        'imyc_tech_social_responsibility' => $data['imyc_tech_social_responsibility'] ?? null,
                        'imyc_lang_management_skill' => $data['imyc_lang_management_skill'] ?? null,
                        'imyc_lang_active_participation' => $data['imyc_lang_active_participation'] ?? null,
                        'imyc_lang_social_responsibility' => $data['imyc_lang_social_responsibility'] ?? null,
                    ]);
            }
        });

        return back()->with('success', 'Assessment record berhasil disimpan.');
    }

    public function download_format_absen(): StreamedResponse
    {
        $filename = 'format_absen.xlsx';
        $path = "{$filename}";

        // Periksa apakah file eksis di storage
        if (!Storage::exists($path)) {
            abort(404, 'File tidak ditemukan.');
        }

        // Download file dengan nama asli atau kustom
        return Storage::download($path, "Download-{$filename}");
    }

    public function imycStage(){
        $title = 'IMYC Stage';
        $path = 'Report';
        $stages = DB::table('hs_imyc_stages')
            ->get();

        return view('high_school/internal_report/imyc_stage', compact('title', 'path', 'stages'));
    }

    public function editImycStage(string $id)
    {
        $title = 'Edit IMYC Stage';
        $path = 'Report';
        $stage = HsImycStage::findOrFail($id);
        return view('high_school/internal_report/edit_imyc_stage', compact('title', 'path', 'stage'));
    }

    public function updateImycStage(Request $request, $id)
    {

        $beanch = Branch::findOrFail($id);

        $beanch->update([
            'nama_cabang' => $request->nama_cabang,
            'alamat' => $request->alamat,
            'username' => $request->username,
            'pass' => $request->password,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('superadmin.data_cabang')->with(['success' => 'Data cabang berhasil diubah!']);
    }
}
