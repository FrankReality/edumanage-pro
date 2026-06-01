<?php
// ============================================================
// config/routes.php
// Route definitions — maps URL segments to Controller@method
// Format: 'METHOD:uri' => 'ControllerName@methodName'
// ============================================================

return [

    // ── Default ─────────────────────────────────────────────
    'GET:/'                       => 'AuthController@loginForm',

    // ── Auth ─────────────────────────────────────────────────
    'GET:/auth/login'             => 'AuthController@loginForm',
    'POST:/auth/login'            => 'AuthController@login',
    'GET:/auth/logout'            => 'AuthController@logout',
    'GET:/auth/register'          => 'AuthController@registerForm',
    'POST:/auth/register'         => 'AuthController@register',
    'GET:/auth/change-password'   => 'AuthController@changePasswordForm',
    'POST:/auth/change-password'  => 'AuthController@changePassword',

    // ── Dashboard ────────────────────────────────────────────
    'GET:/dashboard'              => 'DashboardController@index',
    'GET:/dashboard/admin'        => 'DashboardController@admin',
    'GET:/dashboard/teacher'      => 'DashboardController@teacher',
    'GET:/dashboard/student'      => 'DashboardController@student',
    'GET:/dashboard/parent'       => 'DashboardController@parent',

    // ── Students ─────────────────────────────────────────────
    'GET:/students'               => 'StudentController@index',
    'GET:/students/create'        => 'StudentController@create',
    'POST:/students/store'        => 'StudentController@store',
    'GET:/students/show/{id}'     => 'StudentController@show',
    'GET:/students/edit/{id}'     => 'StudentController@edit',
    'POST:/students/update/{id}'  => 'StudentController@update',
    'POST:/students/delete/{id}'  => 'StudentController@delete',
    'GET:/students/search'        => 'StudentController@search',
    'GET:/students/import'        => 'StudentController@importForm',
    'POST:/students/import'       => 'StudentController@import',
    'GET:/students/import/template' => 'StudentController@downloadTemplate',
    'GET:/students/id-card/{id}'  => 'StudentController@idCard',

    // ── Teachers ─────────────────────────────────────────────
    'GET:/teachers'               => 'TeacherController@index',
    'GET:/teachers/create'        => 'TeacherController@create',
    'POST:/teachers/store'        => 'TeacherController@store',
    'GET:/teachers/show/{id}'     => 'TeacherController@show',
    'GET:/teachers/edit/{id}'     => 'TeacherController@edit',
    'POST:/teachers/update/{id}'  => 'TeacherController@update',
    'POST:/teachers/delete/{id}'  => 'TeacherController@delete',

    // ── Classes ──────────────────────────────────────────────
    'GET:/classes'                => 'ClassController@index',
    'GET:/classes/create'         => 'ClassController@create',
    'POST:/classes/store'         => 'ClassController@store',
    'GET:/classes/edit/{id}'      => 'ClassController@edit',
    'POST:/classes/update/{id}'   => 'ClassController@update',
    'POST:/classes/delete/{id}'   => 'ClassController@delete',

    // ── Subjects ─────────────────────────────────────────────
    'GET:/subjects'               => 'SubjectController@index',
    'GET:/subjects/create'        => 'SubjectController@create',
    'POST:/subjects/store'        => 'SubjectController@store',
    'GET:/subjects/edit/{id}'     => 'SubjectController@edit',
    'POST:/subjects/update/{id}'  => 'SubjectController@update',
    'POST:/subjects/delete/{id}'  => 'SubjectController@delete',

    // ── Attendance ───────────────────────────────────────────
    'GET:/attendance'             => 'AttendanceController@index',
    'GET:/attendance/mark'        => 'AttendanceController@markForm',
    'POST:/attendance/mark'       => 'AttendanceController@mark',
    'GET:/attendance/report'      => 'AttendanceController@report',
    'GET:/attendance/student/{id}'=> 'AttendanceController@studentReport',

    // ── Fees ─────────────────────────────────────────────────
    'GET:/fees'                   => 'FeeController@index',
    'GET:/fees/structures'        => 'FeeController@structures',
    'GET:/fees/structures/create' => 'FeeController@createStructure',
    'POST:/fees/structures/store' => 'FeeController@storeStructure',
    'GET:/fees/invoice/{id}'      => 'FeeController@invoice',
    'GET:/fees/pay/{id}'          => 'FeeController@payForm',
    'POST:/fees/pay/{id}'         => 'FeeController@processPayment',
    'GET:/fees/student/{id}'      => 'FeeController@studentFees',
    'GET:/fees/receipt/{id}'      => 'FeeController@receipt',

    // ── Exams ────────────────────────────────────────────────
    'GET:/exams'                  => 'ExamController@index',
    'GET:/exams/create'           => 'ExamController@create',
    'POST:/exams/store'           => 'ExamController@store',
    'GET:/exams/edit/{id}'        => 'ExamController@edit',
    'POST:/exams/update/{id}'     => 'ExamController@update',
    'POST:/exams/delete/{id}'     => 'ExamController@delete',

    // ── Results ──────────────────────────────────────────────
    'GET:/results'                => 'ResultController@index',
    'GET:/results/enter/{examId}' => 'ResultController@enterMarks',
    'POST:/results/save/{examId}' => 'ResultController@saveMarks',
    'GET:/results/view/{examId}'  => 'ResultController@viewResults',
    'GET:/results/student/{id}'   => 'ResultController@studentResults',
    'GET:/results/report-card/{id}' => 'ResultController@reportCard',

    // ── Timetable ────────────────────────────────────────────
    'GET:/timetable'              => 'TimetableController@index',
    'GET:/timetable/create'       => 'TimetableController@create',
    'POST:/timetable/store'       => 'TimetableController@store',
    'GET:/timetable/edit/{id}'    => 'TimetableController@edit',
    'POST:/timetable/update/{id}' => 'TimetableController@update',
    'POST:/timetable/delete/{id}' => 'TimetableController@delete',
    'GET:/timetable/class/{id}'   => 'TimetableController@byClass',

    // ── Notifications ────────────────────────────────────────
    'GET:/notifications'            => 'NotificationController@index',
    'GET:/notifications/send'       => 'NotificationController@sendForm',
    'POST:/notifications/send'      => 'NotificationController@send',
    'POST:/notifications/read/{id}' => 'NotificationController@markRead',
    'POST:/notifications/read-all'  => 'NotificationController@markAllRead',

    // ── Fee Reminders (WhatsApp) ─────────────────────────────
    'POST:/fees/reminders'          => 'FeeController@sendReminders',

    // ── Billing (school subscription) ────────────────────────
    'GET:/billing/plans'            => 'BillingController@plans',
    'POST:/billing/checkout'        => 'BillingController@checkout',
    'GET:/billing/callback'         => 'BillingController@callback',
    'GET:/billing/history'          => 'BillingController@history',

    // ── Parent Portal ─────────────────────────────────────────
    'GET:/parent/fees'              => 'ParentController@fees',
    'GET:/parent/fees/pay/{id}'     => 'ParentController@payFee',
    'GET:/parent/payment/callback'  => 'ParentController@paymentCallback',
    'GET:/parent/results/{id}'      => 'ParentController@results',
    'GET:/parent/attendance/{id}'   => 'ParentController@attendance',
    'GET:/parent/timetable/{id}'    => 'ParentController@timetable',
    'GET:/parent/notifications'     => 'ParentController@notifications',

    // ── Bursar ───────────────────────────────────────────────────
    'GET:/bursar/dashboard'                    => 'BursarController@dashboard',

    // ── Accountant ───────────────────────────────────────────────
    'GET:/accountant/dashboard'                => 'AccountantController@dashboard',
    'GET:/accountant/salary'                   => 'AccountantController@salaryIndex',
    'GET:/accountant/salary/create'            => 'AccountantController@salaryCreate',
    'POST:/accountant/salary/store'            => 'AccountantController@salaryStore',
    'GET:/accountant/salary/edit/{id}'         => 'AccountantController@salaryEdit',
    'POST:/accountant/salary/update/{id}'      => 'AccountantController@salaryUpdate',
    'POST:/accountant/salary/delete/{id}'      => 'AccountantController@salaryDelete',
    'GET:/accountant/salary/payslip/{id}'      => 'AccountantController@payslip',
    'GET:/accountant/petty-cash'               => 'AccountantController@pettyCashIndex',
    'POST:/accountant/petty-cash/store'        => 'AccountantController@pettyCashStore',
    'POST:/accountant/petty-cash/delete/{id}'  => 'AccountantController@pettyCashDelete',

    // ── School Onboarding ────────────────────────────────────
    'GET:/school/register'           => 'SchoolController@register',
    'POST:/school/register'          => 'SchoolController@store',

    // ── Super Admin ──────────────────────────────────────────
    'GET:/superadmin/dashboard'              => 'SuperAdminController@dashboard',
    'GET:/superadmin/schools'               => 'SuperAdminController@schools',
    'GET:/superadmin/parents'               => 'SuperAdminController@parents',
    'GET:/superadmin/teachers'              => 'SuperAdminController@teachers',
    'GET:/superadmin/users'                 => 'SuperAdminController@users',
    'GET:/superadmin/plans'                 => 'SuperAdminController@plans',
    'GET:/superadmin/payments'              => 'SuperAdminController@payments',
    'POST:/superadmin/suspend/{id}'         => 'SuperAdminController@suspendSchool',
    'POST:/superadmin/activate/{id}'        => 'SuperAdminController@activateSchool',
    'POST:/superadmin/grant-plan/{id}'      => 'SuperAdminController@grantPlan',
    'POST:/superadmin/login-as/{id}'        => 'SuperAdminController@loginAsSchool',
    'GET:/superadmin/settings'              => 'SuperAdminController@settings',
    'GET:/superadmin/plans/create'          => 'SuperAdminController@createPlan',
    'POST:/superadmin/plans/store'          => 'SuperAdminController@storePlan',
    'GET:/superadmin/plans/edit/{id}'       => 'SuperAdminController@editPlan',
    'POST:/superadmin/plans/update/{id}'    => 'SuperAdminController@updatePlan',
    'POST:/superadmin/plans/delete/{id}'    => 'SuperAdminController@deletePlan',
    'POST:/superadmin/plans/toggle/{id}'    => 'SuperAdminController@togglePlan',
    'GET:/superadmin/schools/edit/{id}'     => 'SuperAdminController@editSchool',
    'POST:/superadmin/schools/update/{id}'  => 'SuperAdminController@updateSchool',
    'POST:/superadmin/change-password'      => 'SuperAdminController@changePassword',
    'POST:/superadmin/users/toggle/{id}'   => 'SuperAdminController@toggleUser',
    'GET:/superadmin/revenue'              => 'SuperAdminController@revenue',
    'GET:/superadmin/usage'                => 'SuperAdminController@usage',

    // ── Settings ──────────────────────────────────────────────
    'GET:/settings'                         => 'SettingsController@index',
    'POST:/settings/profile'               => 'SettingsController@updateProfile',
    'POST:/settings/academic-year'         => 'SettingsController@setAcademicYear',
    'POST:/settings/create-year'           => 'SettingsController@createYear',
    'POST:/settings/change-password'       => 'SettingsController@changePassword',
    'POST:/settings/upload-logo'           => 'SettingsController@uploadLogo',

    // ── 404 fallback ─────────────────────────────────────────
    'GET:/404'                    => 'ErrorController@notFound',
];
