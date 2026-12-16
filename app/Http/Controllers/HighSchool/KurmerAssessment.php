<?php

namespace App\Http\Controllers\HighSchool;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HsAssessmentRecord;
use App\Models\HsAssessmentRecordDetail;
use App\Models\AcademicYear;
use App\Models\CapaianPembelajaran;
use App\Models\HsClass;
use App\Models\HsStudent;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use App\Models\PrimaryAssesmentRecordDetails;

class KurmerAssessment extends Controller
{
    public function index()
    {
        $title = 'Kurmer Assessment Record';
        $path = 'Assesment Record';
        $assesments = DB::table('hs_assessment_records')
            ->where('teacher', session('name'))
            ->orderBy('id', 'DESC')
            ->get();
        $academicyears = AcademicYear::first();
        return view('high_school.kurmer_assessment.index', compact('title', 'path', 'assesments', 'academicyears'));
    }

    // public function create()
    // {
    //     $title = 'New Assesment Record';
    //     $path = 'Assesment Record';
    //     $academicyears = AcademicYear::first();
    //     $subjects = DB::table('hs_report_subjects')
    //         ->orderBy('subject', 'ASC')
    //         ->get();
    //     $classes = HsClass::all();

    //     return view('high_school.assessment_record.create', compact('title', 'path', 'academicyears', 'subjects', 'classes'));
    // }

    // public function store(Request $request)
    // {
    //     $request->validate(
    //         [
    //             'academic_year' => 'required|string',
    //             'term' => 'required|string',
    //             'class' => 'required|string',
    //             'subject' => 'required|string',
    //         ],

    //     );

    //     HsAssessmentRecord::create([
    //         'subject' => $request->subject,
    //         'religion' => $request->religion,
    //         'status' => 0,
    //         'term' => $request->term,
    //         'class' => $request->class,
    //         'academic_year' => $request->academic_year,
    //         'teacher' => session('name')
    //     ]);

    //     return redirect()->route('high_school.assessment_record')->with('success', 'Data has been successfully saved');
    // }

    // public function generate($id)
    // {
    //     $title = 'Generate Student Data';
    //     $path = 'Assessment Record';

    //     $assessments = DB::table('hs_assessment_record_details')
    //         ->where('id_assesment', $id)
    //         ->get();

    //     if ($assessments && !$assessments->isEmpty()) {
    //         return redirect()->back()->with('info', 'Data siswa sudah di-generate, silahkan lanjutkan ke input nilai.');
    //     }

    //     $assessment = DB::table('hs_assessment_records')
    //         ->where('id', $id)
    //             ->first();

    //     $class = $assessment->class;
    //     $subject = $assessment->subject;
    //     if($subject == 'Religious Education') {
    //         $students = DB::table('hs_students')
    //             ->where('class', $class)
    //             ->where('religion', $assessment->religion)
    //             ->orderBy('name', 'ASC')
    //             ->get();
    //     }else {
    //         $students = DB::table('hs_students')
    //             ->where('class', $class)
    //             ->orderBy('name', 'ASC')
    //             ->get();
    //     }



    //     return view('high_school.assessment_record.generate', compact('title', 'path', 'subject', 'class', 'subject', 'students', 'assessment'));
    // }

    // public function generateAction($id)
    // {
    //     $assessment = DB::table('hs_assessment_records')
    //         ->where('id', $id)
    //         ->first();
    //     $class = $assessment->class;

    //     if ($assessment->subject == 'Religious Education') {
    //         $students = DB::table('hs_students')
    //             ->where('class', $class)
    //             ->where('religion', $assessment->religion)
    //             ->orderBy('name', 'ASC')
    //             ->get();
    //     } else {
    //         $students = DB::table('hs_students')
    //             ->where('class', $class)
    //             ->orderBy('name', 'ASC')
    //             ->get();
    //     }

    //     // Cegah proses jika tidak ada siswa, sehingga kita tidak perlu membatalkan transaksi
    //     if ($students->isEmpty()) {
    //         return redirect()->back()->with('error', 'Tidak ada data siswa di kelas tersebut untuk disimpan.');
    //     }

    //     // 3. Mulai Database Transaction
    //     DB::beginTransaction();

