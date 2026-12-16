<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Curso de la edición Arequipa del programa «Cuestiones problemáticas del delito de lavado de
 * activos» (INL · Embajada de EE. UU.). Mismo sistema que la edición Huánuco: actividades
 * interactivas, material de las sesiones, evaluación final sin certificado automático,
 * /examen-rapido-arequipa y /encuesta-arequipa.
 *
 * Es idempotente y NO pisa lo que se edite luego desde el panel: solo crea lo que falta
 * (curso, módulos, lecciones, examen) y copia los archivos que no estén en el servidor.
 */
class ArequipaLavadoActivosCourseSeeder extends Seeder
{
    public const SLUG = 'cuestiones-problematicas-lavado-activos-arequipa';

    /** Carpeta del repositorio con los archivos del curso. */
    private const SOURCE = 'content/arequipa';

    /** Carpeta dentro de storage/app/public donde la plataforma sirve los recursos de lecciones. */
    private const TARGET = 'lessons/files/arequipa';

    public function run(): void
    {
        $this->copyFiles();
        $this->copyCover();

        $admin = User::where('role', 'admin')->first() ?? User::first();
        $instructor = User::where('email', 'denis@romanicompliance.com')->first();
        $category = Category::firstOrCreate(['slug' => 'prevencion-laft'], [
            'name' => 'Prevención LA/FT',
            'description' => 'Capacitaciones sobre prevención de lavado de activos.',
        ]);

        $course = Course::firstOrCreate(['slug' => self::SLUG], [
            'category_id' => $category->id,
            'created_by' => $admin?->id,
            'title' => 'Cuestiones Problemáticas del Delito de Lavado de Activos · Edición Arequipa',
            'description' => 'Este taller está dirigido a todos los operadores del derecho que intervienen en la persecución y el juzgamiento del lavado de activos: jueces, fiscales, asistentes en función fiscal y abogados de la defensa. A partir de casos reales y de la jurisprudencia vigente, se trabaja la prueba indiciaria, el origen ilícito de los bienes y el análisis de operaciones con criptoactivos, para que cada participante pueda sustentar, cuestionar o resolver con criterio técnico.',
            'cover_image' => 'courses/covers/lavado-activos-arequipa.svg',
            'instructor_name' => 'Denis Gabriel Romani Seminario',
            'instructor_id' => $instructor?->id,
            'duration_minutes' => 95,
            'is_published' => true,
            'certificate_type' => 'gratuita',
        ]);

        $this->applyFixes($course);

        foreach ($this->structure() as $moduleOrder => $moduleData) {
            $module = $course->modules()->firstOrCreate(['title' => $moduleData['title']], ['order' => $moduleOrder + 1]);
            foreach ($moduleData['lessons'] as $lessonOrder => $lesson) {
                $row = $module->lessons()->firstOrCreate(['title' => $lesson['title']], $lesson + ['order' => $lessonOrder + 1]);
                // El orden sale de la estructura (los cuadernos van primero en cada actividad).
                if ((int) $row->order !== $lessonOrder + 1) {
                    $row->update(['order' => $lessonOrder + 1]);
                }
            }
        }

        if (! $course->exam()->exists()) {
            $this->createExam($course);
        }

        $this->command?->info('Curso de la edición Arequipa listo.');
    }

