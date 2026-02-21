<?php
if (isset($_POST['alas']) && isset($_POST['tinggi'])) {
    $alas = $_POST['alas'];
    $tinggi = $_POST['tinggi'];
    $luas = 0.5 * $alas * $tinggi;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Luas Segitiga - POST</title>
</head>
<body>

<h3>Hitung Luas Segitiga (POST)</h3>

<form method="post">
    Alas: <input type="number" name="alas" required><br><br>
    Tinggi: <input type="number" name="tinggi" required><br><br>
    <button type="submit">Hitung</button>
</form>

<?php
if (isset($luas)) {
    echo "Luas Segitiga = $luas";
}
?>

</body>
</html>

echo "# Tugas6" >> README.md
git init
git add .
git commit -m "first commit"
git branch -M main
git remote add origin git@github.com:Zamboit/Tugas6.git
git push -u origin main