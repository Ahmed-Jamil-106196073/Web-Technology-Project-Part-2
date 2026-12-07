<?php
/*
    Name: Abdulrahman Shehada
    Student ID: 106640017
    Group: HTML Warriors
    Role: Process EOI and Validation

    This page checks the information entered in the
    application form and saves valid applications
    into the MySQL database.

    I used ChatGPT to help with PHP code and validation Error messages.
*/

session_start();

header('Cache-Control: no-store');


// ==========================================
// 1. REDIRECTION AND ACCESS PROTECTION
// ==========================================

function redirectTo($location): void
{
    session_write_close();

    header('Location: ' . $location, true, 303);

    exit;
}

// Prevent direct access through the browser URL.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectTo('apply.php');
}

// Verify the security token from the application form.
$submittedToken = $_POST['csrf_token'] ?? '';

if (
    !is_string($submittedToken) ||
    empty($_SESSION['eoi_token']) ||
    !hash_equals($_SESSION['eoi_token'], $submittedToken)
) {
    $_SESSION['eoi_flash'] = [
        'errors' => [
            'security' =>
                'Your form session is invalid or has expired. Please try again.'
        ]
    ];

    redirectTo('apply.php#application-form');
}


// ==========================================
// 2. INPUT SANITISATION
// ==========================================

$errors = [];

function cleanInput($field): string
{
    global $errors;

    $value = $_POST[$field] ?? '';

    // Reject unexpected arrays and oversized input.
    if (!is_string($value) || strlen($value) > 8000) {
        $errors[$field] = 'Invalid form information was submitted.';
        return '';
    }

    // Remove unnecessary whitespace and slashes.
    $value = trim(stripslashes($value));

    // Reject invalid character encoding.
    if (!preg_match('//u', $value)) {
        $errors[$field] = 'Invalid text encoding.';
        return '';
    }

    // Reject control characters.
    $pattern = $field === 'otherskills'
        ? '/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/'
        : '/[\x00-\x1F\x7F]/';

    if (preg_match($pattern, $value)) {
        $errors[$field] = 'Invalid characters were submitted.';
        return '';
    }

    return $value;
}

// Count characters correctly, including Unicode.
function textLength($value): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($value, 'UTF-8');
    }

    return preg_match_all('/./us', $value);
}

// Retrieve all application fields.
$data = [
    'jobref' => strtoupper(cleanInput('jobref')),
    'firstname' => cleanInput('firstname'),
    'lastname' => cleanInput('lastname'),
    'dob' => cleanInput('dob'),
    'gender' => cleanInput('gender'),
    'street' => cleanInput('street'),
    'suburb' => cleanInput('suburb'),
    'state' => cleanInput('state'),
    'postcode' => cleanInput('postcode'),
    'email' => cleanInput('email'),
    'phone' => cleanInput('phone'),
    'otherskills' => cleanInput('otherskills')
];


// ==========================================
// 3. SERVER-SIDE VALIDATION
// ==========================================

// Job reference: exactly five alphanumeric characters.
if (!preg_match('/^[A-Z0-9]{5}$/D', $data['jobref'])) {
    $errors['jobref'] =
        'Job reference must contain exactly five letters or numbers.';
}

// First name: letters only, maximum 20 characters.
if (!preg_match('/^[A-Za-z]{1,20}$/D', $data['firstname'])) {
    $errors['firstname'] =
        'First name must contain only letters and be 1–20 characters long.';
}

// Last name: letters only, maximum 20 characters.
if (!preg_match('/^[A-Za-z]{1,20}$/D', $data['lastname'])) {
    $errors['lastname'] =
        'Last name must contain only letters and be 1–20 characters long.';
}


// Date of birth validation.
$databaseDob = '';

if (
    preg_match(
        '/^([0-9]{2})\/([0-9]{2})\/([0-9]{4})$/D',
        $data['dob'],
        $dateParts
    )
) {
    $day = (int) $dateParts[1];
    $month = (int) $dateParts[2];
    $year = (int) $dateParts[3];

    if ($year >= 1000 && checkdate($month, $day, $year)) {

        // Convert DD/MM/YYYY to MySQL date format.
        $databaseDob = sprintf(
            '%04d-%02d-%02d',
            $year,
            $month,
            $day
        );

        if ($databaseDob >= date('Y-m-d')) {
            $errors['dob'] =
                'Date of birth must be in the past.';
        }

    } else {
        $errors['dob'] =
            'Please enter a valid calendar date.';
    }

} else {
    $errors['dob'] =
        'Date of birth must use the DD/MM/YYYY format.';
}