    //     try {
    //         $details = [];
    //         foreach ($students as $student) {
    //             $details[] = [
    //                 'id_assesment' => $id,
    //                 'name' => $student->name,
    //                 'created_at' => now(),
    //                 'updated_at' => now(),
    //             ];
    //         }

    //         // Gunakan insert() untuk bulk insert (lebih cepat dari create di dalam loop)
    //         HsAssessmentRecordDetail::insert($details);

    //         // 6. Commit transaksi jika semuanya sukses
    //         DB::commit();

    //         return redirect()->route('high_school.assessment_record')
    //             ->with('success', 'Data assessment berhasil disimpan!');
    //     } catch (\Exception $e) {
    //         // 7. Rollback jika terjadi error
    //         DB::rollBack();
    //         return redirect()->route('high_school.assessment_record')
    //             ->with('success', 'Data assessment berhasil disimpan!' . $e->getMessage());
    //     }
    // }

    public function input($id)
    {
        $title = 'Input Kurmer Report';
        $path = 'Assessment Record';
        $assessment = DB::table('hs_assessment_records')
            ->where('id', $id)
            ->first();

        if(session('role') == 'hsadmin') {
            $assessmentLists = DB::table('hs_assessment_records')
                ->where('submitted_at', '!=', null)
                ->get();
        }else {
            $assessmentLists = DB::table('hs_assessment_records')
                ->where('teacher', session('name'))
                ->get();
        }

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

        return view('high_school.kurmer_assessment.input', compact('title', 'path', 'subject', 'class', 'subject', 'students', 'assessment', 'assessments', 'assessmentLists'));
    }

    public function inputAction(Request $request)
    {

        $students = $request->input('students', []);

        DB::transaction(function () use ($students) {

            foreach ($students as $assessmentId => $data) {
                HsAssessmentRecordDetail::where('id', $assessmentId)


                    ->update([
                        'kurmer_fa1' => $data['kurmer_fa1'] ?? null,
                        'kurmer_fa2' => $data['kurmer_fa2'] ?? null,
                        'kurmer_fa3' => $data['kurmer_fa3'] ?? null,
                        'kurmer_fa4' => $data['kurmer_fa4'] ?? null,
                        'kurmer_total_fa' => $data['kurmer_total_fa'] ?? null,
                        'kurmer_total' => $data['kurmer_total'] ?? null,

                ]);
            }
        });

        return back()->with('success', 'Assessment record berhasil disimpan.');
    }

    public function CapaianPembelajaran($class = null)
    {
        $title = 'Capaian Pembelajaran';
        $path = 'Capaian Pembelajaran';

        if ($class == null) {
            $datas = DB::table('capaian_pembelajaran')
                ->where('id_teacher', session('id'))
                ->get();
        } else {
            // Mengambil kata sebelum spasi pertama ("Y12" atau "Y7")
            $grade = explode(' ', trim($class))[0];

            $datas = DB::table('capaian_pembelajaran')
                ->where('class', 'LIKE', "%{$grade}%")
                ->get();
        }

        return view('high_school.kurmer_assessment.capaian_pembelajaran', compact('title', 'path', 'datas'));
    }

    public function createCP()
    {
        $title = 'Capaian Pembelajaran';
        $path = 'Capaian Pembelajaran';
        $academicyears = AcademicYear::first();
        $classes = HsClass::all();

        return view('high_school.kurmer_assessment.create_capaian_pembelajaran', compact('title', 'path', 'academicyears', 'classes'));
    }

    public function storeCP(Request $request)
    {
        $request->validate(
            [
                'academic_year' => 'required|string',
                'term' => 'required|string',
                'class' => 'required|string',
                'subject' => 'required|string',
                'cp' => [
                    'required',
                    'string',
                    'regex:/^[A-Z]/',
                    'regex:/^(?!(siswa|mampu|bisa)\b)/i',
                    'ends_with:.',
                ],
            ],
            [
                'cp.regex' => 'Capaian Pembelajaran harus diawali dengan huruf kapital dan kata kerja transitif (contoh: Merancang, Mempraktikkan, Membuat, dll)',
                'cp.ends_with' => 'Capaian Pembelajaran harus diakhiri dengan tanda titik (.)',
            ]

        );

        CapaianPembelajaran::create([
            'subject' => $request->subject,
            'religion' => $request->religion,
            'status' => 0,
            'term' => $request->term,
            'class' => $request->class,
            'academic_year' => $request->academic_year,
            'cp' => $request->cp,
            'id_teacher' => session('id')
        ]);

        return redirect()->route('high_school.kurmer_assessment.cp')->with('success', 'Data has been successfully saved');
    }

