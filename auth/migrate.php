<?php
require_once __DIR__ . "/db.php";

function tableExists($database, $table) {
    $stmt = $database->query("SHOW TABLES LIKE '" . addslashes($table) . "'");
    return $stmt && $stmt->rowCount() > 0;
}

function columnExists($database, $table, $column) {
    $stmt = $database->query("SHOW COLUMNS FROM `" . str_replace("`", "``", $table) . "` LIKE '" . addslashes($column) . "'");
    return $stmt && $stmt->rowCount() > 0;
}

// Ensure users.role column
if (!columnExists($database, 'users', 'role')) {
    $database->query("ALTER TABLE users ADD COLUMN role ENUM('admin','employer','seeker') NOT NULL DEFAULT 'seeker'");
    echo "Added users.role column.\n";
}

// Create categories
if (!tableExists($database, 'categories')) {
    $database->query(
        "CREATE TABLE categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL UNIQUE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    );
    echo "Created categories table.\n";
}

// Create companies
if (!tableExists($database, 'companies')) {
    $database->query(
        "CREATE TABLE companies (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(150) NOT NULL,
            location VARCHAR(150) DEFAULT NULL,
            website VARCHAR(255) DEFAULT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    );
    echo "Created companies table.\n";
}

// Create jobs
if (!tableExists($database, 'jobs')) {
    $database->query(
        "CREATE TABLE jobs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(200) NOT NULL,
            description TEXT NOT NULL,
            company_id INT NOT NULL,
            category_id INT NOT NULL,
            location VARCHAR(150) NOT NULL,
            salary_min INT DEFAULT NULL,
            salary_max INT DEFAULT NULL,
            experience_level ENUM('intern','junior','mid','senior','lead') NOT NULL,
            job_type ENUM('full-time','part-time','internship','contract') NOT NULL,
            is_remote TINYINT(1) NOT NULL DEFAULT 0,
            skills TEXT DEFAULT NULL,
            perks TEXT DEFAULT NULL,
            deadline DATE DEFAULT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (company_id) REFERENCES companies(id) ON DELETE CASCADE,
            FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    );
    echo "Created jobs table.\n";
}

// Add posted_by_user_id to jobs for employer ownership
if (!columnExists($database, 'jobs', 'posted_by_user_id')) {
    $database->query(
        "ALTER TABLE jobs ADD COLUMN posted_by_user_id INT NULL AFTER category_id, ADD CONSTRAINT fk_jobs_posted_by FOREIGN KEY (posted_by_user_id) REFERENCES users(id) ON DELETE SET NULL"
    );
    echo "Added jobs.posted_by_user_id column.\n";
}

// Create feedback
if (!tableExists($database, 'feedback')) {
    $database->query(
        "CREATE TABLE feedback (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT DEFAULT NULL,
            rating TINYINT NOT NULL,
            message TEXT,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
            CHECK (rating BETWEEN 1 AND 5)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    );
    echo "Created feedback table.\n";
}

// Create applications table for job applications
if (!tableExists($database, 'applications')) {
    $database->query(
        "CREATE TABLE applications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            job_id INT NOT NULL,
            seeker_user_id INT DEFAULT NULL,
            full_name VARCHAR(150) NOT NULL,
            email VARCHAR(150) NOT NULL,
            phone VARCHAR(50) DEFAULT NULL,
            cv_path VARCHAR(255) NOT NULL,
            cover_letter TEXT DEFAULT NULL,
            interviewed TINYINT(1) NOT NULL DEFAULT 0,
            interviewed_at DATETIME DEFAULT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
            FOREIGN KEY (seeker_user_id) REFERENCES users(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    );
    echo "Created applications table.\n";
}

// Create contact_messages
if (!tableExists($database, 'contact_messages')) {
    $database->query(
        "CREATE TABLE contact_messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(150) NOT NULL,
            email VARCHAR(150) NOT NULL,
            subject VARCHAR(200) DEFAULT NULL,
            message TEXT NOT NULL,
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
    );
    echo "Created contact_messages table.\n";
}

echo "Migration completed.\n";
?>