// Gender validation.
$allowedGenders = ['Male', 'Female'];

if (!in_array($data['gender'], $allowedGenders, true)) {
    $errors['gender'] =
        'Please select a valid gender option.';
}


// Street address validation.
if (
    $data['street'] === '' ||
    textLength($data['street']) > 40
) {
    $errors['street'] =
        'Street address is required and must not exceed 40 characters.';
}


// Suburb validation.
if (
    $data['suburb'] === '' ||
    textLength($data['suburb']) > 40
) {
    $errors['suburb'] =
        'Suburb is required and must not exceed 40 characters.';
}


// Australian state validation.
$allowedStates = [
    'VIC',
    'NSW',
    'QLD',
    'NT',
    'WA',
    'SA',
    'TAS',
    'ACT'
];

if (!in_array($data['state'], $allowedStates, true)) {
    $errors['state'] =
        'Please select a valid Australian state or territory.';
}


// Postcode validation.
if (!preg_match('/^[0-9]{4}$/D', $data['postcode'])) {
    $errors['postcode'] =
        'Postcode must contain exactly four digits.';
}


// Email validation.
if (
    strlen($data['email']) > 100 ||
    !filter_var($data['email'], FILTER_VALIDATE_EMAIL)
) {
    $errors['email'] =
        'Please enter a valid email address of up to 100 characters.';
}


// Phone number validation.
if (!preg_match('/^[0-9]{8,12}$/D', $data['phone'])) {
    $errors['phone'] =
        'Phone number must contain 8–12 digits without spaces.';
}


// Skills validation.
$allowedSkills = [
    'HTML',
    'CSS',
    'JavaScript',
    'UI/UX Design',
    'Graphic Design',
    'Digital Marketing'
];

$submittedSkills = $_POST['skills'] ?? [];
$selectedSkills = [];

if (!is_array($submittedSkills)) {

    $errors['skills'] =
        'Invalid skills information was submitted.';

} else {

    foreach ($submittedSkills as $skill) {

        if (
            !is_string($skill) ||
            !in_array($skill, $allowedSkills, true)
        ) {
            $errors['skills'] =
                'Please select only the available skill options.';

        } else {
            $selectedSkills[] = $skill;
        }
    }
}

// Remove duplicate skills.
$selectedSkills = array_values(
    array_unique($selectedSkills)
);

// HTML is mandatory in the original application form.
if (!in_array('HTML', $selectedSkills, true)) {
    $errors['skills'] =
        'Please select HTML as a required skill.';
}

$data['skills'] = $selectedSkills;


// Additional skills validation.
if (textLength($data['otherskills']) > 2000) {
    $errors['otherskills'] =
        'Additional skills must not exceed 2,000 characters.';
}


// ==========================================
// 4. VALIDATION ERROR HANDLING
// ==========================================

function returnErrors($errors, $data): void
{
    $_SESSION['eoi_flash'] = [
        'errors' => $errors,
        'old' => $data
    ];

    redirectTo('apply.php#application-form');
}

// Do not insert invalid applications.
if (!empty($errors)) {
    returnErrors($errors, $data);
}


// ==========================================
// 5. DATABASE CONNECTION
// ==========================================

