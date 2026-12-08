<?php
/*
    Creative Digital Media Agency
    Group 6 - HTML Warriors

    Part 1 Application Form Developer: Taim Ataallah
    Student ID: 106194433

    Part 2 EOI Integration: Abdulrahman Shehada
    Student ID: 106640017

    This page displays the job application form,
    validation errors and EOI submission confirmation.
*/

session_start();

header('Cache-Control: no-store');

// Create a security token.
if (empty($_SESSION['eoi_token'])) {
    $_SESSION['eoi_token'] = bin2hex(random_bytes(32));
}

// Get messages from process_eoi.php.
$flash = $_SESSION['eoi_flash'] ?? [];

unset($_SESSION['eoi_flash']);

$errors = $flash['errors'] ?? [];
$old = $flash['old'] ?? [];
$success = $flash['success'] ?? null;

// Escape displayed information.
function escapeHtml($value): string
{
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

// Keep previously entered values.
function oldValue($field): string
{
    global $old;

    return escapeHtml($old[$field] ?? '');
}

// Mark invalid fields.
function invalidField($field): string
{
    global $errors;

    return isset($errors[$field]) ? 'true' : 'false';
}

// Get the job reference.
$reference = $_GET['job_reference'] ?? '';

if (
    !is_string($reference) ||
    !preg_match('/^[A-Za-z0-9]{5}$/D', $reference)
) {
    $reference = '';
}

$jobReference = $old['jobref'] ?? strtoupper($reference);

$states = [
    'VIC', 'NSW', 'QLD', 'NT',
    'WA', 'SA', 'TAS', 'ACT'
];

$skills = [
    'HTML',
    'CSS',
    'JavaScript',
    'UI/UX Design',
    'Graphic Design',
    'Digital Marketing'
];

$selectedSkills = $old['skills'] ?? [];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="description"
          content="Apply for a job at Creative Digital Media Agency">

    <meta name="keywords"
          content="Job Application, Creative Digital Media Agency, Careers">

    <meta name="author"
          content="Taim Ataallah, Abdulrahman Shehada">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Apply Now | Creative Digital Media Agency</title>

    <link rel="stylesheet" href="styles/style.css?v=4">

    <style>

        .application-intro {
            max-width: 750px;
            margin-bottom: 35px;
        }

        /* Validation errors */

        .eoi-errors {
            max-width: 1050px;
            margin: 0 auto 35px;
            padding: 25px;
            border: 1px solid #efb4b4;
            border-left: 5px solid #b91c1c;
            border-radius: 10px;
            background-color: #fff3f3;
            color: #791919;
        }

        .eoi-errors h3 {
            margin-top: 0;
        }

        .eoi-errors li {
            margin-bottom: 6px;
        }

        .eoi-errors a {
            text-decoration: underline;
        }

        .application-form [aria-invalid="true"] {
            border: 2px solid #b91c1c !important;
        }

        .eoi-hint {
            margin: 0;
            color: #46534c;
            font-size: 0.9rem;
        }

        /* Successful application */

        .eoi-success {
            max-width: 800px;
            margin: 0 auto;
            padding: 45px;
            border: 1px solid #dfe5dc;
            border-top: 6px solid #527e1c;
            border-radius: 12px;
            background-color: #f7f7f0;
            text-align: center;
        }

        .eoi-success h2 {
            margin: 10px 0;
            font-size: 2rem;
        }

        .eoi-success-icon {
            display: grid;
            place-items: center;
            width: 65px;
            height: 65px;
            margin: 0 auto 20px;
            border-radius: 50%;
            background-color: #c4f36b;
            color: #17231f;
            font-size: 2rem;
            font-weight: 800;
        }

        .eoi-confirmation-details {
            max-width: 450px;
            margin: 25px auto;
            padding: 25px;
            border: 1px solid #dfe5dc;
            border-radius: 10px;
            background-color: #ffffff;
        }

        .eoi-confirmation-details dt {
            color: #46534c;
            font-weight: 700;
        }

        .eoi-confirmation-details dd {
            margin: 5px 0 20px;
            color: #17231f;
            font-size: 1.5rem;
            font-weight: 800;
        }

        .eoi-confirmation-details dd:last-child {
            margin-bottom: 0;
        }

        .eoi-status {
            display: inline-block;
            padding: 5px 18px;
            border-radius: 6px;
            background-color: #e8f7cf;
            color: #365714;
        }

        .eoi-confirmation-actions {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 25px;
        }

        /* Acknowledgement */

        .apply-acknowledgement {
            padding: 55px 0;
            border-top: 1px solid #dce4da;
            background-color: #f7f7f0;
        }

        .apply-acknowledgement-container {
            width: 90%;
            max-width: 1240px;
            margin: 0 auto;
        }

        .apply-acknowledgement-inner {
            padding-left: 25px;
            border-left: 5px solid #527e1c;
        }

        .apply-acknowledgement h2 {
            margin: 0 0 14px;
            font-size: 1.8rem;
            color: #17231f;
        }

        .apply-acknowledgement p {
            max-width: 950px;
            margin: 0 0 12px;
            color: #4d5d54;
        }

        .apply-acknowledgement .eyebrow {
            color: #365714;
        }

        /* Keyboard accessibility */

        .application-section a:focus-visible,
        .application-section button:focus-visible,
        .application-section input:focus-visible,
        .application-section select:focus-visible,
        .application-section textarea:focus-visible {
            outline: 3px solid #365714;
            outline-offset: 4px;
        }

        /* Mobile devices */

        @media (max-width: 760px) {

            .eoi-success {
                padding: 25px 18px;
            }

            .eoi-confirmation-actions {
                flex-direction: column;
            }

            .apply-acknowledgement {
                padding: 40px 0;
            }

        }

    </style>

</head>

<body>

<?php include __DIR__ . '/includes/header.inc'; ?>

<main>

    <!-- Hero section -->

    <section class="hero">

        <p class="eyebrow">JOIN OUR CREATIVE TEAM</p>

        <h1>Your next chapter<br>starts here.</h1>

        <p class="hero-text">
            Ready to turn your creativity into a career?
            Join Creative Digital Media Agency and help us
            build meaningful digital experiences.
        </p>

        <a href="#application-form" class="button">
            <?= $success !== null
                ? 'View Confirmation'
                : 'Start Application' ?>
            &darr;
        </a>

    </section>


    <!-- Application section -->

    <section class="section application-section"
             id="application-form">

        <?php if ($success !== null): ?>

            <!-- Application confirmation -->

            <section class="eoi-success"
                     id="application-result"
                     aria-labelledby="confirmation-heading">

                <div class="eoi-success-icon"
                     aria-hidden="true">

                    &#10003;

                </div>

                <p>APPLICATION RECEIVED</p>

                <h2 id="confirmation-heading">
                    Thank you for applying!
                </h2>

                <p>
                    Your expression of interest has been
                    successfully saved in our recruitment system.
                </p>

                <dl class="eoi-confirmation-details">

                    <dt>Your EOI Number</dt>

                    <dd>
                        <?= escapeHtml($success['number']) ?>
                    </dd>

                    <dt>Job Reference</dt>

                    <dd>
                        <?= escapeHtml($success['reference']) ?>
                    </dd>

                    <dt>Application Status</dt>

                    <dd>
                        <span class="eoi-status">New</span>
                    </dd>

                </dl>

                <p>
                    Please keep your EOI number
                    for future reference.
                </p>

                <div class="eoi-confirmation-actions">

                    <a href="jobs.php" class="button">
                        Explore Other Jobs
                    </a>

                    <a href="index.php" class="button">
                        Return to Home
                    </a>

                </div>

            </section>

        <?php else: ?>

            <div class="section-heading application-intro">

                <p class="eyebrow">
                    YOUR FUTURE STARTS HERE
                </p>

                <h2>Job Application Form</h2>

                <p>
                    Complete the form below to apply for a position
                    at Creative Digital Media Agency.
                    All fields marked with * are required.
                </p>

            </div>


            <!-- Validation errors -->

            <?php if (!empty($errors)): ?>

                <div class="eoi-errors" role="alert">

                    <h3>Please correct the following errors</h3>

                    <p>
                        Your application has not been submitted.
                        Please review your information and try again.
                    </p>

                    <ul>

                        <?php foreach ($errors as $field => $message): ?>

                            <li>

                                <?php if (in_array($field, [
                                    'jobref', 'firstname', 'lastname',
                                    'dob', 'gender', 'street',
                                    'suburb', 'state', 'postcode',
                                    'email', 'phone', 'skills',
                                    'otherskills'
                                ], true)): ?>

                                    <a href="#<?= escapeHtml($field) ?>">
                                        <?= escapeHtml($message) ?>
                                    </a>

                                <?php else: ?>

                                    <?= escapeHtml($message) ?>

                                <?php endif; ?>

                            </li>

                        <?php endforeach; ?>

                    </ul>

                </div>

            <?php endif; ?>


            <!-- Application form -->

            <form action="process_eoi.php"
                  method="post"
                  class="application-form"
                  novalidate>

                <input type="hidden"
                       name="csrf_token"
                       value="<?= escapeHtml($_SESSION['eoi_token']) ?>">


                <!-- Job information -->

                <fieldset class="form-section">

                    <legend>01. Job Information</legend>

                    <div class="form-grid">

                        <div class="form-group">

                            <label for="jobref">
                                Job Reference Number *
                            </label>

                            <input type="text"
                                   id="jobref"
                                   name="jobref"
                                   placeholder="e.g. FD101"
                                   value="<?= escapeHtml($jobReference) ?>"
                                   aria-invalid="<?= invalidField('jobref') ?>"
                                   required>

                            <p class="eoi-hint">
                                Enter exactly five letters or numbers.
                            </p>

                            <p class="eoi-hint">
                                <a href="jobs.php">
                                    View available jobs
                                </a>
                            </p>

                        </div>

                    </div>

                </fieldset>


                <!-- Personal details -->

                <fieldset class="form-section">

                    <legend>02. Personal Details</legend>

                    <div class="form-grid">

                        <div class="form-group">

                            <label for="firstname">
                                First Name *
                            </label>

                            <input type="text"
                                   id="firstname"
                                   name="firstname"
                                   placeholder="Enter your first name"
                                   autocomplete="given-name"
                                   value="<?= oldValue('firstname') ?>"
                                   aria-invalid="<?= invalidField('firstname') ?>"
                                   required>

                            <p class="eoi-hint">
                                Letters only, maximum 20 characters.
                            </p>

                        </div>

                        <div class="form-group">

                            <label for="lastname">
                                Last Name *
                            </label>

                            <input type="text"
                                   id="lastname"
                                   name="lastname"
                                   placeholder="Enter your last name"
                                   autocomplete="family-name"
                                   value="<?= oldValue('lastname') ?>"
                                   aria-invalid="<?= invalidField('lastname') ?>"
                                   required>

                            <p class="eoi-hint">
                                Letters only, maximum 20 characters.
                            </p>

                        </div>

                        <div class="form-group">

                            <label for="dob">
                                Date of Birth *
                            </label>

                            <input type="text"
                                   id="dob"
                                   name="dob"
                                   placeholder="dd/mm/yyyy"
                                   value="<?= oldValue('dob') ?>"
                                   aria-invalid="<?= invalidField('dob') ?>"
                                   required>

                            <p class="eoi-hint">
                                Format: DD/MM/YYYY.
                            </p>

                        </div>

                        <fieldset class="form-group gender-fieldset"
                                  id="gender">

                            <legend>Gender *</legend>

                            <div class="radio-options">

                                <?php foreach (['Male', 'Female'] as $gender): ?>

                                    <label>

                                        <input type="radio"
                                               name="gender"
                                               value="<?= escapeHtml($gender) ?>"
                                               <?= ($old['gender'] ?? '') === $gender
                                                   ? 'checked'
                                                   : '' ?>
                                               aria-invalid="<?= invalidField('gender') ?>"
                                               required>

                                        <?= escapeHtml($gender) ?>

                                    </label>

                                <?php endforeach; ?>

                            </div>

                        </fieldset>

                    </div>

                </fieldset>


                <!-- Address details -->

                <fieldset class="form-section">

                    <legend>03. Address Details</legend>

                    <div class="form-grid">

                        <div class="form-group full-width">

                            <label for="street">
                                Street Address *
                            </label>

                            <input type="text"
                                   id="street"
                                   name="street"
                                   autocomplete="address-line1"
                                   placeholder="Enter your street address"
                                   value="<?= oldValue('street') ?>"
                                   aria-invalid="<?= invalidField('street') ?>"
                                   required>

                            <p class="eoi-hint">
                                Maximum 40 characters.
                            </p>

                        </div>

                        <div class="form-group">

                            <label for="suburb">
                                Suburb / Town *
                            </label>

                            <input type="text"
                                   id="suburb"
                                   name="suburb"
                                   autocomplete="address-level2"
                                   placeholder="Enter your suburb or town"
                                   value="<?= oldValue('suburb') ?>"
                                   aria-invalid="<?= invalidField('suburb') ?>"
                                   required>

                            <p class="eoi-hint">
                                Maximum 40 characters.
                            </p>

                        </div>

                        <div class="form-group">

                            <label for="state">
                                State *
                            </label>

                            <select id="state"
                                    name="state"
                                    autocomplete="address-level1"
                                    aria-invalid="<?= invalidField('state') ?>"
                                    required>

                                <option value="">
                                    Select your state
                                </option>

                                <?php foreach ($states as $state): ?>

                                    <option value="<?= escapeHtml($state) ?>"
                                        <?= ($old['state'] ?? '') === $state
                                            ? 'selected'
                                            : '' ?>>

                                        <?= escapeHtml($state) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <div class="form-group">

                            <label for="postcode">
                                Postcode *
                            </label>

                            <input type="text"
                                   id="postcode"
                                   name="postcode"
                                   inputmode="numeric"
                                   autocomplete="postal-code"
                                   placeholder="e.g. 3000"
                                   value="<?= oldValue('postcode') ?>"
                                   aria-invalid="<?= invalidField('postcode') ?>"
                                   required>

                            <p class="eoi-hint">
                                Enter exactly four digits.
                            </p>

                        </div>

                    </div>

                </fieldset>


                <!-- Contact information -->

                <fieldset class="form-section">

                    <legend>04. Contact Information</legend>

                    <div class="form-grid">

                        <div class="form-group">

                            <label for="email">
                                Email Address *
                            </label>

                            <input type="email"
                                   id="email"
                                   name="email"
                                   autocomplete="email"
                                   placeholder="example@email.com"
                                   value="<?= oldValue('email') ?>"
                                   aria-invalid="<?= invalidField('email') ?>"
                                   required>

                        </div>

                        <div class="form-group">

                            <label for="phone">
                                Phone Number *
                            </label>

                            <input type="tel"
                                   id="phone"
                                   name="phone"
                                   autocomplete="tel"
                                   placeholder="e.g. 0412345678"
                                   value="<?= oldValue('phone') ?>"
                                   aria-invalid="<?= invalidField('phone') ?>"
                                   required>

                            <p class="eoi-hint">
                                Enter 8–12 digits without spaces.
                            </p>

                        </div>

                    </div>

                </fieldset>


                <!-- Skills and experience -->

                <fieldset class="form-section" id="skills">

                    <legend>05. Skills &amp; Experience</legend>

                    <p class="form-description">
                        Select the skills that match your experience.
                        HTML is required.
                    </p>

                    <div class="checkbox-grid">

                        <?php foreach ($skills as $skill): ?>

                            <label>

                                <input type="checkbox"
                                       name="skills[]"
                                       value="<?= escapeHtml($skill) ?>"
                                       <?= in_array($skill, $selectedSkills, true)
                                           ? 'checked'
                                           : '' ?>
                                       <?= $skill === 'HTML'
                                           ? 'required'
                                           : '' ?>>

                                <?= escapeHtml($skill) ?>

                                <?= $skill === 'HTML' ? '*' : '' ?>

                            </label>

                        <?php endforeach; ?>

                    </div>

                    <div class="form-group other-skills">

                        <label for="otherskills">
                            Other Skills (Optional)
                        </label>

                        <textarea id="otherskills"
                                  name="otherskills"
                                  rows="5"
                                  placeholder="Tell us about any additional skills or experience..."
                                  aria-invalid="<?= invalidField('otherskills') ?>"><?= oldValue('otherskills') ?></textarea>

                        <p class="eoi-hint">
                            Maximum 2,000 characters.
                        </p>

                    </div>

                </fieldset>


                <!-- Submit application -->

                <div class="form-submit">

                    <p>
                        Please review your information before submitting.
                    </p>

                    <button type="submit"
                            class="button submit-button">

                        Submit Application &rarr;

                    </button>

                </div>

            </form>

        <?php endif; ?>

    </section>


    <!-- Acknowledgement of Country -->

    <section class="apply-acknowledgement"
             aria-labelledby="apply-acknowledgement-heading">

        <div class="apply-acknowledgement-container">

            <div class="apply-acknowledgement-inner">

                <p class="eyebrow">
                    RESPECT AND INCLUSION
                </p>

                <h2 id="apply-acknowledgement-heading">
                    Acknowledgement of Country
                </h2>

                <p>
                    Creative Digital Media Agency acknowledges
                    the Traditional Custodians of the lands
                    throughout Australia and pays respect to
                    Aboriginal and Torres Strait Islander Elders
                    past and present.
                </p>

                <p>
                    We value diversity, equality and inclusion
                    and welcome applications from people of
                    different backgrounds, cultures and experiences.
                </p>

            </div>

        </div>

    </section>

</main>

<?php include __DIR__ . '/includes/footer.inc'; ?>

</body>

</html>