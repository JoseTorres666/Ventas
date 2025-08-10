<?php
require_once('../../app/TCPDF/tcpdf.php');
include('../../app/config.php');

$fecha_actual = date("d/m/Y");

$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, array(215, 279), true, 'UTF-8', false);
$pdf->SetMargins(15, 15, 15);
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);
$pdf->AddPage();
$pdf->Image('../../public/logo.png', 5, 5, 40);

// Encabezado
$html = '
<style>
    h3 { font-family: Helvetica, sans-serif; color: #333333; }
    table, td, th { font-family: Helvetica, sans-serif; font-size: 10pt; }
</style>

<table border="0" width="100%" cellpadding="5">
    <tr>
        <td width="75%" style="text-align: center;">
            <strong style="font-size:14pt;">Servicio Automotriz "PAREDES"</strong><br>
            <span style="font-size:9pt;">Venta de lubricantes y repuestos en Gral.</span><br>
            <span style="font-size:9pt;">Dirección: Comarapa</span><br>
            <span style="font-size:9pt;">Cel: 62998960 - 76448385</span><br>
            <span style="font-size:9pt;">COMARAPA - BOLIVIA</span>
        </td>
        <td width="20%" style="text-align:right;">
            <span></span><br>
            <span></span><br>
            <span style="font-size:12pt;">Fecha: ' . $fecha_actual . '</span>
        </td>
    </tr>
</table>
<hr>
<h3 style="text-align:center;">INGRESOS DIARIOS</h3>
';

// Consulta a la base de datos
$fecha_hoy = date("Y-m-d");

$sql = "SELECT v.nro_venta, v.total_pagado, c.nombre 
        FROM tb_ventas v 
        INNER JOIN tb_cliente c ON v.id_cliente = c.id_cliente
        WHERE DATE(v.fyh_creacion) = :fecha_actual";

$consulta = $pdo->prepare($sql);
$consulta->bindParam(':fecha_actual', $fecha_hoy);
$consulta->execute();
$resultado = $consulta->fetchAll(PDO::FETCH_ASSOC);

// Tabla
$html .= '
<table border="0" cellpadding="4" cellspacing="0" width="100%">
    <thead>
        <tr style="background-color:#e4e4e4;">
            <th style="width:10%; border: 1px solid black;" align="center">Nro</th>
            <th style="width:35%; border: 1px solid black;" align="center">Nro de la venta</th>
            <th style="width:40%; border: 1px solid black;" align="center">Cliente</th>
            <th style="width:15%; border: 1px solid black;" align="center">Total</th>
        </tr>
    </thead>
    <tbody>';

$contador = 1;
$total_general = 0;

if (count($resultado) > 0) {
    foreach ($resultado as $fila) {
        $html .= '
        <tr>
            <td style="width:10%; border: 1px solid black;" align="center">' . $contador . '</td>
            <td style="width:35%; border: 1px solid black;" align="center">' .'00000'. $fila['nro_venta'] . '</td>
            <td style="width:40%; border: 1px solid black;" align="center">' . $fila['nombre'] . '</td>
            <td style="width:15%; border: 1px solid black;" align="center">' . number_format($fila['total_pagado'], 2) .'.-Bs'. '</td>
        </tr>';
        $contador++;
        $total_general += $fila['total_pagado'];
    }

    // Fila de total general
    $html .= '
        <tr>
            <td colspan="3" style="text-align:right;"><strong>Total General:</strong></td>
            <td style="text-align:center;"><strong>' . number_format($total_general, 2) .'.-Bs'. '</strong></td>
        </tr>';
} else {
    $html .= '
        <tr>
            <td colspan="4" style="text-align:center; color:red;"><em>No hay ingresos registrados hoy.</em></td>
        </tr>';
}

$html .= '
    </tbody>
</table>';


$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output('ingresos_diarios.pdf', 'I');
?>
