
<?php
require_once "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SESSION['email'] == "admin@gmail.com") {
    header("Location: admin.php");
    exit;
}

$message = "";

if (isset($_POST['submit_complaint'])) {

    $category = trim($_POST['category']);
    $description = trim($_POST['description']);
    $user_id = $_SESSION['user_id'];

    $allowed = ["Electricity", "Water", "Road", "Cleanliness", "Other"];

    if (!in_array($category, $allowed) || strlen($description) < 5) {

        $message = "Please enter valid complaint details.";

    } else {

        $complaintID = "CMP" . date("YmdHis") . rand(100, 999);

        $stmt = $conn->prepare(
            "INSERT INTO complaints
            (complaint_id, user_id, category, description)
            VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "siss",
            $complaintID,
            $user_id,
            $category,
            $description
        );

        if ($stmt->execute()) {

            $message = "Complaint submitted successfully! Your Complaint ID is: " . $complaintID;

        } else {

            $message = "Unable to submit complaint.";

        }
    }
}

// Fetch user's complaints
$stmt = $conn->prepare(
    "SELECT * FROM complaints WHERE user_id=? ORDER BY id DESC"
);

$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();

$complaints = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard</title>

    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>

<body>

<div class="container">

    <div class="topbar">

        <h2>
            Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?>
        </h2>

        <a href="auth.php?logout=1" class="logout">Logout</a>

    </div>

    <h1>User Dashboard</h1>

    <!-- Submit Complaint -->

    <div class="form-box">

        <h2>Submit a Complaint</h2>

        <?php if ($message != "") { ?>

            <p class="message">
                <?php echo htmlspecialchars($message); ?>
            </p>

        <?php } ?>

        <form method="POST" onsubmit="return validateComplaint()">

            <label>Complaint Category</label>

            <select name="category" id="category" required>

                <option value="">Select Category</option>
                <option value="Electricity">Electricity</option>
                <option value="Water">Water</option>
                <option value="Road">Road</option>
                <option value="Cleanliness">Cleanliness</option>
                <option value="Other">Other</option>

            </select>

            <label>Complaint Description</label>

            <textarea
                name="description"
                id="description"
                placeholder="Enter your complaint details..."
                required></textarea>

            <button type="submit" name="submit_complaint">
                Submit Complaint
            </button>

        </form>

    </div>

    <!-- Complaint History -->

    <h2>My Complaint History</h2>

    <div class="table-container">

        <table>

            <tr>
                <th>Complaint ID</th>
                <th>Category</th>
                <th>Description</th>
                <th>Status</th>
            </tr>

            <?php if ($complaints->num_rows > 0) { ?>

                <?php while ($row = $complaints->fetch_assoc()) { ?>

                    <tr>

                        <td>
                            <?php echo htmlspecialchars($row['complaint_id'] ?? 'N/A'); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['category']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['description']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['status']); ?>
                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="4">No complaints submitted yet.</td>
                </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>
