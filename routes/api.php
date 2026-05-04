<?php

use App\Http\Controllers\Api\AssessmentController;
use App\Http\Controllers\Api\AssessmentExportController;
use App\Http\Controllers\Api\AssessmentLifecycleController;
use App\Http\Controllers\Api\AuditLogController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CompanyController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\ExpertAssessmentListController;
use App\Http\Controllers\Api\ExpertAssessmentResultController;
use App\Http\Controllers\Api\ExpertSlotManagementController;
use App\Http\Controllers\Api\InvitationAcceptController;
use App\Http\Controllers\Api\InvitationController;
use App\Http\Controllers\Api\ManagerAssessmentController;
use App\Http\Controllers\Api\ManagerAssessmentExportController;
use App\Http\Controllers\Api\SelfAssessmentController;
use App\Http\Controllers\Api\SkillMatrixAdminController;
use App\Http\Controllers\Api\SlotBookingController;
use App\Http\Controllers\Api\SlotController;
use App\Http\Controllers\Api\TopicAdminController;
use App\Http\Controllers\Api\UserListController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:30,1')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('throttle:12,1')->group(function () {
    Route::post('/invitations/accept', [InvitationAcceptController::class, 'store']);
});

Route::get('/auth/google', [AuthController::class, 'redirectToGoogle']);
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    Route::get('/dashboard', [DashboardController::class, 'show']);

    Route::get('/company', [CompanyController::class, 'show']);
    Route::patch('/company', [CompanyController::class, 'update']);

    Route::get('/users', [UserListController::class, 'index']);
    Route::get('/audit-logs', [AuditLogController::class, 'index']);

    Route::get('/departments', [DepartmentController::class, 'index']);
    Route::post('/departments', [DepartmentController::class, 'store']);
    Route::patch('/departments/{department}', [DepartmentController::class, 'update']);

    Route::get('/invitations', [InvitationController::class, 'index']);
    Route::post('/invitations', [InvitationController::class, 'store']);
    Route::post('/invitations/{invitation}/resend', [InvitationController::class, 'resend']);
    Route::delete('/invitations/{invitation}', [InvitationController::class, 'destroy']);

    Route::get('/skill-matrices', [SkillMatrixAdminController::class, 'index']);
    Route::post('/skill-matrices', [SkillMatrixAdminController::class, 'store']);
    Route::get('/skill-matrices/{skillMatrix}', [SkillMatrixAdminController::class, 'show']);
    Route::patch('/skill-matrices/{skillMatrix}', [SkillMatrixAdminController::class, 'update']);
    Route::delete('/skill-matrices/{skillMatrix}', [SkillMatrixAdminController::class, 'destroy']);

    Route::post('/skill-matrices/{skillMatrix}/topics', [TopicAdminController::class, 'store']);
    Route::patch('/topics/{topic}', [TopicAdminController::class, 'update']);
    Route::delete('/topics/{topic}', [TopicAdminController::class, 'destroy']);

    Route::get('/expert/slots', [ExpertSlotManagementController::class, 'index']);
    Route::post('/expert/slots', [ExpertSlotManagementController::class, 'store']);
    Route::delete('/expert/slots/{slot}', [ExpertSlotManagementController::class, 'destroy']);

    Route::get('/expert/assessments', [ExpertAssessmentListController::class, 'index']);

    Route::get('/manager/assessments/export', [ManagerAssessmentExportController::class, 'csv']);
    Route::get('/manager/assessments', [ManagerAssessmentController::class, 'index']);

    Route::get('/skill-matrices/{skillMatrix}/self-assessment', [SelfAssessmentController::class, 'show']);
    Route::post('/skill-matrices/{skillMatrix}/self-assessment', [SelfAssessmentController::class, 'store']);
    Route::get('/skill-matrices/{skillMatrix}/slots', [SlotController::class, 'index']);
    Route::post('/assessments/book', [SlotBookingController::class, 'store']);

    Route::get('/assessments/{assessment}/export', [AssessmentExportController::class, 'csv']);
    Route::post('/assessments/{assessment}/cancel', [AssessmentLifecycleController::class, 'cancel']);
    Route::post('/assessments/{assessment}/reschedule', [AssessmentLifecycleController::class, 'reschedule']);
    Route::get('/assessments/{assessment}', [AssessmentController::class, 'show']);
    Route::post('/assessments/{assessment}/results', [ExpertAssessmentResultController::class, 'store']);
});