    /** Los títulos «Actividad 1: Ficha…» y «Actividad 2: …» deciden qué actividad interactiva se muestra. */
    private function structure(): array
    {
        $dir = self::TARGET;
        $s1 = 'Sesión 1 · Marco sustantivo, sistema de prevención y activos virtuales';
        $s2 = 'Sesión 2 · Prueba, inteligencia financiera y congelamiento de fondos';
        $s3 = 'Sesión 3 · Recuperación de activos y taller integrador';
        $guia = 'Guía de apoyo: criptoactivos y plataformas P2P';
        $c1 = ['title' => 'Cuaderno del participante · Ejercicio 1', 'type' => 'pdf', 'duration_minutes' => 30, 'file_path' => $dir.'/cuaderno-ejercicio-1-casacion-1726-2019.pdf'];
        $c2 = ['title' => 'Cuaderno del participante · Ejercicio 2', 'type' => 'pdf', 'duration_minutes' => 20, 'file_path' => $dir.'/cuaderno-ejercicio-2-red-arequipa.pdf'];
        $gp = ['title' => $guia, 'type' => 'pdf', 'duration_minutes' => 30, 'file_path' => $dir.'/guia-apoyo-criptoactivos-p2p.pdf'];

        return [
            ['title' => 'Actividad 1: Ficha de la Casación N.° 1726-2019 (caso Quispe Marmolejo)', 'lessons' => [
                $c1,
                ['title' => 'Casación N.° 1726-2019', 'type' => 'pdf', 'duration_minutes' => 25, 'file_path' => 'lessons/files/casacion-1726-2019-ayacucho.pdf'],
                ['title' => 'Actividad interactiva: prueba por indicios', 'type' => 'text', 'duration_minutes' => 15, 'content' => "Caso Quispe Marmolejo y Velarde Laura (Casación N.° 1726-2019/Ayacucho, Sala Penal Permanente, 23.11.2021). Entre 2008 y 2012 se compraron inmuebles y vehículos sin origen lícito acreditado, con giros desde Bolivia y vínculo familiar con procesados por tráfico ilícito de drogas. No hubo prueba directa y el juzgado y la Sala Superior absolvieron.\n\nLa Corte Suprema precisó que la prueba por indicios es una pauta jurídica de valoración. El razonamiento se construye con un hecho base o indicio, una máxima de experiencia explicitada y un hecho presunto; los indicios deben apreciarse en conjunto e interrelacionados, y debe examinarse la contraprueba. El tribunal había analizado siete indicios uno por uno para descartarlos. La Corte casó la sentencia de vista, anuló la de primera instancia y ordenó un nuevo juicio ante otros jueces."],
            ]],
            ['title' => 'Actividad 2: Caso «Red Arequipa», análisis de riesgo de una billetera con criptoactivos', 'lessons' => [
                $c2,
                $gp,
                ['title' => 'Actividad interactiva: análisis de riesgo', 'type' => 'text', 'duration_minutes' => 25, 'content' => "Caso ficticio «Red Arequipa». Entre el 1 de enero y el 30 de junio de 2026, la billetera W-001 registró entradas por USD 655,000 y salidas por USD 585,000 (quedaron USD 70,000), con 318 operaciones y 47 billeteras distintas.\n\nCon quién se movió el dinero (miles de USD, datos ficticios): casas de cambio digitales que piden DNI, 420; mezcladores y puentes entre redes, 290; apuestas en línea, 150; compra entre personas sin pedir identidad, 130; dinero ya ligado a extorsión o a sancionados, 130; sin identificar, 120.\n\nTarea: pintar cada categoría de verde, amarillo o rojo, decidir el color de toda la billetera, distinguir qué se puede afirmar y qué no, y proponer la ruta de investigación. El semáforo mide con quién tuvo contacto la billetera, no la responsabilidad de su titular."],
            ]],
            ['title' => 'Material de las sesiones', 'lessons' => [
                ['title' => $s1, 'type' => 'pdf', 'duration_minutes' => 5, 'file_path' => $dir.'/sesion-1-marco-normativo.pdf'],
                ['title' => $s1.' · presentación', 'type' => 'file', 'duration_minutes' => 5, 'file_path' => $dir.'/sesion-1-marco-normativo.pptx'],
                ['title' => $s2, 'type' => 'pdf', 'duration_minutes' => 5, 'file_path' => $dir.'/sesion-2-prueba-inteligencia-medidas.pdf'],
                ['title' => $s2.' · presentación', 'type' => 'file', 'duration_minutes' => 5, 'file_path' => $dir.'/sesion-2-prueba-inteligencia-medidas.pptx'],
                ['title' => $s3, 'type' => 'pdf', 'duration_minutes' => 5, 'file_path' => $dir.'/sesion-3-recuperacion-activos-taller.pdf'],
                ['title' => $s3.' · presentación', 'type' => 'file', 'duration_minutes' => 5, 'file_path' => $dir.'/sesion-3-recuperacion-activos-taller.pptx'],
                $c1,
                $c2,
                $gp,
                ['title' => $guia.' · presentación', 'type' => 'file', 'duration_minutes' => 5, 'file_path' => $dir.'/guia-apoyo-criptoactivos-p2p.pptx'],
            ]],
        ];
    }

