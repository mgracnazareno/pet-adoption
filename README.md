# PawFind — PHP CRUD Project
Live Website: https://pawfind.infinityfree.io/

PawFind is a simple PHP CRUD application built for our Web Design & PHP coursework. It demonstrates how to design a functional interface, connect PHP to MySQL, and manage Create, Read, Update, and Delete operations for pet adoption listings.

------------------------------------------------------------
FEATURES
------------------------------------------------------------
- Add new pet records
- View all available pets
- Edit pet details
- Delete entries
- Basic form validation
- Simple responsive layout (HTML/CSS)

------------------------------------------------------------
TECH STACK
------------------------------------------------------------
- PHP (procedural)
- MySQL (phpMyAdmin)
- HTML / CSS
- XAMPP (Apache + MySQL)

------------------------------------------------------------
PROJECT STRUCTURE
------------------------------------------------------------
/config        → database connection
/includes      → header, footer, shared components
/pages         → CRUD pages
/assets        → CSS, images
index.php      → homepage

------------------------------------------------------------
DATABASE
------------------------------------------------------------
- MySQL database created in phpMyAdmin
- Main table with auto-increment `id`
- Stores pet adoption data used in CRUD operations

------------------------------------------------------------
HOW TO RUN LOCALLY
------------------------------------------------------------
1. Import the SQL file into phpMyAdmin
2. Place the project folder inside `htdocs`
3. Start Apache and MySQL in XAMPP
4. Visit: http://localhost/<project-folder>

------------------------------------------------------------
PURPOSE
------------------------------------------------------------
This project demonstrates:
- CRUD logic in PHP
- Clean file organization
- Basic UI design
- PHP–MySQL integration

------------------------------------------------------------
FUTURE IMPROVEMENTS
------------------------------------------------------------
- Switch to PDO + prepared statements
- Add user authentication
- Improve UI styling
- Add search + filter features
