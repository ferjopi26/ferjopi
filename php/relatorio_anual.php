<?php

require_once('fpdf.php');
require_once('connection.php');

class RelatorioAnual extends FPDF {
    public $mes = array("Janeiro", "Fevereiro", "Março", "Abril", "Maio", "Junho", "Julho", "Agosto", "Setembro", "Outubro", "Novembro", "Dezembro");
	public $ano;
	
    function Connect()
    {
        $connection = new Connection();
        $this->db = $connection.Connect();
    }

	function SetData($data) {
		$this->ano = ($data);
	}
	
	function Header() {
		$this->SetFont('Arial','',15);

		$this->Image("../img/documento.png", 800, 10);
		
		$this->Cell(750, 10, utf8_decode("Relatório Anual ") . $_GET['ano'], 0, 1, 'L');
		$this->Line(30, $this->GetY() + 10, 830, $this->GetY() + 10);
		
		$this->Ln(15);	
	}
	
	function Footer() {
		$this->AliasNbPages();
		date_default_timezone_set("America/Sao_Paulo");
		$this->SetFont('Arial','',8);
		
		$this->Line(30, 570, 830, 570);
		
		$this->SetXY(30, 580);
		$this->Cell(87, 0, utf8_decode('Gestão Financeira'), 0, 0, 'L');

		$this->SetXY(200, 580);
		$this->Cell(87, 0, utf8_decode('Relatório Anual ') . $_GET['ano'], 0, 0, 'L');

		$this->SetXY(400, 580);
		$this->Cell(80, 0, date ('d/m/Y H:i:s'), 0, 0, 'L');
		
		$this->SetXY(790, 580);
		$this->Cell(10, 0, utf8_decode('Página ') . $this->PageNo() . " de {nb}", 0, 0, 'R');
	}
	
	function Body($ano) {
        $connection = new Connection();
        $conn = $connection->Connect();

        $totalReceitas = 0;
		$totalDespesas = 0;
		$saldo = 0;
		$receitas = array();
		$despesas = array();
		$totalClasses = 0;
		$totalBancos = 0;
		
		$this->SetFillColor(240, 240, 240);
		
		$this->SetFont('Arial','B',10);
		
		$this->Cell(800, 20, utf8_decode('Relatório Mensal '), 1, 1, 'C', true);
			
		/* ****************************** Resumo Mensal **************************************** */
		$this->Cell(150, 20, '', 1, 0, 'C', true);
		
		/*------------- Receitas ---------------- */
		
		for ($i = 0; $i < 12; $i++) {
			$this->Cell(50, 20, utf8_decode($this->mes[$i]), 1, 0, 'C', true);
		}
		
		$this->Cell(50, 20, "Total", 1, 1, 'C', true);
		
		$this->Cell(150, 20, utf8_decode('Receitas'), 1, 0, 'L', true);
		
		for ($i = 1; $i <= 12; $i++) {
            $firstday = date("Y-m-d", mktime(0, 0, 0, $i,1 ,date("Y")));
			$lastday = date("Y-m-d", mktime(0, 0, 0, $i + 1,0,date("Y")));
			
			$sql = "SELECT SUM(valor) AS total FROM itens WHERE data BETWEEN '$firstday' AND '$lastday' AND tipo = 2";
			
            $result = pg_query($conn, $sql);

            if (!$result) {
                return json_encode("Ocorreu um erro.", JSON_UNESCAPED_UNICODE);
            }
            
            while ($row = pg_fetch_row($result)) {
                array_push($receitas, $row[0]);
                $this->Cell(50, 20, number_format($row[0], 2, '.', ''), 1, 0, 'R');
                $totalReceitas += $row[0];
            }
        }

		$this->Cell(50, 20, $totalReceitas, 1, 0, 'R');
		
		$this->Ln();
		
		/*------------- Receitas ---------------- */
		
		/*------------- Despesas ---------------- */
		
		$totalDespesas = 0;

		$this->Cell(150, 20, utf8_decode('Despesas'), 1, 0, 'L', true);
		
		for ($i = 1; $i <= 12; $i++) {
            $firstday = date("Y-m-d", mktime(0, 0, 0, $i,1 ,date("Y")));
			$lastday = date("Y-m-d", mktime(0, 0, 0, $i + 1,0,date("Y")));
			
			$sql = "SELECT SUM(valor) AS total FROM itens WHERE data BETWEEN '$firstday' AND '$lastday' AND tipo = 1";
			
            $result = pg_query($conn, $sql);

            if (!$result) {
                return json_encode("Ocorreu um erro.", JSON_UNESCAPED_UNICODE);
            }
            
            while ($row = pg_fetch_row($result)) {
                array_push($despesas, $row[0]);
                $this->Cell(50, 20, number_format($row[0], 2, '.', ''), 1, 0, 'R');
                $totalDespesas += $row[0];
            }
        }

		$this->Cell(50, 20, $totalDespesas, 1, 0, 'R');
		
		$this->Ln();
		
		/*------------- Despesas ---------------- */
		
		/*------------- Saldo ---------------- */
		
		$this->Cell(150, 20, utf8_decode('Saldo'), 1, 0, 'L', true);
		
		for ($i = 1; $i <= 12; $i++){
			$this->Cell(50, 20, number_format(($receitas[$i] - $despesas[$i]), 2, '.', ''), 1, 0, 'R');
		}
		
		$this->Cell(50, 20, number_format($totalReceitas - $totalDespesas, 2, '.', ''), 1, 0, 'R');
		
		$this->Ln();
		
		/*------------- Saldo ---------------- */
		
		/*------------- Classes ---------------- */
		
		$this->Cell(800, 20, utf8_decode('Classes'), 1, 1, 'C', true);
		
		$this->Cell(150, 20, '', 1, 0, 'C', true);

		for ($i = 0; $i < 12; $i++) {
			$this->Cell(50, 20, utf8_decode($this->mes[$i]), 1, 0, 'C', true);
		}

		$this->Cell(50, 20, "Total", 1, 1, 'C', true);

		$sql = "SELECT idclasse, classe FROM classes ORDER BY classe";

        $result = pg_query($conn, $sql);

        while ($row = pg_fetch_row($result)) {
            $classe = $row[0];
            $this->Cell(150, 20, utf8_decode($row[1]), 1, 0, 'L');

            for ($i = 1; $i <= 12; $i++) {
                $firstday = date("Y-m-d", mktime(0, 0, 0, $i,1 ,date("Y")));
                $lastday = date("Y-m-d", mktime(0, 0, 0, $i + 1,0,date("Y")));

                $sql = "SELECT SUM(valor) AS total FROM itens WHERE data BETWEEN '$firstday' AND '$lastday' AND classe = $classe";

                $res = pg_query($conn, $sql);

                while ($row = pg_fetch_row($res)) {
                    array_push($despesas, $row[0]);
                    $this->Cell(50, 20, number_format($row[0], 2, '.', ''), 1, 0, 'R');
                    $totalClasses += $row[0];
                }
            }

            $this->Cell(50, 20, number_format($totalClasses, 2, '.', '.'), 1, 0, 'R');
            $totalClasses = 0;
            $this->Ln();
        }
		/*------------- Classes ---------------- */
    }
}

$ano = $_GET['ano'];

$relatorioAnual = new RelatorioAnual('L', 'pt', 'A4');

$relatorioAnual->SetTitle(utf8_decode("Relatório Anual"));

$relatorioAnual->AliasNbPages();

$relatorioAnual->AddPage();

$relatorioAnual->Body($ano);

$relatorioAnual->Output('I', utf8_decode("Relatório Anual $ano.pdf"));

?>