    /**
     * Correcciones sobre lo ya publicado, que solo tocan los valores originales para no pisar
     * lo que se edite luego desde el panel: portada propia de Arequipa y títulos sin «Ayacucho».
     */
    private function applyFixes(Course $course): void
    {
        if ($course->cover_image === 'courses/covers/lavado-activos-embajada.svg') {
            $course->update(['cover_image' => 'courses/covers/lavado-activos-arequipa.svg']);
        }
        if ((str_starts_with((string) $course->description, 'El lavado de activos es de los delitos más difíciles') || str_starts_with((string) $course->description, 'Taller en tres sesiones (1, 3 y 4 de diciembre') || str_starts_with((string) $course->description, 'Material, casos para practicar y evaluación final'))) {
            $course->update(['description' => 'Este taller está dirigido a todos los operadores del derecho que intervienen en la persecución y el juzgamiento del lavado de activos: jueces, fiscales, asistentes en función fiscal y abogados de la defensa. A partir de casos reales y de la jurisprudencia vigente, se trabaja la prueba indiciaria, el origen ilícito de los bienes y el análisis de operaciones con criptoactivos, para que cada participante pueda sustentar, cuestionar o resolver con criterio técnico.']);
        }
        $course->modules()->where('title', 'Actividad 1: Ficha Casación N.° 1726-2019/Ayacucho')
            ->update(['title' => 'Actividad 1: Ficha de la Casación N.° 1726-2019 (caso Quispe Marmolejo)']);
        // Los títulos ya no repiten el tipo de archivo: lo indica el ícono.
        $renames = [
            'Casación N.° 1726-2019/Ayacucho (PDF)' => 'Casación N.° 1726-2019',
            'Casación N.° 1726-2019 (PDF)' => 'Casación N.° 1726-2019',
            'Guía de apoyo: criptoactivos y plataformas P2P (PDF)' => 'Guía de apoyo: criptoactivos y plataformas P2P',
            'Guía de apoyo: criptoactivos y plataformas P2P (PowerPoint)' => 'Guía de apoyo: criptoactivos y plataformas P2P · presentación',
        ];
        $ids = $course->modules()->pluck('id');
        foreach ($renames as $old => $new) {
            \App\Models\Lesson::whereIn('module_id', $ids)->where('title', $old)->update(['title' => $new]);
        }
        foreach (\App\Models\Lesson::whereIn('module_id', $ids)->where('title', 'like', 'Sesión %(PDF)')->get() as $l) {
            $l->update(['title' => rtrim(preg_replace('/\s*\(PDF\)$/u', '', $l->title))]);
        }
    }

    /** La portada se copia a las dos raíces posibles del disco público (storage y public_html/storage). */
    private function copyCover(): void
    {
        if (env('VERCEL')) {
            return; // En Vercel la portada se sirve desde database/content (App\Support\BundledFiles).
        }
        $src = database_path(self::SOURCE.'/portada-arequipa.svg');
        if (! is_file($src)) {
            return;
        }
        $roots = array_unique(array_filter([storage_path('app/public'), config('filesystems.disks.public.root')]));
        foreach ($roots as $root) {
            $dir = $root.'/courses/covers';
            if (! is_dir($dir) && ! @mkdir($dir, 0775, true) && ! is_dir($dir)) {
                continue;
            }
            $dest = $dir.'/lavado-activos-arequipa.svg';
            if (! is_file($dest) || filesize($dest) !== filesize($src)) {
                @copy($src, $dest);
            }
        }
    }

