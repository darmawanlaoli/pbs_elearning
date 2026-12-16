<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminPrimary\HomeController as AdminPrimaryHome;
use App\Http\Controllers\AdminPrimary\LpReportController as LpReport;
use App\Http\Controllers\AdminPrimary\TeacherController as AdminPrimaryTeacher;
use App\Http\Controllers\AdminPrimary\SettingController as AdminPrimarySetting;
use App\Http\Controllers\AdminPrimary\StudentController as AdminPrimaryStudent;
use App\Http\Controllers\AdminPrimary\ZoomController as AdminPrimaryZoom;
use App\Http\Controllers\AdminPrimary\UtsController as AdminPrimaryUts;
use App\Http\Controllers\AdminPrimary\UtsReportController as AdminPrimaryUtsReport;
use App\Http\Controllers\AdminPrimary\AssesmentRecord as PrimaryAssesmentRecordAdmin;
use App\Http\Controllers\AdminPrimary\Report as PrimaryReportAdmin;
use App\Http\Controllers\AdminPrimary\LessonMaterialController as PrimaryAdminLessonMaterial;
use App\Http\Controllers\Primary\HwWsScheduleController;

use App\Http\Controllers\HighSchool\HomeController as HighSchoolHome;
use App\Http\Controllers\HighSchool\LoginLogController as HighSchoolLoginLog;
use App\Http\Controllers\HighSchool\StudentDatabaseController as HighSchoolDatabaseStudents;
use App\Http\Controllers\HighSchool\TeacherDatabaseController as HighSchoolDatabaseTeachers;
use App\Http\Controllers\HighSchool\ClassDatabaseController as HighSchoolDatabaseClass;
use App\Http\Controllers\HighSchool\SubjectDatabaseController as HighSchoolDatabaseSubjects;

use App\Http\Controllers\HighSchool\LogController as HighSchoolActivityLog;

use App\Http\Controllers\Kindergarten\HomeController as KindergartenHome;
use App\Http\Controllers\Kindergarten\AssesmentRecordController as KindergartenAssessmentRecord;
use App\Http\Controllers\Kindergarten\ReportDataController as KindergartenReportData;
use App\Http\Controllers\Kindergarten\StudentDataController as KindergartenStudentData;
use App\Http\Controllers\Kindergarten\TeacherDataController as KindergartenTeacherData;

use App\Http\Controllers\AdminHs\StudentController as HsStudentControllerAdmin;
use App\Http\Controllers\AdminPrimary\WeeklyLessonPlan;
use App\Http\Controllers\PrimaryTeacher\HomeController as PrimaryTeacherHome;
use App\Http\Controllers\PrimaryTeacher\LessonPlanController as LessonPlanPrimaryTeacher;
use App\Http\Controllers\PrimaryTeacher\LessonMaterialController as LessonMaterialPrimaryTeacher;
use App\Http\Controllers\PrimaryTeacher\AssesmentRecord as AssesmentRecordPrimaryTeacher;
use App\Http\Controllers\PrimaryTeacher\Report as ReportPrimaryTeacher;
use App\Http\Controllers\PrimaryTeacher\AcademicRecord as PrimaryAcademicRecordAdmin;

use App\Http\Controllers\PrimaryTeacher\UtsController as UtsPrimaryTeacher;
use App\Http\Controllers\HsTeacher\HomeController as HsTeacherHome;
use App\Http\Controllers\HsTeacher\ProjectFormulation as ProjectFormulationHsTeacher;
use App\Http\Controllers\HsTeacher\LessonMaterialController as LessonMaterialHsTeacher;
use App\Http\Controllers\HsTeacher\CtController as CtHsTeacher;
use App\Http\Controllers\HsTeacher\AssignmentController as AssignmentHsTeacher;
use App\Http\Controllers\HsTeacher\LessonPlanController as LessonPlanHsTeacher;

use App\Http\Controllers\HighSchool\LessonMaterialController as HighSchoolLessonMaterial;
use App\Http\Controllers\HighSchool\ProjectFormulationController as HighSchoolProjectFormulation;
use App\Http\Controllers\HighSchool\AssessmentRecord as HighSchoolAssessmentRecord;
use App\Http\Controllers\HighSchool\InternalReportController as HighSchoolInternalReport;

use App\Http\Controllers\HighSchool\KurmerAssessment as HighSchoolKurmerAssessment;
use App\Http\Controllers\HighSchool\KurmerReportController as HighSchoolKurmerReport;

use App\Http\Controllers\HsStudent\AssignmentController as HsStudentAssignment;
use App\Http\Controllers\HsStudent\HomeController as HsStudentHome;
use App\Http\Controllers\HsStudent\LessonMaterialController as StudentLessonMaterial;
use App\Http\Controllers\HsStudent\ProjectFormulationController as StudentProjectFormulation;
use App\Http\Controllers\HsStudent\CtController as HsStudentCt;

use App\Http\Controllers\PrimaryStudent\HomeController as PrimaryStudentHome;
use App\Http\Controllers\PrimaryStudent\LessonMaterialController as PrimaryStudentLessonMaterial;

Route::get('/', [LoginController::class, 'index'])->name('login');
Route::post('login_action', [LoginController::class, 'login_action'])->name('login_action');
Route::get('logout', [LoginController::class, 'logout'])->name('logout');

Route::view('/acak', 'pengacak')->name('acak');

