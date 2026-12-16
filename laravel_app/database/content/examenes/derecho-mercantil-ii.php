<?php

/**
 * Examen final · Derecho Mercantil II: Sociedades (UNP).
 * mc: opción múltiple (4 opciones, 'c' = índice correcto). tf: verdadero/falso ('a'). cloze: completar con tres selectores.
 * open: pregunta abierta (corrección manual).
 */
return [
    'title' => 'Examen final · Derecho Mercantil II: Sociedades',
    'mc' => [
        ['q' => 'En primera convocatoria, para que la junta general de una S.A. pueda modificar válidamente el estatuto, ¿qué quórum y qué mayoría exige la ley?', 'o' => [
            'Quórum de dos tercios de las acciones suscritas con derecho a voto y mayoría absoluta de esas mismas acciones.',
            'Quórum de la mitad más una de las acciones presentes y mayoría simple de los votos emitidos en la junta.',
            'Quórum de tres quintos de las acciones suscritas con voto y mayoría de dos tercios de los votos presentes.',
            'Quórum de dos tercios de las acciones pagadas y mayoría absoluta de las acciones efectivamente presentes.',
        ], 'c' => 0],
        ['q' => '¿En cuál de los siguientes supuestos el accionista disidente NO tiene derecho de separación?', 'o' => [
            'Cuando la junta cambia el objeto social, alterando las actividades que motivaron su ingreso.',
            'Cuando la junta traslada el domicilio de la sociedad al extranjero, fuera del territorio del país.',
            'Cuando la junta aumenta el capital con nuevos aportes y respeta la suscripción preferente.',
            'Cuando la junta crea limitaciones a la libre transmisibilidad de las acciones de los socios.',
        ], 'c' => 2],
        ['q' => 'Sobre la acción de nulidad de acuerdos societarios (art. 150 LGS), señale la alternativa correcta respecto del plazo y de quién puede ejercerla.', 'o' => [
            'Dos meses; solo el socio que votó en contra y dejó constancia en el acta de la junta.',
            'Un año; cualquier persona con legítimo interés, aunque no sea socio de la sociedad.',
            'Tres meses; el socio ausente o el privado ilegítimamente del voto en la junta general.',
            'Un mes desde la inscripción; el socio que mantenga su condición durante todo el proceso.',
        ], 'c' => 1],
        ['q' => 'Una sociedad acuerda reducir su capital devolviendo aportes a los socios. Un banco, acreedor anterior al acuerdo, no ha sido pagado. ¿Qué consecuencia produce su derecho de oposición (art. 219)?', 'o' => [
            'El acuerdo de la junta queda anulado de pleno derecho y debe convocarse una nueva junta.',
            'La reducción no se ejecuta mientras el crédito no sea pagado o suficientemente garantizado.',
            'El crédito del banco se convierte automáticamente en acciones de la propia sociedad.',
            'La sociedad debe disolverse y entrar en liquidación para poder pagar al acreedor oponente.',
        ], 'c' => 1],
        ['q' => 'Una S.A. reduce su capital únicamente para absorber pérdidas contables acumuladas. Respecto del derecho de oposición de los acreedores:', 'o' => [
            'Procede siempre, porque toda reducción de capital debilita la garantía de los acreedores.',
            'Procede solo para los acreedores que tengan una garantía real debidamente inscrita.',
            'Procede únicamente cuando la reducción supera la tercera parte del capital social.',
            'No procede: no sale patrimonio de la sociedad, solo se ajusta la cifra de capital.',
        ], 'c' => 3],
        ['q' => '«Comercial Piura S.A.C.» abre una sucursal en Tumbes y un cliente la demanda por una deuda de esa sucursal. ¿Qué patrimonio responde?', 'o' => [
            'Solo los bienes de la sucursal, porque esta cuenta con su propio número de RUC.',
            'Únicamente los bienes ubicados en Tumbes, por el principio de territorialidad societaria.',
            'El patrimonio personal del representante permanente, porque es quien firma por la sucursal en esa plaza.',
            'El de la sociedad principal, porque la sucursal no tiene personalidad ni patrimonio propios.',
        ], 'c' => 3],
        ['q' => 'En un contrato de asociación en participación, frente a los terceros que contratan con el negocio responde:', 'o' => [
            'El asociante, que contrata en nombre propio; el asociado permanece oculto frente a terceros.',
            'Asociante y asociado, solidariamente, porque ambos participan en los resultados del negocio.',
            'El asociado, hasta el monto de su aporte, por ser quien financió el negocio en común.',
            'La persona jurídica que nace del contrato y que se inscribe en los Registros Públicos.',
        ], 'c' => 0],
        ['q' => 'Quien adquiere de buena fe un título valor recibe un derecho propio, libre de los vicios que afectaban a quienes lo tuvieron antes. ¿Qué principio cambiario explica esto?', 'o' => [
            'Literalidad: el título vale únicamente por lo que consta escrito en su propio texto literal.',
            'Incorporación: el derecho vive en el documento y no puede ejercerse sin poseer el título.',
            'Circulación: el título se transfiere de mano en mano para facilitar el crédito rápido.',
            'Autonomía: cada adquirente de buena fe recibe un derecho propio, independiente del anterior.',
        ], 'c' => 3],
        ['q' => 'El «dividendo pasivo» es:', 'o' => [
            'La utilidad que la sociedad decide no repartir y destina a reservas de libre disposición.',
            'La parte aún no pagada del valor de las acciones suscritas, exigible al accionista.',
            'La deuda de la sociedad con un accionista que le otorgó un préstamo para su giro.',
            'La pérdida acumulada de ejercicios anteriores que se compensa con el capital social.',
        ], 'c' => 1],
        ['q' => 'En la intermediación financiera indirecta, el riesgo de que quien recibe el crédito no pague lo asume:', 'o' => [
            'El ahorrista, que conserva el riesgo porque presta su dinero al banco como inversión.',
            'La Superintendencia del Mercado de Valores, como entidad supervisora de todo el sistema.',
            'El emisor del valor mobiliario, que responde directamente ante cada inversionista final.',
            'El banco: presta con criterio propio y cobra la diferencia de tasas (spread).',
        ], 'c' => 3],
    ],
    'tf' => [
        ['q' => 'El pacto social y el estatuto son documentos independientes: solo el pacto se inscribe en Registros Públicos y el estatuto queda fuera de la escritura.', 'a' => false],
        ['q' => 'El aporte no dinerario debe sustentarse en un informe de valorización que respalde el valor que se le asigna.', 'a' => true],
        ['q' => 'En las sociedades de capital, el trabajo y los servicios pueden aportarse y forman parte del capital social.', 'a' => false],
        ['q' => 'El capital social es una cifra fija de retención fijada en el estatuto, mientras que el patrimonio es variable y cambia con la marcha del negocio.', 'a' => true],
        ['q' => 'Por acuerdo de la mayoría, la junta puede modificar el estatuto para obligar a todos los socios a aportar capital adicional cada año.', 'a' => false],
        ['q' => 'La modificación del estatuto solo existe y vale entre los socios desde que se inscribe en Registros Públicos: antes de la inscripción el acuerdo es inexistente.', 'a' => false],
        ['q' => 'La suscripción preferente permite al accionista suscribir las nuevas acciones a prorrata de su participación, y ese derecho es transferible.', 'a' => true],
        ['q' => 'El plazo de caducidad para impugnar un acuerdo se interrumpe cuando el socio envía un reclamo escrito a la sociedad.', 'a' => false],
        ['q' => 'Si el acuerdo es inscribible en Registros Públicos, el plazo de caducidad de la impugnación es de un mes y se cuenta desde la inscripción del acuerdo.', 'a' => true],
        ['q' => 'En el consorcio, cada consorciado se vincula individualmente con los terceros y responde por su parte, salvo que se pacte solidaridad.', 'a' => true],
    ],
    'cloze' => [
        ['t' => 'El principio de {1} exige que todo el capital esté íntegramente suscrito; el desembolso mínimo por acción es de {2}; y el principio de {3} impide que el capital disminuya libremente sin cautelas.', 'b' => [
            ['o' => ['determinación', 'integridad', 'publicidad', 'fungibilidad'], 'c' => 1],
            ['o' => ['10 %', '33 %', '25 %', '50 %'], 'c' => 2],
            ['o' => ['reserva', 'estabilidad', 'integridad', 'publicidad'], 'c' => 1],
        ]],
        ['t' => 'La modificación del estatuto es competencia exclusiva de la {1}, que debe ser convocada con indicación específica de la {2}; en primera convocatoria el quórum calificado es de {3} de las acciones suscritas con derecho a voto.', 'b' => [
            ['o' => ['gerencia general', 'junta general', 'junta de acreedores', 'directorio'], 'c' => 1],
            ['o' => ['denominación', 'hora de inicio', 'agenda', 'sede registral'], 'c' => 2],
            ['o' => ['tres quintos', 'la mitad', 'tres cuartos', 'dos tercios'], 'c' => 3],
        ]],
        ['t' => 'Puede impugnar el acuerdo el socio que votó en contra con constancia en {1}, el ausente o el privado ilegítimamente del {2}; si el acuerdo es inscribible, la caducidad es de {3} desde la inscripción.', 'b' => [
            ['o' => ['la minuta', 'el acta', 'la escritura pública', 'la partida registral'], 'c' => 1],
            ['o' => ['quórum', 'voto', 'dividendo', 'cargo'], 'c' => 1],
            ['o' => ['tres meses', 'un año', 'dos meses', 'un mes'], 'c' => 3],
        ]],
        ['t' => 'La {1} de créditos convierte una deuda en capital; el derecho de {2} preferente evita la dilución del accionista; y la reducción con devolución de aportes puede ser frenada por el derecho de {3} del acreedor.', 'b' => [
            ['o' => ['novación', 'capitalización', 'subrogación', 'compensación'], 'c' => 1],
            ['o' => ['adquisición', 'separación', 'suscripción', 'retracto'], 'c' => 2],
            ['o' => ['retención', 'garantía', 'oposición', 'ejecución'], 'c' => 2],
        ]],
        ['t' => 'La letra de cambio es una orden de pago que da el {1} al girado; el {2} contiene una promesa de pago del suscriptor; y los valores de {3}, como los bonos, hacen al inversionista acreedor del emisor.', 'b' => [
            ['o' => ['aceptante', 'girador', 'endosatario', 'tomador'], 'c' => 1],
            ['o' => ['cheque', 'warrant', 'pagaré', 'certificado de depósito'], 'c' => 2],
            ['o' => ['participación', 'riesgo', 'renta variable', 'deuda'], 'c' => 3],
        ]],
    ],
    'open' => [
        ['q' => '«Confecciones Pura S.A.» convoca a junta con un aviso que dice «modificación del estatuto y otros». En primera convocatoria asiste el 55 % del capital y se aprueba cambiar el objeto social con el 51 % de los presentes. Un socio ausente, titular del 20 %, reclama. Identifique los defectos del acuerdo y las vías y derechos que tiene ese socio. Fundamente con los artículos aplicables.', 'hint' => 'Convocatoria genérica (art. 198), quórum (art. 126), mayoría sobre acciones suscritas (art. 127); impugnación (art. 139-140, 142) y separación por cambio de objeto (art. 200).'],
        ['q' => '«Textiles Norte S.A.» (A 55 %, B 30 %, C 15 %) aumenta su capital de S/ 2 000 000 a S/ 3 000 000 y la junta, controlada por A, adjudica todas las acciones nuevas a un tercero vinculado a A sin ofrecerlas a B ni a C. B y C no asistieron a la junta. Explique qué derecho se vulnera, por qué el acuerdo es impugnable y en qué plazo pueden actuar.', 'hint' => 'Suscripción preferente (art. 207); abuso de la mayoría (art. 139.3); legitimación y caducidad de tres meses para quien no concurrió (art. 142).'],
        ['q' => '«Inversiones Alfa S.A.» reduce su capital devolviendo S/ 600 000 a los accionistas. Un banco, con un crédito anterior aún vigente, se entera del acuerdo. Explique qué puede hacer el banco, qué efecto tiene su actuación sobre la ejecución del acuerdo y en qué se diferencia este caso de una reducción para absorber pérdidas.', 'hint' => 'Oposición (art. 219): la reducción no se ejecuta hasta pago o garantía; con pérdidas no hay devolución de patrimonio, no hay oposición.'],
        ['q' => 'Una S.A. aprueba repartir utilidades que, en los hechos, no existen, afectando a los acreedores y vulnerando normas imperativas sobre el capital. Un socio que no estuvo en la junta se entera ocho meses después. Analice si le conviene la impugnación o la acción de nulidad, quién está legitimado, el plazo y la vía procesal.', 'hint' => 'Nulidad (art. 150): normas imperativas, un año, legítimo interés, proceso de conocimiento; la impugnación (art. 139) ya habría caducado.'],
        ['q' => 'Tres constructoras quieren ganar juntas una licitación pública sin crear una nueva sociedad ni perder su autonomía. Compare el consorcio, la asociación en participación y la constitución de una sociedad, recomiende una figura y explique cómo responderían frente a terceros.', 'hint' => 'Consorcio: participación activa y visible, autonomía, responde cada uno por su parte salvo pacto; la asociación en participación es oculta y responde el asociante.'],
    ],
];
