<!DOCTYPE html>
<html>
<head>
  <title>Luas Persegi Panjang (GET)</title>
</head>
<body>
  <h2>Menghitung Luas Persegi Panjang (GET)</h2>

  <form method="get" action="">
    Panjang: <input type="number" name="panjang" step="any" required><br><br>
    Lebar: <input type="number" name="lebar" step="any" required><br><br>
    <input type="submit" value="Hitung">
  </form>

  <?php
  if (isset($_GET['panjang']) && isset($_GET['lebar'])) {
      $panjang = $_GET['panjang'];
      $lebar = $_GET['lebar'];
      $luas = $panjang * $lebar;
      echo "<h3>Hasil: Luas Persegi Panjang = $luas</h3>";
  }
  ?>
</body>
</html>
