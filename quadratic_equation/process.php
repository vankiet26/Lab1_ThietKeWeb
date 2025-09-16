<?php 
$a = "";
$b = "";
$c = "";
$solution = "";

function praseFraction($string){
    if(strpos($string, "/") !== false){
        list($num, $den) = explode("/", $string);
        if(is_numeric($num) && is_numeric($den) && $den != 0){
            return $num /$den;
        }else {
            return false;
        }
    } else if(is_numeric($string)){
        return $string;
    } else {
        return false;
    }
}

function first_degree_equation($a, $b){
    $a = praseFraction($a);
    $b = praseFraction($b);

    if($a == 0){
        if($b == 0){
            return "Infinite solutions";
        } else {
            return  "No solution";
        }
    } else {
        return  "x = " . round(-$b /$a, 2); // làm tròn đến chữ số thập phân thứ 2
    }
}


function quadratic_equation($a,$b, $c){
    $a = praseFraction($a);
    $b = praseFraction($b);
    $c = praseFraction($c);

    if($a == 0) {
        return  first_degree_equation($b, $c);
    } else {
        $delta = pow($b,2) - 4*$a*$c;
        if($delta < 0){
            return "No solution";
        } else if($delta == 0){
            return "Double root: x1 = x2 = " .round(-($b / (2*$a)), 2);
        } else {
            $can = sqrt($delta);
            $x1 = round(((-$b + $can) / (2*$a)), 2);
            $x2 = round(((-$b - $can) / (2*$a)), 2);

            return "Two distinct roots: x1 = " .$x1 .", x2 = " .$x2;
        }
    }
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    if(isset($_POST['a']) && isset($_POST['b']) && isset($_POST['c'])){ // kiểm tra xem các biến trong form có tồn tại  không
        //lấy dữ liệu form user nhập vào ô input
        $a = $_POST['a'];
        $b = $_POST['b'];
        $c = $_POST['c'];

        if(praseFraction($a) === false || praseFraction($b) === false || praseFraction($c) === false){
            $solution = "Invalid input";
        } else {
            $solution = quadratic_equation($a, $b, $c);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quadratic Equation</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="process.php" method="post">
        <table>
            <tr>
                <th colspan="7">Solve Quadratic Equation: ax^2 + bx + c = 0</th>
            </tr>

            <tr>
                <td><label for="Equation">Equation: </label></td>
                <td><input type="text" id="a" name="a" required
                value="<?php echo htmlspecialchars($a)?>"></td>
                <td>x^2 +</td>
                <td><input type="text" id="b" name="b" required
                value="<?php echo htmlspecialchars($b)?>"></td>
                <td>x</td>
                <td><input type="text" id="c" name="c" required
                value="<?php echo htmlspecialchars($c)?>"></td>
                <td>= 0</td>
            </tr>

            <tr>
                <td><label for="">Solution: </label></td>
                <td colspan="3"><input type="text" id="Solution" name="solution"
                value="<?php echo htmlspecialchars($solution)?>"></td>
            </tr>
            <tr>
                <td colspan="7"><button type="submit">Export</button></td>
            </tr>
        </table>
    </form>
</body>
</html>