<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    //code php viết ở đây
    echo "hello world";

    // Biến khai báo bằng dấu $
    $hoTen = " Bui Tuan Anh";
    $tuoi = 20;

    // nối chuỗi
    echo $hoTen . " " . $tuoi . " tuổi";

    // = - * / %
    $soThuNhat = 10;
    $soThuHai = 5;
    $tong = $soThuNhat + $soThuHai;
    echo $tong;

    // += -= *= %=
    $soThuNhat += $soThuHai;
    echo $soThuNhat;

    $diem = 7;
    if($diem < 4){
        echo "F";
    }
    elseif($diem >= 4 && $diem < 5){
        echo "D";
    }
    elseif($diem >= 5 && $diem < 6){
        echo "C";
    }
    elseif($diem >= 6 && $diem < 7){
        echo "B";
    }
    elseif($diem >= 7 && $diem < 8){
        echo "B+";
    }

    //switch case
    $color = "red";
    switch ($color){
        case "red":
            echo "<br>";
            echo "red";
            break;
        case "blue":
            echo "<br>";
            echo "blue";
            break;
        default:
            echo "<br>";
            echo "no color";
    }

    //for
    for($i = 0; $i < 10; $i++){
        echo $i . "<br>";
    }

    //1.Session
    session_start();
    $_SESSION['name'] = "User";

    echo "Session Name: " . $_SESSION['name'];

    //2.Cookie
    $cookieName = "User";
    $cookieValue = "Ngoc Anh";

    setcookie($cookieName, $cookieValue, time() + 86400, "/");
    if(isset($_COOKIE[$cookieName])){
        echo " cookie đã tồn tại";
    }
    else{
        echo "cookie chưa tồn tại";
    }
    ?>
</body>
</html>