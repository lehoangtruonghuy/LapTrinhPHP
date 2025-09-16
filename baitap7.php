<html>
<head>
    <title>Bai Tap 7 - Tim thu trong tuan</title>
</head>
<body>
<?php
$kq = "";
if(isset($_POST["bttim"]))
{
    $ngay = $_POST["txtngay"];
    $thang = $_POST["txtthang"];
    $nam = $_POST["txtnam"];

    // doi sang so julian
    $jd = cal_to_jd(CAL_GREGORIAN, $thang, $ngay, $nam);
    $day = jddayofweek($jd,0); // 0 = CN, 1 = Thu 2, ...

    switch($day)
    {
        case 0: $thu = "Chu Nhat"; break;
        case 1: $thu = "Thu Hai"; break;
        case 2: $thu = "Thu Ba"; break;
        case 3: $thu = "Thu Tu"; break;
        case 4: $thu = "Thu Nam"; break;
        case 5: $thu = "Thu Sau"; break;
        case 6: $thu = "Thu Bay"; break;
        default: $thu = "Khong xac dinh";
    }

    $kq = "Ngay $ngay/$thang/$nam la $thu";
}
?>
<form method="POST">
    Ngay <input type="text" name="txtngay"><br>
    Thang <input type="text" name="txtthang"><br>
    Nam <input type="text" name="txtnam"><br>
    Ket Qua <input type="text" name="txtkq" value="<?php echo $kq; ?>" size="40" readonly><br>
    <input type="submit" name="bttim" value="Tim thu trong tuan">
</form>
</body>
</html>
