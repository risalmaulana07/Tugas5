<!DOCTYPE html>
<html>
<head>
  <title>Luas Persegi Panjang (POST)</title>
</head>
<body>
  <h2>Menghitung Luas Persegi Panjang (POST)</h2>

  <form method="post" action="">
    Panjang: <input type="number" name="panjang" step="any" required><br><br>
    Lebar: <input type="number" name="lebar" step="any" required><br><br>
    <input type="submit" value="Hitung">
  </form>

  <?php
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $panjang = $_POST['panjang'];
      $lebar = $_POST['lebar'];
      $luas = $panjang * $lebar;
      echo "<h3>Hasil: Luas Persegi Panjang = $luas</h3>";
  }
  ?>
</body>
</html>
