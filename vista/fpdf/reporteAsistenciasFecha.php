<?php
require('./fpdf.php');

// Validaciones
if (isset($_POST['btngenerar'])) {
    $fechainicio = $_POST['txtfechainicio'];
    $fechafinal  = $_POST['txtfechafinal'];
    $empleados   = $_POST['txtempleados'];

    class PDF extends FPDF {
        function Header() {
            $this->SetMargins(15, 15, 15);
            $this->SetAutoPageBreak(true, 20);
            $this->Image('logo.png', 15, 10, 28);
            $this->SetFont('Helvetica', 'B', 18);
            $this->Cell(0, 12, utf8_decode('SISTEMA CONTROL DE ASISTENCIAS'), 0, 1, 'C');
            $this->Ln(3);
            $this->SetDrawColor(61, 131, 215);
            $this->SetLineWidth(0.8);
            $this->Line(15, 30, 282, 30);
            $this->Ln(8);
            $this->SetFont('Helvetica', '', 10);
            $this->Cell(0, 6, utf8_decode('Ubicación: Quito, Ecuador   |   Tel: (593) 0984588833   |   Email: aronortiz90@gmail.com   |   Sucursal: Central'), 0, 1, 'C');
            $this->Ln(4);
            $this->SetFont('Helvetica', 'I', 9);
            $this->Cell(0, 6, utf8_decode('Reporte generado el: ' . date('d/m/Y H:i:s')), 0, 1, 'C');
            $this->Ln(6);
            $this->SetFont('Helvetica', 'B', 14);
            $this->SetTextColor(61, 131, 215);
            $this->Cell(0, 10, utf8_decode('REGISTRO DE ASISTENCIAS'), 0, 1, 'C');
            $this->Ln(4);
            $this->SetFillColor(61, 131, 215);
            $this->SetTextColor(255, 255, 255);
            $this->SetDrawColor(50, 110, 180);
            $this->SetLineWidth(0.3);
            $this->SetFont('Helvetica', 'B', 10);
            $this->Cell(12, 10, utf8_decode('N°'), 1, 0, 'C', true);
            $this->Cell(50, 10, utf8_decode('EMPLEADO'), 1, 0, 'C', true);
            $this->Cell(30, 10, utf8_decode('DNI'), 1, 0, 'C', true);
            $this->Cell(40, 10, utf8_decode('CARGO'), 1, 0, 'C', true);
            $this->Cell(45, 10, utf8_decode('ENTRADA'), 1, 0, 'C', true);
            $this->Cell(45, 10, utf8_decode('SALIDA'), 1, 0, 'C', true);
            $this->Cell(40, 10, utf8_decode('TOTAL HORAS'), 1, 1, 'C', true);
        }
        function Footer() {
            $this->SetY(-15);
            $this->SetFont('Helvetica', 'I', 8);
            $this->Cell(0, 10, utf8_decode('Página ' . $this->PageNo() . '/{nb}'), 0, 0, 'L');
            $this->Cell(0, 10, utf8_decode(date('d/m/Y H:i')), 0, 0, 'R');
        }
    }

    include '../../modelo/conexion.php';

    if ($empleados == 'todos') {
        $stmt = $conexion->prepare("
            SELECT asistencia.id_asistencia, asistencia.id_empleado,
                   DATE_FORMAT(asistencia.entrada, '%d/%m/%Y %H:%i') AS entrada,
                   DATE_FORMAT(asistencia.salida, '%d/%m/%Y %H:%i') AS salida,
                   TIMEDIFF(asistencia.salida, asistencia.entrada) AS totalHoras,
                   empleado.nombre, empleado.apellido, empleado.dni, cargo.nombre AS cargo
            FROM asistencia
            INNER JOIN empleado ON asistencia.id_empleado = empleado.id_empleado
            INNER JOIN cargo ON empleado.cargo = cargo.id_cargo
            WHERE asistencia.entrada BETWEEN ? AND ?
            ORDER BY empleado.id_empleado ASC
        ");
        $stmt->bind_param("ss", $fechainicio, $fechafinal);
    } else {
        $stmt = $conexion->prepare("
            SELECT asistencia.id_asistencia, asistencia.id_empleado,
                   DATE_FORMAT(asistencia.entrada, '%d/%m/%Y %H:%i') AS entrada,
                   DATE_FORMAT(asistencia.salida, '%d/%m/%Y %H:%i') AS salida,
                   TIMEDIFF(asistencia.salida, asistencia.entrada) AS totalHoras,
                   empleado.nombre, empleado.apellido, empleado.dni, cargo.nombre AS cargo
            FROM asistencia
            INNER JOIN empleado ON asistencia.id_empleado = empleado.id_empleado
            INNER JOIN cargo ON empleado.cargo = cargo.id_cargo
            WHERE asistencia.id_empleado = ? AND asistencia.entrada BETWEEN ? AND ?
            ORDER BY empleado.id_empleado ASC
        ");
        $stmt->bind_param("iss", $empleados, $fechainicio, $fechafinal);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $pdf = new PDF();
    $pdf->AddPage('L');
    $pdf->AliasNbPages();
    $pdf->SetFont('Helvetica', '', 10);
    $pdf->SetDrawColor(220, 220, 220);

    $i = 0;
    $fill = false;
    while ($dato_info = $result->fetch_object()) {
        $i++;
        $fill = !$fill;
        $pdf->SetFillColor($fill ? 245 : 255, $fill ? 248 : 255, $fill ? 250 : 255);
        $entrada = date('d/m/Y H:i', strtotime($dato_info->entrada));
        $salida = $dato_info->salida ? date('d/m/Y H:i', strtotime($dato_info->salida)) : '--:--';
        $pdf->Cell(12, 8, utf8_decode($i), 1, 0, 'C', $fill);
        $pdf->Cell(50, 8, utf8_decode($dato_info->nombre . " " . $dato_info->apellido), 1, 0, 'L', $fill);
        $pdf->Cell(30, 8, utf8_decode($dato_info->dni), 1, 0, 'C', $fill);
        $pdf->Cell(40, 8, utf8_decode($dato_info->cargo), 1, 0, 'L', $fill);
        $pdf->Cell(45, 8, utf8_decode($entrada), 1, 0, 'C', $fill);
        $pdf->Cell(45, 8, utf8_decode($salida), 1, 0, 'C', $fill);
        $pdf->Cell(40, 8, utf8_decode($dato_info->totalHoras), 1, 1, 'C', $fill);
    }

    $pdf->Ln(10);
    $pdf->SetFont('Helvetica', 'I', 10);
    $pdf->Cell(0, 8, utf8_decode('Total de registros: ' . $i), 0, 1, 'R');
    $pdf->Output('Reporte_Asistencias.pdf', 'I');
}
?>