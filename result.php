<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ผลการคำนวณพื้นที่</title>
    <style>
   
        body {
            background-color: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .card {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            font-size: 24px;
        }

        .result-box {
            background-color: #f8f9fa;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            text-align: left;
        }

        .result-box p {
            margin: 8px 0;
            font-size: 16px;
        }

        .btn-back {
            display: inline-block;
            text-decoration: none;
            background-color: #3498db;
            color: white;
            padding: 10px 25px;
            border-radius: 6px;
            font-weight: 600;
            transition: background 0.2s ease;
        }

        .btn-back:hover {
            background-color: #2980b9;
        }
    </style>
</head>
<body>

    <div class="card">
        <h2>ผลการคำนวณ</h2>
        
        <div class="result-box">
            <?php

                $num1 = isset($_POST['num1']) ? $_POST['num1'] : 0;
                $num2 = isset($_POST['num2']) ? $_POST['num2'] : 0;

                $total = $num1 * $num2;

                echo "<p><strong>ความสูง :</strong> " . htmlspecialchars($num1) . " หน่วย</p>";
                echo "<p><strong>ความยาวของฐาน :</strong> " . htmlspecialchars($num2) . " หน่วย</p>";
                echo "<hr style='border: 0; border-top: 1px solid #eef2f5; margin: 15px 0;'>";
                echo "<p class='highlight'>พื้นที่ของสี่เหลี่ยมขนมเปียกปูน : " . htmlspecialchars($total) . " ตารางหน่วย</p>";
            ?>
        </div>

        <a href="index.php" class="btn-back">กลับหน้าแรก</a>
    </div>

</body>
</html>