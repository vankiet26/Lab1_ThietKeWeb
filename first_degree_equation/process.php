<?php
function parseFraction($str) {
    if (strpos($str, '/') !== false) {
        list($num, $den) = explode('/', $str);
        if (is_numeric($num) && is_numeric($den) && $den != 0) {
            return $num / $den;
        } else {
            return false; // lỗi chia 0 hoặc ký tự không hợp lệ
        }
    } elseif (is_numeric($str)) {
        return $str; // nếu chỉ là số bình thường
    } else {
        return false; // không hợp lệ
    }
}

$equation_one = "";
$equation_two = "";
$solution = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $equation_one = parseFraction($_POST['equation_one']);
    $equation_two = parseFraction($_POST['equation_two']);
    if(is_numeric($equation_one) && is_numeric($equation_two) && $equation_one != 0){
        $solution = -($equation_two / $equation_one);
    } else if($equation_one == 0 && $equation_two == 0){
        $solution = "Infinite solutions";
    } else if($equation_one == 0 && $equation_two != 0){
        $solution = "No solution";
    } else {
        $solution = "Invalid input";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>First Degree Equation</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="process.php" method="post">
        <table>
            <tr>
                <th colspan="5">Solve First Degree Equation: ax + b = 0</th>
            </tr>

            <tr>
                <td><label for="Equation">Equation: </label></td>
                <td><input type="text" id="equation_one" name="equation_one" 
                    value="<?php echo htmlspecialchars($equation_one); ?>"></td>
                <td>x +</td>
                <td><input type="text" id="equation_two" name="equation_two" 
                    value="<?php echo htmlspecialchars($equation_two); ?>" required></td>
                <td>= 0</td>
            </tr>

            <tr>
                <td><label for="">Solution: </label></td>
                <td><input type="text" id="Solution" name="solution"
                    value="<?php echo htmlspecialchars($solution); ?>" readonly></td>
            </tr>
            <tr>
                <td colspan="5"><button>Export</button></td>
            </tr>
        </table>
    </form>
</body>
</html>