Route::middleware(['auth:primaryadmin', 'role:primaryadmin'])->group(function () {
    Route::get('admin_primary/home', [AdminPrimaryHome::class, 'index'])->name('admin_primary.home');

    Route::get('admin_primary/teacher', [AdminPrimaryTeacher::class, 'index'])->name('admin_primary.teacher');
    Route::get('admin_primary/teacher/create', [AdminPrimaryTeacher::class, 'create'])->name('admin_primary.teacher.create');
    Route::post('admin_primary/teacher/store', [AdminPrimaryTeacher::class, 'store'])->name('admin_primary.teacher.store');
    Route::delete('superadmin/data_cabang/{id}/destroy', [AdminPrimaryTeacher::class, 'destroy'])->name('admin_primary.teacher.destroy');
    Route::get('superadmin/data_cabang/{id}/edit', [AdminPrimaryTeacher::class, 'edit'])->name('admin_primary.teacher.edit');
    Route::post('superadmin/data_cabang/{id}/update', [AdminPrimaryTeacher::class, 'update'])->name('admin_primary.teacher.update');

    Route::get('admin_primary/setting', [AdminPrimarySetting::class, 'index'])->name('admin_primary.setting');

    // lesson plan routes
    Route::get('admin_primary/weekly_lp', [WeeklyLessonPlan::class, 'index'])->name('admin_primary.weekly_lp');
    Route::post('admin_primary/weekly_lp/print', [WeeklyLessonPlan::class, 'print'])->name('admin_primary.weekly_lp.print');

    Route::get('admin_primary/weekly_lp_pic', [WeeklyLessonPlan::class, 'pic'])->name('admin_primary.weekly_lp_pic');
    Route::get('admin_primary/communication_book', [CommunicationBook::class, 'index'])->name('admin_primary.communication_book');

    Route::get('admin_primary/lp_report', [LpReport::class, 'index'])->name('admin_primary.lp_report');
    Route::post('admin_primary/lp_report_print', [LpReport::class, 'print'])->name('admin_primary.lp_report_print');

    // assesment record routes
    Route::get('admin_primary/assesment_record', [PrimaryAssesmentRecordAdmin::class, 'index'])->name('admin_primary.assesment_record');
    Route::get('admin_primary/assesment_record/{id}/detail', [PrimaryAssesmentRecordAdmin::class, 'detail'])->name('admin_primary.assesment_record.detail');
    Route::put('primary_admin/assesment_record/update_all', [PrimaryAssesmentRecordAdmin::class, 'updateAll'])->name('primary_admin.assesment_record.update_all');
    Route::get('admin_primary/assesment_record/excel/{id}', [PrimaryAssesmentRecordAdmin::class, 'export'])->name('admin_primary.assesment_record.excel');

    Route::get('admin_primary/report', [PrimaryReportAdmin::class, 'index'])->name('admin_primary.report');
    Route::get('/students-by-class/{class}', [PrimaryReportAdmin::class, 'getByClass']);
    Route::get('admin_primary/report_approval', [PrimaryReportAdmin::class, 'reportApproval'])->name('admin_primary.report_approval');
    Route::post('admin_primary/report/{id}/approve', [PrimaryReportAdmin::class, 'approveAction'])->name('admin_primary.report.approve');
    Route::post('admin_primary/report/{id}/undo', [PrimaryReportAdmin::class, 'undoAction'])->name('admin_primary.report.undo');
    Route::get('admin_primary/rank', [PrimaryReportAdmin::class, 'rank'])->name('admin_primary.rank');
    Route::post('admin_primary/report/{id}/rank', [PrimaryReportAdmin::class, 'rankDetail'])->name('admin_primary.report.rank');

    // Accumulate
    Route::get('admin_primary/accumulate', [PrimaryReportAdmin::class, 'accumulate'])->name('admin_primary.accumulate');
    Route::post('admin_primary/accumulate/{class}/{semester}/detail', [PrimaryReportAdmin::class, 'accumulateDetail'])->name('admin_primary.accumulate.detail');
    Route::post('admin_primary/accumulate/{class}/{semester}/download', [PrimaryReportAdmin::class, 'downloadExcel'])->name('admin_primary.accumulate.download');

    // uts routes
    Route::get('admin_primary/uts', [AdminPrimaryUts::class, 'index'])->name('admin_primary.uts');
    Route::post('admin_primary/uts/print', [AdminPrimaryUts::class, 'print'])->name('admin_primary.uts.print');
    Route::post('admin_primary/uts/show', [AdminPrimaryUts::class, 'show'])->name('admin_primary.uts.show');

    Route::get('admin_primary/uts_report', [AdminPrimaryUtsReport::class, 'index'])->name('admin_primary.uts_report');
    Route::post('admin_primary/uts_report_print', [AdminPrimaryUtsReport::class, 'print'])->name('admin_primary.uts_report_print');

    Route::get('admin_primary/student', [AdminPrimaryStudent::class, 'index'])->name('admin_primary.student');
    Route::get('admin_primary/student/create', [AdminPrimaryStudent::class, 'create'])->name('admin_primary.student.create');
    Route::post('admin_primary/student/store', [AdminPrimaryStudent::class, 'store'])->name('admin_primary.student.store');
    Route::delete('admin_primary/student/{id}/destroy', [AdminPrimaryStudent::class, 'destroy'])->name('admin_primary.student.destroy');
    Route::get('admin_primary/student/{id}/edit', [AdminPrimaryStudent::class, 'edit'])->name('admin_primary.teacher.edit');
    Route::post('admin_primary/student/{id}/update', [AdminPrimaryStudent::class, 'update'])->name('admin_primary.student.update');
    Route::post('admin_primary/student/{id}/reset_password', [AdminPrimaryStudent::class, 'resetPassword'])->name('admin_primary.student.reset_password');

    Route::get('admin_primary/zoom', [AdminPrimaryZoom::class, 'index'])->name('admin_primary.zoom');
    Route::get('admin_primary/zoom/create', [AdminPrimaryZoom::class, 'create'])->name('admin_primary.zoom.create');
    Route::post('admin_primary/zoom/store', [AdminPrimaryZoom::class, 'store'])->name('admin_primary.zoom.store');
    Route::delete('admin_primary/zoom/{id}/destroy', [AdminPrimaryZoom::class, 'destroy'])->name('admin_primary.zoom.destroy');
    Route::get('admin_primary/zoom/{id}/edit', [AdminPrimaryZoom::class, 'edit'])->name('admin_primary.zoom.edit');
    Route::post('admin_primary/zoom/{id}/update', [AdminPrimaryZoom::class, 'update'])->name('admin_primary.zoom.update');

    Route::get('admin_primary/lesson_material', [PrimaryAdminLessonMaterial::class, 'index'])->name('admin_primary.lesson_material');
    Route::get('admin_primary/lesson_material/{id}/show', [PrimaryAdminLessonMaterial::class, 'show'])->name('admin_primary.lessonmaterial.show');
});

