<?php
// Centralized database connection and schema bootstrap for MyWebsite Project.

function get_db_connection(bool $ensureSchema = true): mysqli
{
    $host = 'localhost';
    $user = 'root';
    $password = '';
    $database = 'mywebsite_db';

    $conn = new mysqli($host, $user, $password);
    if ($conn->connect_error) {
        throw new RuntimeException('Database connection failed: ' . $conn->connect_error);
    }

    if ($ensureSchema) {
        if (!$conn->query("CREATE DATABASE IF NOT EXISTS `$database`")) {
            throw new RuntimeException('Could not create database.');
        }
    }

    if (!$conn->select_db($database)) {
        throw new RuntimeException('Could not select database.');
    }

    if ($ensureSchema) {
        $createTableSql = "
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(100) NOT NULL,
            email VARCHAR(120) NOT NULL UNIQUE,
            phone VARCHAR(30) DEFAULT NULL,
            password_hash VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
        ";

        if (!$conn->query($createTableSql)) {
            throw new RuntimeException('Could not create users table.');
        }
    }

    return $conn;
}
