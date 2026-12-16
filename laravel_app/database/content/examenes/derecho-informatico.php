<?php

/**
 * Examen final · Derecho Informático (UNP).
 */
return [
    'title' => 'Examen final · Derecho Informático',
    'mc' => [
        ['q' => 'Según el Tribunal Constitucional (STC 04739-2007-PHD/TC), la autodeterminación informativa es:', 'o' => [
            'Una forma de intimidad que protege únicamente los datos que la persona mantiene en secreto.',
            'Un derecho autónomo: controlar la información personal frente a registros públicos o privados.',
            'Una garantía procesal equivalente al hábeas data, que solo existe cuando se acude al juez.',
            'Un principio de la Ley 29733 que obliga al responsable a mantener los datos actualizados.',
        ], 'c' => 1],
        ['q' => 'Un banco contrata a una empresa de cobranzas que trata datos de sus clientes por cuenta del banco y siguiendo sus instrucciones. ¿Quién es el responsable del tratamiento?', 'o' => [
            'La empresa de cobranzas, porque es la que ejecuta materialmente el tratamiento de los datos.',
            'El banco y la empresa de cobranzas, por igual y sin distinción alguna entre sus roles.',
            'La ANPD, que supervisa el banco de datos y responde por las decisiones de tratamiento.',
            'El banco, porque decide para qué y cómo se tratan los datos de sus clientes.',
        ], 'c' => 3],
        ['q' => 'Ante el ejercicio del derecho de ACCESO, el plazo de respuesta del responsable es de:', 'o' => [
            '10 días hábiles, ampliables por única vez, contados desde la solicitud.',
            '8 días hábiles, el mismo plazo que se aplica a la información previa.',
            '15 días calendario desde que el responsable recibe la solicitud.',
            '20 días hábiles, ampliables por única vez, contados desde el día siguiente.',
        ], 'c' => 3],
        ['q' => 'Ana pagó su deuda, pero una central de riesgo aún la reporta como morosa. Quiere que se corrija ese dato inexacto. ¿Qué tipo de hábeas data corresponde?', 'o' => [
            'Informativo, porque necesita saber qué datos suyos conserva la central de riesgo.',
            'Aditivo, porque debe agregarse a su registro el dato del pago ya realizado.',
            'Rectificador, porque se pide corregir un dato falso, inexacto o impreciso.',
            'Excluyente, porque se debe suprimir un dato sensible que afecta su intimidad.',
        ], 'c' => 2],
        ['q' => '¿Cuál de los siguientes datos NO es un dato sensible según la Ley 29733?', 'o' => [
            'Los datos biométricos, como la huella digital o el reconocimiento facial.',
            'La afiliación sindical de la persona frente a su empleador actual.',
            'El número de teléfono celular, que es dato personal pero no sensible.',
            'Los datos referidos a la vida sexual o a las convicciones religiosas.',
        ], 'c' => 2],
        ['q' => 'Según el reglamento vigente (D.S. 016-2024-JUS), ante una brecha de seguridad el responsable debe:', 'o' => [
            'Notificar solo a los afectados, dentro de los diez días hábiles siguientes.',
            'Notificar a la ANPD y a los afectados en un máximo de 48 horas.',
            'Notificar únicamente a la ANPD dentro de las 72 horas de conocida.',
            'Documentarla internamente y notificar solo si la ANPD lo requiere después.',
        ], 'c' => 1],
        ['q' => 'La firma digital regulada por la Ley 27269 se caracteriza por:', 'o' => [
            'Ser cualquier símbolo electrónico con el que una persona manifiesta su voluntad en línea.',
            'Ser la imagen escaneada de la firma manuscrita incorporada a un documento en PDF.',
            'Basarse en criptografía asimétrica y certificados dentro de la IOFE; vale como la manuscrita.',
            'Consistir en una contraseña que identifica al usuario ante la plataforma de un proveedor.',
        ], 'c' => 2],
        ['q' => '¿Qué sistema de apreciación probatoria adopta el ordenamiento procesal civil peruano (art. 197 CPC)?', 'o' => [
            'La prueba tasada, en que la ley fija de antemano el valor de cada medio.',
            'La libre convicción, en que el juez decide sin necesidad de motivar su valoración.',
            'La íntima convicción, propia del juicio por jurados y sin exigencia de fundamentar.',
            'La sana crítica: libertad razonada, con lógica, ciencia y experiencia, y motivación.',
        ], 'c' => 3],
        ['q' => 'Un extrabajador ingresa con una clave que ya no debía tener y borra la base de datos de clientes de su excentro de trabajo. Según la Ley 30096, ¿cómo se califica la conducta?', 'o' => [
            'Acceso ilícito (art. 2) y atentado a la integridad de datos (art. 3).',
            'Solamente fraude informático (art. 8), por el perjuicio patrimonial a la empresa.',
            'Suplantación de identidad (art. 9), porque utilizó credenciales que no le correspondían.',
            'Únicamente atentado a la integridad de sistemas (art. 4) por dañar la base.',
        ], 'c' => 0],
        ['q' => 'Una empresa encarga un sistema «llave en mano» desarrollado a medida. La obligación del proveedor es:', 'o' => [
            'De medios: debe actuar con diligencia profesional, aunque el sistema no llegue a funcionar.',
            'Accesoria: solo debe prestar soporte técnico cuando el cliente lo solicite expresamente.',
            'De resultado: debe entregar un sistema que cumpla lo pactado y funcione.',
            'De adhesión: el cliente acepta condiciones predispuestas y no existen deberes de información.',
        ], 'c' => 2],
    ],
    'tf' => [
        ['q' => 'Un dato puede no ser íntimo (por ejemplo, un correo electrónico) y, aun así, estar protegido por la autodeterminación informativa.', 'a' => true],
        ['q' => 'El hábeas data procede directamente, sin necesidad de un reclamo previo por documento de fecha cierta a quien controla los datos.', 'a' => false],
        ['q' => 'El consentimiento para tratar datos personales debe ser previo, informado, expreso e inequívoco; una casilla premarcada no lo cumple.', 'a' => true],
        ['q' => 'La cancelación es un derecho absoluto: procede siempre, aun cuando exista un mandato legal de conservar el dato.', 'a' => false],
        ['q' => 'El titular puede acudir directamente a la ANPD o al hábeas data sin haber reclamado antes al responsable y sin conservar el cargo del reclamo.', 'a' => false],
        ['q' => 'La tutela ante la ANPD, el hábeas data y el reclamo ante Indecopi (cuando hay relación de consumo) son compatibles y se eligen por estrategia.', 'a' => true],
        ['q' => 'La firma electrónica simple tiene siempre el mismo valor probatorio que la firma digital emitida dentro de la IOFE.', 'a' => false],
        ['q' => 'Un documento electrónico no puede ser medio de prueba porque carece de soporte material.', 'a' => false],
        ['q' => 'Una misma filtración de datos puede generar sanción administrativa, indemnización civil y responsabilidad penal.', 'a' => true],
        ['q' => 'Para tratar datos de niños y adolescentes se requiere, por regla, el consentimiento de los padres o tutores, y el interés superior del niño opera como límite.', 'a' => true],
    ],
    'cloze' => [
        ['t' => 'Los derechos ARCO son acceso, {1}, cancelación y oposición; el reglamento 2024 añadió la {2}; y el acceso se responde en {3} días hábiles.', 'b' => [
            ['o' => ['restitución', 'rectificación', 'reserva', 'revocación'], 'c' => 1],
            ['o' => ['interoperabilidad', 'supresión', 'portabilidad', 'reserva'], 'c' => 2],
            ['o' => ['10', '8', '15', '20'], 'c' => 3],
        ]],
        ['t' => 'La autoridad que fiscaliza y sanciona en datos personales es la {1}, que puede imponer multas de hasta {2} UIT; y la brecha de seguridad debe notificarse como máximo en {3} horas.', 'b' => [
            ['o' => ['Contraloría General', 'ANPD', 'Indecopi', 'SUNARP'], 'c' => 1],
            ['o' => ['50', '500', '100', '10'], 'c' => 2],
            ['o' => ['72', '24', '12', '48'], 'c' => 3],
        ]],
        ['t' => 'El hábeas data se funda en el artículo {1} inciso 3 de la Constitución; protege el acceso a la información pública (art. 2.5) y la {2} informativa (art. 2.6); y la STC {3} sistematizó sus cuatro tipos.', 'b' => [
            ['o' => ['139', '200', '162', '2'], 'c' => 1],
            ['o' => ['intimidad', 'propiedad', 'autodeterminación', 'reputación'], 'c' => 2],
            ['o' => ['04739-2007-PHD/TC', '02631-2009-HD/TC', '6164-2007-HD/TC', '1412-2018-TC'], 'c' => 2],
        ]],
        ['t' => 'El juez valora la prueba bajo el sistema de {1}; el art. {2} del CPC reconoce al documento electrónico gracias al principio de equivalencia {3}.', 'b' => [
            ['o' => ['prueba tasada', 'libre convicción', 'íntima convicción', 'sana crítica'], 'c' => 3],
            ['o' => ['197', '234', '240', '188'], 'c' => 1],
            ['o' => ['formal', 'probatoria', 'funcional', 'digital'], 'c' => 2],
        ]],
        ['t' => 'La Ley {1} tipifica los delitos informáticos y fue modificada por la Ley {2}; el acceso ilícito se encuentra en el artículo {3}.', 'b' => [
            ['o' => ['27269', '29733', '30096', '31572'], 'c' => 2],
            ['o' => ['32327', '30171', '31814', '27291'], 'c' => 1],
            ['o' => ['9', '2', '3', '8'], 'c' => 1],
        ]],
    ],
    'open' => [
        ['q' => 'Una clínica entrega a un laboratorio la lista de sus pacientes con el diagnóstico, para que les envíen publicidad. Una aplicación de delivery cede a una empresa de marketing los correos de sus usuarios sin avisarles. Distinga qué derecho se afecta en cada caso (intimidad o autodeterminación informativa), qué régimen de protección corresponde y qué puede reclamar cada titular.', 'hint' => 'Dato sensible (salud): régimen agravado, consentimiento por escrito; correo: no íntimo pero protegido por autodeterminación; finalidad y consentimiento.'],
        ['q' => 'Marta pagó su deuda pero sigue reportada como morosa; reclamó la rectificación al banco y no obtuvo respuesta en el plazo. Además recibe llamadas de telemarketing de una empresa a la que nunca dio su número. Diseñe la ruta de actuación indicando derechos ARCO, plazos, tutela ante la ANPD, hábeas data, Indecopi y la Ley 32327.', 'hint' => 'Rectificación/cancelación (10 días hábiles), oposición, escalera de tutela, vías compatibles, Ley 32327 (7 días hábiles).'],
        ['q' => 'Una fintech sufre la filtración de datos de 500 000 clientes. No tenía medidas de seguridad adecuadas y se enteró hace cinco días sin haber notificado a nadie. Identifique sus incumplimientos, las tres vías de responsabilidad y el plan de respuesta que debió activarse.', 'hint' => 'Principio de seguridad; notificación en 48 horas a ANPD y afectados; responsabilidad administrativa, civil y penal (Ley 30096); DPO y protocolo de incidentes.'],
        ['q' => 'Un abogado presenta un escrito con jurisprudencia citada por una IA que resultó inexistente, y su cliente aporta un chat de WhatsApp obtenido leyendo el celular de la contraparte sin permiso. Analice la responsabilidad deontológica del abogado y el valor de esa prueba.', 'hint' => 'Deber de veracidad y competencia tecnológica; tres planos de responsabilidad; prueba ilícita, sana crítica y fiabilidad.'],
        ['q' => 'Una empresa sufre el robo de su base de clientes (que incluye datos personales protegidos), presenta la denuncia por mesa de partes electrónica y ofrece como prueba contratos firmados digitalmente. Integre los ejes del curso: delito aplicable, protección de datos, prueba electrónica y firma digital, y ciberjusticia.', 'hint' => 'Ley 30096 (acceso ilícito, integridad de datos); Ley 29733 y reglamento; art. 234 CPC, Ley 27269 e IOFE; expediente judicial electrónico.'],
    ],
];
