<?php
session_start();

if (!isset($_SESSION["students"])) {
    $_SESSION["students"] = [];
}

$error_messages = [];
$lastName = $firstName = $middleName = $gender = $civilStatus = $dateOfBirth = $placeOfBirth = $nationality = $religion = $contactNo = $email = $street = $barangay = $city = $province = "";

if (isset($_POST["addStudent"])) {
    $lastName = $_POST["lname"];
    $firstName = $_POST["fname"];
    $middleName = $_POST["mname"];
    $gender = $_POST["gender"];
    $civilStatus = $_POST["civilstatus"];
    $dateOfBirth = $_POST["dateofbirth"];
    $placeOfBirth = $_POST["placeofbirth"];
    $nationality = $_POST["nationality"];
    $religion = $_POST["religion"];
    $contactNo = $_POST["contactno"];
    $email = $_POST["email"];
    $street = $_POST["street"];
    $barangay = $_POST["barangay"];
    $city = $_POST["city"];
    $province = $_POST["Province"];

    if (empty($lastName)) $error_messages['lname'] = "Last name is required.";
    if (empty($firstName)) $error_messages['fname'] = "First name is required.";
    if (empty($dateOfBirth)) $error_messages['dateofbirth'] = "Date of birth is required.";
    if (empty($placeOfBirth)) $error_messages['placeofbirth'] = "Place of birth is required.";
    if (empty($nationality)) $error_messages['nationality'] = "Nationality is required.";
    if (empty($religion)) $error_messages['religion'] = "Religion is required.";
    if (empty($contactNo)) $error_messages['contactno'] = "Contact number is required.";
    if (empty($email)) $error_messages['email'] = "Email is required.";
    if (empty($street)) $error_messages['street'] = "Street is required.";
    if (empty($barangay)) $error_messages['barangay'] = "Barangay is required.";
    if (empty($city)) $error_messages['city'] = "City is required.";
    if (empty($province)) $error_messages['Province'] = "Province is required.";

    if (empty($error_messages)) {
        $lastId = !empty($_SESSION["students"]) ? (int)substr(end($_SESSION["students"])['studentNo'], -3) : 0;
        $newId = str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);
        $studentNo = "STU2025" . $newId;

        $newStudent = [
            "studentNo" => $studentNo,
            "lastName" => $lastName, "firstName" => $firstName, "middleName" => $middleName,
            "gender" => $gender, "civilStatus" => $civilStatus, "dateOfBirth" => $dateOfBirth,
            "placeOfBirth" => $placeOfBirth, "nationality" => $nationality, "religion" => $religion,
            "contactNo" => $contactNo, "email" => $email,
            "address" => $street . ", " . $barangay . ", " . $city . ", " . $province,
            "status" => "" 
        ];

        array_push($_SESSION["students"], $newStudent);

        header("Location: students.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="https://dct.edu.ph/wp-content/themes/wp-bootstrap-creative-agency/img/dctLogo.png" type="image/x-icon">
    <title>Form</title>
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
                        <a class="nav-link" href="attendance.php">Attendance</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="form.php">Form</a>
                    </li>
                </ul>
                <form class="d-flex" role="search">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
                    <button class="btn btn-outline-success" type="submit">Search</button>
                </form>
            </div>
        </div>
    </nav>
    <div class="container p-3 shadow-lg">
        <h1 class="text-center">Add Student Form</h1>
        <form action="form.php" method="post" class="was-validated">
            <div class="row">
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="lname" class="form-label">Last Name</label>
                            <input type="text" name="lname" id="lname" class="form-control" placeholder="ex. Dela Cruz" value="<?php echo htmlspecialchars($lastName); ?>" required>
                            <div class="valid-feedback">
                                Valid
                            </div>
                            <div class="invalid-feedback">
                                <?php echo $error_messages['lname'] ?? 'Required'; ?>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="fname" class="form-label">First Name</label> 
                            <input type="text" name="fname" id="fname" class="form-control" placeholder="ex. Juan" value="<?php echo htmlspecialchars($firstName); ?>" required>
                            <div class="valid-feedback">
                                Valid
                            </div>
                            <div class="invalid-feedback">
                                <?php echo $error_messages['fname'] ?? 'Required'; ?>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="mname" class="form-label">Middle Name</label> 
                            <input type="text" name="mname" id="mname" class="form-control" placeholder="ex. Cruz" value="<?php echo htmlspecialchars($middleName); ?>">
                            <div class="valid-feedback">
                                Optional
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Gender</label>
                            <div class="form-check">
                                <input type="radio" name="gender" id="male" value="Male" class="form-check-input" <?php echo ($gender === 'Female' ? '' : 'checked'); ?>>
                                <label for="male" class="form-label">Male</label>
                            </div>
                            <div class="form-check">
                                <input type="radio" name="gender" id="female" value="Female" class="form-check-input" <?php echo ($gender === 'Female' ? 'checked' : ''); ?>>
                                <label for="female" class="form-label">Female</label>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="civilstatus" class="form-label">Civil Status</label>
                            <select name="civilstatus" id="civilstatus" class="form-select" required>
                                <option value="Single">Single</option>
                                <option value="Married" <?php if($civilStatus == 'Married') echo 'selected'; ?>>Married</option>
                                <option value="Divorced" <?php if($civilStatus == 'Divorced') echo 'selected'; ?>>Divorced</option>
                                <option value="Separated" <?php if($civilStatus == 'Separated') echo 'selected'; ?>>Separated</option>
                                <option value="Widowed" <?php if($civilStatus == 'Widowed') echo 'selected'; ?>>Widowed</option>
                            </select>
                            <div class="valid-feedback">
                                Valid
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="dateofbirth" class="form-label">Date of Birth</label>
                            <input type="date" name="dateofbirth" id="dateofbirth" class="form-control" value="<?php echo htmlspecialchars($dateOfBirth); ?>" required>
                            <div class="valid-feedback">
                                Valid
                            </div>
                            <div class="invalid-feedback">
                                <?php echo $error_messages['dateofbirth'] ?? 'Required'; ?>
                            </div>
                        </div>
                        <div class="col-md-8 mb-3">
                            <label for="placeofbirth" class="form-label">Place of Birth</label>
                            <input type="text" name="placeofbirth" id="placeofbirth" class="form-control" placeholder="ex. Tarlac City" value="<?php echo htmlspecialchars($placeOfBirth); ?>" required>
                            <div class="valid-feedback">
                                Valid
                            </div>
                            <div class="invalid-feedback">
                                <?php echo $error_messages['placeofbirth'] ?? 'Required'; ?>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="nationality" class="form-label">Nationality</label>
                            <input type="text" name="nationality" id="nationality" class="form-control" placeholder="ex. Filipino" value="<?php echo htmlspecialchars($nationality); ?>" required>
                            <div class="valid-feedback">
                                Valid
                            </div>
                            <div class="invalid-feedback">
                                <?php echo $error_messages['nationality'] ?? 'Required'; ?>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="religion" class="form-label">Religion</label>
                            <input list="religions" name="religion" id="religion" class="form-control" placeholder="ex. Roman Catholic" value="<?php echo htmlspecialchars($religion); ?>" required>
                            <datalist id="religions">
                                <option value="Roman Catholic">Roman Catholic</option>
                                <option value="INC">INC</option>
                                <option value="Islam">Islam</option>
                                <option value="Others">Others</option>
                            </datalist>
                            <div class="valid-feedback">
                                Valid
                            </div>
                            <div class="invalid-feedback">
                                <?php echo $error_messages['religion'] ?? 'Required'; ?>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="contactno" class="form-label">Contact No.</label>
                            <input type="tel" name="contactno" id="contactno" pattern="09[0-9]{9}" class="form-control" placeholder="09XXXXXXXX" value="<?php echo htmlspecialchars($contactNo); ?>" required>
                            <div class="valid-feedback">
                                Valid
                            </div>
                            <div class="invalid-feedback">
                                <?php echo $error_messages['contactno'] ?? 'Invalid Pattern'; ?>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" class="form-control" placeholder="ex. JuanD@email.com" value="<?php echo htmlspecialchars($email); ?>" required>
                            <div class="valid-feedback">
                                Valid
                            </div>
                            <div class="invalid-feedback">
                                <?php echo $error_messages['email'] ?? 'Required'; ?>
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label for="street" class="form-label">Street</label> 
                            <input type="text" name="street" id="street" class="form-control" placeholder="ex. 85th Subd. " value="<?php echo htmlspecialchars($street); ?>" required>
                            <div class="valid-feedback">
                                Valid
                            </div>
                            <div class="invalid-feedback">
                                <?php echo $error_messages['street'] ?? 'Required'; ?>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="barangay" class="form-label">Barangay</label>
                            <input type="text" name="barangay" id="barangay" class="form-control" placeholder="ex. Sto. Rosario" value="<?php echo htmlspecialchars($barangay); ?>" required>
                            <div class="valid-feedback">
                                Valid
                            </div>
                            <div class="invalid-feedback">
                                <?php echo $error_messages['barangay'] ?? 'Required'; ?>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="city" class="form-label">City</label>
                            <input type="text" name="city" id="city" class="form-control" placeholder="ex. Capas" value="<?php echo htmlspecialchars($city); ?>" required>
                            <div class="valid-feedback">
                                Valid
                            </div>
                            <div class="invalid-feedback">
                                <?php echo $error_messages['city'] ?? 'Required'; ?>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="Province" class="form-label">Province</label>
                            <input type="text" name="Province" id="Province" class="form-control" placeholder="ex. Tarlac" value="<?php echo htmlspecialchars($province); ?>" required>
                            <div class="valid-feedback">
                                Valid
                            </div>
                            <div class="invalid-feedback">
                                <?php echo $error_messages['Province'] ?? 'Required'; ?>
                            </div>
                        </div>
                    </div>
                    <input type="submit" name="addStudent" value="Add Student" class="btn btn-success btn-lg">
                </div>

            </div>
        </form>
    </div>
</body>
</html>