    public function editCP($id)
    {
        $title = 'Edit Capaian Pembelajaran';
        $path = 'Capaian Pembelajaran';
        $data = CapaianPembelajaran::findOrFail($id);
        $academicyears = AcademicYear::first();
        $subjects = DB::table('hs_report_subjects')
            ->orderBy('subject', 'ASC')
            ->get();
        $classes = HsClass::all();

        return view('high_school.kurmer_assessment.edit_capaian_pembelajaran', compact('title', 'path', 'academicyears', 'subjects', 'classes', 'data'));
    }

    public function updateCp(Request $request, $id)
    {
        $request->validate(
            [
                'academic_year' => 'required|string',
                'term' => 'required|string',
                'class' => 'required|string',
                'subject' => 'required|string',
                'cp' => [
                    'required',
                    'string',
                    'regex:/^[A-Z]/',
                    'regex:/^(?!(siswa|mampu|bisa)\b)/i',
                    'ends_with:.',
                ],
            ],
            [
                'cp.regex' => 'Capaian Pembelajaran harus diawali dengan huruf kapital dan kata kerja transitif (contoh: Merancang, Mempraktikkan, Membuat, dll)',
                'cp.ends_with' => 'Capaian Pembelajaran harus diakhiri dengan tanda titik (.)',
            ]

        );

        $data = CapaianPembelajaran::findOrFail($id);

        $data->update([
            'subject' => $request->subject,
            'religion' => $request->religion,
            'status' => 0,
            'term' => $request->term,
            'class' => $request->class,
            'academic_year' => $request->academic_year,
            'cp' => $request->cp,
            'id_teacher' => session('id')
        ]);

        return redirect()->route('high_school.kurmer_assessment.cp')->with('success', 'Data has been successfully updated');
    }

    public function submit(Request $request, $id)
    {
        date_default_timezone_set('Asia/Jakarta');

        $assessment = HsAssessmentRecord::findOrFail($id);

        $assessment->update([
            'submitted_at' => now()
        ]);

        return redirect()->back()->with('success', 'Assessment berhasil di-submit!');
    }


    public function destroy($id)
    {
        $deleted = DB::table('hs_assessment_record_details')->where('id_assesment', $id)->delete();
        $assesment = HsAssessmentRecord::findOrFail($id);
        $assesment->delete();

        return redirect()->back()->with('success', 'Data has been successfully deleted');
    }

    public function detail($id)
    {
        $assesments = DB::table('primary_assessment_records')
            ->join('primary_assessment_record_details', 'primary_assessment_records.id', '=', 'primary_assessment_record_details.id_assesment')
            ->where('primary_assessment_records.id', $id)
            ->get();

        $subject = PrimaryAssesmentRecord::where('id', $id)->first();
        $class = $subject->class;
        $grade = substr($class, 0, 2);

        $title = 'Assesment Record Detail';
        $path = 'Assesment Record';

        if ($subject->subject == 'HEALTH AND PHYSICAL EDUCATION') {
            return view('primaryteacher/assessment_record/detail_pe', compact('title', 'path', 'assesments', 'subject'));
        } elseif ($subject->subject == 'ENGLISH' || $subject->subject == 'BAHASA INDONESIA') {
            if (in_array($grade, ['P1', 'P2', 'P3'])) {
                return view('primaryteacher/assessment_record/detail_lang_lower', compact('title', 'path', 'assesments', 'subject'));
            } else {
                return view('primaryteacher/assessment_record/detail_lang_upper', compact('title', 'path', 'assesments', 'subject'));
            }
        } elseif ($subject->subject == 'ART AND CRAFT') {
            return view('primaryteacher/assessment_record/detail_art', compact('title', 'path', 'assesments', 'subject'));
        } elseif ($subject->subject == 'MANDARIN') {
            return view('primaryteacher/assessment_record/detail_mandarin', compact('title', 'path', 'assesments', 'subject'));
        } else {
            return view('primaryteacher/assessment_record/detail', compact('title', 'path', 'assesments', 'subject'));
        }
    }

