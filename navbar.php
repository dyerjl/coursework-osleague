<nav class="navbar navbar-expand-lg navbar-custom fixed-top shadow-sm">
    <div class="container">

        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center" href="index.php">
        </a>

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

                

                    

               

                

                <?php if ($_SESSION["Role"] == "Manager") { ?>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Booking System
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="bookingrequest.php">Make Booking</a></li>
                            <li><a class="dropdown-item" href="mybookings.php">My Bookings</a></li>
                            <li><a class="dropdown-item" href="previousbookings.php">My Bookings History</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Job System
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="jobs.php">Pending Jobs</a></li>
                            <li><a class="dropdown-item" href="myjobs.php">My Jobs</a></li>
                            <li><a class="dropdown-item" href="previousjobs.php">My Job History</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Admin
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="vehicle.php">Vehicle Admin</a></li>
                            <li><a class="dropdown-item" href="useradmin.php">User Admin</a></li>
                            <li><a class="dropdown-item" href="addcostcode.php">Costcodes</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Reports
                        </a>

                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="driverreport.php">Driver Report</a></li>
                        </ul>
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
                        <a class="btn btn-outline-light btn-sm dropdown-toggle"
                        href="#"
                        role="button"
                        data-bs-toggle="dropdown">

                            <?php echo htmlspecialchars($_SESSION["firstname"]); ?>

                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">

                            <li>
                                <a class="dropdown-item" href="useradmin.php">
                                    Edit Profile
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="confirmpassword.php">
                                    Change Password
                            </li>

                            <li><hr class="dropdown-divider"></li>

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