Route::get('kindergarten_teacher/home', [KindergartenHome::class, 'index'])->name('kindergarten_teacher.home');
Route::get('kindergarten/assessment_record', [KindergartenAssessmentRecord::class, 'index'])->name('kindergarten.assessment_record');
Route::get('kindergarten/assessment_record/create', [KindergartenAssessmentRecord::class, 'create'])->name('kindergarten.assessment_record.create');
Route::post('kindergarten/assessment_record/store', [KindergartenAssessmentRecord::class, 'store'])->name('kindergarten.assessment_record.store');
Route::get('kindergarten/assessment_record/{id}/input', [KindergartenAssessmentRecord::class, 'input'])->name('kindergarten.assessment_record.input');
Route::put('kindergarten/assessment_record/input_action', [KindergartenAssessmentRecord::class, 'inputAction'])->name('kindergarten.assessment_record.input_action');
Route::post('kindergarten/assessment_record/{id}/report_data', [KindergartenAssessmentRecord::class, 'reportData'])->name('kindergarten.assessment_record.report_data');
Route::put('kindergarten/assessment_record/store_report_data', [KindergartenAssessmentRecord::class, 'storeReportData'])->name('kindergarten.assessment_record.store_report_data');
Route::get('kindergarten/students/by_class', [KindergartenAssessmentRecord::class, 'getStudentsByClass'])->name('kindergarten.students.by_class');

Route::get('kindergarten/assessment_record_details/{id}/edit', [KindergartenAssessmentRecord::class, 'edit'])->name('kindergarten.assessment_record_details.edit');
Route::put(
    '/kindergarten/assessment-record-details/{id}',
    [KindergartenAssessmentRecord::class, 'update']
)->name('kindergarten.assessment_record_details.update');

Route::middleware(['auth:kindergartenteacher', 'role:kindergartenteacher'])->group(function () {

    Route::post('kindergarten/assessment_record/{id}/print_preview', [KindergartenAssessmentRecord::class, 'printPreview'])->name('kindergarten.assessment_record.print_preview');
    Route::get('kindergarten/assessment_record/{id}/print_preview', [KindergartenAssessmentRecord::class, 'printPreview'])->name('kindergarten.assessment_record.print_preview');
});

