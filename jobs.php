<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

/*
    Creative Digital Media Agency
    Project Part 2 - Job Listings Page

    Original Part 1 Developer: Abdulrahman Shehada
    Student ID: 106640017
    Group 6 - HTML Warriors

    Part 2 database and search functionality developed
    collaboratively by HTML Warriors.

    Features:
    - Dynamic MySQL job listings
    - Secure prepared statements
    - Keyword search and sorting
    - Dynamic search results
    - Responsive and accessible design
    - Dynamic job application links
*/

// Escape output to prevent cross-site scripting.
function escapeHtml($value): string
{
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

// Convert database text into individual list items.
function jobListItems($value): array
{
    if ($value === null || trim((string) $value) === '') {
        return [];
    }

    $raw = trim((string) $value);
    $decoded = json_decode($raw, true);

    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
        return array_values(
            array_filter(
                array_map('strval', $decoded),
                'strlen'
            )
        );
    }

    $parts = preg_split('/\r\n|\r|\n|\s*\|\s*|\s*;\s*/u', $raw);

    return array_values(
        array_filter(
            array_map(static function ($item) {
                return trim(
                    preg_replace('/^\s*(?:[-*\x{2022}]|\d+[.)])\s*/u', '', $item)
                );
            }, $parts),
            'strlen'
        )
    );
}

// Validate the search input.
$search = $_GET['search'] ?? '';

if (!is_string($search)) {
    $search = '';
}

$search = trim(substr($search, 0, 100));

// Validate sorting against approved options.
$sort = $_GET['sort'] ?? 'reference';

$sortOptions = [
    'reference' => 'job_ref ASC',
    'title_asc' => 'job_title ASC, job_ref ASC',
    'title_desc' => 'job_title DESC, job_ref ASC'
];

if (!is_string($sort) || !isset($sortOptions[$sort])) {
    $sort = 'reference';
}

$jobs = [];
$databaseUnavailable = false;
$errorMessage = '';

try {

    require_once __DIR__ . '/settings.php';

    if (!isset($conn) || !($conn instanceof mysqli)) {
        throw new RuntimeException('Database connection unavailable.');
    }

    $conn->set_charset('utf8mb4');

    // Retrieve job information from the MySQL database.
    $query = "
        SELECT
            job_ref,
            job_title,
            job_description,
            salary,
            reports_to,
            responsibilities,
            requirements,
            preferable_requirements,
            location,
            employment_type
        FROM jobs
    ";

    // Search titles, references, descriptions and qualifications.
    if ($search !== '') {

        $query .= "
            WHERE job_title LIKE ? ESCAPE '!'
            OR job_ref LIKE ? ESCAPE '!'
            OR job_description LIKE ? ESCAPE '!'
            OR requirements LIKE ? ESCAPE '!'
            OR preferable_requirements LIKE ? ESCAPE '!'
        ";

    }

    // Sorting is restricted to the approved options above.
    $query .= ' ORDER BY ' . $sortOptions[$sort];

    $statement = $conn->prepare($query);

    if (!$statement) {
        throw new RuntimeException('Unable to prepare job query.');
    }

    if ($search !== '') {

        // Treat special LIKE characters as ordinary text.
        $escapedSearch = str_replace(
            ['!', '%', '_'],
            ['!!', '!%', '!_'],
            $search
        );

        $keyword = '%' . $escapedSearch . '%';

        $statement->bind_param(
            'sssss',
            $keyword,
            $keyword,
            $keyword,
            $keyword,
            $keyword
        );
    }

    $statement->execute();

    $result = $statement->get_result();

    $jobs = $result->fetch_all(MYSQLI_ASSOC);

    $statement->close();

} catch (Throwable $exception) {

    error_log('Jobs page database error: ' . $exception->getMessage());

    $databaseUnavailable = true;

    $errorMessage =
        'Job listings are temporarily unavailable. Please try again later.';
}

