<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      font-family: 'Arial', sans-serif;
      background: linear-gradient(to bottom, #007bff, #ffffff);
      margin: 0;
      padding: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
    }

    .container {
      text-align: center;
      background-color: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    h1 {
      color: #333;
    }

    .options {
      display: flex;
      justify-content: space-around;
      margin-top: 20px;
    }

    a {
      text-decoration: none;
      color: #007bff;
      font-weight: bold;
      padding: 10px 20px;
      border: 2px solid #007bff;
      border-radius: 5px;
      transition: background-color 0.3s, color 0.3s;
    }

    a:hover {
      background-color: #007bff;
      color: #fff;
    }
  </style>
  <title>Pilihan Pendidikan</title>
</head>

<body>
  <div class="container">
    <h1>Silakan Pilih Jenjang Pendidikan</h1>
    <div class="options">
      <a href="TK\index.php">TK</a>
      <a href="SD/index.php">SD</a>
      <a href="SMP/index.php">SMP</a>
      <a href="SMA/index.php">SMA</a>
      <a href="SMK/index.php">SMK</a>
      <a href="SMK 2\index.php">SMK 2</a>
    </div>
  </div>
</body>

</html>