Route::middleware(['auth:primaryteacher', 'role:primaryteacher'])->group(function () {
    Route::get('primary_teacher/home', [PrimaryTeacherHome::class, 'index'])->name('primary_teacher.home');
    Route::get('primary_teacher/lesson_plan', [LessonPlanPrimaryTeacher::class, 'index'])->name('primary_teacher.lesson_plan');
    Route::get('primary_teacher/lesson_plan/create', [LessonPlanPrimaryTeacher::class, 'create'])->name('primary_teacher.lesson_plan.create');
    Route::post('primary_teacher/lesson_plan/store', [LessonPlanPrimaryTeacher::class, 'store'])->name('primary_teacher.lesson_plan.store');
    Route::delete('primary_teacher/lesson_plan/{id}/destroy', [LessonPlanPrimaryTeacher::class, 'destroy'])->name('primary_teacher.lesson_plan.destroy');
    Route::get('primary_teacher/lesson_plan/{id}/detail', [LessonPlanPrimaryTeacher::class, 'detail'])->name('primary_teacher.lesson_plan.detail');

    Route::get('primary_teacher/pic_lesson_plan', [LessonPlanPrimaryTeacher::class, 'pic'])->name('primary_teacher.pic_lesson_plan');

    Route::get('primary_teacher/uts', [UtsPrimaryTeacher::class, 'index'])->name('primary_teacher.uts');
    Route::get('primary_teacher/uts/create', [UtsPrimaryTeacher::class, 'create'])->name('primary_teacher.uts.create');
    Route::post('primary_teacher/uts/store', [UtsPrimaryTeacher::class, 'store'])->name('primary_teacher.uts.store');
    Route::delete('primary_teacher/uts/{id}/destroy', [UtsPrimaryTeacher::class, 'destroy'])->name('primary_teacher.uts.destroy');
    Route::get('primary_teacher/uts/{id}/detail', [UtsPrimaryTeacher::class, 'detail'])->name('primary_teacher.uts.detail');

    Route::get('primary_teacher/lesson_material', [LessonMaterialPrimaryTeacher::class, 'index'])->name('primary_teacher.lesson_material');
    Route::get('primary_teacher/lesson_material/create', [LessonMaterialPrimaryTeacher::class, 'create'])->name('primary_teacher.lesson_material.create');
    Route::post('primary_teacher/lesson_material/store', [LessonMaterialPrimaryTeacher::class, 'store'])->name('primary_teacher.lesson_material.store');
    Route::delete('primary_teacher/lesson_material/{id}/destroy', [LessonMaterialPrimaryTeacher::class, 'destroy'])->name('primary_teacher.lesson_material.destroy');
    Route::get('primary_teacher/lesson_material/{id}/detail', [LessonMaterialPrimaryTeacher::class, 'detail'])->name('primary_teacher.lesson_material.detail');

    // assesment record routes
    Route::get('primary_teacher/assesment_record', [AssesmentRecordPrimaryTeacher::class, 'index'])->name('primary_teacher.assesment_record');
    Route::get('primary_teacher/assesment_record/create', [AssesmentRecordPrimaryTeacher::class, 'create'])->name('primary_teacher.assesment_record.create');
    Route::post('primary_teacher/assesment_record/store', [AssesmentRecordPrimaryTeacher::class, 'store'])->name('primary_teacher.assesment_record.store');
    Route::get('primary_teacher/assesment_record/{id}/detail', [AssesmentRecordPrimaryTeacher::class, 'detail'])->name('primary_teacher.assesment_record.detail');
    Route::get('primary_teacher/assesment_record/excel/{class}/{subject}', [AssesmentRecordPrimaryTeacher::class, 'export'])->name('primary_teacher.assesment_record.export');
    Route::post('primary_teacher/assesment_record/import', [AssesmentRecordPrimaryTeacher::class, 'import'])->name('primary_teacher.assesment_record.import');
    Route::post('primary_teacher/assesment_record/import_action', [AssesmentRecordPrimaryTeacher::class, 'importAction'])->name('primary_teacher.assesment_record.import_action');
    Route::put('primary_teacher/assesment_record/update_all', [AssesmentRecordPrimaryTeacher::class, 'updateAll'])->name('primary_teacher.assesment_record.update_all');

    Route::delete('primary_teacher/assesment_record/{id}/destroy', [AssesmentRecordPrimaryTeacher::class, 'destroy'])->name('primary_teacher.assesment_record.destroy');

    // assesment record routes
    Route::get('primary_teacher/report', [ReportPrimaryTeacher::class, 'index'])->name('primary_teacher.report');
    Route::post('primary_teacher/report', [ReportPrimaryTeacher::class, 'index'])->name('primary_teacher.report');

    // assesment record routes
    Route::get('primary_teacher/academic_records', [PrimaryAcademicRecordAdmin::class, 'index'])->name('primary_teacher.academic_records');
    Route::get('primary_teacher/academic_records/{id}/detail', [PrimaryAcademicRecordAdmin::class, 'detail'])->name('primary_teacher.academic_records.detail');

    Route::post('primary_teacher/send_message', [PrimaryTeacherHome::class, 'storeMessage'])->name('primary_teacher.send_message');


    Route::get('primary_teacher/report_data', [ReportPrimaryTeacher::class, 'reportData'])->name('primary_teacher.report_data');
    Route::get('primary_teacher/report_data/create', [ReportPrimaryTeacher::class, 'create'])->name('primary_teacher.report_data.create');
    Route::post('primary_teacher/report_data/store', [ReportPrimaryTeacher::class, 'store'])->name('primary_teacher.report_data.store');
    Route::get('primary_teacher/report_data/{id}/input', [ReportPrimaryTeacher::class, 'input'])->name('primary_teacher.report_data.input');
    Route::delete('primary_teacher/report_data/{id}/destroy', [ReportPrimaryTeacher::class, 'destroy'])->name('primary_teacher.report_data.destroy');
    Route::put('primary_teacher/report_data/update_all', [ReportPrimaryTeacher::class, 'updateAll'])->name('primary_teacher.report_data.update_all');
});


