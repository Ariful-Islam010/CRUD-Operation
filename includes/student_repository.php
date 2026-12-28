<?php
declare(strict_types=1);

/**
 * Data access layer for student records.
 * Every query uses prepared statements and allow-listed column identifiers.
 */
function find_students(
    PDO $pdo,
    string $search = '',
    string $searchField = 'all',
    string $sortBy = 'roll',
    string $sortDir = 'asc'
): array {
    $allowedSort = ['roll', 'name', 'gender', 'age', 'city'];
    $orderCol    = in_array($sortBy, $allowedSort, true) ? $sortBy : 'roll';
    $orderDir    = strtolower($sortDir) === 'desc' ? 'DESC' : 'ASC';

    $search = trim($search);
    $params = [];
    $where  = '';

    if ($search !== '') {
        $like = '%' . $search . '%';
        switch ($searchField) {
            case 'roll':
                $where = 'WHERE CAST(roll AS CHAR) LIKE :q';
                if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite') {
                    $where = 'WHERE CAST(roll AS TEXT) LIKE :q';
                }
                $params[':q'] = $like;
                break;
            case 'name':
                $where = 'WHERE name LIKE :q';
                $params[':q'] = $like;
                break;
            case 'gender':
                $where = 'WHERE gender LIKE :q';
                $params[':q'] = $like;
                break;
            case 'age':
                $where = 'WHERE CAST(age AS CHAR) LIKE :q';
                if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite') {
                    $where = 'WHERE CAST(age AS TEXT) LIKE :q';
                }
                $params[':q'] = $like;
                break;
            case 'city':
                $where = 'WHERE city LIKE :q';
                $params[':q'] = $like;
                break;
            default:
                if ($pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite') {
                    $where = 'WHERE CAST(roll AS TEXT) LIKE :q1 OR name LIKE :q2 OR gender LIKE :q3 OR CAST(age AS TEXT) LIKE :q4 OR city LIKE :q5';
                } else {
                    $where = 'WHERE CAST(roll AS CHAR) LIKE :q1 OR name LIKE :q2 OR gender LIKE :q3 OR CAST(age AS CHAR) LIKE :q4 OR city LIKE :q5';
                }
                $params = [
                    ':q1' => $like,
                    ':q2' => $like,
                    ':q3' => $like,
                    ':q4' => $like,
                    ':q5' => $like,
                ];
                break;
        }
    }

    $sql  = "SELECT roll, name, gender, age, city FROM students {$where} ORDER BY {$orderCol} {$orderDir}";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function find_student_by_roll(PDO $pdo, int $roll): ?array
{
    $stmt = $pdo->prepare('SELECT roll, name, gender, age, city FROM students WHERE roll = :roll');
    $stmt->execute([':roll' => $roll]);
    $row = $stmt->fetch();
    return $row !== false ? $row : null;
}

function create_student(PDO $pdo, array $data): void
{
    $stmt = $pdo->prepare(
        'INSERT INTO students (roll, name, gender, age, city) VALUES (:roll, :name, :gender, :age, :city)'
    );
    $stmt->execute([
        ':roll'   => (int) $data['roll'],
        ':name'   => $data['name'],
        ':gender' => $data['gender'],
        ':age'    => (int) $data['age'],
        ':city'   => $data['city'],
    ]);
}

function update_student(PDO $pdo, int $roll, array $data): bool
{
    $stmt = $pdo->prepare(
        'UPDATE students SET name = :name, gender = :gender, age = :age, city = :city WHERE roll = :roll'
    );
    $stmt->execute([
        ':roll'   => $roll,
        ':name'   => $data['name'],
        ':gender' => $data['gender'],
        ':age'    => (int) $data['age'],
        ':city'   => $data['city'],
    ]);
    return $stmt->rowCount() > 0;
}

function delete_student(PDO $pdo, int $roll): bool
{
    $stmt = $pdo->prepare('DELETE FROM students WHERE roll = :roll');
    $stmt->execute([':roll' => $roll]);
    return $stmt->rowCount() > 0;
}

function get_next_suggested_roll(PDO $pdo): int
{
    $max = $pdo->query('SELECT MAX(roll) FROM students')->fetchColumn();
    return $max ? ((int) $max + 1) : 101;
}

function get_roster_stats(PDO $pdo): array
{
    $total = (int) $pdo->query('SELECT COUNT(*) FROM students')->fetchColumn();
    $avgAgeRaw = $pdo->query('SELECT AVG(age) FROM students')->fetchColumn();
    $avgAge = $avgAgeRaw !== null ? round((float) $avgAgeRaw, 1) : 0.0;
    $cityCount = (int) $pdo->query('SELECT COUNT(DISTINCT city) FROM students')->fetchColumn();

    $genderRows = $pdo->query(
        'SELECT gender, COUNT(*) AS cnt FROM students GROUP BY gender'
    )->fetchAll();

    $genders = ['Male' => 0, 'Female' => 0, 'Other' => 0];
    foreach ($genderRows as $row) {
        $g = (string) $row['gender'];
        if (isset($genders[$g])) {
            $genders[$g] = (int) $row['cnt'];
        } else {
            $genders['Other'] += (int) $row['cnt'];
        }
    }

    $topCities = $pdo->query(
        'SELECT city, COUNT(*) AS cnt FROM students GROUP BY city ORDER BY cnt DESC, city ASC LIMIT 4'
    )->fetchAll();

    return [
        'total'      => $total,
        'avg_age'    => $avgAge,
        'city_count' => $cityCount,
        'genders'    => $genders,
        'top_cities' => $topCities,
    ];
}
