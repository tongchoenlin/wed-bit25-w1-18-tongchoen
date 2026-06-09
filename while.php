
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>สูตรคูณ</title>

<style>
    body {
        font-family: Tahoma, sans-serif;
        background: linear-gradient(135deg, #cfe9ff, #e6f4ff);
        margin: 0;
        padding: 0;
    }

    .box {
        width: 400px;
        margin: 80px auto;
        background: #ffffff;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        text-align: center;
    }

    h2 {
        color: #3498db;
    }

    input[type=number] {
        padding: 10px;
        width: 60%;
        border-radius: 8px;
        border: 1px solid #bcdffb;
        outline: none;
    }

    input[type=submit] {
        padding: 10px 15px;
        border: none;
        border-radius: 8px;
        background: #5dade2;
        color: #fff;
        cursor: pointer;
        transition: 0.3s;
    }

    input[type=submit]:hover {
        background: #3498db;
    }

    .result {
        margin-top: 15px;
        text-align: left;
        background: #f0f8ff;
        padding: 12px;
        border-radius: 8px;
        border-left: 5px solid #5dade2;
        line-height: 1.8;
    }
</style>

</head>
<body>

<div class="box">
<h2>📘 สูตรคูณ</h2>

<form method="GET">
<input type="number" name="num" placeholder="ใส่เลข" required>
<input type="submit" value="คำนวณ">
</form>
<?php

if(isset($_GET["num"])){
    $num = $_GET["num"];

    echo "<div class=\'result\'>";
    echo "<b>สูตรคูณแม่ $num</b><br>";

    $i = 1;
    while($i <= 12){
        echo "$num x $i = ".($num*$i)."<br>";
        $i++;
    }
    
    echo "</div>";
    echo '<br><a href="index.php">กลับไปยังหน้าเดิม (index)</a>';
}
?>


</div>

</body>
</html>
';