$jobCount = count($jobs);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="Discover career opportunities at Creative Digital Media Agency. Search available positions and explore job requirements.">

    <meta name="keywords"
          content="Creative Digital Media Agency, Careers, Jobs, Digital Designer, Web Developer">

    <meta name="author" content="Abdulrahman Shehada">

    <title>Careers &amp; Job Listings | Creative Digital Media Agency</title>

    <link rel="stylesheet" href="styles/style.css?v=4">

    <style>

        /* ==================================
           JOB LISTINGS - PAGE SPECIFIC CSS
           ================================== */

        .careers-main {
            --career-dark: #17231f;
            --career-green: #c4f36b;
            --career-accent: #365714;
            --career-muted: #4d5d54;
            --career-border: #dce4da;
            --career-cream: #f7f7f0;
        }

        .careers-main p {
            overflow-wrap: anywhere;
        }

        .career-container {
            width: 90%;
            max-width: 1240px;
            margin: 0 auto;
        }

        .career-eyebrow {
            margin: 0 0 12px;
            color: var(--career-accent);
            font-size: 0.8rem;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .career-skip-link {
            position: absolute;
            top: -100px;
            left: 20px;
            z-index: 100;
            padding: 12px 20px;
            background: #ffffff;
            color: #17231f;
            font-weight: 700;
            border: 2px solid #17231f;
        }

        .career-skip-link:focus {
            top: 15px;
        }

        /* HERO SECTION */

        .career-hero {
            position: relative;
            overflow: hidden;
            padding: 100px 0 90px;
            background:
                radial-gradient(
                    circle at 85% 20%,
                    rgba(196, 243, 107, 0.15),
                    transparent 35%
                ),
                linear-gradient(135deg, #17231f, #263d30);
            color: #ffffff;
        }

        .career-hero-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.6fr) minmax(0, 1fr);
            align-items: center;
            gap: 70px;
        }

        .career-hero .career-eyebrow {
            color: #c4f36b;
        }

        .career-hero h1 {
            max-width: 740px;
            margin: 0 0 24px;
            font-size: clamp(2.5rem, 5vw, 4.8rem);
            line-height: 1.08;
            letter-spacing: -2px;
            color: #ffffff;
        }

        .career-hero h1 span {
            color: #c4f36b;
        }

        .career-hero-description {
            max-width: 570px;
            margin: 0 0 28px;
            font-size: 1.15rem;
            line-height: 1.8;
            color: #e0e8e1;
        }

        .career-hero .button {
            margin: 0;
        }

        .career-hero-panel {
            padding: 30px;
            border: 1px solid #61786a;
            border-radius: 18px;
            background-color: rgba(255, 255, 255, 0.05);
        }

        .career-hero-panel h2 {
            margin: 0 0 20px;
            font-size: 1.35rem;
            color: #ffffff;
        }

        .career-feature {
            padding: 18px 0;
            border-bottom: 1px solid #61786a;
        }

        .career-feature:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .career-feature strong {
            display: block;
            color: #c4f36b;
            font-size: 1.05rem;
        }

        .career-feature p {
            margin: 5px 0 0;
            color: #e0e8e1;
            font-size: 0.95rem;
        }

        /* CAREER BENEFITS STRIP */

        .career-benefits {
            background: #c4f36b;
            padding: 22px 0;
        }

        .career-benefits-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            text-align: center;
        }

        .career-benefits-grid p {
            margin: 0;
            color: #17231f;
            font-weight: 700;
        }

        /* MAIN JOB SECTION */

        .career-openings {
            padding: 75px 0;
            background-color: #f8faf7;
        }

        .career-heading {
            max-width: 740px;
            margin: 0 auto 35px;
            text-align: center;
        }

        .career-heading h2 {
            margin: 0 0 16px;
            color: #17231f;
            font-size: clamp(2rem, 4vw, 3rem);
            line-height: 1.2;
            letter-spacing: -1px;
        }

        .career-heading > p:last-child {
            margin: 0;
            color: var(--career-muted);
            font-size: 1.05rem;
        }

        /* SEARCH AND SORTING */

        .career-search-panel {
            margin-bottom: 30px;
            padding: 26px;
            background: #ffffff;
            border: 1px solid var(--career-border);
            border-radius: 14px;
            box-shadow: 0 5px 15px rgba(23, 35, 31, 0.04);
        }

        .career-search-grid {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(0, 1fr) auto;
            align-items: end;
            gap: 16px;
        }

        .career-field {
            min-width: 0;
        }

        .career-field label {
            display: block;
            margin-bottom: 8px;
            color: #17231f;
            font-weight: 700;
        }

        .career-field input,
        .career-field select {
            width: 100%;
            min-height: 50px;
            padding: 12px 14px;
            border: 1px solid #87968b;
            border-radius: 7px;
            background: #ffffff;
            color: #17231f;
            font: inherit;
        }

        .career-field input::placeholder {
            color: #59685f;
            opacity: 1;
        }

        .career-search-button {
            min-height: 50px;
            margin: 0;
            background: #17231f;
            border-color: #17231f;
            color: #ffffff;
        }

        .career-search-button:hover {
            background: #c4f36b;
            border-color: #17231f;
            color: #17231f;
        }

        .career-search-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 18px;
        }

        .career-search-hint {
            margin: 0;
            color: var(--career-muted);
            font-size: 0.9rem;
        }

        .career-reset {
            color: var(--career-accent);
            font-weight: 700;
            text-decoration: underline;
            text-underline-offset: 4px;
        }

        .career-results {
            margin-bottom: 22px;
            color: var(--career-muted);
            font-weight: 600;
        }

        .career-results strong {
            color: #17231f;
        }

        /* JOBS LAYOUT */

        .career-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(240px, 300px);
            gap: 30px;
            align-items: start;
        }

        .career-job-list {
            display: grid;
            gap: 25px;
            min-width: 0;
        }

        /* INDIVIDUAL JOB CARDS */

        .career-job-card {
            padding: 30px;
            border: 1px solid var(--career-border);
            border-top: 5px solid #c4f36b;
            border-radius: 14px;
            background-color: #ffffff;
            box-shadow: 0 6px 20px rgba(23, 35, 31, 0.05);
            transition: border-color 0.2s ease,
                        box-shadow 0.2s ease;
        }

        .career-job-card:hover {
            border-color: #87968b;
            border-top-color: #527e1c;
            box-shadow: 0 10px 26px rgba(23, 35, 31, 0.09);
        }

        .career-card-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 18px;
        }

        .career-reference {
            display: inline-block;
            margin: 0;
            padding: 6px 12px;
            border-radius: 6px;
            background: #e8f7cf;
            color: #365714;
            font-size: 0.85rem;
            font-weight: 800;
        }

        .career-position-label {
            margin: 0;
            color: #4d5d54;
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .career-job-card h3 {
            margin: 0 0 12px;
            color: #17231f;
            font-size: clamp(1.65rem, 3vw, 2.2rem);
            line-height: 1.25;
        }

        .career-job-description {
            margin: 0 0 24px;
            color: #4d5d54;
            font-size: 1.05rem;
        }

        /* JOB INFORMATION */

        .career-job-meta {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin: 0 0 26px;
            padding: 20px;
            border-radius: 9px;
            background: #f7f7f0;
        }

        .career-job-meta dt {
            margin-bottom: 5px;
            color: #365714;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.8px;
            text-transform: uppercase;
        }

        .career-job-meta dd {
            margin: 0;
            color: #17231f;
            font-weight: 700;
        }

        .career-job-card h4 {
            margin: 0 0 14px;
            color: #17231f;
            font-size: 1.1rem;
        }

        .career-job-card ol,
        .career-job-card ul {
            margin: 0;
            padding-left: 23px;
            color: #394940;
        }

        .career-job-card li {
            margin-bottom: 8px;
            padding-left: 3px;
        }

        .career-job-card li::marker {
            color: #365714;
            font-weight: 700;
        }

        .career-responsibilities {
            margin-bottom: 24px;
        }

        /* REQUIREMENTS IN TWO COLUMNS */

        .career-requirements-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 26px;
        }

        .career-requirement-box {
            padding: 18px;
            border: 1px solid #dce4da;
            border-radius: 9px;
            background: #f8faf7;
            min-width: 0;
        }

        .career-requirement-label {
            display: inline-block;
            margin: 0 0 10px;
            padding: 4px 10px;
            border-radius: 4px;
            background: #e8f7cf;
            color: #365714;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
        }

        .career-requirement-label.optional {
            background: #e9eeeb;
            color: #3b4b42;
        }

        .career-apply-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            padding-top: 22px;
            border-top: 1px solid #dce4da;
        }

        .career-apply-row p {
            margin: 0;
            color: #4d5d54;
            font-size: 0.9rem;
        }

        .career-apply-row .button {
            margin: 0;
        }

        /* SIDEBAR */

        .career-sidebar {
            display: grid;
            gap: 22px;
            min-width: 0;
        }

        .career-side-card {
            padding: 25px;
            border: 1px solid #dce4da;
            border-radius: 13px;
            background: #ffffff;
        }

        .career-side-card h2 {
            margin: 0 0 15px;
            font-size: 1.5rem;
            line-height: 1.3;
        }

        .career-side-card p {
            font-size: 0.98rem;
        }

        .career-side-dark {
            background: #17231f;
            border-color: #17231f;
            color: #ffffff;
        }

        .career-side-dark .career-eyebrow {
            color: #c4f36b;
        }

        .career-side-dark h2 {
            color: #ffffff;
        }

        .career-side-dark p {
            color: #e0e8e1;
        }

        .career-side-dark ul {
            margin-bottom: 0;
            padding-left: 20px;
            color: #ffffff;
        }

        .career-side-dark li {
            margin-bottom: 10px;
        }

        .career-side-dark li::marker {
            color: #c4f36b;
        }

        /* APPLICATION STEPS */

        .career-steps {
            margin: 0;
            padding: 0;
            list-style: none;
            counter-reset: application-step;
        }

        .career-steps li {
            position: relative;
            min-height: 36px;
            margin-bottom: 20px;
            padding-left: 45px;
            counter-increment: application-step;
        }

        .career-steps li:last-child {
            margin-bottom: 0;
        }

        .career-steps li::before {
            position: absolute;
            left: 0;
            top: 0;
            display: grid;
            place-items: center;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #e8f7cf;
            color: #365714;
            font-weight: 800;
            content: counter(application-step);
        }

        .career-steps strong {
            display: block;
            color: #17231f;
        }

        .career-steps p {
            margin: 4px 0 0;
            color: #4d5d54;
        }

        /* EMPTY STATES */

        .career-empty {
            padding: 45px 25px;
            border: 1px dashed #87968b;
            border-radius: 14px;
            background: #ffffff;
            text-align: center;
        }

        .career-empty h3 {
            margin: 0 0 12px;
            color: #17231f;
            font-size: 1.65rem;
        }

        .career-empty p {
            color: #4d5d54;
        }

        .career-empty .button {
            margin: 10px 0 0;
        }

        /* ACKNOWLEDGEMENT */

        .career-acknowledgement {
            padding: 55px 0;
            border-top: 1px solid #dce4da;
            background: #f7f7f0;
        }

        .career-acknowledgement-inner {
            padding-left: 25px;
            border-left: 5px solid #527e1c;
        }

        .career-acknowledgement h2 {
            margin: 0 0 14px;
            font-size: 1.8rem;
            color: #17231f;
        }

        .career-acknowledgement p:not(.career-eyebrow) {
            max-width: 950px;
            margin: 0 0 12px;
            color: #4d5d54;
        }

        /* KEYBOARD ACCESSIBILITY */

        .career-openings a:focus-visible,
        .career-openings button:focus-visible,
        .career-openings input:focus-visible,
        .career-openings select:focus-visible {
            outline: 3px solid #365714;
            outline-offset: 4px;
        }

        .career-hero a:focus-visible {
            outline: 3px solid #ffffff;
            outline-offset: 5px;
        }

        /* TABLETS */

        @media (max-width: 1000px) {

            .career-hero-grid {
                gap: 35px;
            }

            .career-layout {
                grid-template-columns: minmax(0, 1fr);
            }

            .career-sidebar {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

        }

        /* MOBILE DEVICES */

        @media (max-width: 760px) {

            .career-container {
                width: 90%;
            }

            .career-hero {
                padding: 60px 0;
            }

            .career-hero-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 30px;
            }

            .career-hero h1 {
                font-size: clamp(2.3rem, 8vw, 3.3rem);
                letter-spacing: -1px;
            }

            .career-benefits-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 12px;
            }

            .career-openings {
                padding: 50px 0;
            }

            .career-search-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .career-search-button {
                width: 100%;
            }

            .career-job-card {
                padding: 22px;
            }

            .career-job-meta {
                grid-template-columns: minmax(0, 1fr);
                gap: 15px;
            }

            .career-requirements-grid {
                grid-template-columns: minmax(0, 1fr);
            }

            .career-sidebar {
                grid-template-columns: minmax(0, 1fr);
            }

            .career-apply-row .button {
                width: 100%;
                text-align: center;
            }

            .career-acknowledgement {
                padding: 40px 0;
            }

        }

        @media (prefers-reduced-motion: reduce) {

            html {
                scroll-behavior: auto;
            }

            .careers-main * {
                transition: none;
            }

        }

    </style>

