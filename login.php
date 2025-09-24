<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="./style/style_login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.4.1/css/bootstrap.min.css">
  </head>
  <body>
    <?php
      if (isset($_GET['pesan'])) {
          if ($_GET['pesan'] == "gagal") {
              echo "<div class='alert bg-danger text-center text-light alert-message'>Username / Password Anda salah!</div>";
              header("refresh:1;url=login.php");
          } elseif ($_GET['pesan'] == 'login') {
              echo "<div class='alert bg-danger text-center text-light alert-message'>Silakan login dahulu!</div>";
              header("refresh:1;url=login.php");
          } elseif ($_GET['pesan'] == 'tidakAdaUser') {
              echo "<div class='alert bg-danger text-center text-light alert-message'>Tidak ada user seperti itu!</div>";
              header("refresh:1;url=login.php");
          }
      }
    ?>


<div class="container">
  <div class="row m-5 no-gutters shadow-lg">
    <div class="col-md-6 d-none d-md-block">
      <img src="./asset/laptop.jpg" class="img-fluid" style="min-height:100%;" />
    </div>
    <div class="col-md-6 bg-white p-5 login-box">
      <h4 class="pb-3">Login Form</h4>
      <div class="form-style">
        <form action="cek-login.php" method="post">
          <div class="form-group pb-3 user-box">
            <input type="email" name="email" required="">
            <label>Email</label>
          </div>
          <div class="form-group pb-3 user-box">
            <input type="password" name="password" required="" >
            <label>Password</label>
          </div>
          <div class="pb-2">
            <button type="submit" class="btn btn-dark w-100 font-weight-bold mt-2">Submit</button>
          </div>
        </form>
        <div class="pt-4 text-center">
          Berminat? <a href="input_login.php">Ayo Daftar</a>
        </div>
      </div>
    </div>
  </div>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
  </body>
</html>