<div class="card-body">
    Total Buku: 
    <?php 
    include "koneksi.php";
    $count = mysqli_query($koneksi, "SELECT * FROM buku");
    echo mysqli_num_rows($count); 
    ?>
</div>