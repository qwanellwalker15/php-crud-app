PHP MySQL CRUD Application
An Employee manager built with PHP  and MySQL, styled with Bootstrap 5.
Based on the TutorialRepublic PHP MySQL CRUD tutorial.
Live app: https://php-crud-app-o8oc.onrender.com/
Features
Create employees 
Read a list view and a detail view
Update existing employees
Delete with a confirmation 
Prepared statements (SQL-injection safe) and output escaping (XSS safe)
Project structure
```
config.php      DB connection (reads DB_* environment variables)
header.php / footer.php   shared layout
index.php       list records
create.php      add record
read.php        view one record
update.php      edit record
delete.php      delete record
error.php       invalid request page
sql/employees.sql   database export (schema + sample data)
Dockerfile      container image (php:8.3-apache + mysqli)
```
Run locally (XAMPP / MAMP)
Start Apache and MySQL.
In phpMyAdmin create a database
Open http://localhost/php-crud-app/
Environment variables
Variable	Meaning	Default
DB_HOST	MySQL host	localhost
DB_PORT	MySQL port	3306
DB_USER	MySQL user	root
DB_PASS	MySQL password	
DB_NAME	Database name	crud_demo
DB_SSL	`1` to require TLS (needed for Aiven)	off
Deployment
1. Database on Aiven
Create a free MySQL service at https://aiven.io/free-mysql-database.
In the Aiven console allow your app host's IP (or `0.0.0.0/0` for a class demo).
2a. App on Render (Docker)
Create an Elastic Beanstalk application with the PHP platform and upload `app.zip`.
Configuration > Software > Environment properties: add the `DB_*` variables.
Open the environment URL.
Git workflow used
`main` plus feature branches (`feature/crud-app`, `feature/database-export`, `feature/docker`), merged through pull requests. See `git-workflow.sh`.
