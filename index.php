<?php 
require 'connect.php';
$stmt = $pdo->query('SELECT * FROM exam_books ORDER BY BookID');
$exam_books = $stmt->fetchAll();
try {
  $sql = "INSERT INTO exam_books (BookID, Title, pages) VALUES (?, ?, ?)";
 
  $stmt = $pdo->prepare($sql);

  $stmt->execute([22, 'The laws of human nature', 640]);
  
  echo "New records created successfully";
} catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}


?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Books</title>
	<link rel="stylesheet" href="style.css">
</head>

<body>
	<h1 class = "head">Bookbrary</h1>
	<form  method = "post">
		<input type = "text" name= "Title">
		<input type = "number" name = "Pages">
		<button class="btn">Add Book</button>
	</form>

	<div class = "card">
	<table class = "tbl">

	   <tr>
	 	<th>BookID</th>
		<th>Title</th>
		<th>pages</th>

	</tr>

	<?php foreach ($exam_books as $row)?>
	<tr>
		<td><?= htmlspecialchars($row['BookID'])?></td>
		<td><?= htmlspecialchars($row['Title'])?></td>
		<td><?= htmlspecialchars($row['pages'])?></td>
	</tr>
</table>








	
		



</body>
</html>



