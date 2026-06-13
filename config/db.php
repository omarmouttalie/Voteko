<?php
/*
 * Database connection for Voteko.
 * Update these values if your MySQL username, password, or database name changes.
 *
 * WHY a separate file? Keeping credentials here means every other file just
 * does require_once 'config/db.php' instead of repeating the username/password
 * everywhere. If you ever change the password, you only edit one file.
 */

// The hostname where MySQL is running. 'localhost' means "same machine as PHP".
$host = 'localhost';

// The name of the MySQL database we want to use.
$database = 'voteko';

// The MySQL username PHP will log in with.
$username = 'root';

// The MySQL password for that user. Never hard-code this in a public repo —
// use environment variables in production.
$password = 'AXZbMU@2128-AEX$$';

/*
 * PDO (PHP Data Objects) is the modern way to talk to a database.
 * The old mysql_* functions (e.g. mysql_query) were removed in PHP 7 because
 * they were insecure and hard to maintain. PDO works with many database types
 * (MySQL, PostgreSQL, SQLite…) using the same API.
 *
 * We wrap the connection in try/catch so that if the connection fails we get
 * a clear error message instead of a cryptic PHP crash.
 */
try {
    /*
     * The first argument to PDO is called a DSN — Data Source Name.
     * It tells PDO which database driver to use ("mysql"), which host to
     * connect to, which database to select, and which character set to use.
     *
     * charset=utf8mb4 — "utf8mb4" is MySQL's full Unicode encoding.
     * Plain "utf8" in MySQL only handles 3-byte characters (it misses emoji
     * and some Asian scripts). utf8mb4 handles all 4-byte Unicode characters,
     * so it is the safe default for any modern application.
     */
    $pdo = new PDO(
        "mysql:host=$host;dbname=$database;charset=utf8mb4",
        $username,
        $password
    );

    /*
     * ATTR_ERRMODE tells PDO what to do when a query fails.
     * ERRMODE_EXCEPTION makes PDO throw a PHP exception, which we can catch
     * with try/catch. The alternative (ERRMODE_SILENT) just returns false and
     * says nothing — very hard to debug.
     */
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    /*
     * ATTR_DEFAULT_FETCH_MODE tells PDO how to return each row from the database.
     * FETCH_ASSOC means "give me an associative array", so we can write
     * $row['email'] instead of $row[1]. Much more readable than numeric indexes.
     */
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $error) {
    // If the connection failed, stop the script and show the reason.
    // In production you would log this instead of displaying it to users.
    die('Database connection failed: ' . $error->getMessage());
}
