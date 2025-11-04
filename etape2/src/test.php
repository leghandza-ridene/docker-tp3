<?php
    // Connexion avec base de données précisée
    $mysqli = new mysqli('data', 'monuser', 'password', 'mabase');
    if (mysqli_connect_errno()) {
        printf("Connect failed: %s\n", mysqli_connect_error());
        exit();
    }

    // Insertion (pas de $result ici)
	if ($mysqli->query("INSERT INTO matable (compteur) SELECT count(*)+1 FROM matable;") === TRUE) {
	    printf("Count updated<br />");
	} else {
        printf("Insert failed: %s<br />", $mysqli->error);
    }

    // Sélection et affichage
	if ($result = $mysqli->query("SELECT * FROM matable")) {
	    printf("Count : %d<br />", $result->num_rows);
	    $result->close();
	} else {
        printf("Select failed: %s<br />", $mysqli->error);
    }

    $mysqli->close();
?>

