<?php
include 'db_connect.php'; 

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $p_id = $_POST['portfolio_id'];
    $symbol = $_POST['symbol'];
    $amount = $_POST['amount'];
    $date = $_POST['date'];

    $sql = "CALL Add_New_Investment(?, ?, ?, ?)";

    try {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isds", $p_id, $symbol, $amount, $date);

        if ($stmt->execute()) {
            $message = "<div style='background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px; margin-bottom: 20px;'>
                        <strong>Success!</strong> Investment added via Stored Procedure.
                        </div>";
        }
    } catch (mysqli_sql_exception $e) {
        // This handles both Trigger errors (dates) and Duplicate Key errors
        $error_txt = $e->getMessage();
        $message = "<div style='background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; padding: 10px; margin-bottom: 20px;'>
                    <strong>Error:</strong> $error_txt
                    </div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Investment</title>
    <style>
        body { font-family: sans-serif; margin: 40px; max-width: 600px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, button { width: 100%; padding: 10px; margin-top: 5px; box-sizing: border-box; }
        button { background-color: #007bff; color: white; border: none; cursor: pointer; margin-top: 20px;}
        button:hover { background-color: #0056b3; }
        .nav { margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="nav">
        <a href="index.php">← Back to Homepage</a>
    </div>

    <h2>Stored Procedure: Add New Investment</h2>
    <p>Use this form to add a new ETF to a portfolio. This calls the <code>Add_New_Investment</code> stored procedure.</p>
    
    <?php echo $message; ?>

    <form method="post">
        <label>Portfolio ID:</label>
        <input type="number" name="portfolio_id" value="101" required>
        <small>Try 101, 102, etc.</small>

        <label>ETF Symbol:</label>
        <input type="text" name="symbol" placeholder="e.g. SPY, QQQ" required>
        <small>Must be a valid symbol from the ETFs table (SPY, QQQ, IVV, etc.)</small>

        <label>Amount ($):</label>
        <input type="number" step="0.01" name="amount" value="500.00" required>

        <label>Date:</label>
        <input type="date" name="date" value="<?php echo date('Y-m-d'); ?>" required>
        <small>Note: Dates earlier than Portfolio Creation will be blocked by the Trigger!</small>

        <button type="submit">Add Investment</button>
    </form>

</body>
</html>