<?php
    include('Shared/header.php');
    session_start();
?>

<head>
    <link rel="stylesheet" href="Shared/sign-up-table.css">
</head>

<?php
    $pdo = require 'connect.php';

    // Create view specifically for this sign-up page.
    $view_check = $pdo->exec("CREATE OR REPLACE VIEW Song_With_Artist AS SELECT s.Song_ID AS Song_ID, s.Title AS Title, c.Name AS Artist_Name, s.Year AS Year, s.Genre AS Genre FROM Song AS s JOIN Song_Contribution AS sc ON (s.Song_ID = sc.Song_ID) JOIN Contributor AS c ON (sc.Contributor_ID = c.Contributor_ID) WHERE (sc.Role = 'Artist' OR sc.Role = 'Band');");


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
                <li><a href="dj-zone.php">DJ Zone</a></li>
            </ul>
        </div>
    </nav>

    
        <?php
            $columns = array('Song_Title', 'Artist_Name', 'Year', 'Genre');
            $column = isset($_GET['column']) && in_array($_GET['column'], $columns) ? $_GET['column'] : $columns[0];
            $sort_order = isset($_GET['order']) && strtolower($_GET['order']) == 'desc' ? 'DESC' : 'ASC';

            // Check if anything has been searched yet. If not, then use default query.
            if (isset($_POST['search-query']) AND isset($_POST['search-filter']))
            {
                // List of if statements that checks for specific filters.
                if ($_POST['search-filter'] == "artist-name")
                {
                    $sql_command = $pdo->prepare("SELECT DISTINCT swa.Song_ID AS Song_ID, swa.Title AS Song_Title, swa.Artist_Name AS Artist_Name, swa.Year AS Year, swa.Genre AS Genre FROM Song_With_Artist AS swa JOIN Song_Contribution AS sc ON (swa.Song_ID = sc.Song_ID) JOIN Contributor AS c ON (sc.Contributor_ID = c.Contributor_ID) WHERE (sc.Role != 'Artist' AND sc.Role != 'Band') AND (LOWER(swa.Artist_Name) LIKE CONCAT('%', LOWER(?), '%')) ORDER BY $column $sort_order");
                    $sql_command->execute(array($_POST['search-query']));
                }

                elseif ($_POST['search-filter'] == "contributor-name") 
                {
                    $sql_command = $pdo->prepare("SELECT DISTINCT swa.Song_ID AS Song_ID, swa.Title AS Song_Title, swa.Artist_Name AS Artist_Name, swa.Year AS Year, swa.Genre AS Genre FROM Song_With_Artist AS swa JOIN Song_Contribution AS sc ON (swa.Song_ID = sc.Song_ID) JOIN Contributor AS c ON (sc.Contributor_ID = c.Contributor_ID) WHERE (sc.Role != 'Artist' AND sc.Role != 'Band') AND (LOWER(c.Name) LIKE CONCAT('%', LOWER(?), '%')) ORDER BY $column $sort_order");
                    $sql_command->execute(array($_POST['search-query']));
                }

                elseif ($_POST['search-filter'] == "song-title")
                {
                    $sql_command = $pdo->prepare("SELECT DISTINCT swa.Song_ID AS Song_ID, swa.Title AS Song_Title, swa.Artist_Name AS Artist_Name, swa.Year AS Year, swa.Genre AS Genre FROM Song_With_Artist AS swa JOIN Song_Contribution AS sc ON (swa.Song_ID = sc.Song_ID) JOIN Contributor AS c ON (sc.Contributor_ID = c.Contributor_ID) WHERE (sc.Role != 'Artist' AND sc.Role != 'Band') WHERE (LOWER(swa.Title) LIKE CONCAT('%', LOWER(?), '%')) ORDER BY $column $sort_order");
                    $sql_command->execute(array($_POST['search-query']));
                }

                else
                {
                    $sql_command = $pdo->prepare("SELECT DISTINCT swa.Song_ID AS Song_ID, swa.Title AS Song_Title, swa.Artist_Name AS Artist_Name, swa.Year AS Year, swa.Genre AS Genre FROM Song_With_Artist AS swa JOIN Song_Contribution AS sc ON (swa.Song_ID = sc.Song_ID) JOIN Contributor AS c ON (sc.Contributor_ID = c.Contributor_ID) WHERE (sc.Role != 'Artist' AND sc.Role != 'Band') AND ((LOWER(swa.Artist_Name) LIKE CONCAT('%', LOWER(?), '%')) OR (LOWER(c.Name) LIKE CONCAT('%', LOWER(?), '%')) OR (LOWER(swa.Title) LIKE CONCAT('%', LOWER(?), '%'))) ORDER BY $column $sort_order");
                    $sql_command->execute(array($_POST['search-query'], $_POST['search-query'], $_POST['search-query']));
                }
            }

            // The statement that outputs when nothing is searched.
            else 
            {
                $sql_command = $pdo->prepare("SELECT DISTINCT swa.Song_ID AS Song_ID, swa.Title AS Song_Title, swa.Artist_Name AS Artist_Name, swa.Year AS Year, swa.Genre AS Genre FROM Song_With_Artist AS swa JOIN Song_Contribution AS sc ON (swa.Song_ID = sc.Song_ID) JOIN Contributor AS c ON (sc.Contributor_ID = c.Contributor_ID) WHERE (sc.Role != 'Artist' AND sc.Role != 'Band') ORDER BY $column $sort_order");
                $sql_command->execute();
            }

            if ($sql_command)
            {
                $up_or_down = str_replace(array('ASC','DESC'), array('up','down'), $sort_order); 
                $asc_or_desc = $sort_order == 'ASC' ? 'desc' : 'asc';
                $add_class = ' class="highlight"';
            ?>
        <div class="container">
            <h1>Sign-Up</h1>
            <hr>

            <h2>Song Select:</h2>

            <form method="POST" action="sign-up1.php">
                <select name="search-filter">
                    <option value="all">Search All</option>
                    <option value="song-title">Filter By Song Name</option>
                    <option value="artist-name">Filter By Artist Name</option>
                    <option value="contributor-name">Filter By Contributor Name</option>
                </select>

                <input type="text" name="search-query">
            
                <button class="btn btn-primary" type="submit">Search</button>
                <button class="btn btn-secondary" href="sign-up1.php<?php echo $_SERVER['QUERY_STRING']; ?>">Clear Filters</button>

            </form>

            <table class="table table-striped table-bordered">
                <thead class="thead-dark">
                    <tr>
                        <th><a href="sign-up1.php?column=Song_Title&order=<?php echo $asc_or_desc; ?>">Title<i class="fas fa-sort<?php echo $column == 'Song_Title' ? '-' . $up_or_down : ''; ?>"></i></a></th>
                        <th><a href="sign-up1.php?column=Artist_Name&order=<?php echo $asc_or_desc; ?>">Artist<i class="fas fa-sort<?php echo $column == 'Artist_Name' ? '-' . $up_or_down : ''; ?>"></i></th>
                        <th><a href="sign-up1.php?column=Year&order=<?php echo $asc_or_desc; ?>">Year Released<i class="fas fa-sort<?php echo $column == 'Year' ? '-' . $up_or_down : ''; ?>"></i></a></th>
                        <th><a href="sign-up1.php?column=Genre&order=<?php echo $asc_or_desc; ?>">Genre<i class="fas fa-sort<?php echo $column == 'Genre' ? '-' . $up_or_down : ''; ?>"></i></a></th>
                    </tr>
                </thead>
                <tbody>
                <?php

                // Loop through each row fetched by our prepared statement earlier.
                while ($row = $sql_command->fetch(PDO::FETCH_ASSOC))
                {
                    $contrib_command = $pdo->query('SELECT c.Name AS Name, sc.Role AS Role FROM Song_Contribution AS sc JOIN Contributor AS c ON (sc.Contributor_ID = c.Contributor_ID) WHERE sc.Song_ID = ' . $row['Song_ID'] . ' AND (sc.Role !="Artist" AND sc.Role != "Band");');
                    $link_to_next_step = "sign-up2.php?song-code=" . $row['Song_ID'];

                    ?>

                    <tr>
                        <td<?php echo $column == 'Song_Tiles' ? $add_class : ''; ?>><a href=<?php echo $link_to_next_step; ?>><?php echo $row['Song_Title']; ?></a></td>
                        <td<?php echo $column == 'Artist_Name' ? $add_class : ''; ?>><?php echo $row['Artist_Name']; ?></td>
                        <td<?php echo $column == 'Year' ? $add_class : ''; ?>> <?php echo $row['Year']; ?></td>
                        <td<?php echo $column == 'Genre' ? $add_class : ''; ?>><?php echo $row['Genre']; ?></td>
                    </tr>

                    <tr>

                        <td colspan="4">

                            <table class="table table-striped">

                                <tr>

                                    <th>Contributor Name</th>
                                    <th>Contributor Role</th>

                                </tr>

                            <?php while ($contrib_row = $contrib_command->fetch(PDO::FETCH_ASSOC))
                            { ?>
                                <tr>

                                    <td><?php echo $contrib_row['Name']; ?></td>
                                    <td><?php echo $contrib_row['Role']; ?></td>

                                </tr>
                            <?php } ?>

                        </table>

                        </td>


                    </tr>
                <?php 
                }
            ?>
            </tbody>
        </table>
            </div>
        <?php
        $contrib_command->free();
            }
        ?>

</body>

<?php
    $allSongRes->free();

    include('Shared/footer.php');
?>