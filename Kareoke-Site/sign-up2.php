<?php
    include('Shared/header.php');
    session_start();
    $pdo = require 'connect.php';

?>

<head>
    <title>Sign Up</title>
</head>

<body>
    <nav class="navbar navbar-default">
        <div class="container-fluid">
            <div class="navbar-header">
                <a class="navbar-brand" href="#">Karaoke Website</a>
            </div>
            <ul class="nav navbar-nav">
                <li><a href="index.php">Home</a></li>
                <li class="active"><a href="sign-up1.php">Sign Up</a></li>
                <li><a href="dj-zone.php?prior_order_by=<?php echo $_SESSION['prior-sort'];  ?>">DJ Zone</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">

    <?php
        if (isset($_GET['song-code']))
        {
            $result = $pdo->query("SELECT Title FROM Song WHERE Song_ID =" . intval($_GET['song-code']) . ";");

            if (!$result)
            {
                echo '<div class="alert alert-danger" role="alert">Error: The passed in Song Code is invalid.</div><br>';
            }

            else 
            {
                //echo 'Not Empty!';

                $checker = $result->fetchAll(PDO::FETCH_ASSOC);

                if (sizeof($checker) == 1)
                {
                    $result = $pdo->query("SELECT sv.Version_ID AS Version_ID, sv.Label AS Label, s.Title AS Title FROM Song_Version AS sv JOIN Song AS s ON (sv.Song_ID = s.Song_ID) WHERE sv.Song_ID =" . $_GET['song-code'] . ";");
                    $all_versions = $result->fetchAll(PDO::FETCH_ASSOC);

                    if (isset($_GET['error-message']))
                    {
                        echo '<div class="alert alert-danger" role="alert">' . $_GET['error-message'] . '</div><br>';
                    }

                    echo '<h1>Sign-Up</h1>';
                    echo '<hr>';

                    echo '<form method="POST" action="https://students.cs.niu.edu/~z1933561/Kareoke-Site/insert.php">';


                        // This hidden input passes the song code into insert.php in case redirection is nessecary.
                        '<input type="hidden" id="song-code" name="song-code" value="' . $_GET['song-code'] . '">';

                        echo '<h4>Select a song version:</h4>';
                        echo '<div class="row">';

                        foreach ($all_versions as $row)
                        {
                            echo '<div class="p-card p-3">';
                                echo '<div class="p-card-header">' .
                                    $row['Title'] . " - " . $row['Label'] .
                                '</div>';

                                echo '<div class="p-card-body">';

                                echo '<label for="' . $row['Label'] . '">Select</label><br>';
                                echo '<input type="radio" id="' . $row['Label'] . '" name="version-id" value="' . $row['Version_ID'] . '">';

                                echo '</div>';

                            echo '</div>';
                        }

                        echo '</div>';
                        


                        echo '<h4>Enter your Name:</h4>';
                        echo '<input type="text" id="user-name" name="user-name" required>';


                        echo '<h4>Choose a queue:</h4>';

                        echo '<div class="row">';
                            echo '<div class="col-sm-6">';

                            echo '<div class="p-card">';
                                echo '<div class="p-card-header">Regular Queue</div>';

                                echo '<div class="p-card-body">';
                                    echo '<label for="reg-queue">Select</label><br>';
                                    echo '<input type="radio" id="reg-queue" name="queue-select" value="regular">';

                                echo '</div>';

                            echo '</div>';

                            echo '</div>';

                            echo '<div class="col-sm-6">';
                            echo '<div class="p-card">';
                                echo '<div class="p-card-header">Paid Queue</div>';

                                echo '<div class="p-card-body">';

                                    echo '<label for="paid-queue">Select</label><br>';
                                    echo '<input type="radio" id="paid-queue" name="queue-select" value="paid">';

                                    echo '<br><br>';

                                    echo '<label for="amount-paid">Amount paid</label>';
                                    echo '<input type="text" id="amount-paid" class="form-control" aria-label="Amount (to the nearest dollar)" name="amount-paid">';

                                echo '</div>';

                            echo '</div>';
                            echo '</div>';

                        echo '</div>';

                        echo '<button type="submit" class="btn btn-primary">Submit</button>';
                    echo '</form>';
                }

                else 
                {
                    echo '<div class="alert alert-danger" role="alert">Error: The passed in Song Code references to multiple songs.</div><br>';
                }

            }
        }

        else 
        {
            // Send the user back to the home screen if they do not have a song-code.
            header('Location: https://students.cs.niu.edu/~z1933561/Kareoke-Site/index.php');
        }
    ?>
    </div>

</body>

<?php 
    include('Shared/footer.php');
?>