</head>

<body>

<a class="career-skip-link" href="#main-content">
    Skip to main content
</a>

<?php include __DIR__ . '/includes/header.inc'; ?>

<main class="careers-main" id="main-content">

    <!-- CAREERS HERO -->

    <section class="career-hero">

        <div class="career-container career-hero-grid">

            <div>

                <p class="career-eyebrow">
                    Careers at Creative Digital
                </p>

                <h1>
                    Your creativity.
                    <br>
                    <span>Our next chapter.</span>
                </h1>

                <p class="career-hero-description">
                    Turn your ideas into meaningful digital experiences.
                    Join a team that values innovation, collaboration
                    and the ambition to create something extraordinary.
                </p>

                <a href="#open-positions" class="button">
                    Explore Open Positions &darr;
                </a>

            </div>

            <div class="career-hero-panel">

                <h2>Build something meaningful.</h2>

                <div class="career-feature">

                    <strong>01 / Create</strong>

                    <p>
                        Bring imaginative ideas to life through design
                        and technology.
                    </p>

                </div>

                <div class="career-feature">

                    <strong>02 / Collaborate</strong>

                    <p>
                        Work alongside people who share a passion
                        for digital experiences.
                    </p>

                </div>

                <div class="career-feature">

                    <strong>03 / Grow</strong>

                    <p>
                        Develop your skills and contribute to
                        exciting creative projects.
                    </p>

                </div>

            </div>

        </div>

    </section>


    <!-- COMPANY VALUES -->

    <div class="career-benefits">

        <div class="career-container career-benefits-grid">

            <p>Creative Opportunities</p>

            <p>Collaborative Environment</p>

            <p>Inclusive Workplace</p>

        </div>

    </div>


    <!-- AVAILABLE JOBS -->

    <section class="career-openings"
             id="open-positions"
             aria-labelledby="openings-heading">

        <div class="career-container">

            <div class="career-heading">

                <p class="career-eyebrow">
                    Current Opportunities
                </p>

                <h2 id="openings-heading">
                    Find your next opportunity.
                </h2>

                <p>
                    Explore our available positions, discover where
                    your skills fit and take the next step in your career.
                </p>

            </div>


            <!-- SEARCH AND SORT FORM -->

            <form class="career-search-panel"
                  action="jobs.php#open-positions"
                  method="get"
                  role="search"
                  aria-label="Search available jobs">

                <div class="career-search-grid">

                    <div class="career-field">

                        <label for="job-search">
                            Search available jobs
                        </label>

                        <input
                            type="search"
                            id="job-search"
                            name="search"
                            maxlength="100"
                            placeholder="e.g. Developer, Designer, FD101"
                            aria-describedby="career-search-hint"
                            value="<?= escapeHtml($search) ?>"
                        >

                    </div>

                    <div class="career-field">

                        <label for="job-sort">
                            Sort positions
                        </label>

                        <select id="job-sort" name="sort">

                            <option value="reference"
                                <?= $sort === 'reference' ? 'selected' : '' ?>>
                                Job reference
                            </option>

                            <option value="title_asc"
                                <?= $sort === 'title_asc' ? 'selected' : '' ?>>
                                Job title (A-Z)
                            </option>

                            <option value="title_desc"
                                <?= $sort === 'title_desc' ? 'selected' : '' ?>>
                                Job title (Z-A)
                            </option>

                        </select>

                    </div>

                    <button type="submit"
                            class="button career-search-button">
                        Search Jobs
                    </button>

                </div>

                <div class="career-search-bottom">

                    <p class="career-search-hint"
                       id="career-search-hint">
                        Search by job title, reference number,
                        description or qualifications.
                    </p>

                    <?php if ($search !== '' || $sort !== 'reference'): ?>

                        <a href="jobs.php#open-positions"
                           class="career-reset">
                            Reset Search
                        </a>

                    <?php endif; ?>

                </div>

            </form>


            <!-- DYNAMIC RESULTS COUNTER -->

            <?php if (!$databaseUnavailable): ?>

                <p class="career-results" role="status">

                    <?php if ($search !== ''): ?>

                        <strong><?= $jobCount ?></strong>
                        job<?= $jobCount === 1 ? '' : 's' ?>
                        found for
                        "<strong><?= escapeHtml($search) ?></strong>"

                    <?php else: ?>

                        <strong><?= $jobCount ?></strong>
                        open position<?= $jobCount === 1 ? '' : 's' ?>
                        available

                    <?php endif; ?>

                </p>

            <?php endif; ?>


            <div class="career-layout">

                <div class="career-job-list">

                    <!-- DATABASE ERROR -->

                    <?php if ($databaseUnavailable): ?>

                        <div class="career-empty" role="alert">

                            <h3>Unable to load positions</h3>

                            <p>
                                <?= escapeHtml($errorMessage) ?>
                            </p>

                            <a href="jobs.php#open-positions"
                               class="button">
                                Try Again
                            </a>

                        </div>


                    <!-- NO RESULTS -->

                    <?php elseif ($jobCount === 0): ?>

                        <div class="career-empty">

                            <?php if ($search !== ''): ?>

                                <h3>No matching positions</h3>

                                <p>
                                    We couldn't find a position matching
                                    "<strong><?= escapeHtml($search) ?></strong>".
                                </p>

                                <p>
                                    Try a different job title, reference
                                    number or qualification.
                                </p>

                                <a href="jobs.php#open-positions"
                                   class="button">
                                    View All Positions
                                </a>

                            <?php else: ?>

                                <h3>No open positions</h3>

                                <p>
                                    There are currently no vacancies.
                                    Please check again later.
                                </p>

                            <?php endif; ?>

                        </div>


                    <!-- DYNAMIC JOB LISTINGS -->

                    <?php else: ?>

                        <?php foreach ($jobs as $job): ?>

                            <article class="career-job-card">

                                <div class="career-card-top">

                                    <p class="career-reference">

                                        Reference:
                                        <?= escapeHtml($job['job_ref']) ?>

                                    </p>

                                    <p class="career-position-label">

                                        <?php if (!empty($job['employment_type'])): ?>

                                            <?= escapeHtml($job['employment_type']) ?>

                                        <?php else: ?>

                                            Career Opportunity

                                        <?php endif; ?>

                                    </p>

                                </div>


                                <!-- JOB TITLE -->

                                <h3>
                                    <?= escapeHtml($job['job_title']) ?>
                                </h3>

                                <p class="career-job-description">
                                    <?= escapeHtml($job['job_description']) ?>
                                </p>


                                <!-- JOB INFORMATION -->

                                <dl class="career-job-meta">

                                    <div>

                                        <dt>Salary Range</dt>

                                        <dd>

                                            <?= escapeHtml(
                                                $job['salary'] ?: 'Not specified'
                                            ) ?>

                                        </dd>

                                    </div>

                                    <div>

                                        <dt>Reports To</dt>

                                        <dd>

                                            <?= escapeHtml(
                                                $job['reports_to'] ?: 'Not specified'
                                            ) ?>

                                        </dd>

                                    </div>

                                    <?php if (!empty($job['location'])): ?>

                                        <div>

                                            <dt>Location</dt>

                                            <dd>
                                                <?= escapeHtml($job['location']) ?>
                                            </dd>

                                        </div>

                                    <?php endif; ?>

                                    <?php if (!empty($job['employment_type'])): ?>

                                        <div>

                                            <dt>Employment Type</dt>

                                            <dd>
                                                <?= escapeHtml($job['employment_type']) ?>
                                            </dd>

                                        </div>

                                    <?php endif; ?>

                                </dl>


                                <!-- RESPONSIBILITIES -->

                                <div class="career-responsibilities">

                                    <h4>What you will do</h4>

                                    <?php
                                    $responsibilities = jobListItems(
                                        $job['responsibilities']
                                    );
                                    ?>

                                    <?php if ($responsibilities): ?>

                                        <ol>

                                            <?php foreach ($responsibilities as $item): ?>

                                                <li>
                                                    <?= escapeHtml($item) ?>
                                                </li>

                                            <?php endforeach; ?>

                                        </ol>

                                    <?php else: ?>

                                        <p>
                                            Responsibilities have not been specified.
                                        </p>

                                    <?php endif; ?>

                                </div>


                                <!-- REQUIREMENTS -->

                                <div class="career-requirements-grid">

                                    <section class="career-requirement-box">

                                        <p class="career-requirement-label">
                                            Required
                                        </p>

                                        <h4>Essential Requirements</h4>

                                        <?php
                                        $essential = jobListItems(
                                            $job['requirements']
                                        );
                                        ?>

                                        <?php if ($essential): ?>

                                            <ul>

                                                <?php foreach ($essential as $item): ?>

                                                    <li>
                                                        <?= escapeHtml($item) ?>
                                                    </li>

                                                <?php endforeach; ?>

                                            </ul>

                                        <?php else: ?>

                                            <p>No requirements specified.</p>

                                        <?php endif; ?>

                                    </section>


                                    <section class="career-requirement-box">

                                        <p class="career-requirement-label optional">
                                            Preferred
                                        </p>

                                        <h4>Preferable Requirements</h4>

                                        <?php
                                        $preferred = jobListItems(
                                            $job['preferable_requirements']
                                        );
                                        ?>

                                        <?php if ($preferred): ?>

                                            <ul>

                                                <?php foreach ($preferred as $item): ?>

                                                    <li>
                                                        <?= escapeHtml($item) ?>
                                                    </li>

                                                <?php endforeach; ?>

                                            </ul>

                                        <?php else: ?>

                                            <p>
                                                No additional preferences specified.
                                            </p>

                                        <?php endif; ?>

                                    </section>

                                </div>


                                <!-- APPLY BUTTON -->

                                <div class="career-apply-row">

                                    <p>
                                        Ready to take the next step?
                                    </p>

                                    <a
                                        href="apply.php?job_reference=<?= rawurlencode((string) $job['job_ref']) ?>"
                                        class="button"
                                        aria-label="Apply for <?= escapeHtml($job['job_title']) ?>, reference <?= escapeHtml($job['job_ref']) ?>"
                                    >
                                        Apply for this role &rarr;
                                    </a>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </div>


                <!-- CAREERS SIDEBAR -->

                <aside class="career-sidebar"
                       aria-label="Additional career information">

                    <section class="career-side-card career-side-dark">

                        <p class="career-eyebrow">
                            Life at Creative Digital
                        </p>

                        <h2>More than just a job.</h2>

                        <p>
                            We believe great work starts with great people.
                            Bring your perspective, creativity and ideas
                            to our team.
                        </p>

                        <ul>

                            <li>Meaningful creative projects</li>

                            <li>Supportive team environment</li>

                            <li>Professional development</li>

                            <li>Collaboration and innovation</li>

                            <li>Respect and inclusion</li>

                        </ul>

                    </section>


                    <!-- APPLICATION GUIDE -->

                    <section class="career-side-card">

                        <p class="career-eyebrow">
                            Your Next Step
                        </p>

                        <h2>How to apply</h2>

                        <ol class="career-steps">

                            <li>

                                <strong>Find your role</strong>

                                <p>
                                    Explore the available positions.
                                </p>

                            </li>

                            <li>

                                <strong>Review the requirements</strong>

                                <p>
                                    Check the skills and responsibilities.
                                </p>

                            </li>

                            <li>

                                <strong>Complete your application</strong>

                                <p>
                                    Select Apply and enter your details.
                                </p>

                            </li>

                        </ol>

                    </section>


                    <!-- INCLUSION -->

                    <section class="career-side-card">

                        <p class="career-eyebrow">
                            Everyone Belongs
                        </p>

                        <h2>Equal opportunity</h2>

                        <p>
                            We welcome people from different backgrounds,
                            experiences and perspectives.
                        </p>

                        <p>
                            Aboriginal and Torres Strait Islander peoples
                            are encouraged to apply.
                        </p>

                    </section>

                </aside>

            </div>

        </div>

    </section>


    <!-- ACKNOWLEDGEMENT OF COUNTRY -->

    <section class="career-acknowledgement"
             aria-labelledby="acknowledgement-heading">

        <div class="career-container">

            <div class="career-acknowledgement-inner">

                <p class="career-eyebrow">
                    Respect and Inclusion
                </p>

                <h2 id="acknowledgement-heading">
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
                    We recognise the importance of diversity,
                    inclusion, and respectful representation
                    in digital media and creative industries.
                    We welcome applications from Aboriginal
                    and Torres Strait Islander peoples.
                </p>

            </div>

        </div>

    </section>

</main>

<?php include __DIR__ . '/includes/footer.inc'; ?>

</body>

</html>
