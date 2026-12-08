# Creative Digital Media Agency

## COS10026 Applied Web Project - Part 2

Group 6 - HTML Warriors

## Project Overview

A dynamic recruitment website developed using HTML5, CSS3, PHP and MySQL. The website allows applicants to explore available jobs, submit applications and enables authorised managers to manage Expressions of Interest (EOIs).

## Group Members

| Name                              | Student ID | Part 2 Role                        |
| --------------------------------- | ---------- | ---------------------------------- |
| Taim Ataallah                     | 106194433  | MySQL Database Developer           |
| Lazaro Wiriamo Macamo             | 106916187  | PHP and About Page Developer       |
| Yaser Jamil, Ahmed                | 106196073  | Project Manager and Jobs Developer |
| Abdul-Rahman Emad Shehada         | 106640017  | EOI Processing Developer           |
| Abdulla Mosed Mohamed Musaid, Ali | 106225265  | Manager Page Developer             |

## Website Features

- Dynamic job listings
- Job search and sorting
- Online job application form
- Server-side validation and sanitisation
- Automatic EOI number generation
- MySQL database integration
- Manager authentication
- EOI searching, sorting, deletion and status management
- Password hashing and prepared SQL statements
- CSRF protection
- Login attempt restrictions
- Dynamic manager navigation button
- Responsive website design
- Keyboard accessibility
- Reusable PHP header and footer

## Technologies Used

- HTML5
- CSS3
- PHP
- MySQL
- XAMPP
- Git and GitHub
- Jira

## Installation Instructions

1. Install XAMPP.
2. Place the project2 folder inside the XAMPP htdocs directory.
3. Start Apache and MySQL.
4. Open phpMyAdmin.
5. Create an empty database named job_recruitment.
6. Import job_recruitment.sql into the database.
7. Open http://localhost/project2/index.php.

## Database Configuration

- Host: localhost
- Username: root
- Password: empty
- Database: job_recruitment

## Assessment Manager Account

- Username: admin
- Password: admin

These credentials are provided for local assessment purposes only. The password is stored as a bcrypt hash in the database.

## Database Tables

- eoi: Stores submitted job applications.
- jobs: Stores available job positions.
- team_members: Stores group member information and contributions.
- users: Stores manager authentication information.

## Testing

The website was tested for:

- Job searching and sorting
- Application submission and validation
- Database integration
- Manager login and logout
- EOI management
- Responsive layouts
- Keyboard navigation
- Accessibility using WAVE

## Project Links

GitHub:
https://github.com/Ahmed-Jamil-106196073/Web-Technology-Project-Part-2

Jira:
https://taimataallah.atlassian.net/jira/software/projects/CDMA/summary

## References and Acknowledgements

- PHP Documentation: https://www.php.net/docs.php
- MySQL Documentation: https://dev.mysql.com/doc/
- MDN Web Docs: https://developer.mozilla.org/
- WAVE Accessibility Evaluation Tool: https://wave.webaim.org/
- Homepage image: https://images.unsplash.com/photo-1626785774573-4b799315345d

## Generative AI Acknowledgement

OpenAI ChatGPT was used to assist with code development, database design, debugging, code review, accessibility improvements, documentation and testing guidance.

The group reviewed, integrated and tested the resulting implementation.

## Academic Project

Developed for COS10026 Web Technology at Barzan University College in partnership with Swinburne University of Technology.
