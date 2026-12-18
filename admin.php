
<?php
require_once "config.php";

if (!isset($_SESSION['user_id']) ||
    $_SESSION['email'] != "admin@gmail.com") {
    header("Location: index.php");
    exit;
}

$message = "";

if (isset($_POST['update'])) {
    $id = (int)$_POST['complaint_id'];
    $status = $_POST['status'];

    $allowed = ["Pending", "In Progress", "Resolved"];

    if (in_array($status, $allowed)) {
        $stmt = $conn->prepare(
            "UPDATE complaints SET status=? WHERE id=?"
        );
        $stmt->bind_param("si", $status, $id);

        if ($stmt->execute()) {
            $message = "Complaint status updated successfully.";
        } else {
            $message = "Unable to update status.";
        }
    }
}

$sql = "SELECT complaints.*, users.name, users.email
        FROM complaints
        JOIN users ON complaints.user_id = users.id
        ORDER BY complaints.id DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="topbar">
        <h2>Admin Dashboard</h2>
        <a href="auth.php?logout=1" class="logout">Logout</a>
    </div>

    <h1>Manage Complaints</h1>

    <?php if ($message != "") { ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <div class="table-container">
        <table>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Email</th>
                <th>Category</th>
                <th>Description</th>
                <th>Date</th>
                <th>Status</th>
                
            </tr>

            <?php if ($result->num_rows > 0) { ?>
                <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['category']); ?></td>
                        <td><?php echo htmlspecialchars($row['description']); ?></td>
                        <td><?php echo htmlspecialchars($row['status']); ?></td>

                        <td>
                            <form method="POST">
                                <input type="hidden" name="complaint_id"
                                    value="<?php echo $row['id']; ?>">

                                <select name="status" required>
                                    <option value="Pending"
                                        <?php if ($row['status']=="Pending") echo "selected"; ?>>
                                        Pending
                                    </option>

                                    <option value="In Progress"
                                        <?php if ($row['status']=="In Progress") echo "selected"; ?>>
                                        In Progress
                                    </option>

                                    <option value="Resolved"
                                        <?php if ($row['status']=="Resolved") echo "selected"; ?>>
                                        Resolved
                                    </option>
                                </select>

                                <button type="submit" name="update">
                                    Update
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="8">No complaints available.</td>
                </tr>
            <?php } ?>
        </table>
    </div>

</div>

</body>
</html>
