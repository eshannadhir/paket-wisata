<?php
include 'data.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>paket wisata</title>
    <style>
        /* Kartu produk agar isinya di tengah */
        .product-card {
            text-align: center;
            padding: 12px;
        }

        /* Mengatur gambar produk */
        .product-card img {
            width: 100%;
            /* Lebar penuh */
            height: 200px;
            /* Tinggi tetap */
            object-fit: cover;
            /* Gambar tidak gepeng */
            border-radius: 10px;
            /* Sudut membulat */
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <section id="produk">
            <h2 class="text-center mb-4">Destinasi Wisata</h2>

           <div class="ratio ratio-16x9 mb-4">
    <iframe 
    width="560" 
    height="315" 
    src="https://www.youtube.com/embed/Q-OWraAwJOE" 
    title="YouTube video player" 
    frameborder="0" 
    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
    allowfullscreen>
</iframe>

</div>

            <div class="row">
                <?php
                // Perulangan foreach untuk menampilkan semua PS
                // $indexarray = index array (0,1,2)
                // $nilai = isi data PS
                foreach ($wisata as $indexarray => $nilai) {
                    ?>
                    <div class="col-md-4 mb-4">
                        <div class="product-card">

                            <!-- Menampilkan gambar film -->
                            <img src="img/<?= htmlspecialchars($nilai[1]) ?>">


                            <!-- Menampilkan nama film -->
                            <h5 class="mt-2"><?= htmlspecialchars($nilai[0]) ?></h5>

                            <!-- Tombol pesan ke halaman pesan.php -->
                            <form method="POST" action="pesan.php" style="display:inline;">
                                <input type="hidden" name="film" value="<?= $nilai[0] ?>">
                                <button type="submit" class="btn btn-outline-secondary mt-2">Pesan</button>
                            </form>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </section>
    </div>

    <table class="table table-bordered table-striped mt-3">
        <thead class="table-dark text-center">
            <tr>
                <th>No</th>
                <th>Nama Wisata</th>
                <th>Harga</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="text-center">1</td>
                <td>Bali</td>
                <td class="text-center">1000000</td>
            </tr>
            <tr>
                <td class="text-center">2</td>
                <td>Lombok</td>
                <td class="text-center">2000000</td>
            </tr>
            <tr>
                <td class="text-center">3</td>
                <td>Raja Ampat</td>
                <td class="text-center">3000000</td>
            </tr>
        </tbody>
    </table>


    <!-- footer -->
    <footer class="bg-dark text-light mt-5 pt-4 pb-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h5>Destinasi Wisata</h5>
                    <p>
                        Rasakan pesona alam yang memeluk jiwa, di mana setiap sudutnya
                        menyimpan cerita dan keindahan yang tak terlupakan.
                    </p>
                </div>

                <div class="col-md-4 mb-3">
                    <h5>Alamat kantor</h5>
                    <p>
                        Jl. Contoh No. 123<br>
                        Kota Contoh, Indonesia
                    </p>
                </div>

                <div class="col-md-4 mb-3">
                    <h5>Kontak</h5>
                    <p>
                        📞 0812-3456-7890 <br>
                        📧 liburan@email.com
                    </p>
                </div>
            </div>

            <hr class="border-light">

            <div class="text-center">
                <small>© 2026 Pt Liburan.com All Rights Reserved.</small>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>