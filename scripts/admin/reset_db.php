<?php
$message = "";

$action = isset($_POST['action']) ? $_POST['action'] : '';

if ($action === 'mysql') {
    $servername = "localhost";
    $username = "root";
    $password = ""; 

    $conn = new mysqli($servername, $username, $password); 
    if ($conn->connect_error) { die("MySQL Connection failed: " . $conn->connect_error); }

    $conn->query("DROP DATABASE IF EXISTS mydb");
    $conn->query("CREATE DATABASE mydb");
    $conn->select_db("mydb");

$queries = [
    "CREATE TABLE Providers ( 
        Provider_ID INT NOT NULL, 
        Provider_Name VARCHAR(255) NOT NULL UNIQUE, 
        Total_Assets DECIMAL(18, 2), 
        Number_of_ETFs INT, 
        PRIMARY KEY (Provider_ID) 
    )",

    "CREATE TABLE ETFs ( 
        Symbol VARCHAR(10) NOT NULL, 
        ETF_Name VARCHAR(255) NOT NULL, 
        Dividend_Rate DECIMAL(5, 2), 
        Expense_Ratio DECIMAL(5, 3), 
        Region VARCHAR(100), 
        Number_of_Holdings INT, 
        Price_to_Earnings DECIMAL(10, 2), 
        Provider_ID INT NOT NULL, 
        PRIMARY KEY (Symbol), 
        FOREIGN KEY (Provider_ID) REFERENCES Providers(Provider_ID) 
    )",

    "CREATE TABLE Portfolio ( 
        Portfolio_ID INT NOT NULL, 
        Owner_Name VARCHAR(255) NOT NULL, 
        Creation_Date DATE NOT NULL, 
        PRIMARY KEY (Portfolio_ID) 
    )",

    "CREATE TABLE Top_100_ETFs ( 
        ETF_Rank INT NOT NULL, 
        Symbol VARCHAR(10) NOT NULL UNIQUE, 
        Annual_Return DECIMAL(5, 2), 
        PRIMARY KEY (ETF_Rank), 
        FOREIGN KEY (Symbol) REFERENCES ETFs(Symbol) 
    )",

    "CREATE TABLE Has_ETF ( 
        Portfolio_ID INT NOT NULL, 
        Symbol VARCHAR(10) NOT NULL, 
        Amount DECIMAL(18, 4) NOT NULL, 
        Date DATE NOT NULL, 
        PRIMARY KEY (Portfolio_ID, Symbol), 
        FOREIGN KEY (Portfolio_ID) REFERENCES Portfolio(Portfolio_ID), 
        FOREIGN KEY (Symbol) REFERENCES ETFs(Symbol) 
    )",

    "INSERT INTO Providers VALUES 
    (1, 'Vanguard', 7200.00, 300), 
    (2, 'iShares (BlackRock)', 10500.00, 400), 
    (3, 'State Street Global Advisors', 4100.00, 150), 
    (4, 'Charles Schwab', 750.00, 60), 
    (5, 'Invesco', 1600.00, 250), 
    (6, 'Fidelity', 2300.00, 120), 
    (7, 'Ark Invest', 50.00, 15), 
    (8, 'Global X', 150.00, 80), 
    (9, 'DWS Xtrackers', 800.00, 100), 
    (10, 'J.P. Morgan', 900.00, 75)",

    "INSERT INTO ETFs VALUES 
    ('VOO', 'Vanguard S&P 500 ETF', 1.56, 0.03, 'US', 505, 22.50, 1), 
    ('BND', 'Vanguard Total Bond Market ETF', 3.05, 0.035, 'Global', 10300, 0.00, 1), 
    ('IVV', 'iShares Core S&P 500 ETF', 1.60, 0.04, 'US', 503, 22.80, 2), 
    ('AGG', 'iShares Core US Aggregate Bond ETF', 2.88, 0.05, 'US', 8100, 0.00, 2), 
    ('SPY', 'SPDR S&P 500 ETF Trust', 1.50, 0.0945, 'US', 503, 22.95, 3), 
    ('SCHD', 'Schwab U.S. Dividend Equity ETF', 3.35, 0.06, 'US', 104, 15.20, 4), 
    ('QQQ', 'Invesco QQQ Trust', 0.50, 0.20, 'US', 100, 31.50, 5), 
    ('FTEC', 'Fidelity MSCI Information Technology ETF', 0.65, 0.08, 'US', 330, 28.00, 6), 
    ('ARKK', 'ARK Innovation ETF', 0.00, 0.75, 'Global', 35, 35.00, 7), 
    ('USRT', 'iShares Core U.S. REIT ETF', 3.10, 0.08, 'US', 150, 20.10, 2)",

    "INSERT INTO Portfolio VALUES 
    (101, 'Yusufcan Demirkapi', '2022-01-15'), 
    (102, 'Alice Johnson', '2023-05-20'), 
    (103, 'Bob Smith', '2021-11-01'), 
    (104, 'Charlie Brown', '2024-02-28'), 
    (105, 'Diana Prince', '2023-09-10'), 
    (106, 'Evan Davis', '2022-07-01'), 
    (107, 'Fiona Green', '2024-01-01'), 
    (108, 'George Harrison', '2021-03-25'), 
    (109, 'Hannah Montana', '2023-12-12'), 
    (110, 'Ian Malcolm', '2024-04-05')",

    "INSERT INTO Top_100_ETFs VALUES 
    (1, 'QQQ', 28.50), (5, 'VOO', 19.80), (12, 'IVV', 19.50), (25, 'SPY', 19.20), 
    (40, 'FTEC', 25.10), (55, 'ARKK', 35.00), (68, 'SCHD', 15.40), 
    (79, 'USRT', 10.50), (91, 'BND', 4.50), (100, 'AGG', 3.90)",

    "INSERT INTO Has_ETF VALUES 
    (101, 'VOO', 500.00, '2022-01-15'), (101, 'SCHD', 250.00, '2022-06-10'), 
    (102, 'IVV', 1000.00, '2023-05-20'), (103, 'QQQ', 50.50, '2021-11-01'), 
    (104, 'SPY', 150.00, '2024-02-28'), (105, 'FTEC', 75.00, '2023-09-10'), 
    (106, 'ARKK', 120.00, '2022-07-01'), (107, 'BND', 5000.00, '2024-01-01'), 
    (108, 'AGG', 2000.00, '2021-03-25'), (109, 'USRT', 300.00, '2023-12-12')"
];

