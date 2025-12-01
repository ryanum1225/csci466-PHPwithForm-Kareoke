<?php
    include('Shared/header.php');
?>

<body>
    <nav class="navbar navbar-default">
        <div class="container-fluid">
            <div class="navbar-header">
                <a class="navbar-brand" href="#">Kareoke Website</a>
            </div>
            <ul class="nav navbar-nav">
                <li><a href="index.php">Home</a></li>
                <li class="active"><a href="sign-up.php">Sign Up</a></li>
                <li><a href="dj-zone.php">DJ Zone</a></li>
            </ul>
        </div>
    </nav>

    <div class="container">

        <?php
            $columns = array('Title', 'Artist', 'Year Released', 'Genre');
        ?>

        <h2>Song Select:</h2>
        <table class="table table-striped">
            <thead class="thead-dark">
                <tr>
                    <th scope="col">Title</th>
                    <th scope="col">Artist</th>
                    <th scope="col">Year Released</th>
                    <th scope="col">Genre</th>
                </tr>
            </thead>
            <tbody>
            <?php
                $pdo = require 'connect.php';
                $sql = 'SELECT s.Song_ID, s.Title, c.Name, s.Year, s.Genre FROM Song AS s LEFT JOIN Song_Contribution AS sc ON (s.Song_ID = sc.Song_ID) LEFT JOIN Contributor AS c ON (sc.Contributor_ID = c.Contributor_ID) WHERE c.Type = "Person" OR c.Type = "Band"';
//              $prepedVerQuery = $pdo->prepare('SELECT Label FROM Song_Version WHERE Song_ID = ?');
                $allSongRes = $pdo->query($sql);

                while ($row = $allSongRes->fetch(PDO::FETCH_ASSOC))
                {
                    echo "<tr>";
                        echo "<td>" . $row['Title'] . "</td>";
                        echo "<td>" . $row['Name'] . "</td>";
                        echo "<td>" . $row['Year'] . "</td>";
                        echo "<td>" . $row['Genre'] . "</td>";

//                        echo '<table class="table">';
//                            echo "<tr>";
//                                echo "<th>Versions</th>";
//                            echo "<tr>";

//                           $prepedVerQuery->execute(array($row['Song_ID']));

//                            while ($subRow = $prepedVerQuery->fetch(PDO::FETCH_ASSOC))
//                            {
//                                echo "<tr>";
//                                    echo "<td>" . $subRow['Label'] . "</td>";
//                                echo "</tr>";

//                                echo "<tr>";

//                                echo "</tr>";
//                            }

//                        echo "</table>";

                    echo "</tr>";
                }
            ?>
            </tbody>
        </table>

    </div>

</body>

<?php
    include('Shared/footer.php');
?>