<?php 
include "connect.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../src/output.css">
     <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 h-screen w-full ">
     <nav class="h-20 w-full px-4 shadow-black shadow-sm flex mb-12 justify-between items-center font-bold">
        <h1 class="text-2xl font-bold mb-4">Classes Available in the Course</h1>
        <ul class=" flex gap-6 font-bold">
            <li><a href="Course.php">Course</a></li>
            <li><a href="Student.php">Student</a></li>
            <li><a href="insert.php">Regestar_Form</a></li>
        </ul>
    </nav>
    <table class="border mx-auto bg-white w-[80%]">
        <tr class="bg-gray-200 ">
            <th class="py-2 px-4 border">Id</th>
            <th class="py-2 px-4 border">Title</th>
        </tr>
        <?php
        $comment= "SELECT * FROM cours";
        $result = $connection->query($comment);
        while($row = $result->fetch_assoc()){
         echo"  
           <tr>
           <td class='py-2 px-4 border'>{$row['id']}</td>
           <td class='py-2 px-4 border'>{$row['title']}</td>
           </tr>
           ";
        };
        
        ?>
    </table>
</body>
</html>