    private function createExam(Course $course): void
    {
        $exam = $course->exam()->create([
            'title' => 'Evaluación final del curso',
            'passing_score' => 70,
            'max_attempts' => 2,
            'time_limit_minutes' => 20,
        ]);

        // [pregunta, [opciones], índice de la correcta]
        $questions = [
            ['Convertir o transferir activos de origen ilícito para evitar su identificación, incautación o decomiso corresponde a:', ['Art. 2 del D. Leg. 1106: ocultamiento y tenencia', 'Art. 1 del D. Leg. 1106: conversión y transferencia', 'Art. 3 del D. Leg. 1106: transporte y traslado'], 1],
            ['Según el Acuerdo Plenario 3-2010/CJ-116, la expresión «debía presumir» se entiende como:', ['Dolo eventual', 'Imprudencia punible', 'Responsabilidad objetiva'], 0],
            ['Para investigar el lavado de activos, la actividad criminal previa:', ['Debe haber sido sancionada con una sentencia condenatoria', 'Debe estar sometida a un proceso penal en curso', 'No necesita haber sido descubierta ni sentenciada'], 2],
            ['Una infracción administrativa, como tal, es:', ['Delito fuente del lavado de activos', 'Delito fuente solo si hay multa firme', 'No es delito fuente'], 2],
            ['En la Casación 1726-2019, la Corte Suprema anuló las absoluciones porque los indicios:', ['Se analizaron uno por uno para descartarlos, en lugar de valorarlos en conjunto', 'No podían probarse con documentos', 'Exigían una confesión del imputado'], 0],
            ['El silogismo indiciario se integra por:', ['Denuncia, pericia y sentencia', 'Delito, pena y reparación civil', 'Hecho base o indicio, máxima de experiencia y hecho presunto'], 2],
            ['La prueba indiciaria (CPP, art. 158.3) exige:', ['Un solo indicio de gran fuerza', 'Indicio probado, inferencia lógica y pluralidad y convergencia', 'La confesión del investigado'], 1],
            ['Para formalizar la investigación preparatoria se exige un grado de sospecha:', ['Reveladora', 'Inicial simple', 'Más allá de toda duda razonable'], 0],
            ['Según el D.S. 020-2017-JUS (art. 5.2.1), el informe de inteligencia financiera (IIF) de la UIF:', ['Tiene por sí solo valor probatorio pleno', 'Reemplaza a la pericia contable', 'No puede usarse como elemento de prueba; solo el R-UIF asumido por el fiscal'], 2],
            ['El ROS es:', ['Una denuncia penal del sujeto obligado', 'Una comunicación reservada que nace de la calificación de la operación como sospechosa', 'Un aviso que debe darse al cliente'], 1],
            ['La comunicación del ROS debe ser «inmediata», lo que el reglamento traduce en un máximo de:', ['24 horas desde la calificación', '15 días calendario', '30 días hábiles'], 0],
            ['En el congelamiento administrativo de fondos (CAF), el juez convalida o revoca la medida en:', ['10 días', '24 horas', '30 días'], 1],
            ['El test de proporcionalidad del CAF (Casación 033-2018/Nacional) comprende:', ['Flagrancia, urgencia y reserva', 'Legalidad, culpabilidad y reincidencia', 'Idoneidad, necesidad y proporcionalidad estricta'], 2],
            ['La Regla de Viaje (Res. SBS 02648-2024) obliga a los PSAV a:', ['Intercambiar datos del ordenante y del beneficiario en las transferencias', 'Publicar la identidad de sus clientes', 'Bloquear toda transferencia al extranjero'], 0],
            ['La extinción de dominio (D. Leg. 1373):', ['Exige una condena penal previa', 'Es una medida administrativa de la UIF', 'Es un proceso autónomo, de carácter real, que no requiere condena penal'], 2],
            ['El decomiso penal es:', ['Una consecuencia de la condena que priva definitivamente de los bienes', 'Una medida cautelar durante la investigación', 'Un congelamiento administrativo'], 0],
            ['En el caso «Red Arequipa», el semáforo de riesgo de la billetera W-001 mide:', ['La responsabilidad penal de su titular', 'Con quién tuvo contacto la billetera, es decir, su exposición; no la culpa del titular', 'El monto que debe decomisarse'], 1],
            ['«Sin atribuir» en un reporte de rastreo significa:', ['Que los fondos son lícitos', 'Que los fondos están sancionados', 'Que la identidad no está determinada: es información insuficiente'], 2],
            ['Una criptomoneda es pseudónima, no anónima, porque:', ['Cada movimiento queda registrado en la blockchain, aunque no muestre el nombre del titular', 'Nadie puede ver las transferencias', 'Solo el banco central conoce a los titulares'], 0],
            ['Para que un reporte de una herramienta blockchain sea utilizable en un proceso, debe incorporarse:', ['Como prueba plena y automática', 'Por la vía legal, con cadena de custodia digital (fecha, herramienta, versión y hash)', 'Sin mayor trámite, por ser tecnológico'], 1],
        ];

        foreach ($questions as $order => [$text, $options, $correct]) {
            $question = $exam->questions()->create(['question_text' => $text, 'order' => $order + 1, 'points' => 1]);
            foreach ($options as $optionOrder => $option) {
                $question->options()->create(['option_text' => $option, 'is_correct' => $optionOrder === $correct, 'order' => $optionOrder]);
            }
        }
    }

    /** Copia los archivos del repositorio al almacenamiento público si todavía no están. */
    private function copyFiles(): void
    {
        if (env('VERCEL')) {
            return; // En Vercel los materiales se sirven desde database/content (App\Support\BundledFiles).
        }
        $from = database_path(self::SOURCE);
        $to = storage_path('app/public/'.self::TARGET);
        if (! is_dir($from)) {
            return;
        }
        if (! is_dir($to) && ! @mkdir($to, 0775, true) && ! is_dir($to)) {
            return;
        }
        foreach (glob($from.'/*') as $file) {
            $dest = $to.'/'.basename($file);
            if (! is_file($dest) || filesize($dest) !== filesize($file)) {
                @copy($file, $dest);
            }
        }
    }
}
