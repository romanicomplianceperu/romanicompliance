<?php

/**
 * Examen final · Derecho Procesal Administrativo (UNP).
 * Base: TUO de la Ley N.° 27444 (D.S. 004-2019-JUS), STC 00197-2010-PA/TC (caso Flores Arocutipa) y la semana 8 (nulidad, conservación y subsanación).
 */
return [
    'title' => 'Examen final · Derecho Procesal Administrativo',
    'mc' => [
        ['q' => '¿Cuáles son los requisitos de validez del acto administrativo según el TUO de la Ley 27444?', 'o' => [
            'Competencia, objeto o contenido, finalidad pública, motivación y procedimiento regular.',
            'Competencia, forma escrita, notificación al administrado, plazo y publicidad del acto.',
            'Legalidad, tipicidad, razonabilidad, debido procedimiento y celeridad en la tramitación.',
            'Autoridad, voluntad, causa, objeto y forma solemne con intervención de un notario.',
        ], 'c' => 0],
        ['q' => 'En la STC 00197-2010-PA/TC (caso Flores Arocutipa), ¿cuál fue el vicio central del procedimiento disciplinario?', 'o' => [
            'La resolución se notificó al docente cuando ya había vencido el plazo de caducidad del procedimiento disciplinario.',
            'No se precisó la falta concreta entre trece supuestos, y quien recomendó investigar integró el órgano que juzgó.',
            'El docente no fue citado a la audiencia de descargos dentro del plazo previsto por el reglamento interno.',
            'La sanción impuesta excedía el máximo previsto para los docentes en el reglamento de la universidad.',
        ], 'c' => 1],
        ['q' => '¿En qué plazo prescribe la facultad de declarar la nulidad de oficio de un acto administrativo, y desde cuándo se cuenta?', 'o' => [
            'Un año, contado desde que el acto fue notificado al administrado interesado.',
            'Cinco años, contados desde que la entidad emitió el acto cuestionado.',
            'Dos años, contados desde la fecha en que el acto quedó consentido.',
            'Treinta días hábiles, contados desde que la Administración conoció del vicio.',
        ], 'c' => 2],
        ['q' => 'Una resolución consigna mal su propio número, sin alterar su contenido ni su sentido. ¿Qué corresponde hacer?', 'o' => [
            'Declarar su nulidad de oficio por defecto de forma y emitir una nueva resolución.',
            'Exigir al administrado que presente un recurso de apelación para que se corrija el dato.',
            'Revocar el acto y tramitar un nuevo procedimiento con otro número de expediente.',
            'Rectificar el error material de oficio o a pedido del interesado, y conservar el acto.',
        ], 'c' => 3],
        ['q' => 'Una sanción tiene motivación breve, pero identificable y suficiente para entender sus razones. Según los arts. 14 y 15 del TUO, ¿qué ocurre?', 'o' => [
            'Se conserva: el defecto no es trascendente y puede enmendarse dentro del propio procedimiento.',
            'El acto es nulo, porque la motivación debe ser extensa y detallada para ser considerada válida.',
            'El acto es inexistente, porque una motivación abreviada equivale a la falta absoluta de motivación.',
            'El acto queda suspendido hasta que el administrado solicite expresamente que se conserve su eficacia.',
        ], 'c' => 0],
        ['q' => 'El recurso administrativo de apelación procede cuando:', 'o' => [
            'Se presenta una nueva prueba instrumental que la autoridad aún no había tenido oportunidad de analizar.',
            'Hay diferente interpretación de las pruebas producidas o se trata de cuestiones de puro derecho.',
            'El acto fue emitido por una autoridad que no tiene superior jerárquico dentro de la entidad.',
            'El acto ya es firme y se pretende reabrir el procedimiento sin sujetarse a plazo alguno.',
        ], 'c' => 1],
        ['q' => 'El recurso de reconsideración se interpone ante:', 'o' => [
            'El superior jerárquico, sin necesidad de aportar nuevos elementos de prueba.',
            'La misma autoridad que dictó el acto, y debe sustentarse en una nueva prueba.',
            'El Tribunal administrativo competente, dentro de los treinta días calendario.',
            'El juez contencioso administrativo, como paso previo a la demanda judicial.',
        ], 'c' => 1],
        ['q' => 'El plazo para interponer los recursos administrativos contra un acto, contado desde su notificación, es de:', 'o' => [
            '30 días calendario, ampliables por única vez a solicitud del administrado.',
            '5 días hábiles, porque el procedimiento administrativo debe ser célere.',
            '15 días hábiles perentorios; vencido el plazo, el acto queda firme.',
            '60 días hábiles, igual que el plazo para demandar en la vía contenciosa.',
        ], 'c' => 2],
        ['q' => 'La entidad prescinde totalmente del procedimiento legalmente establecido para emitir un acto que restringe derechos. ¿Cuál es la consecuencia?', 'o' => [
            'Nulidad por omisión de un requisito de validez (art. 10), salvo supuestos de conservación.',
            'Conservación del acto, por tratarse siempre de un vicio no trascendente que no afecta su validez.',
            'Rectificación del error material, que corrige el defecto sin necesidad de anular ni volver a tramitar.',
            'Subsanación automática por el silencio del administrado durante el plazo previsto en la ley.',
        ], 'c' => 0],
        ['q' => 'En la potestad sancionadora, el principio de tipicidad significa que:', 'o' => [
            'Solo son infracciones las conductas expresamente previstas en norma con rango de ley, sin analogía.',
            'La autoridad puede sancionar conductas parecidas a las previstas, aplicando analogía por interés público.',
            'La sanción debe guardar proporción con la gravedad de la falta y con el daño causado al interés público.',
            'Nadie puede ser sancionado dos veces por el mismo hecho, contra el mismo sujeto y con el mismo fundamento.',
        ], 'c' => 0],
    ],
    'tf' => [
        ['q' => 'El principio de legalidad en materia sancionadora exige una norma escrita, previa y cierta (lex scripta, lex previa y lex certa).', 'a' => true],
        ['q' => 'Prescindir del procedimiento legalmente establecido es un vicio no trascendente que se subsana con una notificación posterior al administrado.', 'a' => false],
        ['q' => 'La nulidad de oficio puede ser declarada por cualquier funcionario de la entidad, sin importar su jerarquía respecto de quien emitió el acto.', 'a' => false],
        ['q' => 'El error material o aritmético obliga a anular el acto, porque toda corrección modifica su contenido.', 'a' => false],
        ['q' => 'El recurso de reconsideración debe sustentarse en nueva prueba.', 'a' => true],
        ['q' => 'Si el recurso se presenta fuera de plazo, la autoridad debe resolver igualmente el fondo, porque los plazos son meramente indicativos.', 'a' => false],
        ['q' => 'La garantía de juez imparcial impide que quien recomendó iniciar la investigación integre luego el órgano que decide la sanción (STC 00197-2010-PA/TC).', 'a' => true],
        ['q' => 'Cuando el acto adolece de un vicio no trascendente, siempre debe declararse la nulidad para preservar la seguridad jurídica.', 'a' => false],
        ['q' => 'La motivación del acto debe ser expresa: una relación concreta y directa de los hechos probados y la exposición de las razones jurídicas que sustentan la decisión.', 'a' => true],
        ['q' => 'La Administración no puede sancionar sin haber determinado antes la conducta concreta imputada y la norma que la tipifica como infracción.', 'a' => true],
    ],
    'cloze' => [
        ['t' => 'Los requisitos de validez del acto son competencia, objeto, finalidad pública, {1} y procedimiento regular; el acto que contraviene la Constitución o las leyes es {2}; y el vicio no trascendente permite su {3}.', 'b' => [
            ['o' => ['notificación', 'publicidad', 'motivación', 'forma escrita'], 'c' => 2],
            ['o' => ['inexistente jurídicamente', 'nulo de pleno derecho', 'simplemente ineficaz', 'anulable por el administrado'], 'c' => 1],
            ['o' => ['revocación', 'caducidad', 'conservación', 'suspensión'], 'c' => 2],
        ]],
        ['t' => 'En la STC 00197-2010-PA/TC se vulneraron los principios de legalidad y {1}, porque no se precisó la falta imputada, y el derecho a un juez {2}, previsto en el artículo {3}, inciso 3, de la Constitución.', 'b' => [
            ['o' => ['proporcionalidad', 'celeridad', 'tipicidad', 'informalismo'], 'c' => 2],
            ['o' => ['natural', 'imparcial', 'predeterminado', 'competente'], 'c' => 1],
            ['o' => ['2', '139', '200', '51'], 'c' => 1],
        ]],
        ['t' => 'El recurso de {1} se presenta ante la misma autoridad que emitió el acto y exige una nueva {2}; el plazo para interponer los recursos es de {3} días hábiles.', 'b' => [
            ['o' => ['apelación', 'queja', 'reconsideración', 'revisión'], 'c' => 2],
            ['o' => ['interpretación', 'prueba', 'motivación', 'notificación'], 'c' => 1],
            ['o' => ['30', '5', '10', '15'], 'c' => 3],
        ]],
        ['t' => 'La nulidad de oficio solo procede si el acto agravia el interés {1} o lesiona derechos fundamentales; la declara el funcionario {2} jerárquico de quien lo emitió; y la facultad prescribe a los {3} años desde que el acto quedó consentido.', 'b' => [
            ['o' => ['particular', 'público', 'privado', 'colectivo del solicitante'], 'c' => 1],
            ['o' => ['subordinado', 'asesor', 'superior', 'colateral'], 'c' => 2],
            ['o' => ['dos', 'uno', 'cinco', 'diez'], 'c' => 0],
        ]],
        ['t' => 'En la potestad sancionadora, el principio de {1} prohíbe sancionar conductas no previstas expresamente como infracción; el de {2} exige que la sanción guarde proporción con la falta; y el non bis in {3} impide sancionar dos veces el mismo hecho.', 'b' => [
            ['o' => ['razonabilidad', 'irretroactividad', 'causalidad', 'tipicidad'], 'c' => 3],
            ['o' => ['razonabilidad', 'licitud', 'tipicidad', 'celeridad'], 'c' => 0],
            ['o' => ['ibidem', 'idem', 'ipso', 'rem'], 'c' => 1],
        ]],
    ],
    'open' => [
        ['q' => 'Una municipalidad multa a un comerciante por «incumplir las normas de la ordenanza», sin indicar el artículo ni la conducta concreta, y la resolución la firma el mismo funcionario que recomendó iniciar el procedimiento. Analice qué principios y garantías se vulneran, qué vicio tiene el acto y qué debe hacer el administrado.', 'hint' => 'Legalidad y tipicidad (falta concreta), juez imparcial (STC 00197-2010-PA/TC), debido procedimiento; nulidad (art. 10); recursos y plazo de 15 días hábiles.'],
        ['q' => 'Una resolución que otorga una licencia consigna mal el número de un expediente y, además, omitió notificar al administrado un informe técnico que fue determinante para decidir. Distinga cuál de los dos defectos puede rectificarse o conservarse y cuál puede acarrear nulidad, y explique qué conviene hacer a la entidad.', 'hint' => 'Error material (art. 212) se rectifica; omisión de notificar un informe determinante afecta debido procedimiento (art. 10, conservación del art. 14 solo si no trascendente).'],
        ['q' => 'Recibida una sanción, el abogado propone presentar un recurso de reconsideración sin nueva prueba «para ganar tiempo». Evalúe la estrategia: procedencia, plazo, diferencia con la apelación, efecto de dejar vencer el plazo y vía contenciosa posterior.', 'hint' => 'Reconsideración exige nueva prueba; apelación por distinta interpretación o puro derecho; 15 días hábiles; acto firme; demanda contencioso-administrativa.'],
        ['q' => 'Tres años después de quedar consentida, una entidad quiere declarar la nulidad de oficio de una autorización que otorgó por error y que beneficia a un tercero de buena fe. ¿Puede hacerlo? Fundamente plazo, competencia, requisitos y derechos del tercero.', 'hint' => 'Prescripción de dos años desde que quedó consentido (art. 213); superior jerárquico; interés público o derechos fundamentales; vía judicial (lesividad) si ya prescribió.'],
        ['q' => 'Si usted asesorara a la universidad en el caso Flores Arocutipa, ¿cómo debió redactarse la resolución de apertura del procedimiento y cómo debió conformarse el órgano que decidía para que el procedimiento fuera válido? Redacte un párrafo modelo de motivación.', 'hint' => 'Imputar la falta concreta entre los trece supuestos y la norma aplicable (art. 26), notificar los cargos, separar a quien recomendó investigar del órgano que decide.'],
    ],
];
