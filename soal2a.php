<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SOAL A-2</title>
</head>
<body>
  <?php
  $pdo = new PDO("mysql:host=localhost;dbname=testdb", "root", "");

  $keyword = isset($_GET['hobi']) ? $_GET['hobi'] : '';

  $sql = "SELECT h.hobi, COUNT(DISTINCT h.person_id) AS jumlah_person
          FROM hobi h
          JOIN person p ON p.id = h.person_id";
  if ($keyword) {
      $sql .= " WHERE h.hobi LIKE :keyword";
  }
  $sql .= " GROUP BY h.hobi ORDER BY jumlah_person DESC";

  $stmt = $pdo->prepare($sql);
  if ($keyword) {
      $stmt->execute(['keyword' => "%$keyword%"]);
  } else {
      $stmt->execute();
  }
  $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
  ?>

  <form method="get">
      <input type="text" name="hobi" placeholder="Cari hobi..." value="<?= htmlspecialchars($keyword) ?>">
      <button type="submit">Search</button>
  </form>

  <table border="1" cellpadding="5">
      <tr><th border="none">Hobi</th><th>Jumlah Person</th></tr>
      <?php foreach ($results as $row): ?>
          <tr>
              <td><?= htmlspecialchars($row['hobi']) ?></td>
              <td><?= $row['jumlah_person'] ?></td>
          </tr>
      <?php endforeach; ?>
  </table>

</body>
</html>