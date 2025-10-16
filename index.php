<!DOCTYPE html>
<html>
<head>
    <title>Formular simplu</title>
</head>
<body>
    <h2>Adaugă o persoană</h2>
    <form method="POST" action="">
        Nume: <input type="text" name="nume" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        <button type="submit" name="trimite">Salvează</button>
    </form>

    <?php
    // conectare la baza de date
    $conn = new mysqli("localhost", "root", "", "baza_test");

    if ($conn->connect_error) {
        die("Eroare conexiune: " . $conn->connect_error);
    }

    // dacă s-a trimis formularul
    if (isset($_POST['trimite'])) {
        $nume = $_POST['nume'];
        $email = $_POST['email'];
        $sql = "INSERT INTO persoane (nume, email) VALUES ('$nume', '$email')";
        if ($conn->query($sql) === TRUE) {
            echo "<p>Datele au fost salvate!</p>";
        } else {
            echo "Eroare: " . $conn->error;
        }
    }

    echo "<h3>Persoane în baza de date:</h3>";
    $rez = $conn->query("SELECT * FROM persoane");
    while($r = $rez->fetch_assoc()) {
        echo $r['id'] . " - " . $r['nume'] . " (" . $r['email'] . ")<br>";
    }

    $conn->close();
    ?>
</body>
</html>
