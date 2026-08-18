<?php

require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $first_name = $_POST["first_name"];
    $last_name = $_POST["last_name"];
    $subject = $_POST["subject"];
    $message = $_POST["message"];

    $sql = "INSERT INTO contacts
            (first_name, last_name, subject, message)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $first_name,
        $last_name,
        $subject,
        $message
    );

    if (mysqli_stmt_execute($stmt)) {

        echo "<h2>Contact submitted successfully!</h2>";
        echo "<a href='index.php'>Go Back</a>";

    } else {

        echo "Error: " . mysqli_error($conn);

    }

    mysqli_stmt_close($stmt);
}

mysqli_close($conn);

?>