LigtasBata: Web-Based Barangay Vaccination Monitoring System

Project Description

The Vaccination Scheduling and Record Management System is a web-based application designed to assist Barangay Health Workers (BHWs) and parents in managing child immunization records efficiently. The system allows BHWs or admins to add, update, and view vaccination schedules for babies registered in the barangay. It automatically identifies babies who do not yet have a schedule, ensuring that no child is left unmonitored. The system also records essential details such as vaccine type, dosage number, scheduled date, and status, while linking each schedule to the assigned BHW and the baby’s parent. Developed using PHP, MySQL (PDO), HTML, CSS, and Bootstrap, the project focuses on improving accuracy, transparency, and accessibility of vaccination information. Overall, this system streamlines the vaccination process, reduces manual errors, and supports timely immunization for children in the community.

Features Implemented

The Vaccination Management System I developed is a comprehensive web-based platform designed to streamline the entire vaccination process within the barangay health unit. It allows users, such as parents and health workers, to manage baby information, vaccination schedules, health records, reports, and notifications efficiently. Parents can register their babies, view vaccination updates, and track the immunization history of their children. Barangay Health Workers (BHWs) and midwives can add, edit, and manage vaccination schedules, ensuring that each baby receives the correct vaccine based on age and dosage requirements. The system also records vaccine details, dosage numbers, and assigned staff for accountability. Additionally, it includes a records module that tracks completed vaccinations and automatically updates the baby’s health records once a schedule is marked as complete. Notifications alert parents about upcoming or missed vaccinations, while reports summarize vaccination data for easy monitoring and submission to higher health authorities. The system is designed with user-friendly navigation, responsive tables, and Bootstrap styling for accessibility on any device. Overall, the project integrates baby information management, scheduling, records, reporting, and notifications into one efficient system to support accurate and organized vaccination monitoring in the community.

Set up instruction(how to run locally)

