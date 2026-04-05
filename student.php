<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/student.css">
    <title>Result</title>
</head>
<center>

<body>
    <?php
        include("init.php");

        if(!isset($_GET['class']))
            $class=null;
        else
            $class=$_GET['class'];
        $rn=$_GET['rn'];

        // validation
        if (empty($class) or empty($rn) or preg_match("/[a-z]/i",$rn)) {
            if(empty($class))
                echo '<p class="error">Please select your class</p>';
            if(empty($rn))
                echo '<p class="error">Please enter your roll number</p>';
            if(preg_match("/[a-z]/i",$rn))
                echo '<p class="error">Please enter valid roll number</p>';
            exit();
        }

        $name_sql=mysqli_query($conn,"SELECT `name` FROM `students` WHERE `rno`='$rn' and `class_name`='$class'");
        while($row = mysqli_fetch_assoc($name_sql))
        {
        $name = $row['name'];
        }

        $result_sql=mysqli_query($conn,"SELECT `p1`, `p2`, `p3`, `p4`, `p5`, `marks`, `percentage` FROM `result` WHERE `rno`='$rn' and `class`='$class'");
        while($row = mysqli_fetch_assoc($result_sql))
        {
            $p1 = $row['p1'];
            $p2 = $row['p2'];
            $p3 = $row['p3'];
            $p4 = $row['p4'];
            $p5 = $row['p5'];
            $mark = $row['marks'];
            $percentage = $row['percentage'];
        }
        if(mysqli_num_rows($result_sql)==0){
            echo "no result";
            exit();
        }
    ?>

<table border="2" style="width: 80%; height:80%">
<tbody>		


    <div class="container">
        <div class="details">
			
		<tr align="center">
            		
			<td><span>Name:</span> <?php echo $name ?> <br></td>
            		<td><span>Class:</span> <?php echo $class; ?> <br></td>
            		<td><span>Roll No:</span> <?php echo $rn; ?> <br></td>
		</tr>
        </div>

        <div class="main">
            <div class="s1">




	<table border="2" style="width: 80%; height:80%">
		<tbody>
			<tr align="center">
				<td> Subjects </td>
				<td> Marks </td>
			</tr>
			<tr align="center">
				<td>Web Based Application Development</td>
				<td><?php echo '<p>'.$p1.'</p>';?></td>
			</tr>
			<tr align="center">
				<td>Programming With Python</td>
				<td><?php echo '<p>'.$p2.'</p>';?></td>
			</tr>
			<tr align="center">
				<td>Mobile Application Development</td>
				<td><?php echo '<p>'.$p3.'</p>';?></td>
				
			</tr>
			<tr align="center">
				<td>Management</td>
				<td><?php echo '<p>'.$p4.'</p>';?></td>
			</tr>
			<tr align="center">
				<td>Emerging Trends in CSE</td>
				<td><?php echo '<p>'.$p5.'</p>';?></td>
			</tr>
			



	</table>          


            </div>


	
            <div class="s2">
                
            </div>
        </div>

<table border="2" style="width: 80%; height:80%">
<tbody>		

	
        <div class="result">
<tr align="center">
	
          <td><?php echo '<p>Percentage:&nbsp'.$percentage.'%</p>';?></td>
           <td><?php echo '<p>Total Marks:&nbsp'.$mark.'</p>';?></td>
	</div>

       
    </div>
</tbody>
</table>
</tr>
<div class="button">
            <button onclick="window.print()">Print Result</button>
        </div>
</tbody>
</table>

</body>
</center>
</html>