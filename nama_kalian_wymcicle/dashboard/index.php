<?php

require_once "../storage/data_sepeda.php";

// print_r($data_sepeda);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr"
        crossorigin="anonymous">
    <link rel="stylesheet" href="../dataTables.dataTables.css">
</head>

<body>
    <?php include "../includes/header.php" ?>

    <div class="container">

        <div class="row mt-5 mb-5">
            <div class="col-lg-3">
                <div class="card bg-success text-light">
                    <div class="card-body">
                        <h5 class="card-title">Total Sepeda</h5>
                        <h2 class="pb-3"><?php echo count($data_sepeda); ?></h2>
                        <a href="#" class="btn btn-light fw-bold">Lihat Detail</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="card text-bg-danger">
                    <div class="card-body">
                        <h5 class="card-title">Total Kategori</h5>
                        <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                        <a href="./kategori.php" class="btn btn-light fw-bold">Lihat Detail</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="card text-bg-warning">
                    <div class="card-body">
                        <h5 class="card-title">Total Penjual</h5>
                        <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                        <a href="./penjual.php" class="btn btn-light fw-bold">Lihat Detail</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="card">
                    <div class="card-body text-bg-secondary">
                        <h5 class="card-title">Special title treatment</h5>
                        <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                        <a href="#" class="btn btn-light fw-bold">Lihat Detail</a>
                    </div>
                </div>
            </div>

        </div>

        <div class="row">
            <div class="col-12 d-flex justify-content-between">
                <h2>Data Sepeda</h2>
                <button type="button" class="btn btn-success bi bi-plus-square-fill" data-bs-toggle="modal" data-bs-target="#exampleModalTambah">
                    Tambah
                </button>
                <!-- Modal update -->
                <div class="modal fade" id="exampleModalTambah" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Tambah Sepeda</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form>
                                    <div class="mb-3">
                                        <label for="exampleInputEmail1" class="form-label">Merek</label>
                                        <input type="text" class="form-control">
                                    </div>
                                    <div class="mb-3">
                                        <label for="exampleInputEmail1" class="form-label">Tipe</label>
                                        <input type="text"  class="form-control">
                                    </div>
                                    <div class="mb-3">
                                        <label for="exampleInputEmail1" class="form-label">Harga</label>
                                        <input type="number" class="form-control">
                                    </div>
                                    <div class="mb-3">
                                        <label for="exampleInputEmail1" class="form-label">Deskripsi</label>
                                        <textarea name="deskripsi" class="form-control" id=""></textarea>
                                    </div>
                                </form>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Gajadi</button>
                                <button type="button" class="btn btn-success">Tambah</button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <table id="tableSepeda" class="display">
            <thead>
                <tr>
                    <th>id</th>
                    <th>merek</th>
                    <th>tipe</th>
                    <th>harga</th>
                    <th>gambar</th>
                    <th>deskripsi</th>
                    <th>aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($data_sepeda as $sepeda): ?>
                    <tr>
                        <td><?php echo $sepeda['id'] ?></td>
                        <td><?php echo $sepeda['merek'] ?></td>
                        <td><?php echo $sepeda['model'] ?></td>
                        <td><?php echo "Rp." . $sepeda["harga"] ?></td>
                        <td>-</td>
                        <td><?php echo $sepeda['deskripsi'] ?></td>
                        <td>
                            <div class="d-flex gap-3">
                                <!-- Button trigger modal delete -->
                                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#exampleModal<?php echo $sepeda['id'] ?>">
                                    <i class="bi bi-trash" style="padding-left: 10px; padding-right: 10px;"></i>
                                </button>

                                <!-- Modal delete -->
                                <div class="modal fade" id="exampleModal<?php echo $sepeda['id'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5" id="exampleModalLabel">Delete data <?php echo $sepeda['merek'] ?></h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Apakah anda yakin ingin menghapus data <?php echo $sepeda['merek'] ?></p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Gajadi</button>
                                                <button type="button" class="btn btn-danger">Hapus</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Button trigger modal update -->
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModalUpdate<?php echo $sepeda['id'] ?>">
                                    <i class="bi bi-pencil-square" style="padding-left: 10px; padding-right: 10px;"></i>
                                </button>

                                <!-- Modal update -->
                                <div class="modal fade" id="exampleModalUpdate<?php echo $sepeda['id'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5" id="exampleModalLabel">Update data <?php echo $sepeda['merek'] ?></h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form>
                                                    <div class="mb-3">
                                                        <label for="exampleInputEmail1" class="form-label">Merek</label>
                                                        <input type="text" value="<?php echo $sepeda['merek'] ?>" class="form-control">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="exampleInputEmail1" class="form-label">Tipe</label>
                                                        <input type="text" value="<?php echo $sepeda['model'] ?>" class="form-control">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="exampleInputEmail1" class="form-label">Harga</label>
                                                        <input type="number" value="<?php echo $sepeda['harga'] ?>" class="form-control">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="exampleInputEmail1" class="form-label">Deskripsi</label>
                                                        <textarea name="deskripsi" class="form-control" id=""><?php echo $sepeda['deskripsi'] ?></textarea>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Gajadi</button>
                                                <button type="button" class="btn btn-primary">Update</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>


    <script src="../jquery-3.7.1.js"></script>
    <script src="../dataTables.js"></script>

    <script>
        new DataTable("#tableSepeda");
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>

</html>