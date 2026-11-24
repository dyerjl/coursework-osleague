    <!-- Bootstrap 5 -->
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link href="site.css" rel="stylesheet">

    <!-- Your site styles (optional but recommended for consistency) -->
 

    <?php
    session_start();
    echo("<br><br><br><br>");
    print_r($_SESSION);
    ?>
<nav class="navbar navbar-expand-lg navbar-custom fixed-top shadow-sm">
    <div class="container">
        <div class="collapse navbar-collapse" id="navbarNav">

            <!-- Left / Center Nav -->
            <ul class="navbar-nav ms-auto me-3">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="statistics.php">Stats</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="fixtures.php">Fixtures</a>
                </li>        

                

                <?php if ($_SESSION["role"] == 2) { ?>

                    <li class="nav-item">
                        <a class="nav-link" href="editusers.php">Edit Users</a>
                    </li>

                <?php } ?>

            </ul>

            <!-- Login / User Area -->
            <div class="d-flex align-items-center">

                <?php

                if (empty($_SESSION["loggedinuser"])) {

                    echo '<a href="login.php" class="btn btn-success btn-sm">Login</a>';

                } else {

                ?>
                    <div class="dropdown">
                        <button type="button" class="btn btn-outline-light btn-sm dropdown-toggle" data-bs-toggle="dropdown">

                            <?php echo htmlspecialchars($_SESSION["firstname"]); ?>

                        </button>

                        <ul class="dropdown-menu">

                            <li>
                                <a class="dropdown-item text-danger" href="logout.php">
                                    Logout
                                </a>
                            </li>

                        </ul>
                    </div>
                <?php
                }

                ?>
                

            </div> 

        </div>

    </div>
</nav>