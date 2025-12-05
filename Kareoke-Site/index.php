<?php
    include('Shared/header.php');
    session_start();

    if (!isset($_SESSION['prior-sort']))
    {
        $_SESSION['prior-sort'] = 'timestamp';
    }
?>

<head>
    <title>Home</title>
</head>

<body>
    <nav class="navbar navbar-default">
            <div class="container-fluid">
                <div class="navbar-header">
                    <a class="navbar-brand" href="index.php">Karaoke Website</a>
                </div>
                <ul class="nav navbar-nav">
                    <li class="active"><a href="index.php">Home</a></li>
                    <li><a href="sign-up1.php">Sign Up</a></li>
                    <li><a href="dj-zone.php?prior_order_by=<?php echo $_SESSION['prior-sort'];  ?>">DJ Zone</a></li>
                </ul>
            </div>
        </nav>

    <div class="container">
        
        <div class="jumbotron">
            <h1 class="display-4 text-center">Welcome to the Karaoke Handler!</h1>
            <hr class="my-4">
            <p class="lead">To get started, click the button below!</p>
            <p class="lead">
                <a href="sign-up1.php" class="btn btn-primary btn-lg">Get Started!</a>
            </p>
        </div>

    </div>
</body>



<?php
    include('Shared/footer.php');
?>