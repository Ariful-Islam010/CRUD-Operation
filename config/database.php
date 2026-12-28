<?php
declare(strict_types=1);

/**
 * Database connection factory.
 * Supports MySQL via environment variables (DB_DRIVER=mysql or DB_HOST set)
 * and falls back to persistent SQLite so the app works out-of-the-box locally
 * and on Azure App Service Free tier (/home/site/data/students.db).
 */
function get_db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $driver = strtolower(trim((string) (getenv('DB_DRIVER') ?: '')));
    $host   = trim((string) (getenv('DB_HOST') ?: ''));

    if ($driver === 'mysql' || ($driver === '' && $host !== '')) {
        $host    = $host !== '' ? $host : '127.0.0.1';
        $port    = trim((string) (getenv('DB_PORT') ?: '3306'));
        $dbName  = trim((string) (getenv('DB_NAME') ?: 'student_db'));
        $user    = trim((string) (getenv('DB_USER') ?: 'root'));
        $pass    = (string) (getenv('DB_PASS') ?: '');
        $charset = 'utf8mb4';

        $dsn = "mysql:host={$host};port={$port};dbname={$dbName};charset={$charset}";
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        $sslCa = trim((string) (getenv('DB_SSL_CA') ?: ''));
        if ($sslCa !== '' && file_exists($sslCa)) {
            $options[PDO::MYSQL_ATTR_SSL_CA] = $sslCa;
        }

        $pdo = new PDO($dsn, $user, $pass, $options);
        initialize_schema($pdo, 'mysql');
        return $pdo;
    }

    $sqlitePath = resolve_sqlite_path();
    $dir = dirname($sqlitePath);
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }

    $pdo = new PDO('sqlite:' . $sqlitePath, null, null, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    $journalMode = getenv('WEBSITE_SITE_NAME') ? 'DELETE' : 'WAL';
    $pdo->exec("PRAGMA journal_mode = {$journalMode};");
    $pdo->exec('PRAGMA busy_timeout = 5000;');

    initialize_schema($pdo, 'sqlite');
    return $pdo;
}

function resolve_sqlite_path(): string
{
    $custom = trim((string) (getenv('SQLITE_PATH') ?: ''));
    if ($custom !== '') {
        return $custom;
    }

    // Azure App Service Linux persists /home across restarts and deployments
    if (getenv('WEBSITE_SITE_NAME') && is_dir('/home/site')) {
        return '/home/site/data/students.db';
    }

    return dirname(__DIR__) . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'students.sqlite';
}

function get_db_engine_label(PDO $pdo): string
{
    $driver = (string) $pdo->getAttribute(PDO::ATTR_DRIVER_NAME);
    return $driver === 'mysql' ? 'MySQL' : 'SQLite';
}

function initialize_schema(PDO $pdo, string $driver): void
{
    if ($driver === 'mysql') {
        $pdo->exec(
            'CREATE TABLE IF NOT EXISTS students (
                roll INT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                gender VARCHAR(20) NOT NULL,
                age INT NOT NULL,
                city VARCHAR(80) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
        );
    } else {
        $pdo->exec(
            'CREATE TABLE IF NOT EXISTS students (
                roll INTEGER PRIMARY KEY,
                name TEXT NOT NULL,
                gender TEXT NOT NULL,
                age INTEGER NOT NULL,
                city TEXT NOT NULL,
                created_at TEXT DEFAULT CURRENT_TIMESTAMP
            )'
        );
    }

    $count = (int) $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
    if ($count === 0) {
        seed_default_students($pdo);
    }
}

function seed_default_students(PDO $pdo): void
{
    $seedRows = [
        [101, 'John Doe', 'Male', 20, 'New York'],
        [102, 'Jane Smith', 'Female', 19, 'Los Angeles'],
        [103, 'Mike Johnson', 'Male', 21, 'Chicago'],
        [104, 'Amina Rahman', 'Female', 20, 'Dhaka'],
        [105, 'Daniel Park', 'Male', 22, 'Seattle'],
        [106, 'Sofia Alvarez', 'Female', 19, 'Austin'],
    ];

    $stmt = $pdo->prepare(
        'INSERT INTO students (roll, name, gender, age, city) VALUES (:roll, :name, :gender, :age, :city)'
    );

    foreach ($seedRows as [$roll, $name, $gender, $age, $city]) {
        $stmt->execute([
            ':roll'   => $roll,
            ':name'   => $name,
            ':gender' => $gender,
            ':age'    => $age,
            ':city'   => $city,
        ]);
    }
}
