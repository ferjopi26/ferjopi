<?php

class Connection {

    function Connect() {
        $conn = pg_connect("host=localhost port=5432 dbname=ferjopi user=fernando password=ferjopi26");
        if (!$conn) {
            echo "Ocorreu um erro.\n";
            exit;
        }
        return $conn;
    }

}

/*
https://stackhowto.com/connect-to-a-postgresql-database-with-php-pdo/
*/
?>
