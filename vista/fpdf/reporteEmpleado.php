<?php
require('./fpdf.php');

class PDF extends FPDF
{
    // Cabecera de página
    function Header()
    {
        // Márgenes y configuración
        $this->SetMargins(15, 15, 15);
        $this->SetAutoPageBreak(true, 20);

        // Logo
        $this->Image('logo.png', 15, 10, 25);

        // Encabezado principal
        $this->SetFont('Helvetica', 'B', 18);
        $this->SetTextColor(40, 40, 40);
        $this->Cell(0, 12, utf8_decode('SISTEMA CONTROL DE ASISTENCIAS'), 0, 1, 'C');
        $this->Ln(3);

        // Línea decorativa
        $this->SetDrawColor(61, 131, 215);
        $this->SetLineWidth(0.6);
        $this->Line(15, 32, 282, 32);
        $this->Ln(8);

        // Información de la empresa
        $this->SetFont('Helvetica', '', 9);
        $this->SetTextColor(90, 90, 90);
        $this->Cell(
            0,
            6,
            utf8_decode('Ubicación: Quito, Ecuador   |   Tel: (593) 0984588833   |   Email: aronortiz90@gmail.com   |   Sucursal: Central'),
            0,
            1,
            'C'
        );
        $this->Ln(3);

        // Fecha del reporte
        $this->SetFont('Helvetica', 'I', 9);
        $this->SetTextColor(120, 120, 120);
        $this->Cell(0, 6, utf8_decode('Reporte generado el: ' . date('d/m/Y H:i:s')), 0, 1, 'C');
        $this->Ln(6);

        // Título de la tabla
        $this->SetFont('Helvetica', 'B', 13);
        $this->SetTextColor(61, 131, 215);
        $this->Cell(0, 10, utf8_decode('REGISTRO DE EMPLEADOS'), 0, 1, 'C');
        $this->Ln(4);

        // Encabezados de la tabla
        $this->SetFillColor(61, 131, 215);
        $this->SetTextColor(255, 255, 255);
        $this->SetDrawColor(50, 110, 180);
        $this->SetLineWidth(0.3);
        $this->SetFont('Helvetica', 'B', 10);

        // Definir anchos de columnas
        $w = [15, 65, 65, 55, 65]; // suman al ancho de la página en horizontal (aprox. 265mm)

        $this->Cell($w[0], 10, utf8_decode('N°'), 1, 0, 'C', true);
        $this->Cell($w[1], 10, utf8_decode('NOMBRE'), 1, 0, 'C', true);
        $this->Cell($w[2], 10, utf8_decode('APELLIDO'), 1, 0, 'C', true);
        $this->Cell($w[3], 10, utf8_decode('DNI'), 1, 0, 'C', true);
        $this->Cell($w[4], 10, utf8_decode('CARGO'), 1, 1, 'C', true);
    }

    // Pie de página
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Helvetica', 'I', 8);
        $this->SetTextColor(120, 120, 120);

        // Número de página
        $this->Cell(0, 10, utf8_decode('Página ' . $this->PageNo() . '/{nb}'), 0, 0, 'L');
        // Fecha a la derecha
        $this->Cell(0, 10, utf8_decode('Generado el: ' . date('d/m/Y H:i')), 0, 0, 'R');
    }
}

include '../../modelo/conexion.php';

$consulta_info = $conexion->query("
    SELECT empleado.nombre, empleado.apellido, empleado.dni, cargo.nombre AS cargo 
    FROM empleado 
    INNER JOIN cargo ON empleado.cargo = cargo.id_cargo
");

$pdf = new PDF();
$pdf->AddPage('L');
$pdf->AliasNbPages();

// Configuración de la tabla
$pdf->SetFont('Helvetica', '', 10);
$pdf->SetDrawColor(220, 220, 220);

$i = 0;
$fill = false;
$w = [15, 65, 65, 55, 65]; // mismos anchos que en encabezado

while ($dato_info = $consulta_info->fetch_object()) {
    $i++;
    $fill = !$fill;
    $pdf->SetFillColor($fill ? 245 : 255, $fill ? 248 : 255, $fill ? 250 : 255);

    $pdf->Cell($w[0], 9, utf8_decode($i), 1, 0, 'C', $fill);
    $pdf->Cell($w[1], 9, utf8_decode($dato_info->nombre), 1, 0, 'L', $fill);
    $pdf->Cell($w[2], 9, utf8_decode($dato_info->apellido), 1, 0, 'L', $fill);
    $pdf->Cell($w[3], 9, utf8_decode($dato_info->dni), 1, 0, 'C', $fill);
    $pdf->Cell($w[4], 9, utf8_decode($dato_info->cargo), 1, 1, 'L', $fill);
}

// Resumen al final
$pdf->Ln(10);
$pdf->SetFont('Helvetica', 'I', 10);
$pdf->SetTextColor(80, 80, 80);
$pdf->Cell(0, 8, utf8_decode('Total de registros: ' . $i), 0, 1, 'R');

$pdf->Output('Reporte_Empleados.pdf', 'I');
