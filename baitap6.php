<html>
<head>
    <title>Bai 6: Ket qua hoc tap</title>
</head>
<body>
<?php
$dtb = "";
$ketqua = "";
$xeploai = "";

if (isset($_POST["btnXem"])) {
    $hk1 = $_POST["hk1"];
    $hk2 = $_POST["hk2"];

    $dtb = ($hk1 + $hk2 * 2) / 3;

    if ($dtb >= 5) {
        $ketqua = "Duoc len lop";
    } else {
        $ketqua = "O lai lop";
    }

    if ($dtb >= 8) {
        $xeploai = "Gioi";
    } elseif ($dtb >= 6.5) {
        $xeploai = "Kha";
    } elseif ($dtb >= 5) {
        $xeploai = "Trung binh";
    } else {
        $xeploai = "Yeu";
    }
}
?>
<h2>KET QUA HOC TAP</h2>
<form method="POST">
    Diem HK1: <input type="text" name="hk1"><br><br>
    Diem HK2: <input type="text" name="hk2"><br><br>
    Diem TB: <input type="text" value="<?php echo $dtb; ?>"><br><br>
    Ket qua: <input type="text" value="<?php echo $ketqua; ?>"><br><br>
    Xep loai: <input type="text" value="<?php echo $xeploai; ?>"><br><br>
    <input type="submit" name="btnXem" value="Xem ket qua">
</form>
</body>
</html>