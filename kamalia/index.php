<?php 
//koneksi ke database
//host:localhost
//username:root
//password:(kosong)
// database:warkop
$conn = mysqli_connect("localhost", "root", "", "warkop");

//MENGAMBIL DATA DARI TABEL kopi
$result = mysqli_query($conn,"SELECT * FROM kopi");
var_dump($result);
echo "<hr>";
//mysqli_fetch ada beberapa jenis 
//mysqli_fetch_row() //mengembalikan array numerik
//mysqli_fetch_assoc() //mengembalikan array associative

while ($kopi = mysqli_fetch_assoc($result)){
  var_dump($kopi);
}
?>


<!DOCTYPE html>     
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>list kopi</title>
</head>
<body>
    <h1>Menu Kopi</h1>
    <table border="1">
        <tr>
            <th>No.</th>
            <th>Nama Kopi</th>
            <th>harga</th>
        </tr>
        <tr> 
        <td>NO.</td>
        <td>NAMA KOPI</td>
        <td>HARGA</td>
        </tr>
        <?php while ($kopi = mysqli_fetch_assoc($result)) : ?>
        <tr> 
        <td>1</td>
        <td><?$kopi["nama"]; ?></td>   
        <td><?php echo $kopi["harga"]; ?></td>
        </tr>   
        <?php endwhile; ?>
        
    </table>
</body>
</html>
