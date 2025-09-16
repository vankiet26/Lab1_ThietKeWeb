<?php 
$starting_number = $_POST['starting_number'] ?? '';
$last_number = $_POST['last_number'] ?? '';
$sum_of_number = 0;
$product_of_number = 1;
$sum_of_even_number = 0;
$sum_of_odd_number = 0;

if($_SERVER['REQUEST_METHOD'] == 'POST'){
   if(!empty($starting_number) && !empty($last_number) && is_numeric($starting_number) && is_numeric($last_number) && $starting_number < $last_number){
        for($i = $starting_number; $i <= $last_number; $i++){
        $sum_of_number += $i;
        $product_of_number *= $i;
        if($i % 2 == 0){
            $sum_of_even_number += $i;
        } else {
            $sum_of_odd_number += $i;
        }
    }
   }else {
        echo "<script>alert('Please enter valid starting and last number. Starting number must be less than last number.')</script>";
   }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sum Use For Loop!</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="process.php" method="post">
        <table>
            <tr>
                <td><label for="starting_number">Starting Number: </label></td>
                <td><input type="text" name="starting_number" id="starting_number" class="col_2"
                value="<?php echo htmlspecialchars($starting_number);?>"></td>

                <td><label for="last_number" id="label_last_number">Last Number: </label></td>
                <td><input type="text" name="last_number" id="last_number"
                value="<?php echo htmlspecialchars($last_number); ?>"></td>
            </tr>

            <tr>
                <td><label for="">Result:</label></td>
            </tr>

            <tr>
                <td><label for="sum_of_number">Sum Of Number: </label></td>
                <td><input type="text" name="sum_of_number" id="sum_of_number" class="col_2"
                value="<?php echo htmlspecialchars($sum_of_number); ?>">
                </td>
            </tr>

            <tr>
                <td><label for="product_of_number">Product Of Number: </label></td>
                <td><input type="text" name="product_of_number" id="product_of_number" class="col_2"
                value="<?php echo htmlspecialchars($product_of_number); ?>"></td>
            </tr>

            <tr>
                <td><label for="sum_of_even_number">Sum Of Even Number: </label></td>
                <td><input type="text" name="sum_of_even_number" id="sum_of_even_number" class="col_2"
                value="<?php echo htmlspecialchars($sum_of_even_number); ?>"></td>
            </tr>

            <tr>
                <td><label for="sum_of_odd_number">Sum Of Odd Number: </label></td>
                <td><input type="text" name="sum_of_odd_number" id="sum_of_odd_number" class="col_2"
                value="<?php echo htmlspecialchars($sum_of_odd_number); ?>"></td>
            </tr>
        
            <tr>
                <td><button type="submit">Compute</button></td>
            </tr>
        </table>
    </form>
</body>
</html>