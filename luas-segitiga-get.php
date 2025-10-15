<!DOCTYPE html>
<html>
<head>
  <title>Luas Segitiga (GET)</title>
</head>
<body>
  <h2>Menghitung Luas Segitiga (GET)</h2>

  <form method="get" action="">
    Alas: <input type="number" name="alas" step="any" required><br><br>
    Tinggi: <input type="number" name="tinggi" step="any" required><br><br>
    <input type="submit" value="Hitung">
  </form>

  <?php
  if (isset($_GET['alas']) && isset($_GET['tinggi'])) {
      $alas = $_GET['alas'];
      $tinggi = $_GET['tinggi'];
      $luas = 0.5 * $alas * $tinggi;
      echo "<h3>Hasil: Luas Segitiga = $luas</h3>";
  }
  ?>
</body>
</html>
