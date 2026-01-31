<?php
include 'db_connect.php';

$message = "";

$test_portfolio_id = 101; 
$test_symbol = 'IVV'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    if (isset($_POST['btn_fail'])) {
        $date = '2020-01-01'; 
        $amount = 100;
        $case_desc = "Attempting to insert date $date (Before Portfolio Creation)...";
    } 
    elseif (isset($_POST['btn_success'])) {
        $date = date('Y-m-d');
        $amount = 100;
        $case_desc = "Attempting to insert date $date (Valid Date)...";
    }

    $sql = "INSERT INTO Has_ETF (Portfolio_ID, Symbol, Amount, Date) VALUES (?, ?, ?, ?)";
    
    try {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isds", $test_portfolio_id, $test_symbol, $amount, $date);
        
        if ($stmt->execute()) {
            $message = "<div style='color:green; border:1px solid green; padding:10px;'>
                        <strong>Success!</strong> Record inserted successfully.<br>
                        Trigger allowed the transaction because date $date is valid.
                        </div>";
            
            $conn->query("DELETE FROM Has_ETF WHERE Portfolio_ID=$test_portfolio_id AND Date='$date'");
        }
        
    } catch (mysqli_sql_exception $e) {
        $message = "<div style='color:red; border:1px solid red; padding:10px;'>
                    <strong>Trigger Blocked Action!</strong><br>
                    MySQL Error: " . $e->getMessage() . "
                    </div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Trigger 1 Test</title>
    <style>
        body { font-family: sans-serif; margin: 40px; }
        .box { border: 1px solid #ccc; padding: 20px; margin-bottom: 20px; }
        button { padding: 10px 20px; cursor: pointer; }
        .fail { background-color: #ffcccc; }
        .success { background-color: #ccffcc; }
    </style>
</head>
<body>

    <h2>Trigger 1: Before_ETF_Purchase_Check</h2>
    <p><strong>Responsible Member:</strong> Yusufcan Demirkapı</p>
    <p><strong>Description:</strong> This trigger ensures you cannot buy an ETF with a date earlier than the Portfolio's creation date (2022-01-15).</p>

    <div class="box">
        <h3>Test Cases</h3>
        <form method="post">
            <button type="submit" name="btn_fail" class="fail">
                Case 1: Insert Invalid Date (2020-01-01)
            </button>
            <br><br>
            <button type="submit" name="btn_success" class="success">
                Case 2: Insert Valid Date (Today)
            </button>
        </form>
    </div>

    <h3>Results:</h3>
    <?php echo $message; ?>

    <br><br>
    <a href="index.php">Go to Homepage</a>

</body>
</html>