try {

    mysqli_report(
        MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT
    );

    // Reuse the group's existing database connection.
    require_once __DIR__ . '/settings.php';

    if (!isset($conn) || !($conn instanceof mysqli)) {
        throw new RuntimeException(
            'Database connection unavailable.'
        );
    }

    $conn->set_charset('utf8mb4');


    // ======================================
    // 6. CREATE EOI TABLE IF MISSING
    // ======================================

    // This does not replace an existing EOI table.

    $createTable = "
        CREATE TABLE IF NOT EXISTS eoi (

            EOInumber INT NOT NULL AUTO_INCREMENT,

            job_ref VARCHAR(5) NOT NULL,

            first_name VARCHAR(20) NOT NULL,

            last_name VARCHAR(20) NOT NULL,

            date_of_birth DATE NOT NULL,

            gender VARCHAR(10) NOT NULL,

            street_address VARCHAR(40) NOT NULL,

            suburb VARCHAR(40) NOT NULL,

            state VARCHAR(3) NOT NULL,

            postcode VARCHAR(4) NOT NULL,

            email VARCHAR(100) NOT NULL,

            phone VARCHAR(12) NOT NULL,

            skill1 VARCHAR(100) DEFAULT NULL,

            skill2 VARCHAR(100) DEFAULT NULL,

            skill3 VARCHAR(100) DEFAULT NULL,

            skill4 VARCHAR(100) DEFAULT NULL,

            skill5 VARCHAR(100) DEFAULT NULL,

            skill6 VARCHAR(100) DEFAULT NULL,

            other_skills TEXT DEFAULT NULL,

            status ENUM('New', 'Current', 'Final')
                NOT NULL DEFAULT 'New',

            PRIMARY KEY (EOInumber)

        ) ENGINE=InnoDB
          DEFAULT CHARSET=utf8mb4
          COLLATE=utf8mb4_general_ci
    ";

    $conn->query($createTable);


    // ======================================
    // 7. VERIFY THE JOB REFERENCE
    // ======================================

    $jobReference = $data['jobref'];

    $jobCheck = $conn->prepare(
        "SELECT job_ref
         FROM jobs
         WHERE job_ref = ?
         LIMIT 1"
    );

    $jobCheck->bind_param('s', $jobReference);

    $jobCheck->execute();

    $jobCheck->store_result();

    $jobExists = $jobCheck->num_rows === 1;

    $jobCheck->close();

    if (!$jobExists) {

        $errors['jobref'] =
            'The job reference does not match an available position.';

        returnErrors($errors, $data);
    }


    // ======================================
    // 8. PREPARE SKILL VALUES
    // ======================================

    $skill1 = in_array('HTML', $selectedSkills, true)
        ? 'HTML' : null;

    $skill2 = in_array('CSS', $selectedSkills, true)
        ? 'CSS' : null;

    $skill3 = in_array('JavaScript', $selectedSkills, true)
        ? 'JavaScript' : null;

    $skill4 = in_array('UI/UX Design', $selectedSkills, true)
        ? 'UI/UX Design' : null;

    $skill5 = in_array('Graphic Design', $selectedSkills, true)
        ? 'Graphic Design' : null;

    $skill6 = in_array('Digital Marketing', $selectedSkills, true)
        ? 'Digital Marketing' : null;

    $otherSkills = $data['otherskills'] !== ''
        ? $data['otherskills']
        : null;

    $newToken = bin2hex(random_bytes(32));


    // ======================================
    // 9. SECURE DATABASE INSERTION
    // ======================================

    // Prepared statements protect against SQL injection.
    // EOInumber is automatically generated by MySQL.
    // Every new application receives the status New.

    $insert = $conn->prepare(
        "INSERT INTO eoi (

            job_ref,
            first_name,
            last_name,
            date_of_birth,
            gender,
            street_address,
            suburb,
            state,
            postcode,
            email,
            phone,
            skill1,
            skill2,
            skill3,
            skill4,
            skill5,
            skill6,
            other_skills,
            status

        ) VALUES (

            ?, ?, ?, ?, ?, ?, ?, ?, ?,
            ?, ?, ?, ?, ?, ?, ?, ?, ?,
            'New'

        )"
    );

    $insert->bind_param(

        str_repeat('s', 18),

        $data['jobref'],
        $data['firstname'],
        $data['lastname'],
        $databaseDob,
        $data['gender'],
        $data['street'],
        $data['suburb'],
        $data['state'],
        $data['postcode'],
        $data['email'],
        $data['phone'],
        $skill1,
        $skill2,
        $skill3,
        $skill4,
        $skill5,
        $skill6,
        $otherSkills

    );

    $insert->execute();

    // Obtain the newly generated EOI number.
    $eoiNumber = $conn->insert_id;

    $insert->close();

    $conn->close();


    // ======================================
    // 10. SUCCESSFUL APPLICATION
    // ======================================

    // Rotate the security token after successful submission.
    $_SESSION['eoi_token'] = $newToken;

    $_SESSION['eoi_flash'] = [
        'success' => [
            'number' => $eoiNumber,
            'reference' => $jobReference
        ]
    ];

    // Prevent duplicate submissions when refreshing.
    redirectTo('apply.php#application-result');


// ==========================================
// 11. DATABASE ERROR HANDLING
// ==========================================

} catch (Throwable $exception) {

    // Avoid exposing database details or applicant information.
    error_log(
        'EOI processing failed: ' . get_class($exception)
    );

    $errors['database'] =
        'Your application could not be saved. Please try again later.';

    returnErrors($errors, $data);
}