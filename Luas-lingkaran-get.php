<?php
if (isset($_GET['r'])) {
    $r = $_GET['r'];
    $luas = 3.14 * $r * $r;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Luas Lingkaran - GET</title>
</head>
<body>

<h3>Hitung Luas Lingkaran (GET)</h3>

<form method="get">
    Jari-jari: <input type="number" name="r" required>
    <button type="submit">Hitung</button>
</form>

<?php
if (isset($luas)) {
    echo "Luas Lingkaran = $luas";
}
?>

</body>
</html>