<?php
include 'db_connect.php';

$result_html = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $p_id = $_POST['portfolio_id'];

    $sql = "CALL Get_Portfolio_Valuation(?)";

    try {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $p_id);
        $stmt->execute();
        
        $result = $stmt->get_result();

        if ($result && $row = $result->fetch_assoc()) {
            $formatted_val = number_format($row['Total_Invested_Value'], 2);
            $owner = htmlspecialchars($row['Owner_Name']); 

            $result_html = "
            <div style='background-color: #e2e3e5; border: 1px solid #d6d8db; padding: 20px; border-radius: 5px; margin-top: 20px;'>
                <h3>💰 Valuation Report</h3>
                <p><strong>Portfolio ID:</strong> $p_id</p>
                <p><strong>Owner:</strong> $owner</p>
                <p><strong>Total Invested Value:</strong> <span style='color: green; font-weight: bold; font-size: 1.2em;'>$$formatted_val</span></p>
            </div>";
        } else {
            $result_html = "<div style='color: red; margin-top: 10px;'>No portfolio found with ID $p_id or it has no investments yet.</div>";
        }

        $stmt->close();
    } catch (mysqli_sql_exception $e) {
        $result_html = "<div style='color: red;'>Error: " . $e->getMessage() . "</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Portfolio Valuation</title>
    <style>
        body { font-family: sans-serif; margin: 40px; max-width: 600px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, button { width: 100%; padding: 10px; margin-top: 5px; box-sizing: border-box; }
        button { background-color: #17a2b8; color: white; border: none; cursor: pointer; margin-top: 20px; }
        button:hover { background-color: #138496; }
        .nav { margin-bottom: 20px; }
    </style>
</head>
<body>

    <div class="nav">
        <a href="index.php">← Back to Homepage</a>
    </div>

    <h2>Stored Procedure 2: Get Portfolio Valuation</h2>
    <p>Enter a Portfolio ID to calculate the total value of all its holdings.</p>
    <p><strong>Responsible Member:</strong> Yusufcan Demirkapı</p>

    <form method="post">
        <label>Portfolio ID:</label>
        <input type="number" name="portfolio_id" value="101" required>
        <small>Try 101, 102, etc.</small>

        <button type="submit">Calculate Value</button>
    </form>

    <?php echo $result_html; ?>

</body>
</html>