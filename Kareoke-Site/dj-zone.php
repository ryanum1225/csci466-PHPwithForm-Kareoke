<?php

// ----------------------------------
// BACKEND PHP (put all logic here)
// ----------------------------------

include('Shared/header.php');

$pdo = require 'connect.php';

$view_check = $pdo->exec("CREATE OR REPLACE VIEW Song_With_Artist AS SELECT s.Song_ID, s.Title AS Title, c.Name AS Artist_Name, s.Year AS Year, s.Genre AS Genre FROM Song AS s JOIN Song_Contribution AS sc ON (s.Song_ID = sc.Song_ID) JOIN Contributor AS c ON (sc.Contributor_ID = c.Contributor_ID) WHERE sc.Role IN ('Artist', 'Band');");

/* MAIN QUEUE */
$main = $pdo->prepare("
    SELECT
        sul.Entry_ID AS EntryID,
        u.Name AS UserName,
        s.Title AS SongTitle,
        c.Name AS ArtistName,
        sv.Label,
        sf.File_ID
    FROM Sign_Up_List sul
    LEFT JOIN Queue q ON (sul.Queue_ID = q.Queue_ID)
    LEFT JOIN User u ON (sul.User_ID = u.User_ID)
    LEFT JOIN Song_Version sv ON (sul.Version_ID = sv.Version_ID)
    LEFT JOIN Song_File sf ON (sv.File_ID = sf.File_ID)
    LEFT JOIN Song s ON (sv.Song_ID = s.Song_ID)
    LEFT JOIN Song_Contribution sc ON (s.Song_ID = sc.Song_ID)
    LEFT JOIN Contributor c ON (sc.Contributor_ID = c.Contributor_ID)
    WHERE q.Queue_Type = 'Regular'
      AND sc.Role IN ('Artist', 'Band')
    ORDER BY sul.Timestamp DESC;
");

$main_first = $pdo->prepare("
    SELECT
        sul.Entry_ID AS EntryID,
        u.Name AS UserName,
        s.Title AS SongTitle,
        c.Name AS ArtistName,
        sv.Label,
        sf.File_ID
    FROM Sign_Up_List sul
    JOIN Queue q ON (sul.Queue_ID = q.Queue_ID)
    JOIN User u ON (sul.User_ID = u.User_ID)
    JOIN Song_Version sv ON (sul.Version_ID = sv.Version_ID)
    JOIN Song_File sf ON (sv.File_ID = sf.File_ID)
    JOIN Song s ON (sv.Song_ID = s.Song_ID)
    JOIN Song_Contribution sc ON (s.Song_ID = sc.Song_ID)
    JOIN Contributor c ON (sc.Contributor_ID = c.Contributor_ID)
    WHERE q.Queue_Type = 'Regular'
      AND sc.Role IN ('Artist', 'Band')
    ORDER BY sul.Timestamp ASC;
");

$main->execute();
$mainQueue = $main->fetchAll(PDO::FETCH_ASSOC);

/* PRIORITY QUEUE */

if ($_GET['prior_order_by'] === 'amount-paid')
{
    $priority = $pdo->prepare("
    SELECT
        sul.Entry_ID AS EntryID,
        u.Name AS UserName,
        s.Title AS SongTitle,
        c.Name AS ArtistName,
        sv.Label,
        sf.File_ID,
        sul.Amount_Paid
    FROM Sign_Up_List sul
    LEFT JOIN Queue q ON (sul.Queue_ID = q.Queue_ID)
    LEFT JOIN User u ON (sul.User_ID = u.User_ID)
    LEFT JOIN Song_Version sv ON (sul.Version_ID = sv.Version_ID)
    LEFT JOIN Song_File sf ON (sv.File_ID = sf.File_ID)
    LEFT JOIN Song s ON (sv.Song_ID = s.Song_ID)
    LEFT JOIN Song_Contribution sc ON (s.Song_ID = sc.Song_ID)
    LEFT JOIN Contributor c ON (sc.Contributor_ID = c.Contributor_ID)
    WHERE q.Queue_Type = 'Paid'
        AND sc.Role IN ('Artist', 'Band')
    ORDER BY sul.Amount_Paid DESC;
    ");

    $amount_paid_button_classes = 'btn btn-primary active';
    $amount_paid_button_aria = true;

    $timestamp_button_classes = 'btn btn-primary';
    $timestamp_button_aria = false;
}

else
{
    $priority = $pdo->prepare("
    SELECT
        sul.Entry_ID AS EntryID,
        u.Name AS UserName,
        s.Title AS SongTitle,
        c.Name AS ArtistName,
        sv.Label,
        sf.File_ID,
        sul.Amount_Paid
    FROM Sign_Up_List sul
    LEFT JOIN Queue q ON (sul.Queue_ID = q.Queue_ID)
    LEFT JOIN User u ON (sul.User_ID = u.User_ID)
    LEFT JOIN Song_Version sv ON (sul.Version_ID = sv.Version_ID)
    LEFT JOIN Song_File sf ON (sv.File_ID = sf.File_ID)
    LEFT JOIN Song s ON (sv.Song_ID = s.Song_ID)
    LEFT JOIN Song_Contribution sc ON (s.Song_ID = sc.Song_ID)
    LEFT JOIN Contributor c ON (sc.Contributor_ID = c.Contributor_ID)
    WHERE q.Queue_Type = 'Paid'
        AND sc.Role IN ('Artist', 'Band')
    ORDER BY sul.Timestamp ASC;
    ");

    $amount_paid_button_classes = 'btn btn-primary';
    $amount_paid_button_aria = false;

    $timestamp_button_classes = 'btn btn-primary active';
    $timestamp_button_aria = true;
}

$priority->execute();
$priorityQueue = $priority->fetchAll(PDO::FETCH_ASSOC);


?>

<head>
    <title>DJ Zone</title>
</head>

<body>
    <nav class="navbar navbar-default">
        <div class="container-fluid">
            <div class="navbar-header">
                <a class="navbar-brand" href="#">Kareoke Website</a>
            </div>
            <ul class="nav navbar-nav">
                <li><a href="index.php">Home</a></li>
                <li><a href="sign-up1.php">Sign Up</a></li>
                <li class="active"><a href="dj-zone.php">DJ Zone</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">

        <h2>Main Queue</h2>
        <?php
        if (empty($mainQueue)) {
            echo '<div class="alert alert-danger" role="alert">No entries in main queue.</div><br>';
        } else {

            echo '<div class="container border">';

            foreach ($mainQueue as $row) {

                echo '<div class="row border">';

                echo $row['UserName'] . " — " .
                     $row['SongTitle'] . " — " .
                     $row['ArtistName'] . " — " .
                     $row['Label'] . " — " . 
                     $row['File_ID'] . "</div><br>";

            }

            echo '</div>';

        }
        ?>

        <hr>

        <h2>Priority Queue</h2>

        <div class="btn-group" role="group">
            <a href="?prior_order_by=timestamp"><button class="<?php echo $timestamp_button_classes ?>" role="button" aria-pressed="<?php echo $timestamp_button_aria ?>">Sort by Time Order</button></a>
            <a href="?prior_order_by=amount-paid"><button class="<?php echo $amount_paid_button_classes ?>" role="button" aria-pressed="<?php echo $amount_paid_button_aria ?>">Sort by Amount Paid</button></a>
        </div>

        <br>
        <br>

        <?php
            if (empty($priorityQueue)) {
                echo '<div class="alert alert-danger" role="alert">No entries in priority queue.</div><br>';
            } else {
            
                echo '<div class="container border">';

                foreach ($priorityQueue as $row) {

                    echo '<div class="p-card">';

                    echo '<div class="p-card-body">';

                    echo $row['UserName'] . " — " .
                         $row['SongTitle'] . " — " .
                         $row['ArtistName'] . " — " .
                         $row['Label'] . " — " . 
                         $row['File_ID'] . "</div></div><br>";

                }

                echo '</div>';

            }            
        

        /*
        if (empty($priorityQueue)) {
            echo "No entries in priority queue.<br>";
        } else {

            foreach ($priorityQueue as $row) {
                echo $row['UserName'] . " — " .
                     $row['SongTitle'] . " — " .
                     $row['ArtistName'] . " — " .
                     $row['Label'] . " — " . 
                     $row['File_ID'] . " — " . 
                     $row['Amount_Paid'] . "<br>";
            }
        }
        */
        ?>

    </div>

</body>

<?php include('Shared/footer.php'); ?>