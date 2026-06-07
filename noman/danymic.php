


<?php
include 'connection.php';
$query ="SELECT * FROM users";
$result=mysqli_query($connect, $query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            padding: 30px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        table {
            border-collapse: collapse;
            width: 90%;
            margin: 20px auto;
            background-color: #fff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px 15px;
            text-align: center;
        }

        th {
            background-color: #007BFF;
            color: white;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #e2e2f0;
        }

        .no-data {
            text-align: center;
            margin-top: 20px;
            color: #555;
            font-size: 18px;
        }

        /* Optional: responsive table */
        @media screen and (max-width: 768px) {
            table, thead, tbody, th, td, tr {
                display: block;
            }
            tr { margin-bottom: 15px; }
            th, td {
                text-align: right;
                padding-left: 50%;
                position: relative;
            }
            th::before, td::before {
                position: absolute;
                left: 15px;
                font-weight: bold;
            }
            th::before {
                content: attr(data-label);
            }
            td::before {
                content: attr(data-label);
            }
        }
    </style>
</head>
<body>

    <h1>Appointments List</h1>

<?php
if(mysqli_num_rows($result) > 0){
    echo "<table border='1'>
    <tr>
    <th>ID</th>
     <th>FULLNAME</th>
      <th>USERNAME</th>
       <th>PASSWORD</th>
       </tr>";

       while($row =mysqli_fetch_assoc($result)){
        echo "<tr>
        <td>".$row['id']."</td>
        <td>".$row['fullname']."</td>
        <td>".$row['username']."</td>
        <td>".$row['password']."</td>
        </tr>";
       }
       echo "</table>";
}else{
    echo "NOW APPOINEMENT FOUND!";
}

?>