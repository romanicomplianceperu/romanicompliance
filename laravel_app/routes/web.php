<?php

use App\Http\Controllers\Admin\AcademicoController as AdminAcademicoController;
use App\Http\Controllers\Admin\AdministratorController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CertificateController as AdminCertificateController;
use App\Http\Controllers\Admin\CompanyController as AdminCompanyController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ExamController as AdminExamController;
use App\Http\Controllers\Admin\LessonController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\ProjectCertificateController as AdminProjectCertificateController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\ProjectParticipantController as AdminProjectParticipantController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AcademicoController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\StudentAuthController;
use App\Http\Controllers\Admin\CourseQuestionController as AdminCourseQuestionController;
use App\Http\Controllers\Blog\ArticleController as BlogArticleController;
use App\Http\Controllers\CertificateVerificationController;
use App\Http\Controllers\ClaimAccountController;
use App\Http\Controllers\CourseQuestionController;
use App\Http\Controllers\FedericoEditorController;
use App\Http\Controllers\GuestEnrollController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ServiceLeadController;
use App\Http\Controllers\Admin\ServiceLeadController as AdminServiceLeadController;
use App\Http\Controllers\InternshipApplicationController;
use App\Http\Controllers\Admin\InternshipApplicationController as AdminInternshipApplicationController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\Learning\CatalogController;
use App\Http\Controllers\Learning\CertificateController as LearningCertificateController;
use App\Http\Controllers\Learning\CourseController as LearningCourseController;
use App\Http\Controllers\Learning\ExamController as LearningExamController;
use App\Http\Controllers\Learning\LessonController as LearningLessonController;
use App\Http\Controllers\Learning\LessonNoteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/capacitaciones', 'capacitaciones')->name('capacitaciones');
Route::get('/capacitaciones/{slug}', [\App\Http\Controllers\TrainingController::class, 'show'])->where('slug', '[a-z0-9-]+')->name('capacitaciones.show');
// Rediseño 2026-11: la antigua landing inmobiliaria vive ahora en /servicios (se conserva el nombre de ruta).
Route::redirect('/inmobiliario', '/servicios/inmobiliario-notarial', 301)->name('inmobiliario');
Route::redirect('/servicios', '/#servicios');
Route::post('/servicios/{slug}/solicitud', [ServiceLeadController::class, 'store'])->where('slug', '[a-z0-9-]+')->middleware('throttle:8,1')->name('services.leads.store');
Route::get('/servicios/solicitud/{lead}/pdf', [ServiceLeadController::class, 'pdf'])->middleware('signed:relative')->name('services.leads.pdf');
Route::get('/servicios/{slug}', [ServiceController::class, 'show'])->where('slug', '[a-z0-9-]+')->name('services.show');
Route::prefix('aprendizaje')->name('aprendizaje.')->group(function () {
    Route::view('/', 'aprendizaje.index')->name('index');
    Route::view('/capacitaciones', 'aprendizaje.capacitaciones')->name('capacitaciones');
});
Route::get('/equipo', [TeamController::class, 'index'])->name('equipo');

// Propuesta comercial privada para Vivo. No se enlaza en el menú, no está en el sitemap y no se indexa.
Route::get('/propuestavivo', [\App\Http\Controllers\PropuestaVivoController::class, 'show'])->name('propuestavivo');
Route::get('/propuestavivo/cotizacion.pdf', [\App\Http\Controllers\PropuestaVivoController::class, 'pdf'])->name('propuestavivo.pdf');

// Herramientas y recursos gratuitos (buscador OFAC, normas LA/FT, diagnósticos).
Route::get('/herramientas', [\App\Http\Controllers\ToolsController::class, 'index'])->name('herramientas');
Route::get('/herramientas/normas-laft', [\App\Http\Controllers\ToolsController::class, 'normas'])->name('herramientas.normas');
Route::get('/herramientas/normas-laft/el-peruano', [\App\Http\Controllers\ToolsController::class, 'normasElPeruano'])->middleware('throttle:40,1')->name('herramientas.normas.elperuano');
Route::redirect('/herramientas/buscador-ofac', '/buscador', 301);
Route::get('/sitemap.xml', [\App\Http\Controllers\ToolsController::class, 'sitemap'])->name('sitemap');

