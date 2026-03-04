<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
$sub  = isset($_GET['sub']) ? $_GET['sub'] : '';

function hitungUmur($tgl_lahir) {
    $today = new DateTime();
    $birth = new DateTime($tgl_lahir);
    $diff = $today->diff($birth);
    return $diff->y;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>STS Pemrograman Web</title>
<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #0f2027, #203a43, #000000);
    color: white;
    text-align: center;
}

.wrapper {
    max-width: 900px;
    margin: 60px auto;
    padding: 40px;
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    box-shadow: 0 0 40px rgba(0, 170, 255, 0.2);
}

h1 {
    margin-bottom: 30px;
}

.btn {
    display: inline-block;
    padding: 12px 35px;
    margin: 10px;
    background: transparent;
    border: 2px solid #00bfff;
    color: #00bfff;
    text-decoration: none;
    border-radius: 30px;
    font-weight: bold;
    transition: 0.4s;
}

.btn:hover {
    background: #00bfff;
    color: black;
    box-shadow: 0 0 20px #00bfff, 0 0 40px #00bfff;
    transform: scale(1.08);
}

input {
    padding: 10px;
    margin: 8px;
    border-radius: 10px;
    border: none;
    width: 70%;
}

.gallery {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 20px;
}

.gallery img {
    width: 250px;
    border-radius: 15px;
    transition: 0.4s;
    box-shadow: 0 0 15px rgba(0,191,255,0.3);
}

.gallery img:hover {
    transform: scale(1.08);
    box-shadow: 0 0 25px #00bfff, 0 0 50px #00bfff;
}

.back {
    margin-top: 30px;
}
</style>
</head>
<body>

<div class="wrapper">

<?php

if ($page == 'home') {
    echo "<h1>STS PEMROGRAMAN WEB</h1>";
    echo "<a class='btn' href='?page=biodata'>Form Biodata</a>";
    echo "<a class='btn' href='?page=xampp'>XAMPP</a>";
    echo "<a class='btn' href='?page=laragon'>Laragon</a>";
}

elseif ($page == 'biodata') {

    echo "<h1>Form Biodata</h1>";

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nama = $_POST['nama'];
        $kelas = $_POST['kelas'];
        $alamat = $_POST['alamat'];
        $tgl = $_POST['tgl_lahir'];
        $umur = hitungUmur($tgl);

        echo "<h3>Hasil Biodata:</h3>";
        echo "Nama: $nama <br>";
        echo "Kelas: $kelas <br>";
        echo "Alamat: $alamat <br>";
        echo "Umur: $umur tahun <br><br>";
    }

    echo "
    <form method='POST'>
        <input type='text' name='nama' placeholder='Nama' required><br>
        <input type='text' name='kelas' placeholder='Kelas' required><br>
        <input type='text' name='alamat' placeholder='Alamat' required><br>
        <input type='date' name='tgl_lahir' required><br>
        <input class='btn' type='submit' value='Save'>
    </form>
    ";

    echo "<div class='back'>
            <a class='btn' href='?page=home'>Go Back</a>
          </div>";
}

elseif ($page == 'xampp') {

    if ($sub == '') {
        echo "<h1> XAMPP PAGE </h1>";
        echo "<a class='btn' href='?page=xampp&sub=tampilan'>Output</a>";
        echo "<a class='btn' href='?page=xampp&sub=coding'>Code</a>";
    }

    elseif ($sub == 'tampilan') {
        echo "<h1>TAMPILAN XAMPP</h1>";
        echo "<div class='gallery'>
                <img src='images/serverxampp.png'>
                <img src='images/strukturxampp.png'>
                <img src='images/biodata.png'>
                <img src='images/biodata1.png'>
              </div>";
    }

    elseif ($sub == 'coding') {
        echo "<h1>XAMPP Code</h1>";
        echo "<div class='gallery'>
                <img src='images/xampp1.png'>
                <img src='images/xampp2.png'>
                <img src='images/xampp3.png'>
                <img src='images/xampp4.png'>
                <img src='images/xampp5.png'>
                <img src='images/xampp6.png'>
              </div>";
    }

    echo "<div class='back'>
            <a class='btn' href='?page=home'>Go Back</a>
          </div>";
}

elseif ($page == 'laragon') {

    if ($sub == '') {
        echo "<h1>LARAGON PAGE</h1>";
        echo "<a class='btn' href='?page=laragon&sub=tampilan'>Tampilan Server</a>";
        echo "<a class='btn' href='?page=laragon&sub=coding'>Coding</a>";
    }

    elseif ($sub == 'tampilan') {
        echo "<h1>TAMPILAN LARAGON</h1>";
        echo "<div class='gallery'>
                <img src='images/serverlaragon.png'>
                <img src='images/strukturlaragon.png'>
                <img src='images/biodata.png'>
                <img src='images/biodata1.png'>
              </div>";
    }

    elseif ($sub == 'coding') {
        echo "<h1>Laragon Code</h1>";
        echo "<div class='gallery'>
                <img src='images/laragon1.png'>
                <img src='images/laragon2.png'>
                <img src='images/laragon3.png'>
                <img src='images/laragon4.png'>
                <img src='images/laragon5.png'>
                <img src='images/laragon6.png'>
              </div>";
    }

    echo "<div class='back'>
            <a class='btn' href='?page=home'>Go Back</a>
          </div>";
}

?>

</div>
</body>
</html>