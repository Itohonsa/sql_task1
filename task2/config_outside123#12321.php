<?php
#Set up your database credentials - this is kept to a minimum here, with MySQL default settings in place
#User is 'root', no password has been set
#NOTE: You may need to change the name of the database, depending on the project you are working on.
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'my_website_db');

#Here we are creating a connection to the MySQL database.
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

#Validation to check if connection is successful - an error is returned if not.
if ($link === false){
    die("ERROR: Connection could not be established. " . mysqli_connect_error());
}