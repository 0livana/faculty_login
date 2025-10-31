Assignment: Create a Faculty Login page using PHP

SOLUTUION______________________
Programmes;
    PHP, HTML, CSS, font awesome Librabry

Implementation Steps
For novice: Follow these steps exactly to set up, implement, and run the PHP web application.
    Install XAMPP (Local Server):
        Go to apachefriends.org/download.html
        Download XAMPP for your OS (e.g., Windows, macOS).
        Run installer, select Apache and PHP components. Install to default location (e.g. C:\xampp on Windows).
        Start XAMPP Control Panel (search "xampp" on your OS).
        Click "Start" for Apache. Verify: Open browser, go to http://localhost – should show XAMPP dashboard.

    Create Project Folder:
        Navigate to XAMPP's htdocs folder (e.g., C:\xampp\htdocs).
        Create a new folder named "faculty_login".
        Inside "faculty_login: Create files - index.php(for index page thats directs you tp the login page), login.php(thats accepts username and password with a submit button), register.php(registers new users username and password), dashboard.php(To display users dashboard), logout.php, styles.css, optional(db.php, to create a connection with a database for collecting and retrieveing users data) using a code editor (e.g., vscode).

    Add Images:
        Download the university logo and save as "logo.png" in "faculty_login" folder.
        Download a background image and save as "bg.jpg" in "faculty_login" folder.

Folder Arrangement:
    XAMPP/htdocs/
            |__faculty_login/
                    |__index.php
                     __login.php
                     __register.php
                     __dashboard.php
                     __db.php
                     __style.css
                     __logo.png
                     __bg.jpg

Run the Application:
    Open browser (e.g., Chrome).
    Go to http://localhost/faculty_login/index.php.
    Click Register, and enter username and password to create an account. Then click login to go back to the login page.
    Enter username "your new username created", password "your new password", then click login.
    On success: Redirects to users dashboard.php.
    Click logout button to loogout when done.

