<?php
include "connect.php";
if($_SERVER['REQUEST_METHOD'] === "POST"){
    $name = $_POST['name'];
    $comment = "INSERT INTO student(name) VALUES('$name')";
    $connection->query($comment);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../src/output.css">
</head>
<body class="bg-gray-100 h-screen w-full ">
     <nav class="h-20 w-full px-4 shadow-black shadow-sm flex mb-12 justify-between items-center font-bold">
        <h1 class="text-2xl font-bold mb-4">Registration Form</h1>
        <ul class=" flex gap-6 font-bold">
            <li><a href="Course.php">Course</a></li>
            <li><a href="Student.php">Student</a></li>
            <li><a href="insert.php">Regestar_Form</a></li>
        </ul>
    </nav>
    <form action=<?php  echo $_SERVER["PHP_SELF"] ?> method="POST" class="w-[40%] justify-center items-center h-[30vh] mx-auto rounded-2xl border  flex flex-col gap-6">
        <h1 class="font-bold text-xl border-b">Registration Form</h1>
        <input type="text"  placeholder="Enter your name" name="name" class="w-[90%] py-2 rounded-md border border-gray-900 shadow-inner">
        <button type="submet" class="px-8  rounded-md py-3 font-bold shadow-inner shadow-gray-400 w-fit mx-auto">Send</button>
</form>
</body>
</html>