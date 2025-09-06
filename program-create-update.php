

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Entry</title>
    <!-- <link rel="stylesheet" href="style.css"> -->
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body>

<?php
require_once 'connect.php';

if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['id'])) {
    $program_id = $_GET['id'];

    $sql = "SELECT *
            FROM programs p 
            WHERE p.progid = :program_id";
    
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':program_id', $program_id);
    $stmt->execute();
    $program = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<form action="program-update-process.php" method="post" id="studentForm">
    <div id="data-entry" class="center-form">
        <table id="table-entry" class="table-condensed">
            <tr>
                <th colspan="2">
                    <center> <span>Update Program Details</span> <center>
                </th>
            </tr>
            <tr>
                <th><label for="id">Program ID</label></th>  
                <td><input type="text" style="width:400px;" name="program_id" class="form-control" value="
                <?php echo$program['progid'];
                ?>" readonly></td>
            </tr>
            <tr>
               
                <th><label for="fname">Program Full Name</label></th>
                <td><input type="text" class="form-control" name="programfullname" style="width:400px;" value="<?php echo $program['progfullname']; ?>" required></td>
            </tr>
            <tr>
                <th><label for="mname">Program Short Name</label></th>
                <td><input type="text" class="form-control" name="programshortname" style="width:400px;"  value="<?php echo $program['progshortname']; ?>" required></td>
            </tr>
            <tr>
                <th><label for="mname">Program College Id</label></th>
                <td><input type="text" class="form-control" name="programcollid" style="width:400px;"  value="<?php echo $program['progcollid']; ?>" required></td>
            </tr>
            <tr>
                <th><label for="mname">Program College Department Id</label></th>
                <td><input type="text" class="form-control" name="programcolldeptid" style="width:400px;"  value="<?php echo $program['progcolldeptid']; ?>" required></td>
            </tr>
            <tr>
                <td colspan="2">
                    <button type="submit" class="button btn-primary">Update</button>
                    <button class="button btn-info"><a href="program-read-display.php"  style="text-decoration:none; color:white">View Entries</a></button>
                </td>
            </tr>
        </table>
    </div>
</form>

<script src="process-entries.js"></script>
</body>
</html>
