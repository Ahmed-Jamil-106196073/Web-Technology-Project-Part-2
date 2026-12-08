<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*
    Creative Digital Media Agency
    Group 6 - HTML Warriors

    About Page Developer: Lazaro Wiriamo Macamo
    Student ID: 106916187

    This page displays company information,
    team contributions and group information.
*/

require_once("settings.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="Learn about Creative Digital Media Agency, our services, values and project team.">

    <meta name="keywords"
          content="Creative Digital Media Agency, About, Web Design, Team">

    <meta name="author"
          content="Lazaro Wiriamo Macamo">

    <title>About Us | Creative Digital Media Agency</title>

    <link rel="stylesheet" href="styles/style.css?v=4">

    <style>

        .team-intro {
            max-width: 800px;
            margin-bottom: 35px;
        }

        /* Team member cards */

        .member-card {
            transition: transform 0.2s ease,
                        box-shadow 0.2s ease;
        }

        .member-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }

        /* Team quotes */

        .team-quotes-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
            margin-top: 30px;
        }

        .team-quote-card {
            margin: 0;
            padding: 28px;
            background-color: #ffffff;
            border: 1px solid #dce4da;
            border-top: 4px solid #527e1c;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
            transition: transform 0.2s ease;
        }

        .team-quote-card:hover {
            transform: translateY(-4px);
        }

        .team-quote-mark {
            display: block;
            font-size: 3rem;
            font-weight: 800;
            line-height: 1;
            color: #527e1c;
        }

        .team-quote-card blockquote {
            margin: 10px 0 25px;
            font-size: 1rem;
            line-height: 1.7;
            color: #17231f;
        }

        .team-quote-card figcaption {
            padding-top: 16px;
            border-top: 1px solid #dce4da;
        }

        .team-quote-card figcaption strong {
            display: block;
            color: #17231f;
        }

        .team-quote-role {
            display: block;
            margin-top: 5px;
            font-size: 0.9rem;
            color: #46534c;
        }

        /* Acknowledgement */

        .about-acknowledgement {
            padding: 55px 0;
            background-color: #f7f7f0;
            border-top: 1px solid #dce4da;
        }

        .about-acknowledgement-container {
            width: 90%;
            max-width: 1240px;
            margin: 0 auto;
        }

        .about-acknowledgement-inner {
            padding-left: 25px;
            border-left: 5px solid #527e1c;
        }

        .about-acknowledgement h2 {
            margin: 0 0 14px;
            font-size: 1.8rem;
            color: #17231f;
        }

        .about-acknowledgement p {
            max-width: 950px;
            margin: 0 0 12px;
            color: #4d5d54;
        }

        .about-acknowledgement .eyebrow {
            color: #365714;
        }

        /* Keyboard accessibility */

        main a:focus-visible {
            outline: 3px solid #527e1c;
            outline-offset: 4px;
        }

        /* Careers button */

        .about-careers-button {
            margin-top: 15px;
        }

        /* Tablet devices */

        @media (max-width: 1000px) {

            .team-quotes-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

        }

        /* Mobile devices */

        @media (max-width: 600px) {

            .team-quotes-grid {
                grid-template-columns: 1fr;
            }

            .team-quote-card {
                padding: 22px;
            }

            .about-acknowledgement {
                padding: 40px 0;
            }

        }

        /* Reduced motion accessibility */

        @media (prefers-reduced-motion: reduce) {

            .member-card,
            .team-quote-card {
                transition: none;
            }

            .member-card:hover,
            .team-quote-card:hover {
                transform: none;
            }

        }

    </style>

</head>

<body>

<?php include __DIR__ . '/includes/header.inc'; ?>

