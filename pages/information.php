<?php
        require_once(__DIR__.'/../database/connection.php');
        require_once(__DIR__.'/../database/users_class.php');
        require_once(__DIR__.'/../database/tickets_class.php');
        require_once(__DIR__.'/../templates/main.php');
        drawHeader();?>
    <h2>Welcome to the Ticket Manager!</h2>
    <p>This website has been developed as a project for the subject "Web Languages and Technologies 2022/23" at the Faculty of Engineering, University of Porto.</p>
    <p>The main objective of this project is to streamline and manage trouble tickets effectively. The system provides users with a platform to submit, track, and resolve tickets promptly and efficiently.</p>
    <p>With intuitive user interfaces and reporting functionalities, our website aims to provide real-time insights into ticket status and performance metrics. This will help both users and administrators gain a better understanding of ongoing issues and ensure that tickets are addressed in a timely manner.</p>
    <p>We have implemented an SQLite database to store information about users, tickets, departments, hashtags, notifications, messages, and frequently asked questions (FAQ). The website dynamically generates web pages using PHP, which retrieves and modifies data from the database. Additionally, JavaScript has been utilized to enhance the user experience.</p>
    <p>By creating this website, we have gained practical experience in web development, incorporating various technologies and best practices to deliver an efficient and user-friendly trouble ticket management system.</p>
    <p>We hope you find this website useful and enjoy exploring its features!</p>
    <p>Students:</p>
    <ul>
    <li>Artur Candiani up201900839</li>
    <li>Alexandre Santos up202108671</li>
    <li>João Moura up201904881</li>
    </ul>
<?php
drawFooter();
?>
