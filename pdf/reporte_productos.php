<?php

require('../fpdf186/fpdf.php');
require_once __DIR__ . '/../config/conexion.php';

$pdf = new FPDF();
$pdf->AddPage();

$pdf->SetFont('Arial', 'B', 16);

$pdf->Cell(190, 10, 'Reporte de Productos', 0, 1, 'C');

$pdf->Ln(5);

// ENCABEZADOS
$pdf->SetFont('Arial', 'B', 11);

$pdf->Cell(80, 10, 'Nombre', 1);
$pdf->Cell(60, 10, 'Marca', 1);
$pdf->Cell(30, 10, 'Precio', 1);

$pdf->Ln();

// DATOS
$pdf->SetFont('Arial', '', 10);

$sql = "SELECT * FROM productos";
$resultado = mysqli_query($conexion, $sql);

while ($fila = mysqli_fetch_assoc($resultado)) {

    $nombre = substr($fila['nombre'], 0, 25);

    $pdf->Cell(80, 10, utf8_decode($nombre), 1);
    $pdf->Cell(60, 10, utf8_decode($fila['marca']), 1);
    $pdf->Cell(30, 10, '$' . $fila['precio'], 1);

    $pdf->Ln();
}

$pdf->Output();
