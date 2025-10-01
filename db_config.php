db_config.php

<?php

$host = "localhost";

$port = "5432";

$dbname = "prac1sig3";

$user = "postgres";

$password = "p";

 

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password");

 

if (!$conn) {

    die("Error en la conexión con la base de datos.");

}

?>