<h1 class="mt-4">Daftar Buku</h1>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Penulis</th>
            <th>Penerbit</th>
        </tr>
    </thead>
    <tbody>
        <?php
        include "koneksi.php";
        $no = 1;
        // Mengambil data dari tabel buku
        $query = mysqli_query($koneksi, "SELECT * FROM buku");
        while ($data = mysqli_fetch_array($query)) {
        ?>
        <tr>
            <td><?php echo $no++; ?></td>
            <td><?php echo $data['judul']; ?></td>
            <td><?php echo $data['penulis']; ?></td>
            <td><?php echo $data['penerbit']; ?></td>
        </tr>
        <?php } ?>
    </tbody>
</table>