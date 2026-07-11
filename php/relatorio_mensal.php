<?php

require_once("fpdf.php");
require_once("connection.php");

class RelatorioMensal extends FPDF {
    
    public $dataini;
    public $datafin;

    function Connect()
    {
        $connection = new Connection();
        $this->conn = $connection.Connect();
    }

    function Header() {
        $this->SetFont('Helvetica','',15);
		$this->Cell(10, 20, utf8_decode('Relatório Mensal'), 0, 1, 'L');

        $this->Image("../img/documento.png", 500, 10);

        $this->SetFont('Helvetica', '', 10);
        
        $this->SetFont('Helvetica', '', 10);
        $date = new DateTime($_GET['dataini']);
        $data_ini = $date->format('d/m/Y');
        $date = new DateTime($_GET['datafin']);
        $data_fin = $date->format('d/m/Y');

        $this->Cell(570, 20, "Data: " . $data_ini . ' - ' . $data_fin, 0, 1, 'L');

        $this->Cell(250, 20, utf8_decode("Item"), 0, 0, 'L');
        $this->Cell(60, 20, utf8_decode("Valor"), 0, 0, 'L');
        $this->Cell(60, 20, 'Data', 0, 0, 'L');
        $this->Cell(120, 20, utf8_decode("Classe"),0, 0, 'L');
        $this->Cell(50, 20, utf8_decode("Tipo"),0, 1, 'L');

        $this->Line(15, $this->GetY(), 580, $this->GetY());

        $this->Ln(10);
    }

    function Footer()
    {
        $this->AliasNbPages();
        date_default_timezone_set("America/Sao_Paulo");
        $this->SetFont('Helvetica','',8);
        
        $this->Line(10, 780, 570, 780);
        
        $this->SetXY(30, 790);
        $this->Cell(87, 0, utf8_decode('Gestão Financeira'), 0, 0, 'L');

        $this->SetXY(200, 790);
        $this->Cell(100, 0, utf8_decode("Relatório Mensal"), 0, 0, 'L');
        
        $this->SetXY(350, 790);
        $this->Cell(80, 0, date ('d/m/Y H:i:s'), 0, 0, 'L');
        
        $this->SetXY(550, 790);
        $this->Cell(10, 0, utf8_decode('Página ') . $this->PageNo() . " de {nb}", 0, 0, 'R');
    }

    function Body($dataini, $datafin) {
        $connection = new Connection();
        $conn = $connection->Connect();

        $fill = false;
        $this->SetFillColor(240,240,240);

        $sql = "SELECT itens.item, itens.valor, TO_CHAR(itens.data, 'DD/MM/YYYY') AS data, classes.classe, tipos.tipo FROM itens ";
        $sql .= "INNER JOIN classes ON itens.classe = classes.idclasse INNER JOIN tipos ON itens.tipo = tipos.idtipo ";
        $sql .= "WHERE itens.data BETWEEN '$dataini' AND '$datafin' ORDER BY itens.data";
        
        $result = pg_query($conn, $sql);

        if (!$result) {
            return json_encode("Ocorreu um erro.", JSON_UNESCAPED_UNICODE);
        }

        while ($row = pg_fetch_row($result)) {
            $this->SetX(10);

            $this->Cell(250, 20, utf8_decode($row[0]), 1, 0, 'L', $fill);
            $this->Cell(60, 20, utf8_decode($row[1]), 1, 0, 'R', $fill);
            $this->Cell(60, 20, utf8_decode($row[2]), 1, 0, 'L', $fill);
            $this->Cell(130, 20, utf8_decode($row[3]), 1, 0, 'L', $fill);
            $this->Cell(70, 20, utf8_decode($row[4]), 1, 1, 'L', $fill);

            $fill = !$fill;

            if($this->GetY() > 750){
                $this->AddPage();
            }
        }

        $this->Total($dataini, $datafin);
    }

    function Total($dataini, $datafin) {
        $connection = new Connection();
        $conn = $connection->Connect();

        $fill = false;
        $this->SetFillColor(230,230,230);
        
        $sql = "SELECT receita, despesa, receita - despesa AS saldo FROM (SELECT SUM(valor) AS receita FROM itens ";
        $sql .= "WHERE data  BETWEEN '$dataini' AND '$datafin' AND tipo = 2) AS receita, (SELECT SUM(valor) AS despesa FROM itens  ";
        $sql .= "WHERE data  BETWEEN '$dataini' AND '$datafin' AND tipo = 1) AS despesa";

        $result = pg_query($conn, $sql);

        if (!$result) {
            return json_encode("Ocorreu um erro.", JSON_UNESCAPED_UNICODE);
        }

        while ($row = pg_fetch_row($result)) {
            $this->Ln(15);
            $this->SetX(10);

            $this->Cell(100, 20, utf8_decode("Receitas ") . $row[0], 1, 0, 'L', true);
            $this->Cell(100, 20, utf8_decode("Despesas ") . $row[1], 1, 0, 'L', true);
            $this->Cell(100, 20, utf8_decode("Saldo ") . $row[2], 1, 0, 'L', true);
            $this->Cell(270, 20, "", 1, 0, 'L', true);
        }
    }
}

$dataini = $_GET['dataini'];
$datafin = $_GET['datafin'];

$relatorioMensal = new RelatorioMensal('P', 'pt', 'A4');

$relatorioMensal->SetTitle(utf8_decode("Relatório Mensal"));

$relatorioMensal->SetAutoPageBreak(false, 15);

$relatorioMensal->AliasNbPages();

$relatorioMensal->AddPage();

$relatorioMensal->Body($dataini, $datafin);

$relatorioMensal->Output('I', utf8_decode("Relatório Mensal.pdf"));

?>
