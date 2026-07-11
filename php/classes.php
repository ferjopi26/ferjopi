<?php

require_once("connection.php");

class Classes extends Connection {

    function GetClasses() {
        $sql = "SELECT idclasse, classe FROM classes ORDER BY classe";

        $conn = $this->Connect();

        $result = pg_query($conn, $sql);

        if (!$result) {
            return json_encode("Ocorreu um erro.", JSON_UNESCAPED_UNICODE);
        }
        
        $res = array();
        
        while ($row = pg_fetch_row($result)) {
            $temp = array();

            $temp['idclasse'] = $row[0];
            $temp['classe'] = $row[1];
            
            array_push($res, $temp);
        }

        return json_encode($res, JSON_UNESCAPED_UNICODE);
    }

}

if ($_SERVER["REQUEST_METHOD"] == "GET"){
    $classes = new Classes();
    print_r( $classes->GetClasses());
}

?>
