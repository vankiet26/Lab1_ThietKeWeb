<?php 
$enter_string_number = $_POST['enter_string_number'] ?? '';
$sum_string_number = 0;
$array_numbers = array();

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    
    $array_numbers = explode(',', $enter_string_number);
    
    $n = count($array_numbers);
    for($i = 0; $i <$n; $i++){
        $sum_string_number += $array_numbers[$i];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Indexed Arrays</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="process.php" method="post">
        <table>
            <tr><th colspan="2">Enter and calculate string number!</th></tr>

            <tr>
                <td><label for="enter_string_number">Enter your string number: </label></td>
                <td>
                    <input type="text" id="enter_string_number" name="enter_string_number" required
                    value="<?php echo htmlspecialchars($enter_string_number); ?>">
                </td>
            </tr>

            <tr>
                <td id="col1_row2"></td>
                <td id="col2_row2"><button type="submit">Sumary String Number !</button></td>
            </tr>

            <tr>
                <td><label for="sum_string_number">Sumary String Number:</label></td>
                <td><input type="text" name="sum_string_number" id="sum_string_number"
                value="<?php echo htmlspecialchars($sum_string_number);?>"></td>
            </tr>
        </table>
    </form>
</body>
</html>