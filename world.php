
<?php
$host = "localhost";
$username = "lab5_user";
$password = "password123";
$dbname = "world";

try {
    $conn = new PDO(
        "mysql:host=$host;port=3307;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION)
    );
} catch (PDOException $pd) {
    echo "Error! Failed to connect to database. " . $pd->getMessage();
    exit;
}

$country = isset($_GET['country']) ? $_GET['country'] : '';
$lookup  = isset($_GET['lookup']) ? $_GET['lookup'] : '';

/* ================= LOOKUP CITIES ================= */
if ($lookup === 'cities' && !empty($country)) {

    $stmt = $conn->prepare(
        "SELECT c.name AS city, c.district, c.population
         FROM cities c
         JOIN countries co ON c.country_code = co.code
         WHERE co.name LIKE :country"
    );

    $stmt->execute(array(':country' => '%' . $country . '%'));
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<table>";
    echo "<tr>
            <th>City</th>
            <th>District</th>
            <th>Population</th>
          </tr>";

    foreach ($results as $row) {
        echo "<tr>
                <td>{$row['city']}</td>
                <td>{$row['district']}</td>
                <td>{$row['population']}</td>
              </tr>";
    }

    echo "</table>";
}

/* ================= LOOKUP COUNTRIES ================= */
/* ================= LOOKUP COUNTRIES ================= */
else {

    if (!empty($country)) {
        $stmt = $conn->prepare(
            "SELECT name, continent, independence_year, head_of_state
             FROM countries
             WHERE name LIKE :country"
        );
        $stmt->execute(array(':country' => '%' . $country . '%'));
    } else {
        $stmt = $conn->query(
            "SELECT name, continent, independence_year, head_of_state
             FROM countries"
        );
    }

    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<table>";
    echo "<tr>
            <th>Country</th>
            <th>Continent</th>
            <th>Independence Year</th>
            <th>Head of State</th>
          </tr>";

    foreach ($results as $row) {
        echo "<tr>
                <td>{$row['name']}</td>
                <td>{$row['continent']}</td>
                <td>{$row['independence_year']}</td>
                <td>{$row['head_of_state']}</td>
              </tr>";
    }

    echo "</table>";
}



/*if (!empty($country)) {
  //Partial Searches
  $stmt = $conn->prepare("SELECT * FROM countries WHERE name LIKE :country");
  $stmt->execute([':country' => "%$country%"]);

} else {
  //Action if no country is provided
  $stmt = $conn->query("SELECT * FROM countries");

}

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<table>
    <thead>
      <tr>
        <th>Country Name</th>
        <th>Continent</th>
        <th>Independence Year</th>
        <th>Head of State</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($results as $row): ?>
        <tr>
          <td><?= $row['name']; ?></td>
          <td><?= $row['continent']; ?></td>
          <td><?= $row['independence_year'] ?? 'N/A'; ?></td>
          <td><?= $row['head-of_state']  ?? 'N/A'; ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

*/


