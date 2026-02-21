<?php
if (
    isset($_POST['p']) &&
    isset($_POST['l']) &&
    isset($_POST['t'])
) {
    $p = $_POST['p'];
    $l = $_POST['l'];
    $t = $_POST['t'];

    $volume = $p * $l * $t;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Volume Balok - POST</title>
</head>
<body>

<h3>Hitung Volume Balok (POST)</h3>

<form method="post">
    Panjang: <input type="number" name="p" required><br><br>
    Lebar: <input type="number" name="l" required><br><br>
    Tinggi: <input type="number" name="t" required><br><br>
    <button type="submit">Hitung</button>
</form>

<?php
if (isset($volume)) {
    echo "Volume Balok = $volume";
}
?>

</body>
</html>