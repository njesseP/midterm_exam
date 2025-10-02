<?php
session_start();

if (!isset($_SESSION["students"])) {
    $_SESSION["students"] = [];
}

if (isset($_POST['updateStatus'])) {
    $key_to_update = $_POST['student_key'];
    $_SESSION["students"][$key_to_update]['status'] = $_POST['status'];
    header("Location: attendance.php");
    exit;
}

$unmarkedStudents = [];
$presentStudents = [];
$absentStudents = [];

foreach ($_SESSION["students"] as $student) {
    if ($student['status'] == 'present') {
        $presentStudents[] = $student;
    } elseif ($student['status'] == 'absent') {
        $absentStudents[] = $student;
    } else {
        $unmarkedStudents[] = $student;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="https://dct.edu.ph/wp-content/themes/wp-bootstrap-creative-agency/img/dctLogo.png" type="image/x-icon">
    <title>Attendance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Trirong">
</head>
<body>  
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="students.php">
                <img src="https://dct.edu.ph/wp-content/themes/wp-bootstrap-creative-agency/img/dctLogo.png" alt="DCT" width="40" height="40">
                Group 3
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="students.php">Students</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="attendance.php">Attendance</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="form.php">Form</a>
                    </li>
                </ul>
                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form>
            </div>
        </div>
    </nav>
    <div class="container p-3 shadow-lg">
        <h1 class="text-primary">Students <span class="badge bg-primary"><?php echo count($unmarkedStudents); ?></span></h1>
        <div class="row">
            <?php if (empty($unmarkedStudents) && empty($presentStudents) && empty($absentStudents)) : ?>
                <p class="text-muted">No Data!</p>
            <?php endif; ?>
            <?php foreach ($unmarkedStudents as $student) : ?>
                <div class="col-md-3 mb-3">
                    <div class="card border border-primary">
                        <img src="https://static.vecteezy.com/system/resources/previews/009/292/244/non_2x/default-avatar-icon-of-social-media-user-vector.jpg" class="card-img-top" alt="avatar">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($student['firstName'] . ' ' . $student['lastName']); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars($student['studentNo']); ?></p>
                            <div class="dropdown float-end">
                                <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Action
                                </button>
                                <ul class="dropdown-menu">
                                    <li><form action="attendance.php" method="post" class="d-inline">
                                        <input type="hidden" name="student_key" value="<?php echo array_search($student, $_SESSION['students']); ?>">
                                        <input type="hidden" name="status" value="present">
                                        <button type="submit" name="updateStatus" class="dropdown-item">Present</button>
                                    </form></li>
                                    <li><form action="attendance.php" method="post" class="d-inline">
                                        <input type="hidden" name="student_key" value="<?php echo array_search($student, $_SESSION['students']); ?>">
                                        <input type="hidden" name="status" value="absent">
                                        <button type="submit" name="updateStatus" class="dropdown-item">Absent</button>
                                    </form></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <hr>
        <h1 class="text-success">Present <span class="badge bg-success"><?php echo count($presentStudents); ?></span></h1>
        <div class="row">
            <?php foreach ($presentStudents as $student) : ?>
                <div class="col-md-3 mb-3">
                    <div class="card border border-success">
                        <img src="https://static.vecteezy.com/system/resources/previews/009/292/244/non_2x/default-avatar-icon-of-social-media-user-vector.jpg" class="card-img-top" alt="avatar">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($student['firstName'] . ' ' . $student['lastName']); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars($student['studentNo']); ?></p>
                            <div class="dropdown float-end">
                                <button class="btn btn-success dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Action
                                </button>
                                <ul class="dropdown-menu">
                                    <li><form action="attendance.php" method="post" class="d-inline">
                                        <input type="hidden" name="student_key" value="<?php echo array_search($student, $_SESSION['students']); ?>">
                                        <input type="hidden" name="status" value="absent">
                                        <button type="submit" name="updateStatus" class="dropdown-item">Absent</button>
                                    </form></li>
                                    <li><form action="attendance.php" method="post" class="d-inline">
                                        <input type="hidden" name="student_key" value="<?php echo array_search($student, $_SESSION['students']); ?>">
                                        <input type="hidden" name="status" value="">
                                        <button type="submit" name="updateStatus" class="dropdown-item">Remove</button>
                                    </form></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <hr>
        <h1 class="text-danger">Absent <span class="badge bg-danger"><?php echo count($absentStudents); ?></span></h1>
        <div class="row">
            <?php foreach ($absentStudents as $student) : ?>
                <div class="col-md-3 mb-3">
                    <div class="card border border-danger">
                        <img src="https://static.vecteezy.com/system/resources/previews/009/292/244/non_2x/default-avatar-icon-of-social-media-user-vector.jpg" class="card-img-top" alt="avatar">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($student['firstName'] . ' ' . $student['lastName']); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars($student['studentNo']); ?></p>
                            <div class="dropdown float-end">
                                <button class="btn btn-danger dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Action
                                </button>
                                <ul class="dropdown-menu">
                                    <li><form action="attendance.php" method="post" class="d-inline">
                                        <input type="hidden" name="student_key" value="<?php echo array_search($student, $_SESSION['students']); ?>">
                                        <input type="hidden" name="status" value="present">
                                        <button type="submit" name="updateStatus" class="dropdown-item">Present</button>
                                    </form></li>
                                    <li><form action="attendance.php" method="post" class="d-inline">
                                        <input type="hidden" name="student_key" value="<?php echo array_search($student, $_SESSION['students']); ?>">
                                        <input type="hidden" name="status" value="">
                                        <button type="submit" name="updateStatus" class="dropdown-item">Remove</button>
                                    </form></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>