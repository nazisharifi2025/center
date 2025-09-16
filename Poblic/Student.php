<?php
include "connect.php";
?>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Students</title>
  <link rel="stylesheet" href="../src/output.css">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-6 bg-gray-100">
    <nav class="h-20 w-full px-4 shadow-black shadow-sm flex mb-12 justify-between items-center font-bold">
        <h1 class="text-2xl font-bold mb-4">List of Students</h1>
        <ul class=" flex gap-6 font-bold">
            <li><a href="Course.php">Course</a></li>
            <li><a href="Student.php">Student</a></li>
            <li><a href="insert.php">Regestar_Form</a></li>
        </ul>
    </nav>
  <table class="min-w-full bg-white shadow-md rounded border">
    <thead class="bg-gray-200 text-left">
      <tr>
        <th class="py-2 px-4 border">ID</th>
        <th class="py-2 px-4 border">Name</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $comment = "SELECT * FROM student";
      $result = $connection->query($comment);
        while ($row = $result->fetch_assoc()) 
          echo "<tr>
                  <td class='py-2 px-4 border'>{$row['id']}</td>
                  <td class='py-2 px-4 border'>{$row['name']}</td>
                </tr>";
      ?>
    </tbody>
  </table>

</body>
</html>