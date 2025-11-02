<?php
    require_once(__DIR__ . "/connects.php");

    $id=$_GET["id"];

    $sql = "SELECT nim,nama,jenis_kelamin FROM mahasiswa WHERE id = $id";
    $result = mysqli_query($conn, $sql);

    $row = $result->fetch_assoc();

?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Update Mahasiswa</title>
    <link href='https://cdn.boxicons.com/fonts/basic/boxicons.min.css' rel='stylesheet'>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        *{
            padding: 0;
            margin: 0;
            /* box-sizing: border-box; */
        }
        nav{
            background-color: #2a2f33;
            height: 60px;
            padding: 0 200px;
        }
        a{
            text-decoration: none;
        }
        .topnavbar{
            display: flex;
            align-items: center;
        }
        
        
        .title a{
            color: white;
            margin: 0 20px 0 10px;
            font-size: 16px;
        }

        .page{
            display: flex;
            align-items: center;
            
        }
        .page a{
            margin: 0 10px;
            color: #808288;
            align-items: center;
            font-size: 14px;
        }
        .page a.active{
            color: #f1f3f9;
        }
        .formmenu{
            /* background-color: #808288; */
            padding: 30px 200px 20px 200px;
            /* margin: 0 auto;
            text-align: center; */
        }
        .searchmenu{
            width: 100%;
            margin-bottom: 20px;
        }
        .table{
            font-size: 12px;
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
                <a href="readmhs.php" class="pages">Home</a>
                <a href="createmhs.php" class="pages">Tambah Mahasiswa</a>
        </div>
    </nav>
    <div class="formmenu">
            <h4>Update Mahasiswa</h4>
            <form action="updatepage.php?id=<?= $id ?>" method="post">
                <div class="mb-3">
                  <h6>NIM</h6>
                  <input required type="number" class="form-control" id="exampleInputNumber" aria-describedby="exampleInputNumber" name="nim" autocomplete="off" placeholder="<?=  $row['nim']?>">
                </div>
                <div class="mb-3">
                  <h6>Nama</h6>
                  <input required type="text" class="form-control" id="exampleInputPassword1" name="nama" autocomplete="off" placeholder="<?=  $row['nama']?>">
                </div>
                <h6>Jenis Kelamin</h6>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="jeniskelamin" value="Laki-laki" <?= ($row['jenis_kelamin'] == 'Laki-laki') ? 'checked' : '' ?>>
                    <label class="form-check-label" for="radioDefault1">
                      Laki-laki
                    </label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="jeniskelamin" value="Perempuan" <?= ($row['jenis_kelamin']=='Perempuan')? 'checked' : '' ?>>
                    <label class="form-check-label" for="radioDefault2">
                      Perempuan
                    </label>
                  </div>
                <button type="submit" class="btn btn-primary" style="margin-top: 15px;">Update</button>
              </form>

    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        
</body>
</html>