To run the Vaccination Management System locally, first install Laragon, XAMPP, or any local PHP server environment on your computer. After installation, move the project folder (for example, FINALS) into the www directory if using Laragon, or the htdocs folder if using XAMPP. Next, open your local server and start Apache and MySQL services. Then, open phpMyAdmin by visiting [http://localhost/phpmyadmin/](http://localhost/phpmyadmin/) in your browser, and create a new database named records_tbl. After creating the database, import the provided SQL file (usually named records_tbl.sql) to set up all the necessary tables and sample data. Once the database is successfully imported, open your browser and access the system by typing [http://localhost/FINALS/](http://localhost/FINALS/) in the address bar. From there, you can log in using the sample credentials or register a new user. Make sure the db_connect.php file contains your correct database connection settings, such as the host (localhost), username (root), and an empty password if using the default configuration. After these steps, the system will be ready to use locally, allowing you to manage babies, vaccination schedules, records, and reports seamlessly.

Database instruction (tables name and columns)

1. users_tbl
Stores all user accounts (Admin, Parent, BHW, Midwife).
Columns: user_id, username, password, role, fullname, contact, email.

2. baby_tbl
Contains baby information added by parents.
Columns: baby_id, parent_id, baby_fname, baby_lname, gender, birth_date, weight, height, address.

3. bhw_tbl
Contains information about Barangay Health Workers or midwives.
Columns: bhw_id, bhw_name, contact, assigned_area.

4. vaccine_tbl
Stores vaccine details, including age requirement and dosage.
Columns: vaccine_id, vaccine_name, age_required_months, dosage_number, description.

5. vaccination_sched_admin_tbl
Holds vaccination schedules created by admin or BHW.
Columns: schedule_id, baby_id, vaccine_id, scheduled_date, dosage_number, bhw_id, status.

6. vaccination_schedule_tbl
Can be used as an alternate or backup schedule table (if separated per user or system module).
Columns: schedule_id, baby_id, vaccine_id, scheduled_date, bhw_id, status.

7. vaccination_record_tbl
Keeps vaccination records for completed schedules.
Columns: record_id, baby_id, vaccine_id, date_given, dosage_number, remarks.

8. records_tbl
Another table for completed vaccine data (used for display in reports or records module).
Columns: record_id, baby_id, vaccine_id, date_given, status, remarks.

9. reports_tbl
Stores summarized vaccination data for reporting or analytics.
Columns: report_id, baby_id, vaccine_id, report_date, report_status, remarks.

10. notifications_tbl
Used to send alerts/reminders to parents or BHWs (e.g., upcoming schedules).
Columns: notification_id, user_id, message, created_at, is_read.

List php function and thier purposes

1. session_start()

Initializes a session so that user data (like login credentials or roles) can be stored and accessed throughout the system.

2. include() / require()

Used to include external PHP files (like db_connect.php) so that the same database connection or layout can be reused in multiple pages.

3. isset()

Checks if a variable or form input exists before processing it. Commonly used in if statements to detect form submissions (isset($_POST['add_baby'])) or URL parameters (isset($_GET['delete_id'])).

4. $_SESSION[]

Stores and retrieves user data (like user_id and role) during an active session — this allows user authentication and role-based access control.

5. $_POST[] and $_GET[]

Retrieve data submitted from forms (POST) or URLs (GET).
Used for actions like adding, updating, and deleting records.

6. trim()

Removes unnecessary spaces before and after user input — helps ensure clean and secure data entry.

7. header("Location: ...")

Redirects users to another page, usually after login, logout, or form submission to prevent resubmission or restrict unauthorized access.

8. exit()

Stops script execution after a redirect or an error to prevent the rest of the code from running.

9. try { } catch (PDOException $e)

Handles database errors safely. The try block runs the code, and catch captures and handles exceptions if something goes wrong with a database query.

10. prepare()

Prepares an SQL statement for execution using PDO (PHP Data Objects).
This helps prevent SQL injection and makes database queries secure.

11. execute()

Executes the prepared SQL query with bound parameters.
For example:

$stmt->execute([':baby_id' => $baby_id]);

12. fetch() / fetchAll()

Retrieves data from the database after a query is executed.

fetch() → Gets a single row.

fetchAll() → Gets all rows from the result.

13. htmlspecialchars()

Converts special characters to HTML entities to prevent XSS (Cross-Site Scripting) attacks.
Used when displaying data in HTML tables or forms.

14. echo / print

Outputs text or variable data onto the web page. Commonly used to show messages, display results, or render dynamic HTML.

15. alert() (JavaScript inside PHP)

Used within <script> tags to show browser pop-up notifications (e.g., success messages or deletion confirmations).

16. window.location.href (JavaScript)

Redirects users to another page after a successful action like adding a record or updating a schedule.

17. confirm() (JavaScript in PHP)

Shows a confirmation dialog box before performing actions like deleting a record — to prevent accidental deletions.

18. foreach()

Loops through arrays (like database results) to display multiple rows, such as listing babies, schedules, or vaccines in a table.

19. empty()

Checks whether a variable or array is empty. Used to handle cases when there’s no data to show (e.g., “No baby records found.”).

20. date()

Formats or retrieves the current date. Often used in reports or schedule creation.



| Endpoint (PHP File)**                            | Description / Purpose**                                                                                                                          |
| -------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------- |
| **`login.php`**                                    | Handles user authentication. Checks user credentials (email and password) and starts a session based on user role (Admin, BHW/Midwife, or Parent). |
| **`logout.php`**                                   | Ends the user session and redirects them back to the login page.                                                                                   |
| **`register.php` / `signup.php`**                  | Allows new users (parents) to create an account by submitting their details, which are stored in the `users_tbl`.                                  |
| **`dashboard_admin.php`**                          | Displays the admin dashboard, where the admin can manage users, view vaccination schedules, and monitor reports.                                   |
| **`dashboard_bhw.php`**                            | Shows the BHW/Midwife dashboard, allowing them to view, add, and update assigned vaccination schedules and monitor their assigned babies.          |
| **`dashboard_users.php`**                          | Displays the parent’s dashboard with their baby’s vaccination status, schedules, and records.                                                      |
| **`modules/babies/add_baby.php`**                  | Lets parents add their baby’s information (name, gender, birth date, weight, height, etc.) into the `baby_tbl`.                                    |
| **`modules/babies/edit_baby.php`**                 | Allows parents to update their baby’s information.                                                                                                 |
| **`modules/babies/delete_baby.php`**               | Deletes a baby’s record belonging to a specific parent.                                                                                            |
| **`modules/schedule_admin/add_schedule.php`**      | Allows the admin to create vaccination schedules for babies who don’t have one yet, assigning vaccines and BHW staff.                              |
| **`modules/schedule_admin/view_schedule.php`**     | Displays all vaccination schedules with details like vaccine name, dosage, assigned staff, and schedule date.                                      |
| **`modules/schedule_admin/delete_schedule.php`**   | Removes a vaccination schedule from the `vaccination_sched_admin_tbl`.                                                                             |
| **`modules/records/view_records.php`**             | Displays completed vaccination records, showing which vaccines have been administered and when.                                                    |
| **`modules/reports/generate_report.php`**          | Generates vaccination reports based on status, date, or vaccine type — used for administrative monitoring.                                         |
| **`modules/notifications/view_notifications.php`** | Displays vaccination reminders or alerts to users (e.g., upcoming schedules, missed vaccinations).                                                 |
| **`modules/users/manage_users.php`**               | Allows the admin to view and manage registered users (add, edit, deactivate accounts).                                                             |
| **`db_connect.php`**                               | Establishes the connection between PHP and the MySQL database (`ligtasbata_db`). All modules include this file to perform database operations.     |
| **`indexs.php`**                                    | Serves as the landing page or homepage before login — usually includes navigation and links to login or sign-up pages.                             |
| **`modules/vaccine/manage_vaccine.php`**           | Allows the admin to add, edit, or delete vaccine information (vaccine name, dosage number, age requirement).                                       |
| **`modules/records/add_record.php`**               | Enables the BHW or admin to record the completion of a scheduled vaccination for a baby.                                                           |
| **`modules/records/update_status.php`**            | Updates the vaccination status (e.g., Pending, Completed, Missed) in the `vaccination_record_tbl`.                                                 |
