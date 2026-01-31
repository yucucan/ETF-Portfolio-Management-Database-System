<?php
include '../mongo_connect.php'; 

if (!isset($_GET['id'])) {
    die("Error: No Ticket ID specified.");
}

$id_string = $_GET['id'];

try {
    $id_object = new MongoDB\BSON\ObjectId($id_string);
} catch (Exception $e) {
    die("Error: Invalid ID format.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['new_comment'])) {
    $comment_text = $_POST['comment_text'];
    $comment_user = $_POST['comment_user'];
    
    $new_comment = [
        'username' => $comment_user,
        'comment' => $comment_text,
        'created_at' => date('Y-m-d H:i:s')
    ];

    $bulk = new MongoDB\Driver\BulkWrite;
    $bulk->update(
        ['_id' => $id_object],
        ['$push' => ['comments' => $new_comment]]
    );

    $manager->executeBulkWrite($namespace, $bulk);
    
    header("Location: detail.php?id=$id_string");
    exit;
}

$filter = ['_id' => $id_object];
$query = new MongoDB\Driver\Query($filter);
$cursor = $manager->executeQuery($namespace, $query);
$ticket = current($cursor->toArray());

if (!$ticket) {
    die("Ticket not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ticket Details</title>
    <style>
        body { font-family: sans-serif; margin: 40px; max-width: 800px; }
        .meta { color: #666; font-size: 0.9em; margin-bottom: 20px; }
        .status-active { color: green; font-weight: bold; }
        .status-resolved { color: red; font-weight: bold; }
        
        .comment-box { background-color: #f8f9fa; border: 1px solid #ddd; padding: 15px; margin-top: 15px; border-radius: 5px; }
        .comment-header { font-weight: bold; margin-bottom: 5px; color: #333; }
        .comment-time { float: right; color: #888; font-weight: normal; font-size: 0.85em; }
        
        textarea, input { width: 100%; padding: 10px; margin-top: 5px; box-sizing: border-box; }
        button { background-color: #007bff; color: white; border: none; padding: 10px 20px; cursor: pointer; margin-top: 10px; }
    </style>
</head>
<body>

    <a href="index.php">← Back to Ticket List</a>

    <h1>Ticket Details</h1>

    <div class="meta">
        <strong>Ticket ID:</strong> <?php echo $id_string; ?><br>
        <strong>Created By:</strong> <?php echo htmlspecialchars($ticket->username); ?><br>
        <strong>Date:</strong> <?php echo htmlspecialchars($ticket->created_at); ?><br>
        <strong>Status:</strong> 
        <?php if($ticket->status): ?>
            <span class="status-active">Active</span>
        <?php else: ?>
            <span class="status-resolved">Resolved</span>
        <?php endif; ?>
    </div>

    <h3>Issue Description:</h3>
    <div style="border-left: 4px solid #007bff; padding-left: 15px; font-size: 1.1em;">
        <?php echo nl2br(htmlspecialchars($ticket->body)); ?>
    </div>

    <hr style="margin-top: 30px;">

    <h3>Comments / Discussion</h3>

    <?php 
    if (isset($ticket->comments) && is_array($ticket->comments) && count($ticket->comments) > 0) {
        foreach ($ticket->comments as $c) {
            $c_user = isset($c->username) ? $c->username : "Unknown";
            $c_text = isset($c->comment) ? $c->comment : "";
            $c_time = isset($c->created_at) ? $c->created_at : "";

            echo "<div class='comment-box'>";
            echo "<div class='comment-header'>$c_user <span class='comment-time'>$c_time</span></div>";
            echo htmlspecialchars($c_text);
            echo "</div>";
        }
    } else {
        echo "<p style='color: gray; font-style: italic;'>No comments yet.</p>";
    }
    ?>

    <?php if($ticket->status): ?>
        <div style="margin-top: 40px; background-color: #eee; padding: 20px; border-radius: 5px;">
            <h4>Add a Reply</h4>
            <form method="post">
                <input type="hidden" name="new_comment" value="1">
                
                <label>Your Name:</label>
                <input type="text" name="comment_user" value="<?php echo htmlspecialchars($ticket->username); ?>" required>
                
                <label style="margin-top: 10px; display:block;">Comment:</label>
                <textarea name="comment_text" rows="3" required></textarea>
                
                <button type="submit">Post Comment</button>
            </form>
        </div>
    <?php else: ?>
        <div style="margin-top: 30px; padding: 15px; background-color: #ffcccc; border: 1px solid red; text-align: center;">
            <strong>This ticket is resolved. No further comments can be added.</strong>
        </div>
    <?php endif; ?>

</body>
</html>