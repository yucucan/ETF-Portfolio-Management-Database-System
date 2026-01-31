<?php
include '../mongo_connect.php'; 

$filter = ['status' => true];
$command = new MongoDB\Driver\Command([
    'distinct' => $collectionName, 
    'key' => 'username',
    'query' => $filter
]);

try {
    $cursor = $manager->executeCommand($dbName, $command);
    $users = current($cursor->toArray())->values;
} catch (MongoDB\Driver\Exception\Exception $e) {
    $users = [];
    echo "Error fetching users: " . $e->getMessage();
}

$selected_user = isset($_GET['username']) ? $_GET['username'] : '';
$user_tickets = [];

if ($selected_user) {
    $query_filter = ['username' => $selected_user, 'status' => true];
    $query = new MongoDB\Driver\Query($query_filter);
    
    try {
        $user_tickets = $manager->executeQuery($namespace, $query);
    } catch (MongoDB\Driver\Exception\Exception $e) {
        echo "Error fetching tickets: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Support Ticket System</title>
    <style>
        body { font-family: sans-serif; margin: 40px; }
        .ticket { border: 1px solid #ddd; padding: 15px; margin-bottom: 10px; border-radius: 5px; }
        .active-status { color: green; font-weight: bold; }
        select { padding: 5px; font-size: 16px; }
    </style>
</head>
<body>

    <a href="../index.php">← Back to Main Menu</a>
    
    <h1>Support Ticket System</h1>
    
    <div style="margin-bottom: 20px;">
        <form method="get" style="display: inline-block;">
            <label><strong>Select User:</strong></label>
            <select name="username">
                <option value="">-- Select a User --</option>
                <?php foreach ($users as $u): ?>
                    <option value="<?php echo htmlspecialchars($u); ?>" <?php if($selected_user == $u) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($u); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Select</button>
        </form>
        
        <span style="margin-left: 20px;">or</span>
        <a href="create.php" style="margin-left: 10px; font-weight: bold;">Create a New Ticket</a>
    </div>

    <hr>

    <?php if ($selected_user): ?>
        <h3>Active Tickets for: <?php echo htmlspecialchars($selected_user); ?></h3>
        
        <?php 
        $count = 0;
        foreach ($user_tickets as $ticket): 
            $count++;
            $t_id = (string)$ticket->_id;
        ?>
            <div class="ticket">
                <p><strong>Status:</strong> <span class="active-status">Active</span></p>
                <p><strong>Body:</strong> <?php echo htmlspecialchars($ticket->body); ?></p>
                <p><strong>Created At:</strong> <?php echo htmlspecialchars($ticket->created_at); ?></p>
                <a href="detail.php?id=<?php echo $t_id; ?>">View Details</a>
            </div>
        <?php endforeach; ?>

        <?php if ($count == 0): ?>
            <p>No active tickets found for this user.</p>
        <?php endif; ?>

    <?php elseif(empty($users)): ?>
        <p>No active tickets in the system. <a href="create.php">Be the first to create one!</a></p>
    <?php else: ?>
        <p>Please select a user from the dropdown to view their tickets.</p>
    <?php endif; ?>

</body>
</html>