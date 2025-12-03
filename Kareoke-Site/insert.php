<?php
    include('Shared/header.php');
    $pdo = require 'connect.php';

    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);


    // Set of prepared statements for later.
    $check_version_prep = $pdo->prepare('SELECT * FROM Song_Version WHERE Version_ID = ?');
    $insert_user = $pdo->prepare('INSERT INTO User (User_ID, Name) VALUES (?, ?)');
    $insert_sign_up = $pdo->prepare('INSERT INTO Sign_Up_List (Entry_ID, Queue_ID, User_ID, Version_ID, Timestamp, Amount_Paid) VALUES (?, ?, ?, ?, NOW(), ?)');



    if ($_SERVER['REQUEST_METHOD'] == "POST")
    {
        // Check if the three fields specified below have set values.
        if (isset($_POST['version-id']) AND isset($_POST['user-name']) AND isset($_POST['queue-select']))
        {

            $version_id = intval($_POST['version-id']);
            $username = $_POST['user-name'];


            // Check if $version_id points to a valid Song_Version.
            if (!$check_version_prep->execute(array($version_id)))
            {
                $error_message = 'ERROR - INVALID VERSION ID INPUT: The inputted Version ID does not exist in this database.';
            }

            // Check if $username is larger than 50 characters.
            if (strlen($username) > 50 )
            {
                $error_message = 'ERROR - INVALID USERNAME INPUT: The inputted Username must be less than or equal to 50 chars.';
            }

            // Handle an input where the selected queue is the regular queue.
            if ($_POST['queue-select'] == "regular")
            {
                $queue_id = 1;
                $amount_paid = null;
            }

            // Check - if the selected queue is the paid queue - that an amount paid was also inputted.
            elseif ($_POST['queue-select'] == "paid")
            {
                if (isset($_POST['amount-paid']))
                {
                    $queue_id = 2;
                    $amount_paid = number_format($_POST['amount-paid'], 2);
                }

                else 
                {
                    $error_message = 'ERROR - INVALID AMOUNT PAID INPUT: Users signing up in the paid queue must input an amount paid.';
                }
            }
        }

        else 
        {
            $error_message = 'ERROR - MISSING INPUT: Either the Version ID, the Username, or the Queue Select is empty.';
        }
        
        // Check if any errors have already popped up. If not, we keep going.
        if (!isset($error_message))
        {
            // Grab the last open ID values for the User table and the Sign_Up_List table.
            $result = $pdo->query('SELECT User_ID FROM User ORDER BY User_ID DESC LIMIT 1;');
            $userRes = $result->fetch(PDO::FETCH_ASSOC);
            $user_id = intval($userRes['User_ID']) + 1;

            //$result->free();

            $result = $pdo->query('SELECT Entry_ID FROM Sign_Up_List ORDER BY Entry_ID DESC LIMIT 1;');
            $entryRes = $result->fetch(PDO::FETCH_ASSOC);
            $entry_id = intval($entryRes['Entry_ID']) + 1;

            //$result->free();

            // Start a transaction to add the user and their song to the queue!
            try 
            {
                $pdo->beginTransaction();

                $insert_user->execute(array($user_id, $username));
                $insert_sign_up->execute(array($entry_id, $queue_id, $user_id, $version_id, $amount_paid));

                $pdo->commit();

                $display_successful_commit = true;

            }

            catch (PDOException $e)
            {
                $pdo->rollBack();
                die($e->getMessage());
            }
        }

        else
        {
            // If there were errors, then make sure to send them back to sign-up2 along with the original song-code.
            if (isset($_POST['song-code']))
            {
                // header('Location: https://students.cs.niu.edu/~z1933561/Kareoke-Site/sign-up2.php?error-message=' . $error_message . '&song-code=' . $_POST['song-code']);
            }

        }

    }

    // If no input has been submitted, then kick any users out of here.
    else 
    {
        header('Location: https://students.cs.niu.edu/~z1933561/Kareoke-Site/index.php');
    }
?>

<?php 
if ($display_successful_commit == true) 
{ ?>

<body>
    <nav class="navbar navbar-default">
        <div class="container-fluid">
            <div class="navbar-header">
                <a class="navbar-brand" href="index.php">Kareoke Website</a>
            </div>
            <ul class="nav navbar-nav">
                <li><a href="index.php">Home</a></li>
                <li><a href="sign-up1.php">Sign Up</a></li>
                <li><a href="dj-zone.php">DJ Zone</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">

        <div class="alert alert-success" role="alert">
            Your song has been successfully submitted!
        </div>

    </div>

</body>

<?php 
} 
