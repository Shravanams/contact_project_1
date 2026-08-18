<!DOCTYPE html>
<html>

<head>
    <title>Contact Form</title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <div class="container">

        <h1>Contact Form</h1>

        <form method="POST" action="controllers/ContactController.php">

            <label>First Name:</label>
            <input type="text" name="first_name" required>

            <label>Last Name:</label>
            <input type="text" name="last_name" required>

            <label>Subject:</label>

            <select name="subject" required>
                <option value="">Select Subject</option>
                <option value="General Enquiry">General Enquiry</option>
                <option value="Technical Support">Technical Support</option>
                <option value="Complaint">Complaint</option>
                <option value="Feedback">Feedback</option>
            </select>

            <label>Message:</label>

            <textarea name="message" rows="5" required></textarea>

            <button type="submit">Submit</button>

        </form>

        <br>

        <a href="controllers/ContactController.php?action=view">
            View Submitted Contacts
        </a>

    </div>

</body>

</html>