// Buscador en las listas de sanciones de OFAC (SDN y consolidada).
Route::get('/buscador', [\App\Http\Controllers\OfacSearchController::class, 'index'])->name('buscador');
Route::get('/buscador/api', [\App\Http\Controllers\OfacSearchController::class, 'search'])->middleware('throttle:120,1')->name('buscador.api');
Route::get('/buscador/sugerencias', [\App\Http\Controllers\OfacSearchController::class, 'suggest'])->middleware('throttle:240,1')->name('buscador.sugerencias');
Route::get('/buscador/ficha/{id}', [\App\Http\Controllers\OfacSearchController::class, 'record'])->whereNumber('id')->middleware('throttle:30,1')->name('buscador.ficha');
Route::post('/buscador/lote', [\App\Http\Controllers\OfacSearchController::class, 'batch'])->middleware('throttle:20,1')->name('buscador.lote');
Route::get('/buscador/constancia', [\App\Http\Controllers\OfacSearchController::class, 'certificate'])->middleware('throttle:20,1')->name('buscador.constancia');

Route::view('/login', 'auth.login')->name('login')->middleware('guest');
Route::post('/login', [StudentAuthController::class, 'authenticate'])->name('login.attempt')->middleware('guest');
Route::get('/registro', [StudentAuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/registro', [StudentAuthController::class, 'register'])->name('register.store')->middleware('guest');
Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect')->middleware('guest');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback')->middleware('guest');

// /soyflojo: acceso directo sin contraseña (pedido expreso) para ver y cambiar fechas, códigos y envíos
// de los cursos de la UNP. No se indexa (robots.txt + noindex) y los cambios tienen límite por minuto.
Route::prefix('soyflojo')->name('soyflojo.')->group(function () {
    Route::get('/', [\App\Http\Controllers\SoyFlojoController::class, 'index'])->name('index');
    Route::get('/curso/{course}', [\App\Http\Controllers\SoyFlojoController::class, 'course'])->whereNumber('course')->name('course');
    Route::get('/actividad/{activity}', [\App\Http\Controllers\SoyFlojoController::class, 'show'])->name('show');
    Route::get('/actividad/{activity}/notas.csv', [\App\Http\Controllers\SoyFlojoController::class, 'csv'])->name('csv');
    Route::middleware('throttle:30,1')->group(function () {
        Route::post('/actividad/{activity}/fecha', [\App\Http\Controllers\SoyFlojoController::class, 'updateDue'])->name('due');
        Route::post('/envio/{submission}/estado', [\App\Http\Controllers\SoyFlojoController::class, 'updateSubmission'])->name('submission');
    });
});
Route::get('/admin/login', [AdminAuthController::class, 'show'])->name('admin.login')->middleware('guest');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.attempt')->middleware('guest');

Route::get('/pasantescertificados', [\App\Http\Controllers\PasantesCertificadosController::class, 'index'])->name('pasantes.index');
Route::post('/pasantescertificados', [\App\Http\Controllers\PasantesCertificadosController::class, 'lookup'])->middleware('throttle:30,1')->name('pasantes.lookup');
Route::get('/pasantescertificados/{code}', [\App\Http\Controllers\PasantesCertificadosController::class, 'show'])->name('pasantes.show');
Route::get('/verificar', [CertificateVerificationController::class, 'index'])->name('certificates.verify.form');
Route::get('/verificar/{code}', [CertificateVerificationController::class, 'show'])->name('certificates.verify');

Route::get('/cursos', [CatalogController::class, 'index'])->name('courses.catalog');
Route::get('/cursos/{course:slug}', [LearningCourseController::class, 'show'])->name('courses.show');
Route::post('/cursos/{course:slug}/inicio-rapido', [GuestEnrollController::class, 'start'])->middleware('throttle:90,1')->name('courses.guest-start');
Route::post('/cursos/{course:slug}/grupo', [GuestEnrollController::class, 'group'])->middleware('throttle:30,1')->name('courses.group-lookup');

// Programa de actividades (jueces y fiscales): acceso directo a la evaluación y encuesta anónima por edición.
Route::get('/examen-rapido-{edition}', [\App\Http\Controllers\ProgramController::class, 'quickExam'])->where('edition', 'arequipa|huanuco')->name('examen-rapido.show');
Route::get('/encuesta-{edition}', [\App\Http\Controllers\ProgramController::class, 'survey'])->where('edition', 'arequipa|huanuco')->name('encuesta.show');
Route::post('/encuesta-{edition}', [\App\Http\Controllers\ProgramController::class, 'surveyStore'])->where('edition', 'arequipa|huanuco')->middleware('throttle:90,1')->name('encuesta.store');
Route::post('/encuesta-{edition}/calificar', [\App\Http\Controllers\ProgramController::class, 'rate'])->where('edition', 'arequipa|huanuco')->middleware('throttle:90,1')->name('encuesta.rate');
Route::get('/recursos/lecciones/{lesson}', [LearningLessonController::class, 'resource'])->name('lessons.resource');

Route::get('/proyectos/{project:slug}', [ProjectController::class, 'show'])->name('projects.show');

// En Vercel no existe public_html/storage: /storage/... sirve lo incluido en el repositorio o redirige al bucket público.
if (env('VERCEL')) {
    Route::get('/storage/{path}', function (string $path) {
        abort_if(str_contains($path, '..'), 404);
        if ($response = \App\Support\BundledFiles::response($path)) {
            return $response;
        }
        abort_unless(env('AWS_BUCKET'), 404);

        return redirect()->away(\Illuminate\Support\Facades\Storage::disk('public')->url($path));
    })->where('path', '.*')->name('vercel.storage');
}

// Preparación única de la base en Vercel: corre las migraciones, los seeders y crea el administrador desde el propio sitio.
// Solo existe si están definidas PROVISION_TOKEN y PROVISION_ENABLED=yes; se quitan al terminar.
if (env('VERCEL') && env('PROVISION_TOKEN') && env('PROVISION_ENABLED') === 'yes') {
    Route::get('/_setup/{token}/{step}', function (string $token, string $step) {
        abort_unless(hash_equals((string) env('PROVISION_TOKEN'), $token), 404);
        $seeders = ['TeamSeeder', 'AcademicoSeeder', 'AcademicoDerechoInformaticoSeeder', 'AcademicoDerechoProcesalAdministrativoSeeder', 'AcademicoSemana2Seeder', 'AcademicoInformaticoSemana3Seeder', 'AcademicoMercantilSemana3Seeder', 'AcademicoInformaticoSemana6Seeder', 'AcademicoSemana7Seeder', 'AcademicoProcesalSemana8Seeder', 'SplaftDemoCourseSeeder', 'AdditionalDemoCoursesSeeder', 'EmbajadaLavadoActivosCourseSeeder', 'ArticlesDemoSeeder', 'MatrizRiesgosLaftFintechSeeder', 'ListasInternacionalesFtFpadmSeeder', 'RedDigitalProjectSeeder'];
        set_time_limit(55);
        // Migraciones y seeders por la conexión directa (sin pool): el pool de Neon no admite bien las transacciones de DDL.
        if ($direct = env('DATABASE_URL_UNPOOLED')) {
            config(['database.connections.pgsql.url' => $direct]);
            \DB::purge('pgsql');
        }
        try {
            if ($step === 'info') {
                return response()->json(['driver' => \DB::getDriverName(), 'db' => \DB::connection()->getDatabaseName(), 'seeders' => count($seeders)]);
            }
            if ($step === 'purge-tests') {
                // Borra solo los datos de prueba: usuarios @example.com (y lo que dejaron), entregas de prueba y grupos de prueba.
                $ids = \DB::table('users')->where('email', 'like', '%@example.com')->pluck('id');
                $attempts = \DB::table('exam_attempts')->whereIn('user_id', $ids)->pluck('id');
                \DB::table('exam_attempt_answers')->whereIn('exam_attempt_id', $attempts)->delete();
                \DB::table('exam_attempts')->whereIn('id', $attempts)->delete();
                foreach (['enrollments', 'lesson_progress', 'lesson_notes', 'certificates'] as $t) {
                    if (\Schema::hasTable($t) && \Schema::hasColumn($t, 'user_id')) {
                        \DB::table($t)->whereIn('user_id', $ids)->delete();
                    }
                }
                $users = \DB::table('users')->whereIn('id', $ids)->delete();
                $deliveries = \Schema::hasTable('academic_deliveries') ? \DB::table('academic_deliveries')->delete() : 0;
                \DB::table('course_surveys')->delete();
                foreach (\DB::table('courses')->pluck('id') as $cid) {
                    \Cache::forget('course_groups_'.$cid);
                }

                return response()->json(['ok' => true, 'usuarios' => $users, 'entregas' => $deliveries]);
            }
            if ($step === 'fresh') {
                \Artisan::call('migrate:fresh', ['--force' => true]);

                return response()->json(['ok' => true, 'out' => 'migrate:fresh']);
            }
            if ($step === 'migrate') {
                \Artisan::call('migrate', ['--force' => true]);

                return response()->json(['ok' => true, 'out' => trim(\Artisan::output())]);
            }
            if (str_starts_with($step, 'seed-')) {
                $i = (int) substr($step, 5);
                abort_unless(isset($seeders[$i]), 404);
                \Artisan::call('db:seed', ['--class' => $seeders[$i], '--force' => true]);

                return response()->json(['ok' => true, 'seeder' => $seeders[$i], 'next' => $i + 1 < count($seeders) ? $i + 1 : null]);
            }
            if ($step === 'admin') {
                $pw = (string) env('PROVISION_ADMIN_PASSWORD');
                abort_if($pw === '', 400, 'Falta PROVISION_ADMIN_PASSWORD');
                $u = \App\Models\User::firstOrNew(['email' => 'denis@romanicompliance.com']);
                $u->forceFill(['name' => 'Denis Gabriel Romani Seminario', 'password' => \Hash::make($pw), 'role' => 'admin', 'email_verified_at' => now()])->save();

                return response()->json(['ok' => true, 'admin' => $u->email]);
            }
        } catch (\Throwable $e) {
            return response()->json(['ok' => false, 'error' => class_basename($e).': '.mb_substr($e->getMessage(), 0, 400)], 500);
        }
        abort(404);
    });
}

// Examen final supervisado (acceso por enlace personal con token).
Route::prefix('examen')->name('academico.exam.')->group(function () {
    Route::get('/{token}', [\App\Http\Controllers\AcademicExamController::class, 'take'])->name('take');
    Route::post('/{token}/iniciar', [\App\Http\Controllers\AcademicExamController::class, 'start'])->middleware('throttle:60,1')->name('start');
    Route::post('/{token}/evento', [\App\Http\Controllers\AcademicExamController::class, 'event'])->middleware('throttle:300,1')->name('event');
    Route::post('/{token}/guardar', [\App\Http\Controllers\AcademicExamController::class, 'save'])->middleware('throttle:180,1')->name('save');
    Route::post('/{token}/enviar', [\App\Http\Controllers\AcademicExamController::class, 'submit'])->middleware('throttle:30,1')->name('submit');
});

// Respuestas del examen final: página abierta (sin sesión), para revisar intentos enviados y calificar las abiertas.
Route::get('/respuestas', [\App\Http\Controllers\PublicExamResultsController::class, 'index'])->name('respuestas');
Route::get('/respuestas/alumno/{attempt}', [\App\Http\Controllers\PublicExamResultsController::class, 'alumno'])->name('respuestas.alumno');
Route::get('/respuestas/alumno/{attempt}/descargar/{format}', [\App\Http\Controllers\PublicExamResultsController::class, 'download'])->middleware('throttle:60,1')->name('respuestas.descargar');
Route::get('/respuestas/exportar/excel', [\App\Http\Controllers\PublicExamResultsController::class, 'excelPublic'])->name('respuestas.excel');
Route::patch('/respuestas/{attempt}', [\App\Http\Controllers\PublicExamResultsController::class, 'gradePublic'])->middleware('throttle:120,1')->name('respuestas.calificar');

// Entregas de alumnos: página abierta, sin sesión ni contraseña (no se enlaza ni se indexa).
Route::get('/entregas', [\App\Http\Controllers\PublicDeliveryController::class, 'index'])->name('entregas');
Route::get('/entregas/exportar/excel', [\App\Http\Controllers\PublicDeliveryController::class, 'excel'])->name('entregas.excel');
Route::get('/entregas/exportar/pdf', [\App\Http\Controllers\PublicDeliveryController::class, 'pdf'])->name('entregas.pdf');
Route::get('/entregas/{delivery}/descargar', [\App\Http\Controllers\PublicDeliveryController::class, 'download'])->name('entregas.descargar');
Route::patch('/entregas/{delivery}', [\App\Http\Controllers\PublicDeliveryController::class, 'update'])->middleware('throttle:120,1')->name('entregas.update');

Route::prefix('academico')->name('academico.')->group(function () {
    Route::get('/', [AcademicoController::class, 'index'])->name('index');
    Route::get('/visitante', [AcademicoController::class, 'visitante'])->name('visitante');
    Route::get('/alumno', [AcademicoController::class, 'alumno'])->name('alumno');
    Route::get('/ingreso', [AcademicoController::class, 'identify'])->name('identify');
    Route::post('/ingreso', [AcademicoController::class, 'identifyStore'])->name('identify.store');

    // Must be registered before the /{university} wildcard below, otherwise "convocatoria"
    // gets swallowed as a university slug and 404s via firstOrFail() instead of ever
    // reaching these controllers.
    Route::prefix('convocatoria')->name('convocatoria.')->group(function () {
        Route::get('/', [InternshipApplicationController::class, 'info'])->name('info');
        Route::get('/postular', [InternshipApplicationController::class, 'form'])->name('form');
        Route::post('/postular', [InternshipApplicationController::class, 'store'])->name('store');
        Route::get('/gracias', [InternshipApplicationController::class, 'thanks'])->name('thanks');
    });

    Route::get('/resultados/{token}', [\App\Http\Controllers\AcademicExamResultsController::class, 'show'])->name('results.show');
    Route::get('/resultados/{token}/descargar', [\App\Http\Controllers\AcademicExamResultsController::class, 'download'])->middleware('throttle:30,1')->name('results.download');
    Route::get('/{university}', [AcademicoController::class, 'university'])->name('university');
    Route::get('/{university}/{course}', [AcademicoController::class, 'course'])->name('course');
    Route::post('/{university}/{course}/acceso', [AcademicoController::class, 'unlockCourse'])->name('course.unlock');
    Route::get('/{university}/{course}/examen-final', [\App\Http\Controllers\AcademicExamController::class, 'landing'])->name('exam.landing');
    Route::post('/{university}/{course}/examen-final', [\App\Http\Controllers\AcademicExamController::class, 'enter'])->middleware('throttle:90,1')->name('exam.enter');
    Route::post('/{university}/{course}/resultados', [\App\Http\Controllers\AcademicExamResultsController::class, 'lookup'])->middleware('throttle:30,1')->name('results.lookup');
    Route::post('/{university}/{course}/entrega', [AcademicoController::class, 'deliveryStore'])->middleware('throttle:60,1')->name('delivery.store');
    Route::get('/{university}/{course}/participacion', [AcademicoController::class, 'participacion'])->name('participacion.index');
    Route::get('/{university}/{course}/participacion/{activity}', [AcademicoController::class, 'activity'])->name('activity.show');
    Route::get('/{university}/{course}/participacion/{activity}/pdf', [AcademicoController::class, 'downloadCasePdf'])->name('activity.pdf');
    Route::post('/{university}/{course}/participacion/{activity}/responder', [AcademicoController::class, 'respond'])->name('activity.respond');
    Route::post('/{university}/{course}/participacion/{activity}/acceso', [AcademicoController::class, 'unlockActivity'])->name('activity.unlock');
    Route::post('/{university}/{course}/participacion/{activity}/registro', [AcademicoController::class, 'registerSubmission'])->name('activity.register');
    Route::post('/{university}/{course}/participacion/{activity}/guardar', [AcademicoController::class, 'saveSubmission'])->name('activity.save');
    Route::post('/salir', [AcademicoController::class, 'logout'])->name('logout');
});

Route::prefix('redaccion/federico')->name('federico.')->group(function () {
    Route::get('/', [FedericoEditorController::class, 'gate'])->name('gate');
    Route::post('/', [FedericoEditorController::class, 'authenticate'])->name('authenticate');
    Route::post('/salir', [FedericoEditorController::class, 'logout'])->name('logout');
    Route::get('/nuevo', [FedericoEditorController::class, 'editor'])->name('editor');
    Route::post('/nuevo', [FedericoEditorController::class, 'store'])->name('store');
    Route::post('/imagen', [FedericoEditorController::class, 'uploadImage'])->name('upload-image');
    Route::get('/{article}/editar', [FedericoEditorController::class, 'edit'])->name('edit');
    Route::put('/{article}/editar', [FedericoEditorController::class, 'update'])->name('update');
    Route::delete('/{article}', [FedericoEditorController::class, 'destroy'])->name('destroy');
});

Route::get('/blog', [BlogArticleController::class, 'index'])->name('blog.index');
Route::get('/blog/autor/{user}', [BlogArticleController::class, 'author'])->name('blog.author');
Route::get('/blog/{article:slug}', [BlogArticleController::class, 'show'])->name('blog.show');

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('home');
})->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/panel', [PanelController::class, 'courses'])->name('dashboard');
    Route::get('/panel/certificados', [PanelController::class, 'certificates'])->name('panel.certificates');
    Route::get('/panel/calendario', [PanelController::class, 'calendar'])->name('panel.calendar');
    Route::get('/panel/perfil', [PanelController::class, 'profile'])->name('panel.profile');
    Route::post('/panel/perfil', [PanelController::class, 'updateProfile'])->name('panel.profile.update');

    Route::get('/completar-perfil', [ProfileController::class, 'edit'])->name('profile.complete');
    Route::post('/completar-perfil', [ProfileController::class, 'update'])->name('profile.update');

    Route::post('/cursos/{course:slug}/inscribirse', [LearningCourseController::class, 'enroll'])->name('courses.enroll');
    Route::get('/cursos/{course:slug}/actividades', [LearningCourseController::class, 'activities'])->name('courses.activities');
    Route::get('/cursos/{course:slug}/sector', [LearningCourseController::class, 'subjectSelect'])->name('courses.subject-select');
    Route::post('/cursos/{course:slug}/certificacion/pago-reclamado', [LearningCourseController::class, 'claimPayment'])->name('courses.claim-payment');

    Route::get('/lecciones/{lesson}', [LearningLessonController::class, 'show'])->name('lessons.show');
    Route::post('/lecciones/{lesson}/completar', [LearningLessonController::class, 'complete'])->name('lessons.complete');
    Route::post('/lecciones/{lesson}/apuntes', [LessonNoteController::class, 'store'])->name('lessons.notes.store');

    Route::get('/cursos/{course:slug}/examen', [LearningExamController::class, 'show'])->name('exams.show');
    Route::post('/cursos/{course:slug}/examen/comenzar', [LearningExamController::class, 'start'])->name('exams.start');
    Route::get('/intentos/{attempt}', [LearningExamController::class, 'take'])->name('exams.take');
    Route::post('/intentos/{attempt}', [LearningExamController::class, 'submit'])->name('exams.submit');
    Route::get('/intentos/{attempt}/resultado', [LearningExamController::class, 'result'])->name('exams.result');

    Route::get('/certificados/{certificate}/descargar', [LearningCertificateController::class, 'download'])->name('certificates.download');

    Route::get('/panel/preguntas', [CourseQuestionController::class, 'index'])->name('panel.questions.index');
    Route::post('/panel/preguntas', [CourseQuestionController::class, 'store'])->name('panel.questions.store');

    Route::get('/crear-cuenta', [ClaimAccountController::class, 'show'])->name('claim-account.show');
    Route::post('/crear-cuenta', [ClaimAccountController::class, 'store'])->name('claim-account.store');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('courses', CourseController::class)->except(['show']);
    Route::post('/courses/{course}/modules', [ModuleController::class, 'store'])->name('modules.store');
    Route::put('/modules/{module}', [ModuleController::class, 'update'])->name('modules.update');
    Route::delete('/modules/{module}', [ModuleController::class, 'destroy'])->name('modules.destroy');
    Route::post('/modules/{module}/lessons', [LessonController::class, 'store'])->name('lessons.store');
    Route::put('/lessons/{lesson}', [LessonController::class, 'update'])->name('lessons.update');
    Route::delete('/lessons/{lesson}', [LessonController::class, 'destroy'])->name('lessons.destroy');

    Route::post('/courses/{course}/exam', [AdminExamController::class, 'store'])->name('exams.store');
    Route::get('/courses/{course}/encuesta', [\App\Http\Controllers\Admin\SurveyController::class, 'show'])->name('courses.survey');
    Route::post('/exams/{exam}/questions', [QuestionController::class, 'store'])->name('questions.store');
    Route::put('/questions/{question}', [QuestionController::class, 'update'])->name('questions.update');
    Route::delete('/questions/{question}', [QuestionController::class, 'destroy'])->name('questions.destroy');

    Route::get('/usuarios', [AdminUserController::class, 'index'])->name('users.index');

    Route::get('/certificados', [AdminCertificateController::class, 'index'])->name('certificates.index');
    Route::post('/certificados/{certificate}/revocar', [AdminCertificateController::class, 'revoke'])->name('certificates.revoke');
    Route::post('/certificados/{certificate}/reemitir', [AdminCertificateController::class, 'reissue'])->name('certificates.reissue');
    Route::post('/certificados/pendientes/{enrollment}/emitir', [AdminCertificateController::class, 'issuePending'])->name('certificates.issue-pending');

    Route::resource('empresas', AdminCompanyController::class)->except(['show'])->parameters(['empresas' => 'company']);

    Route::resource('proyectos', AdminProjectController::class)->parameters(['proyectos' => 'project']);
    Route::post('/proyectos/{project}/participantes', [AdminProjectParticipantController::class, 'store'])->name('projects.participants.store');
    Route::delete('/proyectos/{project}/participantes/{participant}', [AdminProjectParticipantController::class, 'destroy'])->name('projects.participants.destroy');
    Route::post('/proyectos/{project}/certificados', [AdminProjectCertificateController::class, 'store'])->name('projects.certificates.store');

    Route::resource('articulos', AdminArticleController::class)->except(['show'])->parameters(['articulos' => 'article']);

    Route::resource('administradores', AdministratorController::class)->only(['index', 'create', 'store', 'destroy'])->parameters(['administradores' => 'administrator']);

    Route::get('/personalizacion', [SiteSettingController::class, 'index'])->name('settings.index');
    Route::put('/personalizacion', [SiteSettingController::class, 'update'])->name('settings.update');

    Route::get('/preguntas-alumnos', [AdminCourseQuestionController::class, 'index'])->name('questions-support.index');
    Route::post('/preguntas-alumnos/{question}/responder', [AdminCourseQuestionController::class, 'answer'])->name('questions-support.answer');

    Route::get('/solicitudes', [AdminServiceLeadController::class, 'index'])->name('leads.index');
    Route::get('/solicitudes/{lead}', [AdminServiceLeadController::class, 'show'])->name('leads.show');
    Route::put('/solicitudes/{lead}', [AdminServiceLeadController::class, 'update'])->name('leads.update');
    Route::get('/solicitudes/{lead}/pdf', [AdminServiceLeadController::class, 'pdf'])->name('leads.pdf');

    Route::get('/academico', [AdminAcademicoController::class, 'index'])->name('academico.index');
    Route::post('/academico/instalar-semana-6', [AdminAcademicoController::class, 'installWeek6'])->name('academico.install-week6');
    Route::post('/academico/instalar-semana-7', [AdminAcademicoController::class, 'installWeek7'])->name('academico.install-week7');
    Route::get('/academico/{activity}', [AdminAcademicoController::class, 'show'])->name('academico.show');
    Route::put('/academico/{activity}', [AdminAcademicoController::class, 'update'])->name('academico.update');
    Route::get('/entregas', [\App\Http\Controllers\Admin\AcademicDeliveryController::class, 'index'])->name('deliveries.index');
    Route::get('/entregas/exportar/excel', [\App\Http\Controllers\Admin\AcademicDeliveryController::class, 'excel'])->name('deliveries.excel');
    Route::get('/entregas/exportar/pdf', [\App\Http\Controllers\Admin\AcademicDeliveryController::class, 'pdf'])->name('deliveries.pdf');
    Route::get('/entregas/{delivery}/descargar', [\App\Http\Controllers\Admin\AcademicDeliveryController::class, 'download'])->name('deliveries.download');
    Route::patch('/entregas/{delivery}', [\App\Http\Controllers\Admin\AcademicDeliveryController::class, 'update'])->name('deliveries.update');
    Route::delete('/entregas/{delivery}', [\App\Http\Controllers\Admin\AcademicDeliveryController::class, 'destroy'])->name('deliveries.destroy');
    Route::get('/examenes', [\App\Http\Controllers\Admin\AcademicExamAdminController::class, 'index'])->name('exams.index');
    Route::patch('/examenes-horario/{slug}', [\App\Http\Controllers\Admin\AcademicExamAdminController::class, 'schedule'])->name('exams.schedule');
    Route::get('/examenes/exportar/excel', [\App\Http\Controllers\Admin\AcademicExamAdminController::class, 'excel'])->name('exams.excel');
    Route::get('/examenes/{attempt}', [\App\Http\Controllers\Admin\AcademicExamAdminController::class, 'show'])->name('exams.show');
    Route::patch('/examenes/{attempt}', [\App\Http\Controllers\Admin\AcademicExamAdminController::class, 'grade'])->name('exams.grade');
    Route::delete('/examenes/{attempt}', [\App\Http\Controllers\Admin\AcademicExamAdminController::class, 'destroy'])->name('exams.destroy');
    Route::patch('/academico/envios/{submission}', [AdminAcademicoController::class, 'updateStatus'])->name('academico.submissions.status');

    Route::get('/cursos/{course}/participantes', [CourseController::class, 'participants'])->name('courses.participants');

    Route::get('/practicantes', [AdminInternshipApplicationController::class, 'index'])->name('internships.index');
    Route::get('/practicantes/{internship}', [AdminInternshipApplicationController::class, 'show'])->name('internships.show');
    Route::patch('/practicantes/{internship}/estado', [AdminInternshipApplicationController::class, 'updateStatus'])->name('internships.status');
});
