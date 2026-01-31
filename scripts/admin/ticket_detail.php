<?php
include 'mongo_connect.php'; 

if (!isset($_GET['id'])) { die("Error: No ID."); }
$id_string = $_GET['id'];
$id_object = new MongoDB\BSON\ObjectId($id_string);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $bulk = new MongoDB\Driver\BulkWrite;

    if (isset($_POST['admin_reply'])) {
        $comment_text = $_POST['comment_text'];
        $new_comment = [
            'username' => 'Admin', 
            'comment' => $comment_text,
            'created_at' => date('Y-m-d H:i:s')
        ];
        $bulk->update(['_id' => $id_object], ['$push' => ['comments' => $new_comment]]);
        $message = "Reply posted successfully.";
    }

    if (isset($_POST['resolve_ticket'])) {
        $bulk->update(['_id' => $id_object], ['$set' => ['status' => false]]);
        $message = "Ticket marked as resolved!";
        $is_resolved_now = true;
    }

    $manager->executeBulkWrite($namespace, $bulk);
    
    if (isset($is_resolved_now)) {
        header("Location: index.php");
        exit;
    }
}

$query = new MongoDB\Driver\Query(['_id' => $id_object]);
$cursor = $manager->executeQuery($namespace, $query);
$ticket = current($cursor->toArray());

if (!$ticket) { die("Ticket not found or access denied."); }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Ticket</title>
    <style>
        body { font-family: sans-serif; margin: 40px; max-width: 800px; background-color: #f4f6f9; }
        .container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header { border-bottom: 2px solid #ddd; padding-bottom: 20px; margin-bottom: 20px; }
        .status-badge { background-color: green; color: white; padding: 5px 10px; border-radius: 15px; font-size: 0.8em; vertical-align: middle; }
        .resolve-btn { background-color: #dc3545; color: white; border: none; padding: 10px 20px; float: right; cursor: pointer; border-radius: 5px; }
        .resolve-btn:hover { background-color: #c82333; }
        
        .chat-box { background-color: #f8f9fa; padding: 20px; border-radius: 5px; max-height: 400px; overflow-y: auto; border: 1px solid #e9ecef; }
        .message { margin-bottom: 15px; padding: 10px; border-radius: 5px; }
        .msg-user { background-color: #e3f2fd; border-left: 4px solid #007bff; } /* Blue for user */
        .msg-admin { background-color: #fff3cd; border-left: 4px solid #ffc107; text-align: right;} /* Yellow for admin */
        
        textarea { width: 100%; height: 80px; margin-top: 10px; padding: 10px; box-sizing: border-box; }
        .reply-btn { background-color: #28a745; color: white; border: none; padding: 10px 20px; margin-top: 10px; cursor: pointer; border-radius: 5px; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <form method="post" onsubmit="return confirm('Are you sure you want to close this ticket?');">
            <button type="submit" name="resolve_ticket" class="resolve-btn">✅ Mark as Resolved</button>
        </form>
        <h2>Ticket #<?php echo substr($id_string, -6); ?> <span class="status-badge">Active</span></h2>
        <p><strong>User:</strong> <?php echo htmlspecialchars($ticket->username); ?> | <strong>Opened:</strong> <?php echo $ticket->created_at; ?></p>
        <p style="font-size: 1.1em; background: #eee; padding: 10px; border-radius: 5px;">
            "<?php echo htmlspecialchars($ticket->body); ?>"
        </p>
    </div>

    <h3>Discussion History</h3>
    <div class="chat-box">
        <?php 
        if (isset($ticket->comments) && count($ticket->comments) > 0) {
            foreach ($ticket->comments as $c) {
                $c_user = isset($c->username) ? $c->username : "Unknown";
                $c_text = isset($c->comment) ? $c->comment : "";
                
                $style_class = ($c_user === 'Admin') ? 'msg-admin' : 'msg-user';
                
                echo "<div class='message $style_class'>";
                echo "<strong>$c_user:</strong> " . htmlspecialchars($c_text);
                echo "</div>";
            }
        } else {
            echo "<p style='text-align:center; color:#999;'>No replies yet.</p>";
        }
        ?>
    </div>

    <hr>

    <h3>Reply to User</h3>
    <form method="post">
        <textarea name="comment_text" placeholder="Type your response here..." required></textarea>
        <button type="submit" name="admin_reply" class="reply-btn">Post Reply</button>
    </form>
    
    <div style="margin-top: 20px;">
        <a href="index.php">← Back to Dashboard</a>
    </div>
</div>

</body>
</html>