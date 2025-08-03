<?php
require('auth.php');
// Ensure that this page is only accessed after the form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['answers'])) {
        foreach ($_POST['answers'] as $questionId => $answer) {
    // Database connection code here
    $db = new PDO('mysql:host=localhost;dbname=empself', 'root', '');

    // Get the current user's username (you need to implement user authentication)
    $current_username = $_SESSION['username'];

    // Get the submitted answers from the form
    $answers = $_POST['answers'];

    // Loop through submitted answers
    foreach ($answers as $question_id => $selected_option) {
        // Insert the user's answer into the user_answers table
        $insertQuery = "INSERT INTO user_answers (username, question_id, answer) VALUES (:username, :question_id, :selected_option)";
        $stmt = $db->prepare($insertQuery);
        $stmt->bindParam(':username', $current_username);
        $stmt->bindParam(':question_id', $question_id);
        $stmt->bindParam(':selected_option', $selected_option);
        $stmt->execute();
    }

    ?>
    <script type="text/javascript">
        window.alert("successfully Attended Test");
        window.location="taketest.php";
        </script>
        <?php
    exit();
}
    }
} else {
    // Redirect to the index page or show an error if accessed directly without a POST request
    ?>
    <script type="text/javascript">
        window.alert("Test Not Attended");
        window.location="taketest.php";
        </script>
        <?php
    exit();
}
?>
