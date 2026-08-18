<?php

require_once "db.php";

$sql = "SELECT * FROM contacts ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>

<head>
    <title>View Contacts</title>
</head>

<body>

    <h1>Submitted Contacts</h1>

    <a href="index.php">Add New Contact</a>

    <br><br>

    <table border="1" cellpadding="10">

        <tr>
            <th>S.No.</th>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Subject</th>
            <th>Message</th>
            <th>Created At</th>
        </tr>

        <?php

        $serial_number = 1;

        while ($row = mysqli_fetch_assoc($result)) {

        ?>

        <tr>
            <td><?php echo $serial_number; ?></td>

            <td><?php echo $row["id"]; ?></td>

            <td><?php echo $row["first_name"]; ?></td>

            <td><?php echo $row["last_name"]; ?></td>

            <td><?php echo $row["subject"]; ?></td>

            <td><?php echo $row["message"]; ?></td>

            <td><?php echo $row["created_at"]; ?></td>
        </tr>

        <?php

            $serial_number++;

        }

        ?>

    </table>

</body>

</html>