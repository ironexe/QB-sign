<?php




if (isset($_POST['log'])) {
    $nom = $_POST['log'];
}
if (isset($_POST['pswd'])) {
    $passwd = $_POST['pswd'];
}

if (isset($_POST['log'])) {
    $nom1 = $_POST['log'];
}
if (isset($_POST['pswd'])) {
    $passwd1 = $_POST['pswd'];
}

// Informations de connexion à la base de données
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "conn1";


// Connexion à la base de données
$conn = new mysqli($servername, $username, $password, $dbname);

// Vérification de la connexion
if ($conn->connect_error) {
    die("Erreur de connexion à la base de données : " . $conn->connect_error);
}



$sql_table1 = "SELECT * FROM admin WHERE logi = '$nom' AND passwd = '$passwd'";
$result_table1 = $conn->query($sql_table1);

// Requête pour vérifier le login dans la "table2"
$sql_table2 = "SELECT * FROM empl WHERE logi = '$nom' AND passwd = '$passwd'";
$result_table2 = $conn->query($sql_table2);

if ($result_table1->num_rows > 0) {
    header("Location: users1.PHP");
    exit();
} elseif ($result_table2->num_rows > 0) {
    
    header("Location: info.HTML");
    exit();
} else {
    header("Location: index.html");
    exit();
}
$conn->close();

?>