Route::middleware(['auth:hsteacher', 'role:hsteacher'])->group(function () {
    Route::get('hs_teacher/home', [HsTeacherHome::class, 'index'])->name('hs_teacher.home');
    Route::get('/chat', [HsTeacherHome::class, 'chat'])->name('chat.index');
    Route::post('/chat/kirim', [HsTeacherHome::class, 'storeChat'])->name('chat.kirim');

    Route::get('hs_teacher/project_formulation', [ProjectFormulationHsTeacher::class, 'index'])->name('hs_teacher.project_formulation');
    Route::get('hs_teacher/project_formulation/create', [ProjectFormulationHsTeacher::class, 'create'])->name('hs_teacher.project_formulation.create');
    Route::post('hs_teacher/project_formulation/store', [ProjectFormulationHsTeacher::class, 'store'])->name('hs_teacher.project_formulation.store');
    Route::delete('hs_teacher/project_formulation/{id}/destroy', [ProjectFormulationHsTeacher::class, 'destroy'])->name('hs_teacher.project_formulation.destroy');
    Route::get('hs_teacher/project_formulation/{id}/detail', [ProjectFormulationHsTeacher::class, 'detail'])->name('hs_teacher.project_formulation.detail');

    Route::get('hs_teacher/assignment', [AssignmentHsTeacher::class, 'index'])->name('hs_teacher.assignment');
    Route::get('hs_teacher/assignment/create', [AssignmentHsTeacher::class, 'create'])->name('hs_teacher.assignment.create');
    Route::post('hs_teacher/assignment/store', [AssignmentHsTeacher::class, 'store'])->name('hs_teacher.assignment.store');
    Route::delete('hs_teacher/assignment/{id}/destroy', [AssignmentHsTeacher::class, 'destroy'])->name('hs_teacher.assignment.destroy');
    Route::post('hs_teacher/assignment/{id}/detail', [AssignmentHsTeacher::class, 'detail'])->name('hs_teacher.assignment.detail');
    Route::post('hs_teacher/assignment/{id}/assign', [AssignmentHsTeacher::class, 'assign'])->name('hs_teacher.assignment.assign');

    // routes lesson material - hsteacher
    Route::get('hs_teacher/lesson_material', [LessonMaterialHsTeacher::class, 'index'])->name('hs_teacher.lesson_material');
    Route::get('hs_teacher/lesson_material/create', [LessonMaterialHsTeacher::class, 'create'])->name('hs_teacher.lesson_material.create');
    Route::post('hs_teacher/lesson_material/store', [LessonMaterialHsTeacher::class, 'store'])->name('hs_teacher.lesson_material.store');
    Route::delete('hs_teacher/lesson_material/{id}/destroy', [LessonMaterialHsTeacher::class, 'destroy'])->name('hs_teacher.lesson_material.destroy');
    Route::get('hs_teacher/lesson_material/{id}/detail', [LessonMaterialHsTeacher::class, 'detail'])->name('hs_teacher.lesson_material.detail');

    // routes chaptertest - hsteacher
    Route::get('hs_teacher/ct', [CtHsTeacher::class, 'index'])->name('hs_teacher.ct');
    Route::get('hs_teacher/ct/create', [CtHsTeacher::class, 'create'])->name('hs_teacher.ct.create');
    Route::post('hs_teacher/ct/store', [CtHsTeacher::class, 'store'])->name('hs_teacher.ct.store');
    Route::delete('hs_teacher/ct/{id}/destroy', [CtHsTeacher::class, 'destroy'])->name('hs_teacher.ct.destroy');
    Route::get('hs_teacher/ct/{id}/assign', [CtHsTeacher::class, 'assign'])->name('hs_teacher.ct.assign');
    Route::get('hs_teacher/ct/{id}/responses', [CtHsTeacher::class, 'responses'])->name('hs_teacher.ct.responses');
    Route::post('hs_teacher/ct/assign_action', [CtHsTeacher::class, 'AssignAction'])->name('hs_teacher.ct.assign_action');

    Route::get('hs_teacher/lesson_plan', [LessonPlanHsTeacher::class, 'index'])->name('hs_teacher.lesson_plan');
    Route::get('hs_teacher/lesson_plan/create', [LessonPlanHsTeacher::class, 'create'])->name('hs_teacher.lesson_plan.create');
    Route::post('hs_teacher/lesson_plan/store', [LessonPlanHsTeacher::class, 'store'])->name('hs_teacher.lesson_plan.store');
    Route::delete('hs_teacher/lesson_plan/{id}/destroy', [LessonPlanHsTeacher::class, 'destroy'])->name('hs_teacher.lesson_plan.destroy');
    Route::get('hs_teacher/lesson_plan/{id}/detail', [LessonPlanHsTeacher::class, 'detail'])->name('hs_teacher.lesson_plan.detail');

    Route::get('hs_teacher/academic_calendar', [HsTeacherHome::class, 'academicCalendar'])->name('hs_teacher.academic_calendar');
});

Route::get('/download_format_absen', [HighSchoolInternalReport::class, 'download_format_absen'])->name('download_format_absen');

