<html>
<head>
    <title>Bai 5: Chao theo gio</title>
</head>
<body>
<?php
$loichao = "";
$gioNhap = "";

if (isset($_POST["btnChao"])) {
    $gioNhap = $_POST["txtgio"];
    $parts = explode(":", $gioNhap);
    $gio = intval($parts[0]); 

    if ($gio >= 0 && $gio < 13) {
        $loichao = "Chao buoi sang!";
    } elseif ($gio >= 13 && $gio <= 18) {
        $loichao = "Chao buoi chieu!";
    } elseif ($gio > 18 && $gio <= 24) {
        $loichao = "Chao buoi toi!";
    } else {
        $loichao = "Gio khong hop le (0 - 24).";
    }
}
?>
<h2 style="color:blue; text-align:center;">CHAO THEO GIO</h2>
<form method="POST" action="">
    Nhap gio: 
    <input type="text" name="txtgio" value="<?php echo $gioNhap; ?>">
    <br><br>
    <?php echo $loichao; ?>
    <br><br>
    <input type="submit" name="btnChao" value="Chao">
</form>
</body>
</html>