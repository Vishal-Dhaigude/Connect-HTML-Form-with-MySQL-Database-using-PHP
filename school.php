<html>
    <head>
        <title>Student Data</title>
</head>

<body>
    <h1>   JR PUBLIC SCHOOL </h1>
    <form action="school.php" method="POST">
        Roll no: <input type="text" name="roll"> <br></br>
        Name:<input type="text" name="user_name"><br></br>
        Gender:<input type="text" name="gender"><br></br>
        marks:<input type="text" name="mark"><br></br>
        <input type="submit" name="sb"><br></br>

    <?php

    $d=mysqli_connect('localhost','root','','database2');
    if(isset($_POST['sb']))
        {
            $rollno=$_POST['roll'];
            $name=$_POST['user_name'];
            $gen=$_POST['gender'];
            $mark=$_POST['mark'];

            $query="insert into studentdata(roll_no,name,gender,marks) values('$rollno','$name','$gen','$mark')";
            $run=mysqli_query($d,$query);
            
        }


    ?>

</body>