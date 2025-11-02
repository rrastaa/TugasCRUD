<?php
    require_once(__DIR__ ."/connects.php");

    $nim = $_GET["nim"];
    $nama = $_GET["nama"];
    $jk = $_GET["jeniskelamin"];
    $date = date("Y-m-d H:i:s");

    $sql = "INSERT INTO mahasiswa (nim,nama,jenis_kelamin,created_at) VALUES (?,?,?,?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss",$nim,$nama,$jk,$date);

    if ($stmt->execute()) {
        
    }
    else {
        echo"Failed : ".$stmt->error;
    }
    $stmt->close();
    $conn->close();

?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Mahasiswa</title>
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
        .alert{
          /* transform: translateY(15px); */
          position: fixed;
          margin: 0;
          width: 100%;
          bottom: 0;
          transform: translateY(100%);
          transition: 0.5s ease-out;
        }
        .succeed{
          padding: 12px;
          background-color:rgb(4, 90, 220);
          bottom: 0;
          display: flex;
          align-items: center;
          border-radius: 10px;
        }
        .succeed p{
          font-size: 16px;
          margin: 0;
          color: white;
        }
        .succeed i{
          font-size: 26px;
          margin-right: 10px;
        }
        .alert.pop{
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
                <a href="readmhs.php" class="pages">Home</a>
                <a href="createmhs.php" class="pages active">Tambah Mahasiswa</a>
        </div>
    </nav>
    <div class="formmenu">
            <h4>Tambah Mahasiswa</h4>
            <form action="create.php" method="get">
                <div class="mb-3">
                  <h6>NIM</h6>
                  <input type="number" class="form-control" id="exampleInputNumber" aria-describedby="exampleInputNumber" name="nim" autocomplete="off">
                </div>
                <div class="mb-3">
                  <h6>Nama</h6>
                  <input type="text" class="form-control" id="exampleInputPassword1" name="nama" autocomplete="off">
                </div>
                <h6>Jenis Kelamin</h6>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="jeniskelamin" value="Laki-laki" checked>
                    <label class="form-check-label" for="radioDefault1">
                      Laki-laki
                    </label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="jeniskelamin" value="Perempuan">
                    <label class="form-check-label" for="radioDefault2">
                      Perempuan
                    </label>
                  </div>
                  
                <button type="submit" class="btn btn-primary" style="margin-top: 15px;">Submit</button>
              </form>

    </div>
    <div class="alert" id="pop">
      <div class="succeed">
        <i class='bx  bx-checks'  style='color:#fefefe'></i> 
        <p>Data Mahasiswa Berhasil Ditambahkan!</p>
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