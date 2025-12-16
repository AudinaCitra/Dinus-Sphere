<?php
//memulai session atau melanjutkan session yang sudah ada
session_start();

//menyertakan code dari file koneksi
include "koneksi.php";

//check jika sudah ada user yang login arahkan ke halaman admin
if (isset($_SESSION['username'])) { 
	header("location:admin.php"); 
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST['user'];
  
  //menggunakan fungsi enkripsi md5 supaya sama dengan password  yang tersimpan di database
  $password = md5($_POST['pass']);

	//prepared statement
  $stmt = $conn->prepare("SELECT username 
                          FROM user 
                          WHERE username=? AND password=?");

	//parameter binding 
  $stmt->bind_param("ss", $username, $password);//username string dan password string
  
  //database executes the statement
  $stmt->execute();
  
  //menampung hasil eksekusi
  $hasil = $stmt->get_result();
  
  //mengambil baris dari hasil sebagai array asosiatif
  $row = $hasil->fetch_array(MYSQLI_ASSOC);

  //check apakah ada baris hasil data user yang cocok
  if (!empty($row)) {
    //jika ada, simpan variable username pada session
    $_SESSION['username'] = $row['username'];

    //mengalihkan ke halaman admin
    header("location:admin.php");
  } else {
	  //jika tidak ada (gagal), alihkan kembali ke halaman login
    header("location:login.php");
  }

	//menutup koneksi database
  $stmt->close();
  $conn->close();
} else {
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login | Dinus Sphere</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
      crossorigin="anonymous"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css"
    />
    <link rel="icon" href="img/logo.png" />
    <style>
      .dark-mode {
        background-color: #1a1a1a !important;
      }

      .dark-mode .card {
        background-color: #2c2c2c !important;
        color: white;
      }

      .dark-mode input {
        background-color: #3a3a3a !important;
        color: white !important;
        border: 1px solid #555 !important;
      }

      .dark-mode p,
      .dark-mode label,
      .dark-mode span {
        color: white !important;
      }

    </style>
  </head>

  <body class="bg-info-subtle">
    <button id="toggleDark" 
        class="btn btn-dark position-absolute m-3" 
        style="right:20px; top:20px;">
  
</button>

<div class="container mt-5 pt-5">
  <div class="row">
    <div class="col-12 col-sm-8 col-md-6 m-auto">
      <div class="card border-0 shadow rounded-5">
        <div class="card-body">
          <div class="text-center mb-3">
            <i class="bi bi-person-circle h1 display-4"></i>
                <p>Dinus Sphere</p>
                <hr />
              </div>

              <form action="" method="post">
                <input
                  type="text"
                  name="user"
                  class="form-control my-4 py-2 rounded-4"
                  placeholder="Username"
                />

                <input
                  type="password"
                  name="pass"
                  class="form-control my-4 py-2 rounded-4"
                  placeholder="Password"
                />

                <div class="text-center my-3 d-grid">
                  <button class="btn btn-danger rounded-4">Login</button>
                </div>
              </form>
              </div>
          </div>
        </div>
      </div>
    </div>

              <!-- NOTIFICATION BOX -->
             <?php
//set variable username dan password dummy
$username = "admin";
$password = "123456";


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    
    if($_POST['user'] == $username AND $_POST['pass'] == $password){

        
        echo '
        <div class="mt-4 p-3 text-center rounded-4" style="
            background:#d1f3e0;
            border:2px solid #8bd8a1;
            width:300px;
            margin:auto;
        ">
            <strong>user : '.$_POST['user'].'</strong> <br>
            <strong>pass : '.$_POST['pass'].'</strong> <br>
            <span class="text-success fw-bold">Username dan Password Benar</span>
        </div>
        ';

    } else {

        
        echo '
        <div class="mt-4 p-3 text-center rounded-4" style="
            background:#fff3cd;
            border:2px solid #f5c26b;
            width:300px;
            margin:auto;
        ">
            <strong>user : '.$_POST['user'].'</strong> <br>
            <strong>pass : '.$_POST['pass'].'</strong> <br>
            <span class="text-danger fw-bold">Username dan Password Salah</span>
        </div>
        ';
    }
}
?>
<script> const toggleBtn = document.getElementById("toggleDark");
toggleBtn.addEventListener("click", function () {
  document.body.classList.toggle("dark-mode");

  if (document.body.classList.contains("dark-mode")) {
    toggleBtn.innerHTML = "☀️";
    toggleBtn.classList.remove("btn-dark");
    toggleBtn.classList.add("btn-light");
  } else {
    toggleBtn.innerHTML = "🌙";
    toggleBtn.classList.remove("btn-light");
    toggleBtn.classList.add("btn-dark");
  }
});
</script>
<script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
    ></script>
  </body>
</html>
<?php
}
?>