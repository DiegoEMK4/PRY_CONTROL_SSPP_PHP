<?php

require_once __DIR__ . '/../Libraries/Core/SimplePDF.php';

class CartaPresentacionPDF
{
    public static function construir(
        string $fechaEmisionTexto,
        string $destinatario,
        string $nombreDependencia,
        string $direccionDependencia,
        string $nombreProceso,
        string $matricula,
        array $datosAlumno
    ): SimplePDF {
        $nombreAlumnoCompleto = trim(
            ($datosAlumno['nombre'] ?? '') . ' ' .
            ($datosAlumno['primer_apellido'] ?? '') . ' ' .
            ($datosAlumno['segundo_apellido'] ?? '')
        );

        $pdf = new SimplePDF();

        $pdf->addLine(
            'Ixtlahuaca de Rayón, Méx., a ' .
            $fechaEmisionTexto,
            11
        );

        $pdf->addEspacio(2);

        $pdf->addLine(
            mb_strtoupper(
                $destinatario,
                'UTF-8'
            ),
            11
        );

        $pdf->addLine(
            mb_strtoupper(
                $nombreDependencia,
                'UTF-8'
            ),
            11
        );

        $pdf->addLine(
            'P R E S E N T E',
            11
        );

        $pdf->addEspacio(2);

        $textoPresentacion =
            'Por medio de la presente, me permito presentar ' .
            "a el(la) alumno(a) {$nombreAlumnoCompleto}, " .
            "con número de matrícula {$matricula}, quien " .
            'cursa la licenciatura en ' .
            ($datosAlumno['licenciatura'] ?? '') .
            ', y quien ha sido asignado(a) para realizar su ' .
            "{$nombreProceso} en la dependencia que usted " .
            'dignamente representa, ubicada en ' .
            "{$direccionDependencia}, bajo la supervisión de " .
            "{$destinatario}, en el área de " .
            "{$nombreDependencia}.";

        $pdf->addParrafo(
            $textoPresentacion,
            11
        );

        $pdf->addEspacio(1);

        $pdf->addParrafo(
            'Sin otro particular por el momento, quedo a sus órdenes para ' .
            'cualquier información adicional relacionada con el presente trámite.',
            11
        );

        $pdf->addEspacio(3);

        $pdf->addLine(
            'A T E N T A M E N T E',
            11
        );

        $pdf->addEspacio(3);

        $pdf->addLine(
            '________________________________________',
            11
        );

        $pdf->addLine(
            'Coordinación de Servicio Social y Prácticas Profesionales',
            10
        );

        $pdf->addEspacio(2);

        $pdf->addLine(
            '________________________________________',
            11
        );

        $pdf->addLine(
            'Vo. Bo. Titular de la dependencia receptora',
            10
        );

        return $pdf;
    }
}

?>