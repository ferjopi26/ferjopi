<?php

require_once("connection.php");

class Itens extends Connection {

    function GetItens($params=array()) {
        $dataini = $params['dataini'];
        $datafin = $params['datafin'];
        $classe = $params['classe'];
        $tipo = $params['tipo'];

        $param_array = array($dataini, $datafin);

        $sql = "SELECT itens.iditem, TO_CHAR(itens.data, 'DD/MM/YYYY'), itens.item, itens.valor, itens.classe, itens.tipo, classes.classe, tipos.tipo ";
        $sql .= "FROM itens INNER JOIN classes ON itens.classe = classes.idclasse INNER JOIN tipos ON itens.tipo = tipos.idtipo ";
        $sql .= "WHERE itens.data BETWEEN $1 AND $2 ";

        if ($classe != "") {
            $sql .= "AND itens.classe = $3 ";
            array_push($param_array, $classe);
        }

        if ($tipo != "") {
            $sql .= "AND itens.tipo = $3 ";
            array_push($param_array, $tipo);
        }

        $sql .= "ORDER BY itens.data";
        
        $conn = $this->Connect();

        $result = pg_prepare($conn, "", $sql);
        $result = pg_execute($conn, "", $param_array);

        if (!$result) {
            return json_encode("Ocorreu um erro.", JSON_UNESCAPED_UNICODE);
        }
        
        $res = array();
        
        while ($row = pg_fetch_row($result)) {
            $temp = array();

            $temp['iditem'] = $row[0];
            $temp['data'] = $row[1];
            $temp['item'] = $row[2];
            $temp['valor'] = $row[3];
            $temp['idclasse'] = $row[4];
            $temp['idtipo'] = $row[5];
            $temp['classe'] = $row[6];
            $temp['tipo'] = $row[7];

            array_push($res, $temp);
        }

        $sql = "SELECT receitas, despesas, receitas - despesas AS saldo FROM (SELECT SUM(valor) AS receitas FROM itens WHERE data BETWEEN $1 AND $2 ";
        $sql .= "AND tipo = 2) AS receitas, (SELECT SUM(valor) AS despesas FROM itens WHERE data BETWEEN $3 AND $4 AND tipo = 1) AS despesas";

        $result = pg_prepare($conn, "", $sql);
        $result = pg_execute($conn, "", array($dataini, $datafin, $dataini, $datafin));

        if (!$result) {
            return json_encode("Ocorreu um erro.", JSON_UNESCAPED_UNICODE);
        }
        
        while ($row = pg_fetch_row($result)) {
            $data['receitas'] = $row[0];
            $data['despesas'] = $row[1];
            $data['saldo'] = $row[2];

            array_push($res, $data);
        }

        return json_encode($res, JSON_UNESCAPED_UNICODE);
    }

    function InsertItem($params) {
        $item = json_decode($params, true);
        
        $sql = "INSERT INTO itens(data, item, valor, classe, tipo) VALUES($1, $2, $3, $4, $5)";

        $conn = $this->Connect();

        $result = pg_prepare($conn, "", $sql);
        $result = pg_execute($conn, "", array($item['data'], $item['item'], $item['valor'], $item['classe'], $item['tipo']));

        if (!$result) {
            return json_encode(pg_last_error($db), JSON_UNESCAPED_UNICODE);
        }

        return json_encode("Inserido " . pg_affected_rows($result) . " registro em itens", JSON_UNESCAPED_UNICODE);
    }

    function UpdateItem($params) {
        $item = json_decode($params, true);
        
        $sql = "UPDATE itens SET data = $1, item = $2, valor = $3, classe = $4, tipo = $5 WHERE iditem = $6";

        $conn = $this->Connect();

        $result = pg_prepare($conn, "", $sql);
        $result = pg_execute($conn, "", array($item['data'], $item['item'], $item['valor'], $item['classe'], $item['tipo'], $item['iditem']));

        if (!$result) {
            return json_encode(pg_last_error($db), JSON_UNESCAPED_UNICODE);
        }

        return json_encode("Atualizado " . pg_affected_rows($result) . " registro em itens", JSON_UNESCAPED_UNICODE);
    }
}

if ($_SERVER["REQUEST_METHOD"] == "GET"){
    $itens = new Itens();
    print_r( $itens->GetItens($_GET));
}

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $params = file_get_contents('php://input');
    $item = new Itens();
    echo $item->InsertItem($params);
}

if ($_SERVER["REQUEST_METHOD"] == "PUT"){
    $params = file_get_contents('php://input');
    $item = new Itens();
    echo $item->UpdateItem($params);
}

?>
