<?php
include 'mongo_connect.php'; 

$filter = ['status' => true];
$options = ['sort' => ['created_at' => -1]]; 

$query = new MongoDB\Driver\Query($filter, $options);
$tickets = $manager->executeQuery($namespace, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body { font-family: sans-serif; margin: 40px; background-color: #f4f6f9; }
        .container { max-width: 900px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        h1 { border-bottom: 2px solid #007bff; padding-bottom: 10px; color: #333; }
        .ticket-card { border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; border-radius: 5px; background-color: #fff; transition: box-shadow 0.2s; }
        .ticket-card:hover { box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .ticket-header { display: flex; justify-content: space-between; margin-bottom: 10px; font-weight: bold; color: #555; }
        .ticket-body { margin-bottom: 15px; color: #333; }
        .action-btn { text-decoration: none; background-color: #007bff; color: white; padding: 8px 15px; border-radius: 4px; font-size: 0.9em; }
        .action-btn:hover { background-color: #0056b3; }
        .empty-state { text-align: center; color: #888; padding: 40px; }
    </style>
</head>
<body>

<div class="container">
    <h1>👮 Admin Dashboard</h1>
    <p>Viewing all <strong>active</strong> support tickets.</p>
    
    <?php 
    $count = 0;
    foreach ($tickets as $ticket): 
        $count++;
        $t_id = (string)$ticket->_id;
    ?>
        <div class="ticket-card">
            <div class="ticket-header">
                <span>User: <?php echo htmlspecialchars($ticket->username); ?></span>
                <span><?php echo htmlspecialchars($ticket->created_at); ?></span>
            </div>
            <div class="ticket-body">
                <?php echo htmlspecialchars(substr($ticket->body, 0, 100)) . (strlen($ticket->body) > 100 ? '...' : ''); ?>
            </div>
            <a href="ticket_detail.php?id=<?php echo $t_id; ?>" class="action-btn">Manage Ticket</a>
        </div>
    <?php endforeach; ?>

    <?php if ($count == 0): ?>
        <div class="empty-state">
            <h3>No active tickets!</h3>
            <p>Good job, everything is resolved.</p>
        </div>
    <?php endif; ?>
</div>
<hr>
<div style="margin-top: 50px; text-align: center; border-top: 2px solid #ddd; padding-top: 20px;">
    <h3>⚠️ Danger Zone</h3>
    <p style="color: gray;">Select which database you want to reset:</p>
    
    <div style="display: flex; justify-content: center; gap: 20px;">
        <form action="reset_db.php" method="post" onsubmit="return confirm('Reset SQL Investments? This deletes new investments.');">
            <button type="submit" name="action" value="mysql" style="background-color: #007bff; color: white; padding: 12px 24px; border: none; cursor: pointer; border-radius: 5px; font-weight: bold;">
                🔄 Reset MySQL (Investments)
            </button>
        </form>

        <form action="reset_db.php" method="post" onsubmit="return confirm('Reset Tickets? This deletes ALL support tickets.');">
            <button type="submit" name="action" value="mongo" style="background-color: #dc3545; color: white; padding: 12px 24px; border: none; cursor: pointer; border-radius: 5px; font-weight: bold;">
                🗑️ Reset MongoDB (Tickets)
            </button>
        </form>
    </div>
</div>
</body>
</html>