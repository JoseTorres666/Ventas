<?php
require_once('../../app/TCPDF/tcpdf.php');
include('../../app/config.php');

$id_venta_get = $_GET['id_venta'];

$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, array(215, 279), true, 'UTF-8', false);
$pdf->SetMargins(15, 15, 15);
$pdf->setPrintHeader(false); 
$pdf->setPrintFooter(false); 
$pdf->AddPage();
$sql = "SELECT 
            v.id_venta,
            v.nro_venta,
            v.total_pagado,
            v.fyh_creacion,
            c.id_cliente,
            c.nombre AS nombre_cliente,
            c.ci_nit,
            c.celular,
            p.nombre AS nombre_producto,
            p.codigo,
            p.precio_venta,
            p.imagen,
            ca.cantidad
        FROM tb_ventas v
        INNER JOIN tb_cliente c ON v.id_cliente = c.id_cliente
        INNER JOIN tb_carrito ca ON v.nro_venta = ca.nro_venta
        INNER JOIN tb_productos p ON ca.id_producto = p.id_producto
        WHERE v.id_venta = :id_venta";

$sentencia = $pdo->prepare($sql);
$sentencia->bindParam(':id_venta', $id_venta_get);
$sentencia->execute();
$datos = $sentencia->fetchAll(PDO::FETCH_ASSOC);

if (count($datos) == 0) {
    die("No se encontraron datos para la venta.");
}

$nro_venta = $datos[0]['nro_venta'];
$nombre_cliente = $datos[0]['nombre_cliente'];
$ci_nit = $datos[0]['ci_nit'];
$fecha_actual = date("d/m/Y H:i", strtotime($datos[0]['fyh_creacion']));

$filas_productos = "";
$total = 0;
foreach ($datos as $dato) {
    $cantidad = $dato['cantidad'];
    $producto = $dato['nombre_producto'];
    $precio_unit = $dato['precio_venta'];
    $subtotal = $cantidad * $precio_unit;
    $total += $subtotal;
    $total_pagado = $datos[0]['total_pagado'];
    $descuento = $total - $total_pagado;


    $filas_productos .= '
    <tr>
        <td style="width:10%; border: 1px solid black;" align="center">' . $cantidad . '</td>
        <td style="width:50%; border: 1px solid black;" align="center">' . $producto . '</td>
        <td style="width:20%; border: 1px solid black;" align="center">' . number_format($precio_unit, 2) ." .Bs". '</td>
        <td style="width:20%; border: 1px solid black;" align="center">' . number_format($subtotal, 2) ." .Bs". '</td>
    </tr>';
}

$pdf->Image('../../public/logo.png', 5, 5, 40); 
// HTML con estilo profesional
$html = '
<style>
    h3 { font-family: Helvetica, sans-serif; color: #333333; }
    table, td, th { font-family: Helvetica, sans-serif; font-size: 10pt; }
</style>

<table border="0" width="100%" cellpadding="5">
    <tr>
        <td width="75%" style="text-align: center; vertical-align: middle;">
            <strong style="font-size:14pt;">Servicio Automotriz "PAREDEZ"</strong><br>
            <span style="font-size:9pt;">Venta de lubricantes y repuestos en Gral.</span><br>
            <span style="font-size:9pt;">Dirección: Comarapa</span><br>
            <span style="font-size:9pt;">Cel: 62998960 - 76448385</span><br>
            <span style="font-size:9pt;">COMARAPA - BOLIVIA</span>
        </td>

        <td width="25%" style="text-align:right;">
            <strong style="font-size:12pt;">N° Venta: 00000' . $nro_venta . '</strong><br><br>
            <span style="font-size:10pt;">Fecha: ' . $fecha_actual . '</span>
        </td>
    </tr>
</table>

<hr>

<h3 style="text-align:center;">COMPROBANTE DE VENTA</h3>

<table cellpadding="4">
    <tr>
        <td><strong>Cliente:</strong> ' . $nombre_cliente . '</td>
    </tr>
    <tr>
        <td><strong>CI/NIT:</strong> ' . $ci_nit . '</td>
    </tr>
</table>

<br>

<table border="0" cellpadding="6" cellspacing="0" style="width:100%;">
    <thead>
        <tr style="background-color:#e4e4e4;">
            <th style="width:10%; border: 1px solid black;" align="center">Cant</th>
            <th style="width:50%; border: 1px solid black;" align="center">Producto</th>
            <th style="width:20%; border: 1px solid black;" align="center">P. Unitario</th>
            <th style="width:20%; border: 1px solid black;" align="center">Subtotal</th>
        </tr>
    </thead>
    <tbody>
        ' . $filas_productos . '
        
        <tr>
            <td colspan="3" align="right" style="border:none;"><strong>Total Bs:</strong></td>
            <td align="center" style="border:none;"><strong>' . number_format($total, 2) ." .Bs". '</strong></td>
        </tr>
        
        <tr>
            <td colspan="3" align="right" style="border:none;"><strong>Descuento Bs:</strong></td>
            <td align="center" style="border:none;"><strong>- ' . number_format($descuento, 2) ." .Bs". '</strong></td>
        </tr>
        
        <tr>
            <td colspan="3" align="right" style="border:none;"><strong>Total Pagado Bs:</strong></td>
            <td align="center" style="border:none;"><strong>' . number_format($total_pagado, 2) ." .Bs". '</strong></td>
        </tr>
    </tbody>
</table>
';

$pdf->writeHTML($html, true, false, true, false, '');
$pdf->Output('comprobante_venta.pdf', 'I');
?>
