<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="./style/style_input_login.css">
  </head>
  <body>
<center>
    <div class="container">
        <div class="login-box">
            <h3>Silahkan Isi Email dan Password Untuk Membuat Akun</h3>
            <br>
            <form action="input_diri.php" method="post" enctype="multipart/form-data">
              <div class="user-box">
                <input type="email" name="email" id="email" required>
                <label>Email</label>
              </div>

              <div class="user-box">
                <input type="password" name="password" id="password" required>
                <label>Password</label>
              </div>

              <div class="btn-conteiner" onclick="validateForm4()">
                <button type="submit" class="button">
                  <span class="button-content">Daftar</span>
                </button>
              </div>
            </form>
        </div>
    </div>
</center>

    <script src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
  </body>
</html>