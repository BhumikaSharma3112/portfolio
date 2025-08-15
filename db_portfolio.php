<?php
// DB connection for Portfolio Portal (no clash with other projects)
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'portfolio_portal_bhumika';

$conn_portfolio = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if ($conn_portfolio->connect_error) {
    die("Connection failed: " . $conn_portfolio->connect_error);
}
?>
