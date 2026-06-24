<?php
if (!isset($_SESSION)) {
    session_start();
}

require_once __DIR__ . '/../../fpdf182/fpdf.php';

class PDFReporte extends FPDF {
    protected $reportTitle = '';
    protected $emisor = '';
    protected $fecha = '';

    function setMetadata($title, $emisor, $fecha) {
        $this->reportTitle = $title;
        $this->emisor = $emisor;
        $this->fecha = $fecha;
    }

    // Cabecera de Página
    function Header() {
        // Bordes de página decorativos (Marrón Nogal)
        $this->SetDrawColor(62, 39, 35);
        $this->SetLineWidth(0.2);
        $this->Rect(5, 5, 200, 287);
        $this->Rect(6, 6, 198, 285);

        // Logo
        $logoPath = __DIR__ . '/../../public/img/logo_carpinteria.jpg';
        if (file_exists($logoPath)) {
            $this->Image($logoPath, 10, 8, 22, 22);
        }
        
        // Título del Reporte
        $this->SetFont('Arial', 'B', 15);
        $this->SetTextColor(62, 39, 35); // Marrón Nogal
        $this->SetXY(35, 10);
        $this->Cell(0, 8, utf8_decode("Carpintería GestorPro"), 0, 1, 'L');
        
        $this->SetFont('Arial', 'I', 11);
        $this->SetTextColor(100, 116, 139); // Gris Acero
        $this->SetX(35);
        $this->Cell(0, 5, utf8_decode($this->reportTitle), 0, 1, 'L');

        // Metadatos a la derecha
        $this->SetFont('Arial', '', 8);
        $this->SetTextColor(100, 116, 139);
        $this->SetXY(140, 10);
        $this->Cell(60, 4, utf8_decode("Generado por: " . $this->emisor), 0, 1, 'R');
        $this->SetX(140);
        $this->Cell(60, 4, utf8_decode("Fecha: " . $this->fecha), 0, 1, 'R');

        // Línea divisoria decorativa (dorado ámbar)
        $this->SetDrawColor(245, 158, 11);
        $this->SetLineWidth(1);
        $this->Line(10, 32, 200, 32);
        $this->Ln(12);
    }

    // Pie de Página
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(100, 116, 139);
        
