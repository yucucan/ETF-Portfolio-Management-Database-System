<?php
include '../mongo_connect.php'; 

$message_status = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $body = $_POST['body'];

    $document = [
        'username' => $username,
        'body' => $body,
        'created_at' => date('Y-m-d H:i:s'),
        'status' => true,
        'comments' => []
    ];

    try {
        $bulk = new MongoDB\Driver\BulkWrite;
        $bulk->insert($document);
        
        $result = $manager->executeBulkWrite($namespace, $bulk);

        if ($result->getInsertedCount() > 0) {
            $message_status = "<div style='color: green; border: 1px solid green; padding: 10px; margin-bottom: 20px;'>
                                <strong>Success!</strong> Ticket created.
                                <br><a href='index.php'>View Active Tickets</a>
                               </div>";
        }
    } catch (MongoDB\Driver\Exception\Exception $e) {
        $message_status = "<div style='color: red; border: 1px solid red; padding: 10px;'>
                            Error: " . $e->getMessage() . "
                           </div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create Support Ticket</title>
    <style>
        body { font-family: sans-serif; margin: 40px; max-width: 600px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, textarea, button { width: 100%; padding: 10px; margin-top: 5px; box-sizing: border-box; }
        button { background-color: #28a745; color: white; border: none; cursor: pointer; margin-top: 20px; }
        button:hover { background-color: #218838; }
        .nav { margin-bottom: 20px; }
    </style>
</head>
<body>

    <div class="nav">
        <a href="../index.php">← Back to Main Menu</a> | 
        <a href="index.php">View Ticket List</a>
    </div>

    <h2>Create a Support Ticket</h2>
    <?php echo $message_status; ?>

    <form method="post">
        <label>Username:</label>
        <input type="text" name="username" placeholder="e.g. celebrimbor_fan" required>

        <label>Issue Description:</label>
        <textarea name="body" rows="5" placeholder="Describe your problem..." required></textarea>

        <button type="submit">Submit Ticket</button>
    </form>

</body>
</html>