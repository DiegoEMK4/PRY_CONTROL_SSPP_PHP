<?php

/**
 * Generador PDF básico y autocontenido para documentos de una página.
 * No requiere librerías externas.
 */
class SimplePDF
{
    private array $lineas = array();
    private int $pageWidth = 595;
    private int $pageHeight = 842;
    private int $marginLeft = 70;
    private int $marginTop = 780;
    private int $lineHeight = 18;
    private int $fontSize = 11;

    public function addLine(
        string $texto = '',
        ?int $fontSize = null
    ): void {
        $this->lineas[] = array(
            'texto' => $texto,
            'size' => $fontSize ?? $this->fontSize
        );
    }

    public function addParrafo(
        string $texto,
        ?int $fontSize = null,
        int $maxCharsPorLinea = 92
    ): void {
        $palabras = preg_split('/\s+/u', trim($texto));
        $lineaActual = '';

        foreach ($palabras ?: array() as $palabra) {
            $tentativa = trim($lineaActual . ' ' . $palabra);

            if (
                mb_strlen($tentativa, 'UTF-8') >
                $maxCharsPorLinea
            ) {
                if ($lineaActual !== '') {
                    $this->addLine($lineaActual, $fontSize);
                }

                $lineaActual = $palabra;
            } else {
                $lineaActual = $tentativa;
            }
        }

        if ($lineaActual !== '') {
            $this->addLine($lineaActual, $fontSize);
        }
    }

    public function addEspacio(int $veces = 1): void
    {
        for ($i = 0; $i < $veces; $i++) {
            $this->addLine('');
        }
    }

    private function escaparTexto(string $texto): string
    {
        $textoConvertido = iconv(
            'UTF-8',
            'Windows-1252//TRANSLIT',
            $texto
        );

        if ($textoConvertido === false) {
            $textoConvertido = '';
        }

        return str_replace(
            array('\\', '(', ')'),
            array('\\\\', '\\(', '\\)'),
            $textoConvertido
        );
    }

    private function generarBytes(): string
    {
        $y = $this->marginTop;
        $contenido = '';

        foreach ($this->lineas as $linea) {
            $size = $linea['size'];
            $texto = $this->escaparTexto($linea['texto']);

            $contenido .=
                "BT\n" .
                "/F1 {$size} Tf\n" .
                "{$this->marginLeft} {$y} Td\n" .
                "({$texto}) Tj\n" .
                "ET\n";

            $y -= $this->lineHeight;
        }

        $objetos = array();
        $objetos[1] =
            '<< /Type /Catalog /Pages 2 0 R >>';
        $objetos[2] =
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>';
        $objetos[3] =
            '<< /Type /Page /Parent 2 0 R ' .
            "/MediaBox [0 0 {$this->pageWidth} {$this->pageHeight}] " .
            '/Resources << /Font << /F1 4 0 R >> >> ' .
            '/Contents 5 0 R >>';
        $objetos[4] =
            '<< /Type /Font /Subtype /Type1 ' .
            '/BaseFont /Helvetica ' .
            '/Encoding /WinAnsiEncoding >>';

        $longitud = strlen($contenido);
        $objetos[5] =
            "<< /Length {$longitud} >>\n" .
            "stream\n" .
            $contenido .
            "endstream";

        $pdf = "%PDF-1.4\n";
        $offsets = array();

        foreach ($objetos as $numero => $contenidoObjeto) {
            $offsets[$numero] = strlen($pdf);
            $pdf .=
                "{$numero} 0 obj\n" .
                $contenidoObjeto .
                "\nendobj\n";
        }

        $xrefStart = strlen($pdf);
        $totalObjetos = count($objetos) + 1;

        $pdf .=
            "xref\n" .
            "0 {$totalObjetos}\n" .
            "0000000000 65535 f \n";

        for ($i = 1; $i <= count($objetos); $i++) {
            $pdf .= sprintf(
                "%010d 00000 n \n",
                $offsets[$i]
            );
        }

        $pdf .=
            "trailer\n" .
            "<< /Size {$totalObjetos} /Root 1 0 R >>\n" .
            "startxref\n" .
            "{$xrefStart}\n" .
            "%%EOF";

        return $pdf;
    }

    /**
     * Crea las carpetas faltantes y guarda el PDF.
     */
    public function guardar(string $rutaCompleta): bool
    {
        $carpeta = dirname($rutaCompleta);

        if (
            !is_dir($carpeta) &&
            !mkdir($carpeta, 0775, true) &&
            !is_dir($carpeta)
        ) {
            return false;
        }

        $bytes = $this->generarBytes();

        return file_put_contents(
            $rutaCompleta,
            $bytes,
            LOCK_EX
        ) !== false;
    }
}
