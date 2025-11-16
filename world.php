<?php
$host = 'localhost';
$username = 'lab5_user';
$password = 'password123';
$dbname = 'world';

$conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);

// Check if country parameter exists
$country = isset($_GET['country']) ? $_GET['country'] : '';
$lookup = isset($_GET['lookup']) ? $_GET['lookup'] : 'countries';

if ($lookup === 'cities') {
    // Cities lookup
    if (!empty($country)) {
        $stmt = $conn->prepare("SELECT cities.name, cities.district, cities.population 
                               FROM cities 
                               JOIN countries ON cities.country_code = countries.code 
                               WHERE countries.name LIKE :country");
        $stmt->bindValue(':country', '%' . $country . '%', PDO::PARAM_STR);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo '<table border="1">';
        echo '<tr><th>Name</th><th>District</th><th>Population</th></tr>';
        foreach ($results as $row) {
            echo '<tr>';
            echo '<td>' . htmlspecialchars($row['name']) . '</td>';
            echo '<td>' . htmlspecialchars($row['district']) . '</td>';
            echo '<td>' . htmlspecialchars($row['population']) . '</td>';
            echo '</tr>';
        }
        echo '</table>';
    }
} else {
    // Countries lookup (default)
    if (!empty($country)) {
        $stmt = $conn->prepare("SELECT name, continent, independence_year, head_of_state 
                               FROM countries 
                               WHERE name LIKE :country");
        $stmt->bindValue(':country', '%' . $country . '%', PDO::PARAM_STR);
    } else {
        $stmt = $conn->prepare("SELECT name, continent, independence_year, head_of_state FROM countries");
    }
    
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo '<table border="1">';
    echo '<tr><th>Country Name</th><th>Continent</th><th>Independence Year</th><th>Head of State</th></tr>';
    foreach ($results as $row) {
        echo '<tr>';
        echo '<td>' . htmlspecialchars($row['name']) . '</td>';
        echo '<td>' . htmlspecialchars($row['continent']) . '</td>';
        echo '<td>' . htmlspecialchars($row['independence_year']) . '</td>';
        echo '<td>' . htmlspecialchars($row['head_of_state']) . '</td>';
        echo '</tr>';
    }
    echo '</table>';
}
?>