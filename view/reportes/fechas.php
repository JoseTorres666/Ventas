<?php
require_once('../../app/TCPDF/tcpdf.php');
include('../../app/config.php');

// Obtener fechas desde GET
$fecha_inicio = $_GET['fecha_inicio'];
$fecha_fin = $_GET['fecha_fin'];
$fecha_inicio_formateada = date("d/m/Y", strtotime($fecha_inicio));
$fecha_fin_formateada = date("d/m/Y", strtotime($fecha_fin));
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
            <strong style="font-size:14pt;">Servicio Automotriz "PAREDEZ"</strong><br>
            <span style="font-size:9pt;">Venta de lubricantes y repuestos en Gral.</span><br>
            <span style="font-size:9pt;">Dirección: Comarapa</span><br>
            <span style="font-size:9pt;">Cel: 62998960 - 76448385</span><br>
            <span style="font-size:9pt;">COMARAPA - BOLIVIA</span>
        </td>
        <td width="25%" style="text-align:right;">
            <span style="font-size:10pt;">Desde: ' . $fecha_inicio_formateada . '<br>Hasta: ' . $fecha_fin_formateada . '</span><br><br>
            <span style="font-size:12pt;">Hoy: ' . $fecha_actual . '</span>
        </td>
    </tr>
</table>
<hr>
<h3 style="text-align:center;">REPORTE DE INGRESOS</h3>
';

// Consulta con filtro de fechas
$sql = "SELECT v.nro_venta, v.total_pagado, v.fyh_creacion ,c.nombre 
        FROM tb_ventas v 
        INNER JOIN tb_cliente c ON v.id_cliente = c.id_cliente
        WHERE DATE(v.fyh_creacion) BETWEEN :fecha_inicio AND :fecha_fin";

$consulta = $pdo->prepare($sql);
$consulta->bindParam(':fecha_inicio', $fecha_inicio);
$consulta->bindParam(':fecha_fin', $fecha_fin);
$consulta->execute();
$resultado = $consulta->fetchAll(PDO::FETCH_ASSOC);

// Tabla
$html .= '
<table border="0" cellpadding="4" cellspacing="0" width="100%">
    <thead>
        <tr style="background-color:#f2f2f2;">
            <th width="10%;" style="text-align:center; border: 1px solid black;"><strong>N°</strong></th>
            <th width="15%;" style="text-align:center; border: 1px solid black;"><strong>Nro Venta</strong></th>
            <th width="40%;" style="text-align:center; border: 1px solid black;"><strong>Cliente</strong></th>
            <th width="20%;" style="text-align:center; border: 1px solid black;"><strong>Fecha</strong></th>
            <th width="15%;" style="text-align:center; border: 1px solid black;"><strong>Total Pagado</strong></th>
        </tr>
    </thead>
    <tbody>';

$contador = 1;
$total_general = 0;

if (count($resultado) > 0) {
    foreach ($resultado as $fila) {
        $fecha = $fila['fyh_creacion'];
        $fechas = date("d/m/Y", strtotime($fecha));

        $html .= '
        <tr>
            <td style="width:10%; border: 1px solid black;" align="center">' . $contador . '</td>
            <td style="width:15%; border: 1px solid black;" align="center">'.'00000' . $fila['nro_venta'] . '</td>
            <td style="width:40%; border: 1px solid black;" align="center">' . $fila['nombre'] . '</td>
            <td style="width:20%; border: 1px solid black;" align="center">' . $fechas . '</td>
            <td style="width:15%; border: 1px solid black;" align="center">' . number_format($fila['total_pagado'], 2) .'.-Bs'. '</td>
        </tr>';
        $contador++;
        $total_general += $fila['total_pagado'];
    }

    $html .= '
        <tr>
            <td colspan="4" style="text-align:right;"><strong>Total General:</strong></td>
            <td style="text-align:center;"><strong>' . number_format($total_general, 2) .'.-Bs'. '</strong></td>
        </tr>';
} else {
    $html .= '
        <tr>
            <td colspan="4" style="text-align:center; color:red;"><em>No se encontraron ingresos en ese rango de fechas.</em></td>
        </tr>';
}

$html .= '</tbody></table>';

$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output('reporte_ingresos.pdf', 'I');