<main>

    <!-- Hero section -->

    <section class="hero" aria-labelledby="hero-title">

        <p class="eyebrow">
            ABOUT CREATIVE DIGITAL MEDIA AGENCY
        </p>

        <h1 id="hero-title">
            Creative ideas.<br>
            Digital experiences.
        </h1>

        <p class="hero-text">
            Creative Digital Media Agency specialises in
            creating innovative and engaging digital
            experiences for our clients.
        </p>

        <p class="hero-text">
            Our team of designers, developers, and strategists
            works together to deliver high-quality solutions
            that help businesses thrive in the digital world.
        </p>

        <a href="jobs.php" class="button">
            Explore Jobs &rarr;
        </a>

    </section>


    <!-- About the company -->

    <section class="section about-section"
             aria-labelledby="mission-title">

        <div class="section-heading">

            <p class="eyebrow">WHO WE ARE</p>

            <h2 id="mission-title">
                Ideas deserve great design
            </h2>

        </div>

        <div class="section-copy">

            <p>
                At Creative Digital Media Agency, we believe
                that every idea deserves great design.
                Our mission is to help businesses bring
                their ideas to life through innovative
                digital solutions.
            </p>

            <p>
                We are passionate about creating experiences
                that not only look great but also deliver
                meaningful results for our clients.
            </p>

            <p>
                Our team consists of creative thinkers,
                problem solvers, and technology enthusiasts
                who work together to develop effective
                digital experiences.
            </p>

        </div>

    </section>


    <!-- Services section -->

    <section class="section services-section"
             aria-labelledby="services-title">

        <div class="section-heading">

            <p class="eyebrow">WHAT WE DO</p>

            <h2 id="services-title">
                Our Services
            </h2>

        </div>

        <div class="card-grid">

            <article class="info-card">

                <span class="card-number">01</span>

                <h3>Web Design</h3>

                <p>
                    We create modern, responsive, and
                    user-friendly websites that are
                    designed for performance and accessibility.
                </p>

            </article>

            <article class="info-card">

                <span class="card-number">02</span>

                <h3>Brand Identity</h3>

                <p>
                    We help businesses develop professional
                    visual identities through creative
                    colours, graphics, and consistent branding.
                </p>

            </article>

            <article class="info-card">

                <span class="card-number">03</span>

                <h3>Digital Marketing</h3>

                <p>
                    We help businesses reach their audiences
                    through social media, digital campaigns,
                    and engaging online content.
                </p>

            </article>

        </div>

    </section>


    <!-- Company values -->

    <section class="section values-section"
             aria-labelledby="values-title">

        <div class="section-heading">

            <p class="eyebrow">WHAT MATTERS TO US</p>

            <h2 id="values-title">
                Our Values
            </h2>

        </div>

        <ul class="values-list">

            <li>

                <h3>Creativity</h3>

                <p>
                    We encourage new ideas and creative
                    thinking to develop unique solutions.
                </p>

            </li>

            <li>

                <h3>Collaboration</h3>

                <p>
                    We believe teamwork and communication
                    help us achieve better results.
                </p>

            </li>

            <li>

                <h3>Accessibility</h3>

                <p>
                    We aim to create digital experiences
                    that are easy for everyone to use.
                </p>

            </li>

            <li>

                <h3>Client Focus</h3>

                <p>
                    We listen to our clients and develop
                    solutions that meet their needs.
                </p>

            </li>

        </ul>

    </section>


    <!-- Group information -->

    <section class="section group-section"
             aria-labelledby="group-title">

        <div class="section-heading">

            <p class="eyebrow">MEET THE DEVELOPERS</p>

            <h2 id="group-title">
                Our Project Team
            </h2>

        </div>

        <p class="team-intro">
            This website was developed as part of the
            COS10026 Web Technology group project.
            Our group worked together to create a responsive
            and dynamic recruitment website using HTML5,
            CSS3, PHP and MySQL.
        </p>

        <div class="group-info-card">

            <h3>Group Information</h3>

            <p>
                <strong>Group Name:</strong>
                HTML Warriors
            </p>

            <p>
                <strong>Group Number:</strong>
                6
            </p>

            <p>
                <strong>Unit:</strong>
                COS10026 Web Technology
            </p>

            <p>
                <strong>Project:</strong>
                Creative Digital Media Agency
            </p>

            <p>
                <strong>Total Members:</strong>
                5
            </p>

            <p>
                <strong>Technologies:</strong>
                HTML5, CSS3, PHP and MySQL
            </p>

        </div>

    </section>


    <!-- Class schedule -->

    <section class="section schedule-section"
             aria-labelledby="schedule-title">

        <div class="section-heading">

            <p class="eyebrow">OUR CLASS</p>

            <h2 id="schedule-title">
                Class Schedule
            </h2>

        </div>

        <p>
            Below is our Web Technology class information.
        </p>

        <ul class="schedule-list">

            <li>

                COS10026 Web Technology

                <ul>

                    <li>
                        Class Day:
                        <strong>Tuesday</strong>
                    </li>

                    <li>
                        Class Time:
                        <strong>9:00 AM - 11:00 AM</strong>
                    </li>

                    <li>
                        Location:
                        <strong>C1-03</strong>
                    </li>

                </ul>

            </li>

        </ul>

    </section>


    <!-- Dynamic team member contributions -->

    <section class="section contributions-section"
             aria-labelledby="contributions-title">

        <div class="section-heading">

            <p class="eyebrow">WORKING TOGETHER</p>

            <h2 id="contributions-title">
                Team Members &amp; Contributions
            </h2>

        </div>

        <p>
            Our group consists of five members who worked
            together to develop the Creative Digital Media
            Agency website for COS10026 Web Technology.
        </p>

        <?php

        $sql = "SELECT full_name, project_role, contribution
                FROM team_members
                ORDER BY member_id ASC";

        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0):

        ?>

            <dl class="contributions-list">

                <?php while ($row = $result->fetch_assoc()): ?>

                    <div class="member-card">

                        <dt>
                            <?= htmlspecialchars(
                                $row['full_name'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </dt>

                        <dd class="student-id">

                            <strong>Role:</strong>

                            <?= htmlspecialchars(
                                $row['project_role'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </dd>

                        <dd>

                            <strong>Contribution:</strong>

                            <?= htmlspecialchars(
                                $row['contribution'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </dd>

                    </div>

                <?php endwhile; ?>

            </dl>

        <?php else: ?>

            <p>No team member records found.</p>

        <?php endif; ?>

        <?php

        if ($result) {
            $result->free();
        }

        $conn->close();

        ?>

    </section>


    <!-- Team member quotes -->

    <section class="section team-quotes-section"
             aria-labelledby="quotes-title">

        <div class="section-heading">

            <p class="eyebrow">OUR TEAM PERSPECTIVES</p>

            <h2 id="quotes-title">
                Words From Our Team
            </h2>

        </div>

        <p class="team-intro">
            Each team member brings different skills,
            experiences and perspectives to the project.
            Here is what our team members believe makes
            a successful website.
        </p>

        <div class="team-quotes-grid">

            <figure class="team-quote-card">

                <span class="team-quote-mark"
                      aria-hidden="true">&ldquo;</span>

                <blockquote>
                    <p>
                        Good teamwork and organisation are
                        the foundation of a successful project.
                    </p>
                </blockquote>

                <figcaption>

                    <strong>Ahmed Jamil</strong>

                    <span class="team-quote-role">
                        Project Manager &amp; Jobs Developer
                    </span>

                </figcaption>

            </figure>


            <figure class="team-quote-card">

                <span class="team-quote-mark"
                      aria-hidden="true">&ldquo;</span>

                <blockquote>
                    <p>
                        A reliable database and a user-friendly
                        application form create a better
                        recruitment experience.
                    </p>
                </blockquote>

                <figcaption>

                    <strong>Taim Ataallah</strong>

                    <span class="team-quote-role">
                        Application Form &amp; Database Developer
                    </span>

                </figcaption>

            </figure>


            <figure class="team-quote-card">

                <span class="team-quote-mark"
                      aria-hidden="true">&ldquo;</span>

                <blockquote>
                    <p>
                        Functionality and security are just
                        as important as good design.
                    </p>
                </blockquote>

                <figcaption>

                    <strong>Abdulrahman Shehada</strong>

                    <span class="team-quote-role">
                        EOI Processing &amp; Validation Developer
                    </span>

                </figcaption>

            </figure>


            <figure class="team-quote-card">

                <span class="team-quote-mark"
                      aria-hidden="true">&ldquo;</span>

                <blockquote>
                    <p>
                        Attention to detail and thorough
                        testing make a website more reliable.
                    </p>
                </blockquote>

                <figcaption>

                    <strong>Lazaro Wiriamo Macamo</strong>

                    <span class="team-quote-role">
                        About Page &amp; PHP Integration Developer
                    </span>

                </figcaption>

            </figure>


            <figure class="team-quote-card">

                <span class="team-quote-mark"
                      aria-hidden="true">&ldquo;</span>

                <blockquote>
                    <p>
                        Great design combines creativity,
                        simplicity and functionality.
                    </p>
                </blockquote>

                <figcaption>

                    <strong>Ali Musaid</strong>

                    <span class="team-quote-role">
                        CSS &amp; Manager Dashboard Developer
                    </span>

                </figcaption>

            </figure>

        </div>

    </section>


    <!-- Fun facts table -->

    <section class="section fun-facts-section"
             aria-labelledby="facts-title">

        <div class="section-heading">

            <p class="eyebrow">GET TO KNOW OUR TEAM</p>

            <h2 id="facts-title">
                Fun Facts About Our Group
            </h2>

        </div>

        <div class="table-container">

            <table class="fun-facts-table">

                <caption>
                    Interesting Facts About Our Team
                </caption>

                <thead>

                    <tr>

                        <th scope="col">Team Member</th>

                        <th scope="col">Favourite Hobby</th>

                        <th scope="col">Fun Fact</th>

                    </tr>

                </thead>

                <tbody>

                    <tr>

                        <th scope="row">Ali Musaid</th>

                        <td>Gaming</td>

                        <td>
                            Enjoys playing competitive video games.
                        </td>

                    </tr>

                    <tr>

                        <th scope="row">Lazaro</th>

                        <td>Photography</td>

                        <td>
                            Enjoys capturing interesting moments.
                        </td>

                    </tr>

                    <tr>

                        <th scope="row">Abdulrahman Shehada</th>

                        <td>Basketball</td>

                        <td>
                            Enjoys learning about new technology.
                        </td>

                    </tr>

                    <tr>

                        <th scope="row">Ahmed Jamil</th>

                        <td>Travelling</td>

                        <td>
                            Enjoys exploring new places and cultures.
                        </td>

                    </tr>

                    <tr>

                        <th scope="row">Taim Ataallah</th>

                        <td>Football</td>

                        <td>
                            Enjoys watching football matches.
                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </section>


    <!-- Careers banner -->

    <section class="careers-banner"
             aria-labelledby="careers-title">

        <p class="eyebrow">
            JOIN OUR TEAM
        </p>

        <h2 id="careers-title">
            Ready to create something amazing?
        </h2>

        <p>
            Explore our available opportunities and
            take the next step in your creative career.
        </p>

        <a href="apply.php"
           class="button button-light about-careers-button">

            Apply Now &rarr;

        </a>

    </section>


    <!-- Acknowledgement of Country -->

    <section class="about-acknowledgement"
             aria-labelledby="about-acknowledgement-heading">

        <div class="about-acknowledgement-container">

            <div class="about-acknowledgement-inner">

                <p class="eyebrow">
                    RESPECT AND INCLUSION
                </p>

                <h2 id="about-acknowledgement-heading">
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
                    We value diversity, equality, collaboration
                    and inclusion in everything we create.
                </p>

            </div>

        </div>

    </section>

</main>

<?php include __DIR__ . '/includes/footer.inc'; ?>

</body>

</html>