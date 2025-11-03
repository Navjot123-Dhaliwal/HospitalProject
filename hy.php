<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Arithmetic Operations in PHP</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #89f7fe, #66a6ff);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            box-shadow: 0 0 30px rgba(0, 0, 0, 0.2);
            padding: 40px;
            border-radius: 20px;
            width: 350px;
            text-align: center;
            color: #fff;
        }

        h2 {
            margin-bottom: 20px;
            font-size: 1.8em;
            letter-spacing: 1px;
        }

        input[type="number"] {
            width: 80%;
            padding: 10px;
            margin: 10px 0;
            border: none;
            border-radius: 8px;
            outline: none;
            font-size: 1em;
        }

        input[type="submit"] {
            background-color: #004aad;
            color: white;
            border: none;
            padding: 10px 20px;
            margin-top: 10px;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
            font-size: 1em;
        }

        input[type="submit"]:hover {
            background-color: #007bff;
            transform: scale(1.05);
        }

        .result {
            margin-top: 25px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            padding: 15px;
            text-align: left;
        }

        .result p {
            margin: 8px 0;
            font-size: 1.05em;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>🧮 PHP Arithmetic Calculator</h2>

    <form method="post">
        <input type="number" name="num1" placeholder="Enter first number" required><br>
        <input type="number" name="num2" placeholder="Enter second number" required><br>
        <input type="submit" name="submit" value="Calculate">
    </form>

    <?php
    if (isset($_POST['submit'])) {
        $num1 = $_POST['num1'];
        $num2 = $_POST['num2'];

        $sum = $num1 + $num2;
        $sub = $num1 - $num2;
        $mul = $num1 * $num2;
        $div = $num2 != 0 ? round($num1 / $num2, 2) : "❌ Division by zero not allowed";
        $exp = $num1 ** $num2;

        echo "<div class='result'>
                <p><strong>Sum:</strong> $sum</p>
                <p><strong>Subtraction:</strong> $sub</p>
                <p><strong>Multiplication:</strong> $mul</p>
                <p><strong>Division:</strong> $div</p>
                <p><strong>Exponentiation:</strong> $exp</p>
              </div>";
    }
    ?>
</div>

</body>
</html>
