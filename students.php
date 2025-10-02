<?php
session_start();

if (!isset($_SESSION["students"])) {
    $_SESSION["students"] = [];
}

if (isset($_POST['btnDelete'])) {
    unset($_SESSION['students'][$_POST['btnDelete']]);
    
    $_SESSION["students"] = array_values($_SESSION["students"]);
    header("Location: students.php");
    exit;
}

$totalStudents = count($_SESSION["students"]);
$presentCount = 0;
$absentCount = 0;
foreach ($_SESSION["students"] as $student) {
    if ($student['status'] == 'present') $presentCount++;
    if ($student['status'] == 'absent') $absentCount++;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="https://dct.edu.ph/wp-content/themes/wp-bootstrap-creative-agency/img/dctLogo.png" type="image/x-icon">
    <title>Students</title>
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
                        <a class="nav-link active" aria-current="page" href="students.php">Students</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="attendance.php">Attendance</a>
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
        <div class="row">
            <div class="col-md-4">
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <div class="card bg-primary bg-gradient text-white">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $totalStudents; ?></h5>
                                <p class="card-text">Total Students</p>
                                <a href="form.php" class="btn btn-outline-light">Add Student</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 mb-3">
                        <div class="card bg-success bg-gradient text-white">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $presentCount; ?></h5>
                                <p class="card-text">Total Present</p>
                                <a href="attendance.php" class="btn btn-outline-light">See More...</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 mb-3">
                        <div class="card bg-danger bg-gradient text-white">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo $absentCount; ?></h5>
                                <p class="card-text">Total Absent</p>
                                <a href="attendance.php" class="btn btn-outline-light">See More...</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="table-responsive rounded pb-0">
                    <table class="table table-bordered table-hover mb-0 text-nowrap">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Student No.</th>
                                <th>Name</th>
                                <th>Status</th>
                                <th>Gender</th>
                                <th>Civil Status</th>
                                <th>Nationality</th>
                                <th>Date of Birth</th>
                                <th>Place of Birth</th>
                                <th>Address</th>
                                <th>Religion</th>
                                <th>Contact No.</th>
                                <th>Email</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="students-table-body">
                           <?php if (empty($_SESSION["students"])) : ?>
                                <tr>
                                    <td colspan="14" >No Data!</td>
                                </tr>
                            <?php else : ?>
                                <?php foreach ($_SESSION["students"] as $index => $student) : ?>
                                    <tr>
                                        <td><?php echo $index + 1; ?></td>
                                        <td><?php echo htmlspecialchars($student['studentNo']); ?></td>
                                        <td><?php echo htmlspecialchars($student['firstName'] . ' ' . $student['middleName'] . ' ' . $student['lastName']); ?></td>
                                        <td>
                                            <?php if ($student['status'] == 'present') : ?>
                                                <span class="badge bg-success">Present</span>
                                            <?php elseif ($student['status'] == 'absent') : ?>
                                                <span class="badge bg-danger">Absent</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($student['gender']); ?></td>
                                        <td><?php echo htmlspecialchars($student['civilStatus']); ?></td>
                                        <td><?php echo htmlspecialchars($student['nationality']); ?></td>
                                        <td><?php echo htmlspecialchars($student['dateOfBirth']); ?></td>
                                        <td><?php echo htmlspecialchars($student['placeOfBirth']); ?></td>
                                        <td><?php echo htmlspecialchars($student['address']); ?></td>
                                        <td><?php echo htmlspecialchars($student['religion']); ?></td>
                                        <td><?php echo htmlspecialchars($student['contactNo']); ?></td>
                                        <td><?php echo htmlspecialchars($student['email']); ?></td>
                                        <td>
                                            <form action="students.php" method="post" onsubmit="return confirm('Are you sure you want to delete this student?');">
                                                <button type="submit" name="btnDelete" value="<?php echo $index; ?>" class="btn btn-danger btn-sm">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <hr>

        <h1 class="text-center">Departments</h1>

        <div id="carouselExampleCaptions" class="carousel carousel-dark slide">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="3" aria-label="Slide 3"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="4" aria-label="Slide 3"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="5" aria-label="Slide 3"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="6" aria-label="Slide 3"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="7" aria-label="Slide 3"></button>
                <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="8" aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="https://dct.edu.ph/wp-content/uploads/2024/11/GS-Logo-150x150.png" class="d-block w-50 mx-auto" alt="GS Department">
                    <div class="carousel-caption">
                        <h1>Elementary Department</h1>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="https://dct.edu.ph/wp-content/uploads/2024/11/JHS-Logo-300x300.png" class="d-block w-50 mx-auto" alt="GS Department">
                    <div class="carousel-caption">
                        <h1>Junior High School Department</h1>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="https://dct.edu.ph/wp-content/uploads/2024/11/SHS-Logo-300x300.png" class="d-block w-50 mx-auto" alt="GS Department">
                    <div class="carousel-caption">
                        <h1>Senior High School Department</h1>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="https://dct.edu.ph/wp-content/uploads/2024/11/CLA-Logo-300x300.png" class="d-block w-50 mx-auto" alt="GS Department">
                    <div class="carousel-caption">
                        <h1>College of Liberal Arts</h1>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="https://dct.edu.ph/wp-content/uploads/2024/11/CED-Logo-300x300.png" class="d-block w-50 mx-auto" alt="GS Department">
                    <div class="carousel-caption">
                        <h1>College of Education</h1>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="https://dct.edu.ph/wp-content/uploads/2024/11/CHM-Logo-300x300.png" class="d-block w-50 mx-auto" alt="GS Department">
                    <div class="carousel-caption">
                        <h1>College of Hospitality Management</h1>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="https://dct.edu.ph/wp-content/uploads/2024/11/CCS-Logo-300x300.png" class="d-block w-50 mx-auto" alt="GS Department">
                    <div class="carousel-caption">
                        <h1>College of Computer Studies</h1>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="https://dct.edu.ph/wp-content/uploads/2024/11/CBA-Logo-300x300.png" class="d-block w-50 mx-auto" alt="GS Department">
                    <div class="carousel-caption">
                        <h1>College of Business and Accountancy</h1>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="https://dct.edu.ph/wp-content/uploads/2024/11/CCJE-Logo-300x300.png" class="d-block w-50 mx-auto" alt="GS Department">
                    <div class="carousel-caption">
                        <h1>College of Criminal Justice Education</h1>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>

        <hr>

        <h1 class="text-center">PVMGO</h1>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="card border border-dark rounded">
                    <div class="card-body text-center">
                        <h5 class="card-title">Vision</h5>
                        <p class="card-text">A God-loving educational community with passion for truth and compassion for humanity.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card border border-dark rounded">
                    <div class="card-body text-center">
                        <h5 class="card-title">Mission</h5>
                        <p class="card-text">We commit ourselves to promote the truth and holistically transform persons for the service of humanity.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-12 mb-3">
                <div class="card border border-dark rounded">
                    <div class="card-body text-center">
                        <h5 class="card-title">Goals, Core Values, and Objectives</h5>
                        <p class="card-text">We aim to provide a system of cultivating learner-centered practices that promotes the 21st century skills and a way of life that centers on faith, wisdom, patriotism.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card border border-dark rounded">
                    <div class="card-body text-center">
                        <h5 class="card-title">Faith (Fides)</h5>
                        <p class="card-text">Practice acquired understanding of Gospel values in every aspect of life.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card border border-dark rounded">
                    <div class="card-body text-center">
                        <h5 class="card-title">Patriotism (Patria)</h5>
                        <p class="card-text">Inculcate and promote Filipino Christian values.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card border border-dark rounded">
                    <div class="card-body text-center">
                        <h5 class="card-title">Wisdom (Sapentia)</h5>
                        <p class="card-text">Possess knowledge and skills for effective communication to engage oneself in relevant research-based socio-cultural issues.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>