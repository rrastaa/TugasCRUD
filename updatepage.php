<?php
require_once(__DIR__ . "/connects.php");

$id = (int)$_GET["id"];
$nim = $_POST["nim"];
$nama = $_POST["nama"];
$jk = $_POST["jeniskelamin"];

$sql = "UPDATE mahasiswa SET nim = ? , nama = ? , jenis_kelamin = ? WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssi", $nim, $nama, $jk, $id);
$stmt->execute();

require_once(__DIR__ . "/connects.php");
$sql = "SELECT id,nim,nama,jenis_kelamin FROM mahasiswa";
$result = mysqli_query($conn, $sql);

// include("readmhs.php");

$search = isset($_GET["search"]) ? trim($_GET["search"]) : "";

if ($search === "") {
  $sql = "SELECT id, nim, nama, jenis_kelamin FROM mahasiswa";
  $result = $conn->query($sql);
} else {
  $sql = "SELECT id, nim, nama, jenis_kelamin FROM mahasiswa WHERE nama LIKE ? OR nim LIKE ?";
  $stmt = $conn->prepare($sql);

  $searchTerm = "%" . $search . "%";
  $stmt->bind_param("ss", $searchTerm, $searchTerm);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows === 0) {
    $sql = "SELECT id, nim, nama, jenis_kelamin FROM mahasiswa";
    $result = $conn->query($sql);
  }
}



?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Mahasiswa</title>
    <link href='https://cdn.boxicons.com/fonts/basic/boxicons.min.css' rel='stylesheet'>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        * {
            padding: 0;
            margin: 0;
            /* box-sizing: border-box; */
        }

        nav {
            background-color: #2a2f33;
            height: 60px;
            padding: 0 200px;
        }

        a {
            text-decoration: none;
            color: white;
        }

        .topnavbar {
            display: flex;
            align-items: center;
        }


        .title a {
            color: white;
            margin: 0 20px 0 10px;
            font-size: 16px;
        }

        .page {
            display: flex;
            align-items: center;

        }

        .page a {
            margin: 0 10px;
            color: #808288;
            align-items: center;
            font-size: 14px;
        }

        .page a.active {
            color: #f1f3f9;
        }

        .search {
            padding: 30px 200px 20px 200px;
        }

        .searchmenu {
            width: 100%;
            margin-bottom: 20px;
        }

        .table {
            font-size: 12px;
        }

        .btn {
            font-size: 12px;
        }

        .alert {
            /* transform: translateY(15px); */
            position: fixed;
            margin: 0;
            width: 100%;
            bottom: 0;
            transform: translateY(100%);
            transition: 0.5s ease-out;
        }

        .succeed {
            padding: 12px;
            background-color: rgb(4, 90, 220);
            bottom: 0;
            display: flex;
            align-items: center;
            border-radius: 10px;
        }

        .succeed p {
            font-size: 16px;
            margin: 0;
            color: white;
        }

        .succeed i {
            font-size: 26px;
            margin-right: 10px;
        }

        .alert.pop {
            transform: translateY(0);
            transition: 0.5s ease-out;
        }
    </style>
</head>

<body>
    <nav class="topnavbar">
        <div class="logo">
            <img src="logotg1.png" width="30px" alt="yoho">
        </div>
        <div class="title"><a href="">Speda</a></div>
        <div class="page">
            <a href="readmhs.php" class="pages active">Home</a>
            <a href="createmhs.php" class="pages">Tambah Mahasiswa</a>
        </div>
    </nav>

    <div class="search">
        <div class="searchmenu">
            <h4>Daftar Mahasiswa</h4>
            <div class="searchbox">
                <form action="readmhs.php" method="get">
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" placeholder="Cari Mahasiswa" name="search" autocomplete="off" aria-describedby="button-addon2">
                        <button class="btn btn-outline-secondary" type="submit" id="button-addon2">Cari</button>
                    </div>
                </form>
            </div>
        </div>
        <table class="table table-dark table-striped-columns">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">NIM</th>
                    <th scope="col">Nama</th>
                    <th scope="col">Jenis Kelamin</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <?php
                    $i = 1;
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td> " . $i . "</td>";
                            echo "<td> " . $row["nim"] . "</td>";
                            echo "<td> " . $row["nama"] . "</td>";
                            echo "<td> " . $row["jenis_kelamin"] . "</td>";
                            echo '<td style="text-align: center;">
                                      <a href="updatemhs.php?id=' . $row['id'] . '"><button type="button" href class="btn btn-primary" >Update</button></a>
                                      <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#' . $row['id'] . '">Delete</button>
                                  </td>';
                            echo "</tr>";
                            echo '
                              <form action="delete.php" method="post">
                                <div class="modal fade" id="' . $row['id'] . '" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                  <div class="modal-dialog">
                                    <div class="modal-content">
                                      <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="exampleModalLabel">Hapus Data</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                      </div>
                                      <div class="modal-body">
                                        Apakah Anda yakin menghapus mahasiswa?
                                      </div>
                                      <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <input type="hidden" name="id" value="' . $row['id'] . '">
                                        <button type="submit" class="btn btn-danger" >Hapus</button>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </form>
                            ';
                            $i++;
                        }
                    } else {
                        echo "<tr style='text-align: center; vertical-align: middle; height: 100px;'><td colspan='5'>Kosong</td></tr>";
                    }
                    ?>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="alert" id="pop">
        <div class="succeed">
            <i class='bx  bx-checks' style='color:#fefefe'></i>
            <p>Data Mahasiswa Berhasil Diperbarui!</p>
        </div>
    </div>


    <script>
        const pop = document.getElementById('pop');

        setTimeout(() => {
            pop.classList.add('pop')
        }, 50);
        setTimeout(() => {
            pop.classList.remove('pop')
        }, 3000);
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

</html>