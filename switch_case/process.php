<?php
$enterNumber = "";
$word = "";

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $enterNumber = $_POST['enterNumber'];
    // $_POST['enterNumber']; đây là cách PHP lấy dữ liệu từ form gửi lên qua phương thức POST

    switch ($enterNumber) {
        case 0:
            $word = "Zero";
            break;
        case 1:
            $word = "One";
            break;
        case 2:
            $word = "Two";
            break;
        case 3:
            $word = "Three";
            break;
        case 4:
            $word = "Four";
            break;
        case 5:
            $word = "Five";
            break;
        case 6:
            $word = "Six";
            break;
        case 7:
            $word = "Seven";
            break;
        case 8:
            $word = "Eight";
            break;
        case 9:
            $word = "Nine";
            break;
        default:
            $word = "Invalid input! Please enter a number between 0 and 9.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Switch Case</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="process.php" method="post">
        <table>
            <tr>
                <th colspan="3">Read Number: </th>
            </tr>

            <tr>
                <td><label for="enterNumber">Enter Number (0-9)</label></td>
                <td rowspan="2"><button type="submit">Submit</button></td>
                <td><label for="">Word</label></td>
            </tr>

            <tr>
                <td><input type="text" name="enterNumber" id="enterNumber"
                value="<?php echo htmlspecialchars($enterNumber); ?>"></td>
                <td><input type="text" name="word" id="word"
                value="<?php echo htmlspecialchars($word); ?>"></td>
            </tr>

        </table>
    </form>
</body>
</html>