// Akses untuk Hs Admin dan HS Teacher
Route::middleware(['multi.role:hsadmin,hsteacher'])->group(function () {
    Route::get('high_school/internal_report/{class}/report_data', [HighSchoolInternalReport::class, 'reportData'])->name('high_school.internal_report.report_data');
    Route::put('high_school/assessment_record/store_report_data', [HighSchoolInternalReport::class, 'storeReportData'])->name('high_school.internal_report.store_report_data');
    // Internal report
    Route::get('high_school/internal_report', [HighSchoolInternalReport::class, 'index'])->name('high_school.internal_report');
    Route::get('high_school/internal_report/{class}/accumulated', [HighSchoolInternalReport::class, 'accumulated'])->name('high_school.internal_report.accumulated');
    Route::get('high_school/internal_report/{class}/print', [HighSchoolInternalReport::class, 'print'])->name('high_school.internal_report.print');

    Route::get('imyc_stage', [HighSchoolInternalReport::class, 'imycStage'])->name('imyc_stage');
    Route::get('imyc_stage/{id}/edit', [HighSchoolInternalReport::class, 'editImycStage'])->name('imyc_stage.edit');
    Route::put('imyc_stage/update', [HighSchoolInternalReport::class, 'inputAction'])->name('imyc_stage.update');

    Route::get('high_school/assessment_record', [HighSchoolAssessmentRecord::class, 'index'])->name('high_school.assessment_record');
    Route::get('high_school/assessment_record/create', [HighSchoolAssessmentRecord::class, 'create'])->name('high_school.assessment_record.create');
    Route::post('high_school/assessment_record/store', [HighSchoolAssessmentRecord::class, 'store'])->name('high_school.assessment_record.store');
    Route::delete('high_school/assessment_record/{id}/destroy', [HighSchoolAssessmentRecord::class, 'destroy'])->name('high_school.assessment_record.destroy');
    Route::get('high_school/assessment_record/{id}/detail', [HighSchoolAssessmentRecord::class, 'detail'])->name('high_school.assessment_record.detail');
    Route::post('high_school/assessment_record/{id}/generate', [HighSchoolAssessmentRecord::class, 'generate'])->name('high_school.assessment_record.generate');
    Route::post('high_school/assessment_record/{id}/generate_action', [HighSchoolAssessmentRecord::class, 'generateAction'])->name('high_school.assessment_record.generate_action');
    Route::get('high_school/assessment_record/{id}/input', [HighSchoolAssessmentRecord::class, 'input'])->name('high_school.assessment_record.input');
    Route::put('high_school/assessment_record/input_action', [HighSchoolAssessmentRecord::class, 'inputAction'])->name('high_school.assessment_record.input_action');
    Route::put('high_school/assessment_record/{id}/submit', [HighSchoolAssessmentRecord::class, 'submit'])->name('high_school.assessment_record.submit');

    Route::get('high_school/report_data/{class}/create_report_data', [HighSchoolInternalReport::class, 'createReportData'])->name('high_school.assessment_record.create_report_data');
    Route::post('high_school/report_data/store_report_data', [HighSchoolInternalReport::class, 'storeReportData'])->name('high_school.report_data.store_report_data');

    Route::post('high_school/report_data/{class}/generate', [HighSchoolInternalReport::class, 'generate'])->name('high_school.report_data.generate');
    Route::post('high_school/report_data/{class}/generate_action', [HighSchoolInternalReport::class, 'generateAction'])->name('high_school.report_data.generate_action');
    Route::get('high_school/report_data/{class}/input', [HighSchoolInternalReport::class, 'input'])->name('high_school.report_data.input');
    Route::put('high_school/report_data/input_action', [HighSchoolInternalReport::class, 'updateReportData'])->name('high_school.report_data.input_action');
    Route::put('high_school/report_data/{class}/submit', [HighSchoolInternalReport::class, 'submit'])->name('high_school.report_data.submit');

    // Kurmer Report
    Route::get('high_school/kurmer_assessment', [HighSchoolKurmerAssessment::class, 'index'])->name('high_school.kurmer_assessment');
    Route::get('high_school/kurmer_assessment/{class}/input', [HighSchoolKurmerAssessment::class, 'input'])->name('high_school.kurmer_assessment.input');
    Route::put('high_school/kurmer_assessment/input_action', [HighSchoolKurmerAssessment::class, 'inputAction'])->name('high_school.kurmer_assessment.input_action');
    Route::get('high_school/kurmer_assessment/cp/{class?}', [HighSchoolKurmerAssessment::class, 'CapaianPembelajaran'])->name('high_school.kurmer_assessment.cp');
    // Route::get('high_school/kurmer_assessment/cp/create', [HighSchoolKurmerAssessment::class, 'createCp'])->name('high_school.kurmer_assessment.cp.create');
    Route::get('high_school/kurmer_assessment/capaian_pembelajaran/create', [HighSchoolKurmerAssessment::class, 'createCP'])->name('high_school.kurmer_assessment.capaian_pembelajaran.create');
    Route::post('high_school/kurmer_assessment/cp/store', [HighSchoolKurmerAssessment::class, 'storeCp'])->name('high_school.kurmer_assessment.cp.store');
    Route::get('high_school/kurmer_assessment/cp/edit/{id}', [HighSchoolKurmerAssessment::class, 'editCp'])->name('high_school.kurmer_assessment.cp.edit');
    Route::put('high_school/kurmer_assessment/cp/update/{id}', [HighSchoolKurmerAssessment::class, 'updateCp'])->name('high_school.kurmer_assessment.cp.update');

    // database student
    Route::get('high_school/database/students', [HighSchoolDatabaseStudents::class, 'index'])->name('high_school.database.students');
    Route::get('high_school/database/students/edit', [HighSchoolDatabaseStudents::class, 'edit'])->name('high_school.database.students.edit');
    Route::put('high_school/database/students/bulk-update', [HighSchoolDatabaseStudents::class, 'bulkUpdate'])->name('high_school.database.students.bulk-update');

    // Kurmer report
    Route::get('high_school/kurmer_report', [HighSchoolKurmerReport::class, 'index'])->name('high_school.kurmer_report');
    Route::get('high_school/kurmer_report/{class}/accumulated', [HighSchoolKurmerReport::class, 'accumulated'])->name('high_school.kurmer_report.accumulated');
    Route::get('high_school/kurmer_report/{class}/print', [HighSchoolKurmerReport::class, 'print'])->name('high_school.kurmer_report.print');
    Route::get('high_school/kurmer_report/{class}/create_kurmer_report', [HighSchoolKurmerReport::class, 'createReportData'])->name('high_school.kurmer_report.create_kurmer_report');
    Route::post('high_school/kurmer_report/store_kurmer_report', [HighSchoolKurmerReport::class, 'storeReportData'])->name('high_school.kurmer_report.store_kurmer_report_data');
    Route::put('high_school/kurmer_report/input_action', [HighSchoolKurmerReport::class, 'updateReportData'])->name('high_school.kurmer_report.input_action');
    Route::put('high_school/kurmer_report/{class}/submit', [HighSchoolKurmerReport::class, 'submit'])->name('high_school.kurmer_report.submit');

});