    public function updateAll(Request $request)
    {
        $data = $request->input('assesments', []);

        // foreach ($data as $id => $values) {
        //     \App\Models\PrimaryAssesmentRecordDetails::where('id', $id)->update([
        //         'concept'      => $values['concept'],
        //         'demonstrate'  => $values['demonstrate'],
        //         'updated_at'   => now(),
        //     ]);
        // }

        foreach ($data as $id => $values) {
            $updateData = [];

            if (isset($values['concept'])) {
                $updateData['concept'] = $values['concept'];
            }
            if (isset($values['demonstrate'])) {
                $updateData['demonstrate'] = $values['demonstrate'];
            }

            // PE
            if (isset($values['pe_understand_rules'])) {
                $updateData['pe_understand_rules'] = $values['pe_understand_rules'];
            }

            if (isset($values['pe_locomotors_movement'])) {
                $updateData['pe_locomotors_movement'] = $values['pe_locomotors_movement'];
            }

            // ART
            if (isset($values['art_followed_direction'])) {
                $updateData['art_followed_direction'] = $values['art_followed_direction'];
            }

            if (isset($values['art_displayed_neat'])) {
                $updateData['art_displayed_neat'] = $values['art_displayed_neat'];
            }

            if (isset($values['art_finished_project'])) {
                $updateData['art_finished_project'] = $values['art_finished_project'];
            }

            // LANG
            if (isset($values['lang_neatness_in_writing'])) {
                $updateData['lang_neatness_in_writing'] = $values['lang_neatness_in_writing'];
            }

            if (isset($values['lang_writes_with_fluency'])) {
                $updateData['lang_writes_with_fluency'] = $values['lang_writes_with_fluency'];
            }

            if (isset($values['lang_reads_accurately'])) {
                $updateData['lang_reads_accurately'] = $values['lang_reads_accurately'];
            }

            if (isset($values['lang_reads_fluency'])) {
                $updateData['lang_reads_fluency'] = $values['lang_reads_fluency'];
            }

            if (isset($values['lang_listen_with_understanding'])) {
                $updateData['lang_listen_with_understanding'] = $values['lang_listen_with_understanding'];
            }

            if (isset($values['lang_expresses_ideas'])) {
                $updateData['lang_expresses_ideas'] = $values['lang_expresses_ideas'];
            }

            // MANDARIN
            if (isset($values['mandarin_understands_vocabulary'])) {
                $updateData['mandarin_understands_vocabulary'] = $values['mandarin_understands_vocabulary'];
            }
            if (isset($values['mandarin_writes_characters'])) {
                $updateData['mandarin_writes_characters'] = $values['mandarin_writes_characters'];
            }
            if (isset($values['mandarin_neatness'])) {
                $updateData['mandarin_neatness'] = $values['mandarin_neatness'];
            }
            if (isset($values['mandarin_correct_intonation'])) {
                $updateData['mandarin_correct_intonation'] = $values['mandarin_correct_intonation'];
            }
            if (isset($values['mandarin_reads_fluently'])) {
                $updateData['mandarin_reads_fluently'] = $values['mandarin_reads_fluently'];
            }
            if (isset($values['mandarin_able_to_pronounce'])) {
                $updateData['mandarin_able_to_pronounce'] = $values['mandarin_able_to_pronounce'];
            }
            if (isset($values['mandarin_able_to_transfer_the_words'])) {
                $updateData['mandarin_able_to_transfer_the_words'] = $values['mandarin_able_to_transfer_the_words'];
            }

            if (!empty($updateData)) {
                $updateData['updated_at'] = now();
                \App\Models\PrimaryAssesmentRecordDetails::where('id', $id)->update($updateData);
            }
        }

        return redirect()->back()->with('success', 'All records updated successfully!');
    }
}