        // Texto de pie de página
        $this->Cell(95, 10, utf8_decode("GestorPro - Sistema de Control y Gestión del Taller"), 0, 0, 'L');
        $this->Cell(95, 10, utf8_decode("Página " . $this->PageNo() . " / {nb}"), 0, 0, 'R');
    }

    // Barra de progreso lineal
    function DrawProgressBar($x, $y, $w, $h, $percent, $colorR = 16, $colorG = 124, $colorB = 65) {
        $this->SetFillColor(226, 232, 240); // Fondo gris
        $this->Rect($x, $y, $w, $h, 'F');
        
        $fillW = ($percent / 100) * $w;
        if ($fillW > $w) $fillW = $w;
        if ($fillW < 0) $fillW = 0;
        if ($fillW > 0) {
            $this->SetFillColor($colorR, $colorG, $colorB);
            $this->Rect($x, $y, $fillW, $h, 'F');
        }
    }

    // Cuadro de firmas y sello
    function DrawSignatureBlock() {
        $this->Ln(15);
        $this->SetFont('Arial', 'B', 8);
        $this->SetTextColor(62, 39, 35);
        
        $y = $this->GetY();
        if ($y > 240) { // Margen seguro para no empujar a otra página de forma fea
            $this->AddPage();
            $this->Ln(10);
        }
        
        $this->Cell(94, 5, utf8_decode("___________________________"), 0, 0, 'C');
        $this->Cell(94, 5, utf8_decode("___________________________"), 0, 1, 'C');
        $this->Cell(94, 4, utf8_decode("Firma del Administrador"), 0, 0, 'C');
        $this->Cell(94, 4, utf8_decode("Sello Oficial del Taller"), 0, 1, 'C');
    }

    // Trazado de rounded rectangles
    function RoundedRect($x, $y, $w, $h, $r, $style = '', $angle = '1234') {
        $k = $this->k;
        $hp = $this->h;
        if($style=='F')
            $op='f';
        elseif($style=='FD' || $style=='DF')
            $op='B';
        else
            $op='S';
        $MyArc = 4/3 * (sqrt(2) - 1);
        $this->_out(sprintf('%.2F %.2F m',($x+$r)*$k,($hp-$y)*$k));
        $xc = $x+$w-$r;
        $yc = $y+$r;
        $this->_out(sprintf('%.2F %.2F l',$xc*$k,($hp-$yc)*$k));
        if (strpos($angle, '2')===false)
            $this->_out(sprintf('%.2F %.2F l',($x+$w)*$k,($hp-$yc)*$k));
        else
            $this->_Arc($xc+$r*$MyArc, $yc-$r, $xc+$r, $yc-$r*$MyArc, $xc+$r, $yc);
        $xc = $x+$w-$r;
        $yc = $y+$h-$r;
        $this->_out(sprintf('%.2F %.2F l',($x+$w)*$k,($hp-$yc)*$k));
        if (strpos($angle, '3')===false)
            $this->_out(sprintf('%.2F %.2F l',($x+$w)*$k,($hp-($y+$h))*$k));
        else
            $this->_Arc($xc, $yc+$r*$MyArc, $xc+$r*$MyArc, $yc+$r, $xc, $yc+$r);
        $xc = $x+$r;
        $yc = $y+$h-$r;
        $this->_out(sprintf('%.2F %.2F l',$xc*$k,($hp-($yc+$r))*$k));
        if (strpos($angle, '4')===false)
            $this->_out(sprintf('%.2F %.2F l',$x*$k,($hp-($yc+$r))*$k));
        else
            $this->_Arc($xc-$r*$MyArc, $yc+$r, $xc-$r, $yc+$r*$MyArc, $xc-$r, $yc);
        $xc = $x+$r;
        $yc = $y+$r;
        $this->_out(sprintf('%.2F %.2F l',$x*$k,($hp-$yc)*$k));
        if (strpos($angle, '1')===false) {
            $this->_out(sprintf('%.2F %.2F l',$x*$k,($hp-$y)*$k));
            $this->_out(sprintf('%.2F %.2F l',($x+$r)*$k,($hp-$y)*$k));
        } else
            $this->_Arc($xc, $yc-$r*$MyArc, $xc-$r*$MyArc, $yc-$r, $xc, $yc-$r);
        $this->_out($op);
    }

    function _Arc($x1, $y1, $x2, $y2, $x3, $y3) {
        $h = $this->h;
        $this->_out(sprintf('%.2F %.2F %.2F %.2F %.2F %.2F c ', $x1*$this->k, ($h-$y1)*$this->k,
            $x2*$this->k, ($h-$y2)*$this->k, $x3*$this->k, ($h-$y3)*$this->k));
    }

    // Tarjeta métrica de KPIs
    function DrawCardMetric($x, $y, $w, $h, $value, $label) {
        $this->SetFillColor(248, 250, 252); // Fondo gris muy claro
        $this->SetDrawColor(226, 232, 240); // Borde
        $this->RoundedRect($x, $y, $w, $h, 3, 'DF');
        
        $this->SetTextColor(62, 39, 35);
        $this->SetFont('Arial', 'B', 14);
        $this->SetXY($x, $y + 4);
        $this->Cell($w, 6, utf8_decode($value), 0, 1, 'C');
        
        $this->SetTextColor(100, 116, 139);
        $this->SetFont('Arial', '', 8);
        $this->SetX($x);
        $this->Cell($w, 4, strtoupper(utf8_decode($label)), 0, 1, 'C');
    }

    // Gráfico de Barras Verticales
    function DrawVerticalBarChart($x, $y, $w, $h, $data, $title) {
        // Marco contenedor
        $this->SetFillColor(255, 255, 255);
        $this->SetDrawColor(226, 232, 240);
        $this->RoundedRect($x, $y, $w, $h, 4, 'DF');
        
        // Título del Gráfico
        $this->SetXY($x + 5, $y + 5);
        $this->SetFont('Arial', 'B', 10);
        $this->SetTextColor(62, 39, 35);
        $this->Cell($w - 10, 5, utf8_decode($title), 0, 1, 'L');
        
        $chartW = $w - 25;
        $chartH = $h - 25;
        $chartX = $x + 15;
        $chartY = $y + 12;

        if (empty($data)) {
            $this->SetXY($chartX, $chartY + $chartH / 2);
            $this->SetFont('Arial', 'I', 9);
            $this->Cell($chartW, 5, utf8_decode("Sin datos para graficar"), 0, 0, 'C');
            return;
        }

        // Obtener valor máximo
        $maxVal = 0;
        foreach ($data as $val) {
            if ($val > $maxVal) $maxVal = $val;
        }
        if ($maxVal == 0) $maxVal = 1;
        $maxVal = $maxVal * 1.15; // Un pequeño margen superior
        
        // Dibujar eje Y y líneas de fondo
        $this->SetDrawColor(241, 245, 249);
        $this->SetLineWidth(0.3);
        $gridLines = 4;
        for ($i = 0; $i <= $gridLines; $i++) {
            $gy = $chartY + $chartH - ($i / $gridLines) * $chartH;
            $valLabel = round(($i / $gridLines) * $maxVal, 1);
            $this->Line($chartX, $gy, $chartX + $chartW, $gy);
            
            $this->SetXY($x, $gy - 2);
            $this->SetFont('Arial', '', 7);
            $this->SetTextColor(100, 116, 139);
            $this->Cell(13, 4, $valLabel, 0, 0, 'R');
        }

        // Dibujar barras
        $numBars = count($data);
        $barWidth = ($chartW / $numBars) * 0.6;
        $spacing = ($chartW / $numBars) * 0.4;
        $idx = 0;

        foreach ($data as $key => $val) {
            $bx = $chartX + $idx * ($barWidth + $spacing) + $spacing / 2;
            $barH = ($val / $maxVal) * $chartH;
            $by = $chartY + $chartH - $barH;
            
            // Dibujar la barra
            $this->SetFillColor(62, 39, 35); // Marrón Nogal
            $this->Rect($bx, $by, $barWidth, $barH, 'F');
            
            // Valor sobre la barra
            $this->SetXY($bx - 2, $by - 4);
            $this->SetFont('Arial', 'B', 7);
            $this->SetTextColor(62, 39, 35);
            $this->Cell($barWidth + 4, 4, $val, 0, 0, 'C');

            // Etiqueta del eje X
            $this->SetXY($bx - $spacing / 2, $chartY + $chartH + 2);
            $this->SetFont('Arial', '', 7);
            $this->SetTextColor(100, 116, 139);
            // Cortar texto de etiqueta si es muy largo
            $label = (strlen($key) > 12) ? substr($key, 0, 10) . '..' : $key;
            $this->Cell($barWidth + $spacing, 4, utf8_decode($label), 0, 0, 'C');
            
            $idx++;
        }
    }

    // Gráfico de Barras Horizontales
    function DrawHorizontalBarChart($x, $y, $w, $h, $data, $title) {
        $this->SetFillColor(255, 255, 255);
        $this->SetDrawColor(226, 232, 240);
        $this->RoundedRect($x, $y, $w, $h, 4, 'DF');
        
        $this->SetXY($x + 5, $y + 5);
        $this->SetFont('Arial', 'B', 10);
        $this->SetTextColor(62, 39, 35);
        $this->Cell($w - 10, 5, utf8_decode($title), 0, 1, 'L');
        
        $chartW = $w - 35;
        $chartH = $h - 22;
        $chartX = $x + 28;
        $chartY = $y + 12;

        if (empty($data)) {
            $this->SetXY($chartX, $chartY + $chartH / 2);
            $this->SetFont('Arial', 'I', 9);
            $this->Cell($chartW, 5, utf8_decode("Sin datos para graficar"), 0, 0, 'C');
            return;
        }

        $maxVal = 0;
        foreach ($data as $val) {
            if ($val > $maxVal) $maxVal = $val;
        }
        if ($maxVal == 0) $maxVal = 1;
        $maxVal = $maxVal * 1.15;

        // Líneas verticales de fondo
        $this->SetDrawColor(241, 245, 249);
        $this->SetLineWidth(0.3);
        $gridLines = 4;
        for ($i = 0; $i <= $gridLines; $i++) {
            $gx = $chartX + ($i / $gridLines) * $chartW;
            $valLabel = round(($i / $gridLines) * $maxVal, 1);
            $this->Line($gx, $chartY, $gx, $chartY + $chartH);
            
            $this->SetXY($gx - 5, $chartY + $chartH + 1);
            $this->SetFont('Arial', '', 7);
            $this->SetTextColor(100, 116, 139);
            $this->Cell(10, 4, $valLabel, 0, 0, 'C');
        }

        // Barras
        $numBars = count($data);
        $barHeight = ($chartH / $numBars) * 0.55;
        $spacing = ($chartH / $numBars) * 0.45;
        $idx = 0;

        foreach ($data as $key => $val) {
            $by = $chartY + $idx * ($barHeight + $spacing) + $spacing / 2;
            $barW = ($val / $maxVal) * $chartW;
            
            // Barra
            $this->SetFillColor(245, 158, 11); // Dorado Ámbar
            $this->Rect($chartX, $by, $barW, $barHeight, 'F');
            
            // Valor a la derecha de la barra
            $this->SetXY($chartX + $barW + 1, $by + $barHeight / 2 - 2);
            $this->SetFont('Arial', 'B', 7);
            $this->SetTextColor(62, 39, 35);
            $this->Cell(8, 4, $val, 0, 0, 'L');

            // Etiqueta a la izquierda
            $this->SetXY($x + 2, $by + $barHeight / 2 - 2);
            $this->SetFont('Arial', '', 7);
            $this->SetTextColor(100, 116, 139);
            $label = (strlen($key) > 14) ? substr($key, 0, 12) . '..' : $key;
            $this->Cell(25, 4, utf8_decode($label), 0, 0, 'R');
            
            $idx++;
        }
    }

    // Dibujar un polígono relleno
    function Polygon($points, $style='F') {
        if($style=='F')
            $op='f';
        elseif($style=='FD' || $style=='DF')
            $op='b';
        else
            $op='s';
        $n = count($points);
        if ($n < 6) return;
        $k = $this->k;
        $h = $this->h;
        $this->_out(sprintf('%.2F %.2F m', $points[0]*$k, ($h-$points[1])*$k));
        for ($i=2; $i<$n; $i+=2) {
            $this->_out(sprintf('%.2F %.2F l', $points[$i]*$k, ($h-$points[$i+1])*$k));
        }
        $this->_out($op);
    }

    // Dibujar un sector circular aproximado por polígonos
    function SectorPolygon($xc, $yc, $r, $a, $b, $style='F') {
        $points = [$xc, $yc];
        // Aproximar el arco de grado en grado
        for ($angle = $a; $angle <= $b; $angle++) {
            $rad = deg2rad($angle - 90); // Ajuste de orientación para iniciar a las 12 en punto
            $points[] = $xc + $r * cos($rad);
            $points[] = $yc + $r * sin($rad);
        }
        // Cerrar el polígono
        $this->Polygon($points, $style);
    }

    // Gráfico de Torta / Circular
    function DrawPieChart($x, $y, $w, $h, $data, $title) {
        $this->SetFillColor(255, 255, 255);
        $this->SetDrawColor(226, 232, 240);
        $this->RoundedRect($x, $y, $w, $h, 4, 'DF');
        
        $this->SetXY($x + 5, $y + 5);
        $this->SetFont('Arial', 'B', 10);
        $this->SetTextColor(62, 39, 35);
        $this->Cell($w - 10, 5, utf8_decode($title), 0, 1, 'L');

        if (empty($data)) {
            $this->SetXY($x, $y + $h / 2);
            $this->SetFont('Arial', 'I', 9);
            $this->Cell($w, 5, utf8_decode("Sin datos para graficar"), 0, 0, 'C');
            return;
        }

        $sum = array_sum($data);
        if ($sum == 0) $sum = 1;

        $pieX = $x + $w * 0.33;
        $pieY = $y + $h * 0.55;
        $pieRadius = min($w, $h) * 0.32;

        // Paleta de colores Premium
        $colors = [
            [62, 39, 35],    // Marrón Nogal
            [245, 158, 11],  // Dorado Ámbar
            [100, 116, 139], // Gris Acero
            [202, 138, 4],   // Amarillo Oscuro
            [120, 113, 108]  // Gris Cálido
        ];

        $startAngle = 0;
        $colorIdx = 0;
        $legendX = $x + $w * 0.65;
        $legendY = $y + 12;

        foreach ($data as $key => $val) {
            $pct = $val / $sum;
            $sweep = $pct * 360;
            $endAngle = $startAngle + $sweep;

            if ($sweep > 0) {
                // Color del segmento
                $color = $colors[$colorIdx % count($colors)];
                $this->SetFillColor($color[0], $color[1], $color[2]);
                
                // Dibujar sector
                $this->SectorPolygon($pieX, $pieY, $pieRadius, $startAngle, $endAngle, 'F');
                
                // Dibujar leyenda
                $this->Rect($legendX, $legendY, 3, 3, 'F');
                $this->SetXY($legendX + 5, $legendY - 1);
                $this->SetFont('Arial', '', 7);
                $this->SetTextColor(51, 65, 85);
                $label = (strlen($key) > 12) ? substr($key, 0, 10) . '..' : $key;
                $this->Cell(30, 4, utf8_decode($label . " (" . round($pct*100) . "%)"), 0, 1, 'L');
                
                $legendY += 5;
                $startAngle = $endAngle;
                $colorIdx++;
            }
        }
    }

    // Gráfico de Líneas
    function DrawLineChart($x, $y, $w, $h, $data, $title) {
        $this->SetFillColor(255, 255, 255);
        $this->SetDrawColor(226, 232, 240);
        $this->RoundedRect($x, $y, $w, $h, 4, 'DF');
        
        $this->SetXY($x + 5, $y + 5);
        $this->SetFont('Arial', 'B', 10);
        $this->SetTextColor(62, 39, 35);
        $this->Cell($w - 10, 5, utf8_decode($title), 0, 1, 'L');
        
        $chartW = $w - 25;
        $chartH = $h - 25;
        $chartX = $x + 15;
        $chartY = $y + 12;

        if (empty($data)) {
            $this->SetXY($chartX, $chartY + $chartH / 2);
            $this->SetFont('Arial', 'I', 9);
            $this->Cell($chartW, 5, utf8_decode("Sin datos para graficar"), 0, 0, 'C');
            return;
        }

        $maxVal = 0;
        foreach ($data as $val) {
            if ($val > $maxVal) $maxVal = $val;
        }
        if ($maxVal == 0) $maxVal = 1;
        $maxVal = $maxVal * 1.15;

        // Cuadrícula y eje Y
        $this->SetDrawColor(241, 245, 249);
        $this->SetLineWidth(0.3);
        $gridLines = 4;
        for ($i = 0; $i <= $gridLines; $i++) {
            $gy = $chartY + $chartH - ($i / $gridLines) * $chartH;
            $valLabel = round(($i / $gridLines) * $maxVal, 1);
            $this->Line($chartX, $gy, $chartX + $chartW, $gy);
            
            $this->SetXY($x, $gy - 2);
            $this->SetFont('Arial', '', 7);
            $this->SetTextColor(100, 116, 139);
            $this->Cell(13, 4, $valLabel, 0, 0, 'R');
        }

        // Trazar línea de tendencia y nodos
        $numPoints = count($data);
        $stepX = $chartW / ($numPoints > 1 ? ($numPoints - 1) : 1);
        $idx = 0;
        $prevPt = null;

        $this->SetDrawColor(245, 158, 11); // Dorado Ámbar
        $this->SetLineWidth(0.8);

        foreach ($data as $key => $val) {
            $px = $chartX + $idx * $stepX;
            $py = $chartY + $chartH - ($val / $maxVal) * $chartH;
            
            if ($prevPt !== null) {
                $this->Line($prevPt['x'], $prevPt['y'], $px, $py);
            }
            $prevPt = ['x' => $px, 'y' => $py];
            $idx++;
        }

        // Trazar los nodos individuales
        $idx = 0;
        foreach ($data as $key => $val) {
            $px = $chartX + $idx * $stepX;
            $py = $chartY + $chartH - ($val / $maxVal) * $chartH;
            
            // Nodo
            $this->SetFillColor(62, 39, 35); // Marrón Nogal
            $this->Rect($px - 1.5, $py - 1.5, 3, 3, 'F');
            
            // Valor numérico
            $this->SetXY($px - 5, $py - 4);
            $this->SetFont('Arial', 'B', 7);
            $this->SetTextColor(62, 39, 35);
            $this->Cell(10, 4, $val, 0, 0, 'C');

            // Etiqueta eje X
            $this->SetXY($px - 10, $chartY + $chartH + 2);
            $this->SetFont('Arial', '', 7);
            $this->SetTextColor(100, 116, 139);
            $label = (strlen($key) > 12) ? substr($key, 0, 10) . '..' : $key;
            $this->Cell(20, 4, utf8_decode($label), 0, 0, 'C');
            
            $idx++;
        }
    }

    // Método para recibir datos y dar formato visual al PDF
    public function construirReporte($tipo, $data, $usuario_emisor, $fecha_emision) {
        $this->AliasNbPages();

        switch ($tipo) {
            case '1': // REPORTE 1: Resumen Ejecutivo del Taller
                $this->setMetadata("REPORTE 1: RESUMEN EJECUTIVO DEL TALLER", $usuario_emisor, $fecha_emision);
                $this->AddPage();

                // KPIs en la parte superior
                $this->DrawCardMetric(10, 36, 58, 16, $data['total_clientes'], "Clientes");
                $this->DrawCardMetric(76, 36, 58, 16, $data['total_muebles'], "Muebles en Catálogo");
                $this->DrawCardMetric(142, 36, 58, 16, $data['total_trabajos'], "Trabajos Totales");
                
                $this->Ln(24);

                // Gráfico de barras horizontales
                $this->DrawHorizontalBarChart(10, 58, 188, 55, $data['trabajos_por_estado'], "Distribución de Trabajos por Estado");

                $this->SetY(120);
                $this->SetFont('Arial', 'B', 11);
                $this->SetTextColor(62, 39, 35);
                $this->Cell(0, 6, utf8_decode("Detalle Consolidado de Estados"), 0, 1, 'L');
                $this->Ln(2);

                // Tabla
                $this->SetFillColor(62, 39, 35);
                $this->SetTextColor(255, 255, 255);
                $this->SetFont('Arial', 'B', 9);
                $this->Cell(94, 7, utf8_decode("Estado de Trabajo"), 1, 0, 'L', true);
                $this->Cell(94, 7, utf8_decode("Cantidad Registrada"), 1, 1, 'C', true);

                $this->SetTextColor(51, 65, 85);
                $this->SetFont('Arial', '', 9);
                $fill = false;
                
                $estadosConfig = ['Pendiente', 'En Progreso', 'Finalizado'];
                $totalCant = 0;
                foreach ($estadosConfig as $est) {
                    $this->SetFillColor(248, 250, 252);
                    $cant = $data['trabajos_por_estado'][$est] ?? 0;
                    $totalCant += $cant;
                    
                    $this->Cell(94, 6, utf8_decode($est), 1, 0, 'L', $fill);
                    $this->Cell(94, 6, $cant, 1, 1, 'C', $fill);
                    $fill = !$fill;
                }

                // Fila de Totales
                $this->SetFillColor(241, 245, 249);
                $this->SetFont('Arial', 'B', 9);
                $this->SetTextColor(62, 39, 35);
                $this->Cell(94, 6, "Total General de Trabajos", 1, 0, 'L', true);
                $this->Cell(94, 6, $totalCant, 1, 1, 'C', true);

                $this->DrawSignatureBlock();
                break;

            case '2': // REPORTE 2: Catálogo de Muebles y Análisis de Precios
                $this->setMetadata("REPORTE 2: CATALOGO DE MUEBLES Y PRECIOS", $usuario_emisor, $fecha_emision);
                $this->AddPage();

                // KPIs
                $this->DrawCardMetric(10, 36, 58, 16, "$" . number_format($data['precio_promedio'], 2), "Precio Promedio");
                
                $caroLabel = $data['mueble_mas_caro']['nombre_mueble'];
                if(strlen($caroLabel) > 15) $caroLabel = substr($caroLabel, 0, 13) . "..";
                $this->DrawCardMetric(76, 36, 58, 16, "$" . number_format($data['mueble_mas_caro']['precio'], 2), "Mas Caro: " . $caroLabel);
                
                $baratoLabel = $data['mueble_mas_economico']['nombre_mueble'];
                if(strlen($baratoLabel) > 15) $baratoLabel = substr($baratoLabel, 0, 13) . "..";
                $this->DrawCardMetric(142, 36, 58, 16, "$" . number_format($data['mueble_mas_economico']['precio'], 2), "Mas Barato: " . $baratoLabel);

                $this->Ln(24);

                // Gráfico vertical (Top 5)
                $graficoData = [];
                foreach ($data['top_muebles_mas_costosos'] as $m) {
                    $graficoData[$m['nombre_mueble']] = $m['precio'];
                }
                $this->DrawVerticalBarChart(10, 58, 188, 55, $graficoData, "Top 5 Muebles de Mayor Valor (USD)");

                $this->SetY(120);
                $this->SetFont('Arial', 'B', 11);
                $this->SetTextColor(62, 39, 35);
                $this->Cell(0, 6, utf8_decode("Catálogo de Productos Completo"), 0, 1, 'L');
                $this->Ln(2);

                // Tabla
                $this->SetFillColor(62, 39, 35);
                $this->SetTextColor(255, 255, 255);
                $this->SetFont('Arial', 'B', 9);
                $this->Cell(25, 7, utf8_decode("ID Mueble"), 1, 0, 'C', true);
                $this->Cell(70, 7, utf8_decode("Nombre del Mueble"), 1, 0, 'L', true);
                $this->Cell(50, 7, utf8_decode("Material"), 1, 0, 'L', true);
                $this->Cell(43, 7, utf8_decode("Precio Unitario"), 1, 1, 'R', true);

                $this->SetTextColor(51, 65, 85);
                $this->SetFont('Arial', '', 9);
                $fill = false;
                
                if (count($data['muebles_todos']) == 0) {
                    $this->Cell(188, 7, utf8_decode("No existen muebles registrados."), 1, 1, 'C');
                } else {
                    $totalMuebles = 0;
                    $totalPrecio = 0;
                    foreach ($data['muebles_todos'] as $m) {
                        $this->SetFillColor(248, 250, 252);
                        $this->Cell(25, 6, "#" . $m['id_mueble'], 1, 0, 'C', $fill);
                        $this->Cell(70, 6, utf8_decode($m['nombre_mueble']), 1, 0, 'L', $fill);
                        $this->Cell(50, 6, utf8_decode($m['material']), 1, 0, 'L', $fill);
                        $this->Cell(43, 6, "$" . number_format($m['precio'], 2), 1, 1, 'R', $fill);
                        
                        $totalMuebles++;
                        $totalPrecio += $m['precio'];
                        $fill = !$fill;
                    }
                    // Fila de Totales
                    $this->SetFillColor(241, 245, 249);
                    $this->SetFont('Arial', 'B', 9);
                    $this->SetTextColor(62, 39, 35);
                    $this->Cell(25, 6, "Total", 1, 0, 'C', true);
                    $this->Cell(70, 6, $totalMuebles . " Muebles", 1, 0, 'L', true);
                    $this->Cell(50, 6, "", 1, 0, 'L', true);
                    $this->Cell(43, 6, "$" . number_format($totalPrecio, 2), 1, 1, 'R', true);
                }

                $this->DrawSignatureBlock();
                break;

            case '3': // REPORTE 3: Clientes Más Activos
                $this->setMetadata("REPORTE 3: CLIENTES MAS ACTIVOS EN TALLER", $usuario_emisor, $fecha_emision);
                $this->AddPage();

                // KPIs
                $this->DrawCardMetric(10, 36, 58, 16, number_format($data['promedio_trabajos_por_cliente'], 2), "Promedio Trabajos / Cli.");
                
                $activoLabel = $data['cliente_mas_activo']['nombre'];
                if (strlen($activoLabel) > 14) $activoLabel = substr($activoLabel, 0, 12) . "..";
                $this->DrawCardMetric(76, 36, 58, 16, $data['cliente_mas_activo']['total'] . " Trabajos", "Estrella: " . $activoLabel);
                
                $this->DrawCardMetric(142, 36, 58, 16, $data['clientes_con_trabajos_count'], "Clientes con Pedidos");

                $this->Ln(24);

                // Gráfico vertical
                $graficoData = [];
                $topList = array_slice($data['clientes_actividad'], 0, 5);
                foreach ($topList as $c) {
                    $graficoData[$c['nombre']] = $c['total_trabajos'];
                }
                $this->DrawVerticalBarChart(10, 58, 188, 55, $graficoData, "Top 5 Clientes con Mayor Demanda de Trabajos");

                $this->SetY(120);
                $this->SetFont('Arial', 'B', 11);
                $this->SetTextColor(62, 39, 35);
                $this->Cell(0, 6, utf8_decode("Actividad General de Clientes"), 0, 1, 'L');
                $this->Ln(2);

                // Tabla
                $this->SetFillColor(62, 39, 35);
                $this->SetTextColor(255, 255, 255);
                $this->SetFont('Arial', 'B', 9);
                $this->Cell(25, 7, utf8_decode("ID Cliente"), 1, 0, 'C', true);
                $this->Cell(85, 7, utf8_decode("Nombre del Cliente"), 1, 0, 'L', true);
                $this->Cell(45, 7, utf8_decode("Teléfono"), 1, 0, 'C', true);
                $this->Cell(33, 7, utf8_decode("Total Trabajos"), 1, 1, 'C', true);

                $this->SetTextColor(51, 65, 85);
                $this->SetFont('Arial', '', 9);
                $fill = false;
                
                if (count($data['clientes_actividad']) == 0) {
                    $this->Cell(188, 7, utf8_decode("No existen clientes registrados."), 1, 1, 'C');
                } else {
                    $totalC = 0;
                    $totalT = 0;
                    foreach ($data['clientes_actividad'] as $c) {
                        $this->SetFillColor(248, 250, 252);
                        $this->Cell(25, 6, "#" . $c['id_cliente'], 1, 0, 'C', $fill);
                        $this->Cell(85, 6, utf8_decode($c['nombre']), 1, 0, 'L', $fill);
                        $this->Cell(45, 6, $c['telefono'], 1, 0, 'C', $fill);
                        $this->Cell(33, 6, $c['total_trabajos'], 1, 1, 'C', $fill);
                        
                        $totalC++;
                        $totalT += $c['total_trabajos'];
                        $fill = !$fill;
                    }
                    // Fila de Totales
                    $this->SetFillColor(241, 245, 249);
                    $this->SetFont('Arial', 'B', 9);
                    $this->SetTextColor(62, 39, 35);
                    $this->Cell(25, 6, "Total", 1, 0, 'C', true);
                    $this->Cell(85, 6, $totalC . " Clientes", 1, 0, 'L', true);
                    $this->Cell(45, 6, "", 1, 0, 'C', true);
                    $this->Cell(33, 6, $totalT, 1, 1, 'C', true);
                }

                $this->DrawSignatureBlock();
                break;

            case '4': // REPORTE 4: Seguimiento Operativo de Trabajos
                $this->setMetadata("REPORTE 4: SEGUIMIENTO OPERATIVO DE TRABAJOS", $usuario_emisor, $fecha_emision);
                $this->AddPage();

                // KPIs
                $this->DrawCardMetric(10, 36, 42, 16, $data['total_pendientes'], "Pendientes");
                $this->DrawCardMetric(57, 36, 42, 16, $data['total_en_progreso'], "En Progreso");
                $this->DrawCardMetric(104, 36, 42, 16, $data['total_finalizados'], "Finalizados");
                $this->DrawCardMetric(151, 36, 49, 16, number_format($data['porcentaje_cumplimiento'], 1) . "%", "Cumplimiento");
                // Barra de progreso dentro de la tarjeta de cumplimiento
                $this->DrawProgressBar(156, 48, 39, 1.5, $data['porcentaje_cumplimiento']);

                $this->Ln(24);

                // Gráfico horizontal
                $graficoData = [
                    'Pendiente' => $data['total_pendientes'],
                    'En Progreso' => $data['total_en_progreso'],
                    'Finalizado' => $data['total_finalizados']
                ];
                $this->DrawHorizontalBarChart(10, 58, 188, 55, $graficoData, "Distribución Operativa del Taller");

                $this->SetY(120);
                $this->SetFont('Arial', 'B', 11);
                $this->SetTextColor(62, 39, 35);
                $this->Cell(0, 6, utf8_decode("Seguimiento Detallado de Trabajos"), 0, 1, 'L');
                $this->Ln(2);

                // Tabla
                $this->SetFillColor(62, 39, 35);
                $this->SetTextColor(255, 255, 255);
                $this->SetFont('Arial', 'B', 9);
                $this->Cell(15, 7, utf8_decode("ID"), 1, 0, 'C', true);
                $this->Cell(55, 7, utf8_decode("Cliente"), 1, 0, 'L', true);
                $this->Cell(55, 7, utf8_decode("Mueble"), 1, 0, 'L', true);
                $this->Cell(33, 7, utf8_decode("Fecha Trabajo"), 1, 0, 'C', true);
                $this->Cell(30, 7, utf8_decode("Estado"), 1, 1, 'C', true);

                $this->SetTextColor(51, 65, 85);
                $this->SetFont('Arial', '', 9);
                $fill = false;
                
                if (count($data['trabajos_detallados']) == 0) {
                    $this->Cell(188, 7, utf8_decode("No existen trabajos registrados en el taller."), 1, 1, 'C');
                } else {
                    $totalT = 0;
                    foreach ($data['trabajos_detallados'] as $t) {
                        $this->SetFillColor(248, 250, 252);
                        $this->Cell(15, 6, "#" . $t['id_trabajo'], 1, 0, 'C', $fill);
                        $this->Cell(55, 6, utf8_decode($t['cliente_nombre']), 1, 0, 'L', $fill);
                        $this->Cell(55, 6, utf8_decode($t['nombre_mueble']), 1, 0, 'L', $fill);
                        $this->Cell(33, 6, $t['fecha_trabajo'], 1, 0, 'C', $fill);
                        
                        // Color de texto del estado y bullet circular
                        $currentX = $this->GetX();
                        $currentY = $this->GetY();
                        
                        if ($t['estado'] === 'Finalizado') {
                            $this->SetTextColor(16, 124, 65); // Verde
                        } elseif ($t['estado'] === 'En Progreso') {
                            $this->SetTextColor(245, 158, 11); // Ámbar
                        } else {
                            $this->SetTextColor(100, 116, 139); // Gris
                        }
                        
                        // Dibujar celda de estado con sangrado para el bullet
                        $this->Cell(30, 6, "      " . utf8_decode($t['estado']), 1, 1, 'L', $fill);
                        
                        // Dibujar bullet encima
                        if ($t['estado'] === 'Finalizado') {
                            $this->SetFillColor(16, 124, 65);
                        } elseif ($t['estado'] === 'En Progreso') {
                            $this->SetFillColor(245, 158, 11);
                        } else {
                            $this->SetFillColor(148, 163, 184);
                        }
                        $this->Rect($currentX + 3, $currentY + 2.0, 2, 2, 'F');
                        $this->SetTextColor(51, 65, 85); // Restablecer color de texto

                        $totalT++;
                        $fill = !$fill;
                    }
                    // Fila de Totales
                    $this->SetFillColor(241, 245, 249);
                    $this->SetFont('Arial', 'B', 9);
                    $this->SetTextColor(62, 39, 35);
                    $this->Cell(15, 6, "Total", 1, 0, 'C', true);
                    $this->Cell(110, 6, $totalT . " Trabajos Registrados", 1, 0, 'L', true);
                    $this->Cell(33, 6, "", 1, 0, 'C', true);
                    $this->Cell(30, 6, "", 1, 1, 'C', true);
                }

                $this->DrawSignatureBlock();
                break;

            case '5': // REPORTE 5: Valorización de Trabajos
                $this->setMetadata("REPORTE 5: VALORIZACION ECONOMICA DE TRABAJOS", $usuario_emisor, $fecha_emision);
                $this->AddPage();

                // KPIs
                $this->DrawCardMetric(10, 36, 58, 16, "$" . number_format($data['valor_total'], 2), "Valor Total en Taller");
                $this->DrawCardMetric(76, 36, 58, 16, "$" . number_format($data['valor_promedio'], 2), "Valor Promedio / Trabajo");
                $this->DrawCardMetric(142, 36, 58, 16, "$" . number_format($data['valor_finalizados'], 2), "Valor Finalizado (Entregado)");

                $this->Ln(24);

                // Gráfico de tarta de valorización por estado
                $graficoData = [];
                foreach ($data['valorizacion_por_estado'] as $v) {
                    $graficoData[$v['estado']] = $v['total_valor'];
                }
                $this->DrawPieChart(10, 58, 188, 55, $graficoData, "Distribución Porcentual del Valor Económico por Estado");

                $this->SetY(120);
                $this->SetFont('Arial', 'B', 11);
                $this->SetTextColor(62, 39, 35);
                $this->Cell(0, 6, utf8_decode("Resumen Presupuestario por Categoría"), 0, 1, 'L');
                $this->Ln(2);

                // Tabla
                $this->SetFillColor(62, 39, 35);
                $this->SetTextColor(255, 255, 255);
                $this->SetFont('Arial', 'B', 9);
                $this->Cell(45, 7, utf8_decode("Estado de Trabajo"), 1, 0, 'L', true);
                $this->Cell(35, 7, utf8_decode("Cantidad de Trabajos"), 1, 0, 'C', true);
                $this->Cell(58, 7, utf8_decode("Valorización Acumulada"), 1, 0, 'R', true);
                $this->Cell(50, 7, utf8_decode("Participación %"), 1, 1, 'C', true);

                $this->SetTextColor(51, 65, 85);
                $this->SetFont('Arial', '', 9);
                $fill = false;

                if (count($data['valorizacion_por_estado']) == 0) {
                    $this->Cell(188, 7, utf8_decode("No existen trabajos valorados."), 1, 1, 'C');
                } else {
                    $totalCant = 0;
                    $totalVal = 0;
                    $totalPct = 0;
                    foreach ($data['valorizacion_por_estado'] as $v) {
                        $this->SetFillColor(248, 250, 252);
                        $this->Cell(45, 6, utf8_decode($v['estado']), 1, 0, 'L', $fill);
                        $this->Cell(35, 6, $v['cantidad'], 1, 0, 'C', $fill);
                        $this->Cell(58, 6, "$" . number_format($v['total_valor'], 2), 1, 0, 'R', $fill);
                        $this->Cell(50, 6, number_format($v['porcentaje'], 1) . "%", 1, 1, 'C', $fill);
                        
                        $totalCant += $v['cantidad'];
                        $totalVal += $v['total_valor'];
                        $totalPct += $v['porcentaje'];
                        $fill = !$fill;
                    }
                    // Fila de Totales
                    $this->SetFillColor(241, 245, 249);
                    $this->SetFont('Arial', 'B', 9);
                    $this->SetTextColor(62, 39, 35);
                    $this->Cell(45, 6, "Total Valorizado", 1, 0, 'L', true);
                    $this->Cell(35, 6, $totalCant, 1, 0, 'C', true);
                    $this->Cell(58, 6, "$" . number_format($totalVal, 2), 1, 0, 'R', true);
                    $this->Cell(50, 6, number_format($totalPct, 0) . "%", 1, 1, 'C', true);
                }

                $this->DrawSignatureBlock();
                break;

            case '6': // REPORTE 6: Análisis de Materiales Utilizados
                $this->setMetadata("REPORTE 6: ANALISIS DE MATERIALES UTILIZADOS", $usuario_emisor, $fecha_emision);
                $this->AddPage();

                // KPIs
                $materialDestacado = $data['material_mas_utilizado']['material'];
                if (strlen($materialDestacado) > 15) $materialDestacado = substr($materialDestacado, 0, 13) . "..";
                $this->DrawCardMetric(10, 36, 58, 16, $materialDestacado, "Material mas Utilizado");
                
                $this->DrawCardMetric(76, 36, 58, 16, $data['total_materiales'], "Total Materiales Diferentes");
                $this->DrawCardMetric(142, 36, 58, 16, number_format($data['promedio_muebles_por_material'], 1), "Promedio Muebles / Mat.");

                $this->Ln(24);

                // Gráfico circular de materiales
                $graficoData = [];
                $topList = array_slice($data['muebles_por_material'], 0, 5);
                foreach ($topList as $m) {
                    $graficoData[$m['material']] = $m['cantidad'];
                }
                $this->DrawPieChart(10, 58, 188, 55, $graficoData, "Distribución Porcentual de Muebles por Material");

                $this->SetY(120);
                $this->SetFont('Arial', 'B', 11);
                $this->SetTextColor(62, 39, 35);
                $this->Cell(0, 6, utf8_decode("Participación de Materiales en Catálogo"), 0, 1, 'L');
                $this->Ln(2);

                // Tabla
                $this->SetFillColor(62, 39, 35);
                $this->SetTextColor(255, 255, 255);
                $this->SetFont('Arial', 'B', 9);
                $this->Cell(80, 7, utf8_decode("Material / Madera"), 1, 0, 'L', true);
                $this->Cell(54, 7, utf8_decode("Cantidad de Muebles en Catálogo"), 1, 0, 'C', true);
                $this->Cell(54, 7, utf8_decode("Participación Porcentual (%)"), 1, 1, 'C', true);

                $this->SetTextColor(51, 65, 85);
                $this->SetFont('Arial', '', 9);
                $fill = false;

                if (count($data['muebles_por_material']) == 0) {
                    $this->Cell(188, 7, utf8_decode("No existen materiales ni muebles registrados."), 1, 1, 'C');
                } else {
                    $totalM = 0;
                    $totalPct = 0;
                    foreach ($data['muebles_por_material'] as $m) {
                        $this->SetFillColor(248, 250, 252);
                        $this->Cell(80, 6, utf8_decode($m['material']), 1, 0, 'L', $fill);
                        $this->Cell(54, 6, $m['cantidad'], 1, 0, 'C', $fill);
                        $this->Cell(54, 6, number_format($m['porcentaje'], 1) . "%", 1, 1, 'C', $fill);
                        
                        $totalM += $m['cantidad'];
                        $totalPct += $m['porcentaje'];
                        $fill = !$fill;
                    }
                    // Fila de Totales
                    $this->SetFillColor(241, 245, 249);
                    $this->SetFont('Arial', 'B', 9);
                    $this->SetTextColor(62, 39, 35);
                    $this->Cell(80, 6, "Total Muebles", 1, 0, 'L', true);
                    $this->Cell(54, 6, $totalM, 1, 0, 'C', true);
                    $this->Cell(54, 6, number_format($totalPct, 0) . "%", 1, 1, 'C', true);
                }

                $this->DrawSignatureBlock();
                break;

            default:
                die("Tipo de reporte inválido.");
        }

        // Enviar PDF al navegador
        $this->Output('I', 'Reporte_' . $tipo . '.pdf');
    }
}
?>