// Akses untuk Hs Admin dan HS Teacher
Route::middleware(['multi.role:kindergartenadmin,kindergartenteacher'])->group(
    function () {

        Route::get('kindergarten/home', [KindergartenHome::class, 'index'])->name('kindergarten.home');
        Route::get('kindergarten/report_data', [KindergartenReportData::class, 'index'])->name('kindergarten.report_data');
        Route::get('kindergarten/report_data/create', [KindergartenReportData::class, 'create'])->name('kindergarten.report_data.create');
        Route::post('kindergarten/report_data/store', [KindergartenReportData::class, 'store'])->name('kindergarten.report_data.store');
        Route::delete('kindergarten/report_data/{reportData}/destroy', [KindergartenReportData::class, 'destroy'])->name('kindergarten.report_data.destroy');
        Route::get('kindergarten/report_data/{reportData}/edit', [KindergartenReportData::class, 'edit'])->name('kindergarten.report_data.edit');
        Route::put('kindergarten/report_data/{reportData}/update', [KindergartenReportData::class, 'update'])->name('kindergarten.report_data.update');

        // Kindergarten student data
        Route::get('kindergarten/student_data', [KindergartenStudentData::class, 'index'])->name('kindergarten.student_data');
        Route::get('kindergarten/student_data/create', [KindergartenStudentData::class, 'create'])->name('kindergarten.student_data.create');
        Route::post('kindergarten/student_data/store', [KindergartenStudentData::class, 'store'])->name('kindergarten.student_data.store');
        Route::delete('kindergarten/student_data/{studentData}/destroy', [KindergartenStudentData::class, 'destroy'])->name('kindergarten.student_data.destroy');
        Route::get('kindergarten/student_data/{studentData}/edit', [KindergartenStudentData::class, 'edit'])->name('kindergarten.student_data.edit');
        Route::put('kindergarten/student_data/{studentData}/update', [KindergartenStudentData::class, 'update'])->name('kindergarten.student_data.update');
        Route::post('kindergarten/student_data/import', [KindergartenStudentData::class, 'import'])->name('kindergarten.student_data.import');

        // Kindergarten teacher data
        Route::get('kindergarten/teacher_data', [KindergartenTeacherData::class, 'index'])->name('kindergarten.teacher_data');
        Route::get('kindergarten/teacher_data/create', [KindergartenTeacherData::class, 'create'])->name('kindergarten.teacher_data.create');
        Route::post('kindergarten/teacher_data/store', [KindergartenTeacherData::class, 'store'])->name('kindergarten.teacher_data.store');
        Route::delete('kindergarten/teacher_data/{teacher}/destroy', [KindergartenTeacherData::class, 'destroy'])->name('kindergarten.teacher_data.destroy');
        Route::get('kindergarten/teacher_data/{teacher}/edit', [KindergartenTeacherData::class, 'edit'])->name('kindergarten.teacher_data.edit');
        Route::put('kindergarten/teacher_data/{teacher}/update', [KindergartenTeacherData::class, 'update'])->name('kindergarten.teacher_data.update');
    }
);


Route::middleware(['auth:hsadmin', 'role:hsadmin'])->group(function () {
    Route::get('high_school/home', [HighSchoolHome::class, 'index'])->name('high_school.home');

    Route::get('high_school/login_log', [HighSchoolLoginLog::class, 'index'])->name('high_school.login_log');
    Route::get('high_school/activity_log', [HighSchoolActivityLog::class, 'index'])->name('high_school.activity_log');

    Route::get('high_school/lesson_material', [HighSchoolLessonMaterial::class, 'index'])->name('high_school.lesson_material');
    Route::get('high_school/lesson_material/{id}/show', [HighSchoolLessonMaterial::class, 'show'])->name('high_school.lessonmaterial.show');

    Route::get('high_school/project_formulation', [HighSchoolProjectFormulation::class, 'index'])->name('high_school.project_formulation');
    Route::get('high_school/project_formulation/{id}/show', [HighSchoolProjectFormulation::class, 'show'])->name('high_school.project_formulation.show');

    Route::get('hs_admin/student', [HsStudentControllerAdmin::class, 'index'])->name('hs_admin.student_data');

    // Internal report
    // Route::get('high_school/internal_report', [HighSchoolInternalReport::class, 'index'])->name('high_school.internal_report');
    // Route::get('high_school/internal_report/{class}/accumulated', [HighSchoolInternalReport::class, 'accumulated'])->name('high_school.internal_report.accumulated');

    // routes database students - high school
    // Route::get('high_school/database/students', [HighSchoolDatabaseStudents::class, 'index'])->name('high_school.database.students');
    Route::get('high_school/database/students/create', [HighSchoolDatabaseStudents::class, 'create'])->name('high_school.database.students.create');
    Route::post('high_school/database/students/store', [HighSchoolDatabaseStudents::class, 'store'])->name('high_school.database.students.store');
    Route::delete('high_school/database/students/{id}/destroy', [HighSchoolDatabaseStudents::class, 'destroy'])->name('high_school.database.students.destroy');
    Route::get('high_school/database/students/{id}/detail', [HighSchoolDatabaseStudents::class, 'detail'])->name('high_school.database.students.detail');
    // Route::get('high_school/database/students/edit', [HighSchoolDatabaseStudents::class, 'edit'])->name('high_school.database.students.edit');
    // Route::put('high_school/database/students/bulk-update', [HighSchoolDatabaseStudents::class, 'bulkUpdate'])->name('high_school.database.students.bulk-update');
    // routes database teacher - high school
    Route::get('high_school/database/teachers', [HighSchoolDatabaseTeachers::class, 'index'])->name('high_school.database.teachers');
    Route::get('high_school/database/teachers/create', [HighSchoolDatabaseTeachers::class, 'create'])->name('high_school.database.teachers.create');
    Route::post('high_school/database/teachers/store', [HighSchoolDatabaseTeachers::class, 'store'])->name('high_school.database.teachers.store');
    Route::delete('high_school/database/teachers/{id}/destroy', [HighSchoolDatabaseTeachers::class, 'destroy'])->name('high_school.database.teachers.destroy');
    Route::get('high_school/database/teachers/{id}/detail', [HighSchoolDatabaseTeachers::class, 'detail'])->name('high_school.database.teachers.detail');

    // routes database class - high school
    Route::get('high_school/database/class', [HighSchoolDatabaseClass::class, 'index'])->name('high_school.database.class');
    Route::get('high_school/database/class/create', [HighSchoolDatabaseClass::class, 'create'])->name('high_school.database.class.create');
    Route::post('high_school/database/class/store', [HighSchoolDatabaseClass::class, 'store'])->name('high_school.database.class.store');
    Route::delete('high_school/database/class/{id}/destroy', [HighSchoolDatabaseClass::class, 'destroy'])->name('high_school.database.class.destroy');
    Route::get('high_school/database/class/{id}/detail', [HighSchoolDatabaseClass::class, 'detail'])->name('high_school.database.class.detail');

    // routes database teacher - high school
    Route::get('high_school/database/subject', [HighSchoolDatabaseSubjects::class, 'index'])->name('high_school.database.subject');
    Route::get('high_school/database/subject/create', [HighSchoolDatabaseSubjects::class, 'create'])->name('high_school.database.subject.create');
    Route::post('high_school/database/subject/store', [HighSchoolDatabaseSubjects::class, 'store'])->name('high_school.database.subject.store');
    Route::delete('high_school/database/subject/{id}/destroy', [HighSchoolDatabaseSubjects::class, 'destroy'])->name('high_school.database.subject.destroy');
    Route::get('high_school/database/subject/{id}/detail', [HighSchoolDatabaseSubjects::class, 'detail'])->name('high_school.database.subject.detail');
});