foreach ($queries as $sql) { $conn->query($sql); }

$proc1 = "CREATE PROCEDURE Add_New_Investment(
    IN p_Portfolio_ID INT,
    IN p_Symbol VARCHAR(10),
    IN p_Amount DECIMAL(18,4),
    IN p_Date DATE
)
BEGIN
    INSERT INTO Has_ETF (Portfolio_ID, Symbol, Amount, Date)
    VALUES (p_Portfolio_ID, p_Symbol, p_Amount, p_Date);
END";

$proc2 = "CREATE PROCEDURE Get_Portfolio_Valuation(IN p_Portfolio_ID INT)
BEGIN
    SELECT p.Owner_Name, SUM(h.Amount) AS Total_Invested_Value
    FROM Portfolio p
    JOIN Has_ETF h ON p.Portfolio_ID = h.Portfolio_ID
    WHERE p.Portfolio_ID = p_Portfolio_ID
    GROUP BY p.Portfolio_ID;
END";

$trigger1 = "CREATE TRIGGER Before_ETF_Purchase_Check
BEFORE INSERT ON Has_ETF
FOR EACH ROW
BEGIN
    DECLARE portfolio_creation DATE;
    SELECT Creation_Date INTO portfolio_creation
    FROM Portfolio
    WHERE Portfolio_ID = NEW.Portfolio_ID;

    IF NEW.Date < portfolio_creation THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Error: Transaction date cannot be earlier than Portfolio creation date.';
    END IF;
END";

    $conn->query($proc1);
    $conn->query($proc2);
    $conn->query($trigger1);
    $conn->close();
    
    $message = "<h2 style='color:green;'>✅ MySQL (Investments) Reset Successful!</h2>";

} elseif ($action === 'mongo') {
    require '../user/vendor/autoload.php';

    try {
        $manager = new MongoDB\Driver\Manager("mongodb://localhost:27017");
        $namespace = "support_system.tickets";
        $bulk = new MongoDB\Driver\BulkWrite;
        $bulk->delete([]);
        $manager->executeBulkWrite($namespace, $bulk);
        
        $message = "<h2 style='color:green;'>✅ MongoDB (Tickets) Reset Successful!</h2>";
    } catch (Exception $e) {
        $message = "<h2 style='color:red;'>⚠️ MongoDB Reset Failed: " . $e->getMessage() . "</h2>";
    }
} else {
    $message = "<h2 style='color:red;'>❌ No valid action selected.</h2>";
}
?>

<!DOCTYPE html>
<html>
<head><title>Reset Result</title></head>
<body style="font-family:sans-serif; text-align:center; margin-top:50px;">
    <?php echo $message; ?>
    <br><br>
    <a href="index.php" style="background:#007bff; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;">Return to Admin Dashboard</a>
</body>
</html>