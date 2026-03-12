<?php

// ==============================
// NAMESPACE DATABASE
// ==============================
namespace Database;

class Database {

    protected $conn;

    public function __construct(){

        $servername = "localhost";
        $username = "root";
        $password = "";
        $database = "film_db";

        $this->conn = new \mysqli($servername,$username,$password,$database);

        if ($this->conn->connect_error) {
            die("Koneksi gagal: " . $this->conn->connect_error);
        }
    }
}

// ==============================
// KEMBALI KE GLOBAL
// ==============================
namespace FilmApp;

use Database\Database;


// ==============================
// INTERFACE
// ==============================
interface FilmInterface {

    public function tambahFilm($judul,$genre,$tahun,$gambar);
    public function hapusFilm($id);
}


// ==============================
// CLASS FILM (INHERITANCE)
// ==============================
class Film extends Database implements FilmInterface {

    // PROPERTIES
    public $judul;
    public $genre;
    public $tahun_rilis;
    public $gambar;

    // TAMBAH FILM
    public function tambahFilm($judul,$genre,$tahun,$gambar){

        $sql = "INSERT INTO films (judul,genre,tahun_rilis,gambar)
        VALUES ('$judul','$genre','$tahun','$gambar')";

        return $this->conn->query($sql);
    }

    // HAPUS FILM
    public function hapusFilm($id){

        return $this->conn->query("DELETE FROM films WHERE id=$id");
    }

    // TAMPIL FILM
    public function tampilFilm(){

        return $this->conn->query("SELECT * FROM films");
    }

    // OVERLOADING (versi filter genre)
    public function tampilFilmByGenre($genre){

        return $this->conn->query("SELECT * FROM films WHERE genre='$genre'");
    }
}


// ==============================
// CLASS TURUNAN (POLYMORPHISM)
// ==============================
class FilmHoror extends Film {

    public function kategori(){

        return "Kategori Film Horor";
    }
}


// ==============================
// OBJECT
// ==============================
$film = new Film();


// ==============================
// TAMBAH DATA
// ==============================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add'])) {

    $judul = $_POST['judul'];
    $genre = $_POST['genre'];
    $tahun = $_POST['tahun_rilis'];

    $gambar = $_FILES['gambar']['name'];

    $nama_gambar = time() . "_" . $gambar;

    $target = "uploads/" . $nama_gambar;

    if(move_uploaded_file($_FILES['gambar']['tmp_name'],$target)){

        $film->tambahFilm($judul,$genre,$tahun,$nama_gambar);
    }

    header("Location: film.php");
    exit();
}


// ==============================
// HAPUS DATA
// ==============================
if(isset($_GET['delete'])){

    $film->hapusFilm($_GET['delete']);

    header("Location: film.php");
    exit();
}


// ==============================
// AMBIL DATA
// ==============================
$result = $film->tampilFilm();

?>

<!DOCTYPE html>
<html>
<head>
<title>CRUD Film OOP Namespace</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h2 class="mb-4">Kelola Data Film</h2>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label>Judul</label>
<input type="text" name="judul" class="form-control" required>
</div>

<div class="mb-3">
<label>Genre</label>
<input type="text" name="genre" class="form-control" required>
</div>

<div class="mb-3">
<label>Tahun Rilis</label>
<input type="number" name="tahun_rilis" class="form-control" required>
</div>

<div class="mb-3">
<label>Gambar</label>
<input type="file" name="gambar" class="form-control" required>
</div>

<button type="submit" name="add" class="btn btn-primary">
Tambah Film
</button>

</form>

<hr>

<h3>Daftar Film</h3>

<table class="table table-bordered">

<tr>
<th>Gambar</th>
<th>Judul</th>
<th>Genre</th>
<th>Tahun</th>
<th>Aksi</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>

<td>

<?php
if($row['gambar'] != "" && file_exists("uploads/".$row['gambar'])){
?>

<img src="uploads/<?php echo $row['gambar']; ?>" width="120">

<?php } else { echo "Tidak ada gambar"; } ?>

</td>

<td><?php echo $row['judul']; ?></td>
<td><?php echo $row['genre']; ?></td>
<td><?php echo $row['tahun_rilis']; ?></td>

<td>
<a href="film.php?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">
Hapus
</a>
</td>

</tr>

<?php } ?>

</table>

</body>
</html>