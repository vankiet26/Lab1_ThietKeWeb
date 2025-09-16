<?php
    // su dung bien de luu tru gia tri
    $fullname = "";

    // kiem tra neu nguoi dung submit form
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        // kiem tra neu fullname khac rong
        if(!empty($_POST["fullname"])){
            // gan gia tri fullname vao bien fullname
            $fullname = "Hello , ".  $_POST["fullname"];
        }else {
            // neu fullname rong thi hien thi thong bao
            $fullname = "Please enter your full name!";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hello my friends</title>
    <link rel="stylesheet" href="process.css">
</head>
<body>
    <!-- khi submit form se gui du lieu den file index.php bang phuong thuc post -->
    <form action="process.php" method="post">
        <table>
            <tr>
                <th colspan="2">Say Hai 😘 </th>
            </tr>
            <tr class="fullname">
                <td colspan="2">Your full name:
                <input type="text" name="fullname" id="name" placeholder="Enter your full name"></td>
            </tr>

            <tr>
                <td><input type="text" name="yourFullName" id="yourName"
                value="<?php echo htmlspecialchars($fullname);?>"></td>
            </tr>

            <tr>
                <td colspan="2"><button id="export">Export</button></td>
            </tr>
        </table>
    </form> 
</body>
</html>