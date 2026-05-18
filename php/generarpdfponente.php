<?php
session_start();
require('../fpdf/fpdf.php');

if (!isset($_SESSION['correo'])) {
    die("Error: no hay datos de sesión");
}

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Comprobante de Pago',0,1);
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,10,'Nombre: ' . $_SESSION['nombre'],0,1);
$pdf->Cell(0,10,'Apellido: ' . $_SESSION['apellido'],0,1);
$pdf->Cell(0,10,'Correo: ' . $_SESSION['correo'],0,1);
$pdf->Cell(0,10,'Tipo: ' . $_SESSION['tipo'],0,1);
$pdf->Cell(0,10,'Monto: $1200 MXN',0,1);

// Guardar en servidor
$ruta = '../uploads/ponencias/comprobante_' . $_SESSION['correo'] . '.pdf';
$pdf->Output('F', $ruta);

$_SESSION['pago'] = true;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Descarga comprobante</title>
</head>
<body>
    <p>Tu comprobante está listo. La descarga comenzará automáticamente.</p>
    <script>
        // Forzar descarga
        const link = document.createElement('a');
        link.href = "<?php echo $ruta; ?>";
        link.download = "comprobante_pago.pdf";
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);

        // Redirigir después de 3 segundos
        setTimeout(function(){
            window.location.href = "../html/subirArchivoPonenete.html";
        }, 3000);
    </script>
</body>
</html>
