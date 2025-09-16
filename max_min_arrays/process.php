<?php 
function generateRandomArray(){
    $elements = $_POST["enter_elements"];
    $array = [];
    for($i = 0; $i < $elements; $i++){
        $array[$i] = mt_rand(0,20);
    }
    return $array;
}


function maxArray($array){
    if(!empty($array)){
        $max = $array[0];
        $n = count($array);
        for($i = 0; $i < $n; $i++){
            if($array[$i] > $max){
                $max = $array[$i];
            }
        }
        return $max;
    }else {
        return null;
    }
}

function minArray($array){
    if(!empty($array)){
        $min = $array[0];
        foreach($array as $i){
            if($i < $min){
                $min = $i;
            }
        }
        return $min;
    }else {
        return null;
    }
}

function sumaryArray($array){
    $sum_array = 0;
    foreach($array as $i){
        $sum_array += $i;
    }
    return $sum_array;
}


$array = [];
$max = $min = $sum = '';
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $array = generateRandomArray();
    $max = maxArray($array);
    $min = minArray($array);
    $sum = sumaryArray($array);
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Max Min Array!</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="process.php" method="post">
        <table>
            <tr>
                <th colspan="2">Generate Array and Calculate!</th>
            </tr>

            <tr>
                <td><label for="Enter elements">Enter elements: </label></td>
                <td><input type="text" name="enter_elements" id="enter_elements" required
                value="<?php echo isset($_POST["enter_elements"]) ? htmlspecialchars($_POST['enter_elements']) : '' ?>"></td>
            </tr>

            <tr>
                <td id="col1_row2"></td>
                <td><button type="submit">Generate and compute</button></td>
            </tr>

            <tr>
                <td><label for="">Arrays: </label></td>
                <td><input type="text" name="array_elements" id="array_elements"
                value="<?php echo is_array($array) ? implode(' ', $array) : '' ?>"></td>
            </tr>

            <tr>
                <td><label for="">GTLN (MAX) in arrays: </label></td>
                <td><input type="text" name="max_array" id="max_array"
                value="<?php echo isset($max) ? htmlspecialchars($max): '' ?>"></td>
            </tr>

            <tr>
                <td><label for="">GTNN (MIN) in arrays: </label></td>
                <td><input type="text" name="min_array" id="min_array"
                value="<?php echo isset($min) ? htmlspecialchars($min): '' ?>"></td>
            </tr>

            <tr>
                <td><label for="">Sumary Arrays: </label></td>
                <td><input type="text" name="sum_array" id="sum_array" placeholder="0"
                value="<?php echo isset($sum) ? htmlspecialchars($sum): '' ?>"></td>
            </tr>
            
        </table>
    </form>
</body>
</html>