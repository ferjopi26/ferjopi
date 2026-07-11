<?php

require_once("connection.php");

class Tipos extends Connection {

    function GetTipos() {
        $sql = "SELECT idtipo, tipo FROM tipos ORDER BY tipo";

        $conn = $this->Connect();

        $result = pg_query($conn, $sql);

        if (!$result) {
            return json_encode("Ocorreu um erro.", JSON_UNESCAPED_UNICODE);
        }
        
        $res = array();
        
        while ($row = pg_fetch_row($result)) {
            $temp = array();

            $temp['idtipo'] = $row[0];
            $temp['tipo'] = $row[1];
            
            array_push($res, $temp);
        }

        return json_encode($res, JSON_UNESCAPED_UNICODE);
    }
}

if ($_SERVER["REQUEST_METHOD"] == "GET"){
    $tipos = new Tipos();
    print_r( $tipos->GetTipos());
}

?>
