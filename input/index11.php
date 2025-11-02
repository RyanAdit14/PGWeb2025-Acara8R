<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
echo "Daftar Kecamatan Kabupaten Sleman";
//Koneksi ke database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "pgweb_7";

//Memuat Koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

//cek koneksi
if ($conn->connect_error){
    die("koneksi gagal". $conn->connect_error);
}
$sql = "SELECT * FROM data_kecamatan";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
echo "<table border='1px'><tr>
<th>kecamatan</th>
<th>luas</th>
<th>longitude</th>
<th>latitude</th>
<th>jumlah_penduduk</th>";

// output data of each row
while($row = $result->fetch_assoc()) {
echo "<tr><td>".$row["kecamatan"]."</td>
<td>".$row["luas"]."</td>
<td align='right'>".$row["longitude"]."</td>
<td align='right'>".$row["latitude"]."</td>
<td align='right'>".$row["jumlah_penduduk"]."</td></tr>";
}
echo "</table>";
} else {
echo "0 results";
}
$conn->close();
?>
</body>
</html>