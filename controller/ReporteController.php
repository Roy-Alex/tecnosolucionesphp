<?php
    require_once '../lib/fpdf186/fpdf.php';
    require_once '../model/ProyectoModel.php';
    class ReporteController{
        public function verificarSesion(){
            if(session_status() == PHP_SESSION_NONE){session_start(); }
            if (!isset($_SESSION['idusuario'])) {
                header('location: index.php?accion=mostrarlogin');
            }
        }

        public function generarReporteProyectos() {
        $this->verificarSesion();

        $model = new ProyectoModel();
        $proyectos = $model->obtenerTodosLosProyectosConCliente();

        // 2. Inicializar FDPF
        $pdf = new FPDF('P', 'mm', 'A4');
        $pdf->AddPage();
        
        // --- 3. Encabezado del Documento ---
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 10, utf8_decode('Reporte de Proyectos - TecnoSoluciones S.A.'), 0, 1, 'C');
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(0, 5, 'Fecha de Generación: ' . date('d/m/Y H:i:s'), 0, 1, 'R');
        $pdf->Ln(5);
        
        // --- 4. Encabezados de la Tabla ---
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetFillColor(200, 220, 255);
        
        // Definición de anchos de columna
        $ancho_proyecto = 55;
        $ancho_cliente = 55;
        $ancho_presupuesto = 40;
        $ancho_estado = 40;
        
        // Imprimir Encabezados
        $pdf->Cell($ancho_proyecto, 7, utf8_decode('Proyecto'), 1, 0, 'C', true);
        $pdf->Cell($ancho_cliente, 7, 'Cliente', 1, 0, 'C', true);
        $pdf->Cell($ancho_presupuesto, 7, 'Presupuesto (USD)', 1, 0, 'C', true);
        $pdf->Cell($ancho_estado, 7, 'Estado', 1, 1, 'C', true);
        
        // --- 5. Cuerpo de la Tabla (Datos) ---
        $pdf->SetFont('Arial', '', 10);
        foreach ($proyectos as $row) {
            $cliente_completo = $row['cliente_nombre'] . ' ' . $row['cliente_apellido'];
            $presupuesto_formato = '$' . number_format($row['presupuesto'], 2, '.', ',');
            
            // Imprimir filas
            $pdf->Cell($ancho_proyecto, 6, utf8_decode($row['proyecto_nombre']), 1, 0);
            $pdf->Cell($ancho_cliente, 6, utf8_decode($cliente_completo), 1, 0);
            $pdf->Cell($ancho_presupuesto, 6, $presupuesto_formato, 1, 0, 'R'); 
            $pdf->Cell($ancho_estado, 6, utf8_decode(ucfirst($row['estado'])), 1, 1);
        }

        // --- 6. Salida del PDF ---
        $pdf->Output('I', 'ReporteProyectos_' . date('Ymd') . '.pdf'); 
        exit;
    }
    }
?>