-- Creative Digital Media Agency
-- COS10026 Web Technology
-- Group 6 - HTML Warriors
-- Project Part 2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: job_recruitment
--

-- --------------------------------------------------------

--
-- Table structure for table eoi
--

CREATE TABLE `eoi` (
  `EOInumber` int(11) NOT NULL AUTO_INCREMENT,
  `job_ref` varchar(5) NOT NULL,
  `first_name` varchar(20) NOT NULL,
  `last_name` varchar(20) NOT NULL,
  `date_of_birth` date NOT NULL,
  `gender` varchar(10) NOT NULL,
  `street_address` varchar(40) NOT NULL,
  `suburb` varchar(40) NOT NULL,
  `state` varchar(3) NOT NULL,
  `postcode` varchar(4) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(12) NOT NULL,
  `skill1` varchar(100) DEFAULT NULL,
  `skill2` varchar(100) DEFAULT NULL,
  `skill3` varchar(100) DEFAULT NULL,
  `skill4` varchar(100) DEFAULT NULL,
  `skill5` varchar(100) DEFAULT NULL,
  `skill6` varchar(100) DEFAULT NULL,
  `other_skills` text DEFAULT NULL,
  `status` enum('New', 'Current', 'Final') NOT NULL DEFAULT 'New',
  PRIMARY KEY (`EOInumber`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table jobs
--

CREATE TABLE `jobs` (
  `job_ref` varchar(5) NOT NULL,
  `job_title` varchar(100) NOT NULL,
  `job_description` text NOT NULL,
  `responsibilities` text NOT NULL,
  `requirements` text NOT NULL,
  `salary` varchar(100) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `employment_type` varchar(50) DEFAULT NULL,
  `reports_to` varchar(100) DEFAULT NULL,
  `preferable_requirements` text DEFAULT NULL,
  PRIMARY KEY (`job_ref`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_general_ci;

--
-- Job listing data
--

INSERT INTO `jobs` (
  `job_ref`,
  `job_title`,
  `job_description`,
  `responsibilities`,
  `requirements`,
  `salary`,
  `location`,
  `employment_type`,
  `reports_to`,
  `preferable_requirements`
) VALUES
(
  'DD202',
  'Digital Designer',
  'We are seeking a creative and detail-oriented Digital Designer to join our Creative Digital Media Agency. You will design engaging website layouts, branding materials and digital content for a variety of client projects. Working closely with developers and the creative team, you will transform client ideas into professional visual experiences while maintaining brand consistency, accessibility and high design standards.',
  'Create website layouts and design ideas; Produce visual content for client projects; Work with developers on website designs; Follow client branding requirements; Present design ideas to the creative team.',
  'Understanding of digital design principles; Good visual communication skills; Good teamwork skills; Strong attention to detail; Ability to meet deadlines.',
  '$65,000 - $80,000 per year',
  NULL,
  NULL,
  'Creative Director',
  'Experience with Adobe Creative Cloud; Basic knowledge of HTML and CSS; Experience creating digital content.'
),
(
  'FD101',
  'Front-End Web Developer',
  'We are looking for a motivated Front-End Web Developer to create responsive, accessible and visually engaging websites for our clients. You will work closely with designers and project managers to transform creative concepts into functional web pages using HTML5 and CSS3. Your responsibilities will include improving website usability, ensuring cross-browser compatibility and delivering high-quality digital experiences across desktop, tablet and mobile devices.',
  'Develop websites using HTML5 and CSS3; Turn design ideas into working web pages; Test websites on different browsers and screen sizes; Follow accessibility and usability requirements; Work with designers and other team members.',
  'Knowledge of HTML5 and CSS3; Understanding of responsive web design; Good communication skills; Ability to work in a team; Good attention to detail.',
  '$70,000 - $85,000 per year',
  NULL,
  NULL,
  'Digital Projects Manager',
  'Experience using Git and GitHub; Basic understanding of UI/UX design; Experience working on digital projects.'
);

-- --------------------------------------------------------

--
-- Table structure for table team_members
--

CREATE TABLE `team_members` (
  `member_id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `student_id` varchar(20) NOT NULL,
  `project_role` varchar(100) NOT NULL,
  `contribution` text NOT NULL,
  PRIMARY KEY (`member_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_general_ci;

--
-- Team members and project contributions
--

INSERT INTO `team_members` (
  `member_id`,
  `full_name`,
  `student_id`,
  `project_role`,
  `contribution`
) VALUES
(
  1,
  'Taim Ataallah',
  '106194433',
  'MySQL Database Developer',
  'Part 1: Designed and developed the job application form using HTML5. Part 2: Created the MySQL database, EOI table, SQL queries and PHP database connection. Assisted with database integration, website testing, accessibility improvements, Jira organisation and addressing Part 1 feedback.'
),
(
  2,
  'Lazaro Wiriamo Macamo',
  '106916187',
  'PHP and About Page Developer',
  'Part 1: Developed the About page and performed website quality testing. Part 2: Converted static HTML pages into PHP, implemented reusable header and footer includes, and developed the dynamic About page that retrieves team member contributions from the MySQL database.'
),
(
  3,
  'Yaser Jamil , Ahmed',
  '106196073',
  'Project Manager and Jobs Page Developer',
  'Part 1: Managed the group project and developed the Home page. Part 2: Coordinated project development, developed the dynamic Jobs page and implemented database-driven job search functionality. Assisted with project integration and presentation preparation.'
),
(
  4,
  'Abdul-Rahman Emad Shehada',
  '106640017',
  'EOI Processing Developer',
  'Part 1: Designed and developed the Job Listings page. Part 2: Developed the EOI processing functionality, implemented server-side validation and sanitisation, and integrated secure application submissions with the MySQL database. Assisted with improvements to the dynamic Jobs page.'
),
(
  5,
  'Abdulla Mosed Mohamed Musaid, Ali',
  '106225265',
  'Manager Page Developer',
  'Part 1: Developed the CSS stylesheet and website visual design. Part 2: Developed the manager dashboard and authentication system, including secure login, application searching, sorting, deletion and status management. Assisted with manager page styling and security features.'
);

-- --------------------------------------------------------

--
-- Table structure for table users
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

--
-- Default assessment marker account
-- Username: admin
-- Password: admin
-- Password stored as a bcrypt hash
-- For local assessment use only
--

INSERT INTO `users` (`username`, `password`) VALUES
(
  'admin',
  '$2y$12$D73/FKYX7WdUyznf4X7s9.PromDz6JHSgGBkcU.8sv5QB8HTjIdIm'
);

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;