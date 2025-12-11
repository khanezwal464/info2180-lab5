<?php
$host = 'localhost';
$username = 'lab5_user';
$password = 'password123';
$dbname = 'world';

//$conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
try{
      $conn = new PDO("mysql:host=$host;port=4306;dbname=$dbname;charset=utf8mb4", $username, $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $pd) {
      echo "Error! Failed to connect to database. " . $pd->getMessage();
      exit;
}

$country = isset($_GET['country']) ? $_GET['country'] : '';

if (!empty($country)) {
  //Partial Searches
  $stmt = $conn->prepare("SELECT * FROM countries WHERE name LIKE :country");
  $stmt->execute([':country' => "%$country%"]);

} else {
  //Action if no country is provided
  $stmt = $conn->query("SELECT * FROM countries");

}

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<ul>
<?php foreach ($results as $row): ?>
  <li><?= $row['name'] . ' is ruled by ' . $row['head_of_state']; ?></li>
<?php endforeach; ?>
</ul>
