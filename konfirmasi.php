<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pendaftaran</title>
    <link rel="stylesheet" href="./style/konfirmasi.css">
</head>
<body>
    <section class="container">
        <header>Silahkan Cek Kembali Data Anda</header>
        <form class="form" action="proses.php">
            <div class="input-box">
                <label>Nama</label>
                <input type="text" name="nama" value="<?php echo isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : ''; ?>" disabled>
            </div>
            <div class="column">
                <div class="input-box">
                    <label>Nomor Hp</label>
                    <input type="telephone" name="no_hp" value="<?php echo isset($_POST['no_hp']) ? htmlspecialchars($_POST['no_hp']) : ''; ?>" disabled>
                </div>
                <div class="input-box">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="<?php echo isset($_POST['tanggal_lahir']) ? htmlspecialchars($_POST['tanggal_lahir']) : ''; ?>" disabled>
                </div>
            </div>
            <div class="input-box">
                <label>Jenis Kelamin</label>
                <input type="text" name="jenkel" value="<?php echo isset($_POST['jenkel']) ? htmlspecialchars($_POST['jenkel']) : ''; ?>" disabled>
            </div>
            <div class="input-box address">
                <label>Alamat</label>
                <input type="text" name="alamat" value="<?php echo isset($_POST['alamat']) ? htmlspecialchars($_POST['alamat']) : ''; ?>" disabled>
            </div>
            <div class="input-box">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" disabled>
            </div>
            <div class="input-box">
                <label>Password</label>
                <input type="password" name="password" value="<?php echo isset($_POST['password']) ? htmlspecialchars($_POST['password']) : ''; ?>" disabled>
            </div>

            <input type="hidden" name="nama" value="<?php echo $_POST['nama']; ?>">
            <input type="hidden" name="jenkel" value="<?php echo $_POST['jenkel']; ?>">
            <input type="hidden" name="tanggal_lahir" value="<?php echo $_POST['tanggal_lahir']; ?>">
            <input type="hidden" name="nama_jurusan" value="<?php echo $_POST['nama_jurusan']; ?>">
            <input type="hidden" name="alamat" value="<?php echo $_POST['alamat']; ?>">
            <input type="hidden" name="no_hp" value="<?php echo $_POST['no_hp']; ?>">
            <input type="hidden" name="email" value="<?php echo $_POST['email']; ?>">
            <input type="hidden" name="no_hp" value="<?php echo $_POST['password']; ?>">

            <div class="btn-container" onclick="enableInputs()">
                <button type="button" class="button">
                    <span class="button-content">Perbaiki</span>
                </button>
                <button type="submit" class="button">
                    <span class="button-content">Kirim</span>
                </button>
            </div>
        </form> 
    </section>
    <script src="script.js"></script>
</body>
</html>