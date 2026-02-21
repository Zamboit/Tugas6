<?php
if (isset($_GET['sisi'])) {
    $sisi = $_GET['sisi'];
    $luas = $sisi * $sisi;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Luas Persegi - GET</title>
</head>
<body>

<h3>Hitung Luas Persegi (GET)</h3>

<form method="get">
    Sisi: <input type="number" name="sisi" required>
    <button type="submit">Hitung</button>
</form>

<?php
if (isset($luas)) {
    echo "Luas Persegi = $luas";
}
?>

</body>
</html>