Route::middleware(['auth:hsstudent', 'role:hsstudent'])->group(function () {
    Route::get('hsstudent/home', [HsStudentHome::class, 'index'])->name('hs_student.home');
    Route::post('/chat_student/kirim', [HsStudentHome::class, 'storeChat'])->name('chat_student.kirim');
    Route::post('hs_student/update_password', [HsStudentHome::class, 'storeUpdatePassword'])->name('hs_student.update_password');
    // Route::post('hs_student/update_password/store', [HsStudentHome::class, 'storeUpdatePassword'])->name('hs_student.update_password.store');

    Route::get('hsstudent/project_formulation', [StudentProjectFormulation::class, 'index'])->name('hsstudent.project_formulation');
    Route::get('hsstudent/assignment', [HsStudentAssignment::class, 'index'])->name('hsstudent.assignment');
    Route::get('hsstudent/assignment/{id}/detail', [HsStudentAssignment::class, 'detail'])->name('hsstudent.assignment.detail');
    Route::put('/hsstudent/assignment/{id}/submit', [HsStudentAssignment::class, 'submit'])->name('hsstudent.assignment.submit');

    Route::get('hsstudent/lesson_material', [StudentLessonMaterial::class, 'index'])->name('hsstudent.lesson_material');
    Route::get('hsstudent/lesson_material/{id}/show', [StudentLessonMaterial::class, 'show'])->name('hsstudent.lessonmaterial.show');
    Route::get('hsstudent/ct', [HsStudentCt::class, 'index'])->name('hsstudent.ct');
    Route::get('hsstudent/ct/{id}/detail', [HsStudentCt::class, 'detail'])->name('hsstudent.ct.detail');
    Route::post('hsstudent/ct/{id}/upload', [HsStudentCt::class, 'upload'])->name('hsstudent.ct.upload');
});

Route::middleware(['auth:primarystudent', 'role:primarystudent'])->group(function () {
    Route::get('primary_student/home', [PrimaryStudentHome::class, 'index'])->name('primary_student.home');
    // Route::post('/chat_student/kirim', [PrimaryStudentHome::class, 'storeChat'])->name('chat_student.kirim');
    Route::post('primary_student/update_password', [PrimaryStudentHome::class, 'storeUpdatePassword'])->name('primary_student.update_password');

    Route::get('primary_student/assignment', [StudentProjectFormulation::class, 'index'])->name('primary_student.assignment');

    Route::get('primary_student/lesson_material', [PrimaryStudentLessonMaterial::class, 'index'])->name('primary_student.lesson_material');
    Route::get('primary_student/lesson_material/{id}/show', [PrimaryStudentLessonMaterial::class, 'show'])->name('primary_student.lessonmaterial.show');
});

Route::middleware(['multi.role:primaryteacher,primaryadmin'])->group(function () {
    Route::get('primary/hw_ws_schedule', [HwWsScheduleController::class, 'index'])->name('primary.hw_ws_schedule');
    Route::get('primary/hw_ws_schedule/create', [HwWsScheduleController::class, 'create'])->name('primary.hw_ws_schedule.create');
    Route::post('primary/hw_ws_schedule/store', [HwWsScheduleController::class, 'store'])->name('primary.hw_ws_schedule.store');
    Route::get('primary/hw_ws_schedule/{id}/edit', [HwWsScheduleController::class, 'edit'])->name('primary.hw_ws_schedule.edit');
    Route::put('primary/hw_ws_schedule/{id}/update', [HwWsScheduleController::class, 'update'])->name('primary.hw_ws_schedule.update');
    Route::delete('primary/hw_ws_schedule/{id}/destroy', [HwWsScheduleController::class, 'destroy'])->name('primary.hw_ws_schedule.destroy');
});
