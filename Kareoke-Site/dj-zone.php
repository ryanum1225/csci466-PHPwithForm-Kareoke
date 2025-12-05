<?php

// ----------------------------------
// BACKEND PHP (put all logic here)
// ----------------------------------

include('Shared/header.php');

$pdo = require 'connect.php';

session_start();


/* MAIN QUEUE */
$main = $pdo->prepare("
    SELECT
        sul.Entry_ID AS EntryID,
        u.Name AS UserName,
        s.Title AS SongTitle,
        c.Name AS ArtistName,
        sv.Label,
        sf.File_Path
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
        sf.File_Path,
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

    $_SESSION['prior-sort'] = 'amount-paid';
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
        sf.File_Path,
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

    $_SESSION['prior-sort'] = 'timestamp';
}

$priority->execute();
$priorityQueue = $priority->fetchAll(PDO::FETCH_BOTH);

/* POP TOP SONG HANDLING */
if ($_SERVER['REQUEST_METHOD'] == "POST")
{
    if (isset($_POST['type-queue'])) 
    {

        $delete_state = $pdo->prepare("
            DELETE FROM Sign_Up_List
                WHERE Entry_ID = ?;
        ");


        if ($_POST['type-queue'] == "regular")
        {
            $entry_to_pop = $mainQueue[0]['EntryID'];
        }

        elseif ($_POST['type-queue'] == "paid")
        {
            $entry_to_pop = $priorityQueue[0]['EntryID'];
        }

        $delete_state->execute(array($entry_to_pop));

        header('Location: https://students.cs.niu.edu/~z1933561/Kareoke-Site/dj-zone.php');
    }
}

?>

<head>
    <title>DJ Zone</title>
</head>

<body>
    <nav class="navbar navbar-default">
        <div class="container-fluid">
            <div class="navbar-header">
                <a class="navbar-brand" href="#">Karaoke Website</a>
            </div>
            <ul class="nav navbar-nav">
                <li><a href="index.php">Home</a></li>
                <li><a href="sign-up1.php">Sign Up</a></li>
                <li class="active"><a href="dj-zone.php?prior_order_by=<?php echo $_SESSION['prior-sort'];  ?>">DJ Zone</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="row">
            <div class="col-sm-6">
                <h2>Main Queue</h2>

                <br>
                <br>
                <br>

                <?php
                if (empty($mainQueue)) {
                    echo '<div class="alert alert-danger" role="alert">No entries in main queue.</div><br>';
                } else {

                    foreach ($mainQueue as $row) {

                        echo '<div class="p-card">';

                            echo '<div class="p-card-body">';

                            echo $row['UserName'] . " — " .
                                 $row['SongTitle'] . " — " .
                                 $row['ArtistName'] . " — " .
                                 $row['Label'] . " — " . 
                                 $row['File_Path'] . "</div></div><br>";

                    }

                

                }
                ?>

            </div>

        


            <div class="col-sm-6">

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
            
                        

                        foreach ($priorityQueue as $row) {

                            echo '<div class="p-card">';

                            echo '<div class="p-card-body">';

                            echo $row['UserName'] . " — " .
                                 $row['SongTitle'] . " — " .
                                 $row['ArtistName'] . " — " .
                                 $row['Label'] . " — " . 
                                 $row['File_Path'] . " — $" .
                                 $row['Amount_Paid'] . "</div></div><br>";

                        }

                        

                    }            
        
                ?>
            
            </div>
        </div>

        <br>
        <br>

        <div class="border translate-middle">
            <h2>Pop top entry</h2>
            <form method="POST" action="https://students.cs.niu.edu/~z1933561/Kareoke-Site/dj-zone.php?prior_order_by=<?php echo $_SESSION['prior-sort'];  ?>">
                <label for="reg-queue">Regular Queue</label>
                <input type="radio" id="reg-queue" name="type-queue" value="regular">

                <label for="paid-queue">Paid Queue</label>
                <input type="radio" id="paid-queue" name="type-queue" value="paid">

                <button type="submit" class="btn btn-primary">Submit</button>
            </form>
        </div>
    </div>

</body>

<?php include('Shared/footer.php'); ?>