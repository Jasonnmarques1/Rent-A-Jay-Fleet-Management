<?php
require('fpdf.php');
include 'db.php';

// Verificar login
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

class PDF extends FPDF {
    // Cabeçalho do PDF
    function Header() {
        // Fundo Preto Total na Página
        $this->SetFillColor(15, 23, 42); // Cor de fundo do site
        $this->Rect(0, 0, 210, 297, 'F'); // Pinta a folha toda

        // Logo / Título
        $this->SetFont('Arial', 'B', 24);
        $this->SetTextColor(0, 243, 255); // NEON BLUE
        $this->Cell(0, 20, 'RENT-A-JAY', 0, 1, 'C');
        
        // Subtítulo
        $this->SetFont('Arial', '', 12);
        $this->SetTextColor(200, 200, 200);
        $this->Cell(0, 5, utf8_decode('Relatório de Frota e Operações'), 0, 1, 'C');
        
        // Linha Neon
        $this->SetDrawColor(0, 243, 255);
        $this->SetLineWidth(1);
        $this->Line(10, 35, 200, 35);
        $this->Ln(20);
    }

    // Rodapé
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(100, 100, 100);
        $this->Cell(0, 10, 'Pagina ' . $this->PageNo() . ' - Gerado em ' . date('d/m/Y H:i'), 0, 0, 'C');
    }

    // Títulos das Tabelas
    function SectionTitle($label) {
        $this->SetFont('Arial', 'B', 14);
        $this->SetTextColor(0, 255, 157); // NEON GREEN
        $this->Cell(0, 10, utf8_decode($label), 0, 1);
        $this->Ln(2);
    }
}

$pdf = new PDF();
$pdf->AddPage();
$pdf->SetFont('Arial', '', 10);

// --- TABELA 1: CARROS ---
$pdf->SectionTitle('1. Frota de Veiculos');

// Cabeçalho da Tabela
$pdf->SetFillColor(30, 41, 59); // Cinza escuro
$pdf->SetTextColor(0, 243, 255); // Azul Neon
$pdf->SetDrawColor(50, 50, 50);
$pdf->Cell(30, 10, utf8_decode('Matrícula'), 1, 0, 'C', true);
$pdf->Cell(80, 10, 'Modelo', 1, 0, 'L', true);
$pdf->Cell(20, 10, 'Ano', 1, 0, 'C', true);
$pdf->Cell(40, 10, 'Estado', 1, 1, 'C', true);

// Dados
$pdf->SetTextColor(255, 255, 255); // Texto Branco
$result = $conn->query("SELECT * FROM vehicles");

while($row = $result->fetch_assoc()) {
    $pdf->Cell(30, 10, $row['matricula'], 1, 0, 'C');
    $pdf->Cell(80, 10, utf8_decode($row['marca'] . ' ' . $row['modelo']), 1, 0, 'L');
    $pdf->Cell(20, 10, $row['ano'], 1, 0, 'C');
    
    // Estado (Tradução simples)
    $estado = strtoupper($row['disponibilidade']);
    $pdf->Cell(40, 10, $estado, 1, 1, 'C');
}

$pdf->Ln(15); // Espaço

// --- TABELA 2: MOTORISTAS ---
$pdf->SectionTitle('2. Equipa de Motoristas');

// Cabeçalho
$pdf->SetFillColor(30, 41, 59);
$pdf->SetTextColor(0, 243, 255);
$pdf->Cell(15, 10, 'ID', 1, 0, 'C', true);
$pdf->Cell(95, 10, 'Nome', 1, 0, 'L', true);
$pdf->Cell(40, 10, 'Contacto', 1, 0, 'C', true);
$pdf->Cell(20, 10, 'Status', 1, 1, 'C', true);

// Dados
$pdf->SetTextColor(255, 255, 255);
$result = $conn->query("SELECT * FROM drivers");

while($row = $result->fetch_assoc()) {
    $pdf->Cell(15, 10, $row['id'], 1, 0, 'C');
    $pdf->Cell(95, 10, utf8_decode($row['nome']), 1, 0, 'L');
    $pdf->Cell(40, 10, $row['contacto'], 1, 0, 'C');
    $pdf->Cell(20, 10, strtoupper($row['status']), 1, 1, 'C');
}

$pdf->Output(); // Gera o PDF no navegador
?>