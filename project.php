<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);  
include "db.php";
$task="";
$description="";
$startdate="";
$estimatetime="";
$assignee="";

$errorMessage="";

$employeedetail=[];
$sql="SELECT employeeid,firstname,lastname FROM Employees";
$result=$connection->query($sql);
while($row=$result->fetch_array(MYSQLI_ASSOC)){
    $employeedetail[]=$row;
}

if($_SERVER['REQUEST_METHOD']=='POST'){
    $task=$_POST['task_name'];
    $description=$_POST['task_description'];
    $startdate=$_POST['task_start_date_time'];
    $estimatetime=$_POST['task_estimate_time'];
    $assignee=$_POST['assigned_id'];

        if(empty($task) || empty($description) || empty($startdate) || empty($estimatetime) || empty($assignee)){
            $errorMessage="All fields are required";
        }
        else{
            $sql="INSERT INTO Tasks(task_name,task_description,task_start_date_time,task_estimate_time,assigned_id)
            VALUES('$task','$description','$startdate','$estimatetime','$assignee')";
            if (mysqli_query($connection,$sql)){
                    $_SESSION['ProjectMessage']="Task Assigned For Employee Successfully";
            }else{
                    $_SESSION['ProjectMessage']="Error".mysqli_error($connection);
            }
            

            header("location: /mytasksql/hello.php");
            exit;
        }


}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
        <?php
        if(!empty($errorMessage)){
            echo "
            <div class='alert alert-warning alert-dismissible fade show' role='alert'>
                <strong>$errorMessage</strong>
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
            </div>
            ";
        } 
        ?>
    <div class="container my-5">
      <h1>Create Task</h1>
        <form method='post'>
            <div class="row mb-3">
                    <label class="col-sm-3 col-form-label required">Task</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="task_name" value="<?php echo $task; ?>"  required>
                    </div>
            </div>
            <div class="row mb-3">
                    <label class="col-sm-3 col-form-label required">Description</label>
                    <div class="col-sm-6">
                        <textarea name="task_description"  class="form-control" rows="5" cols="40"><?php echo $description;?></textarea>
                    </div>
            </div>
            <div class="row mb-3">
                    <label class="col-sm-3 col-form-label required">Start Date</label>
                    <div class="col-sm-6">
                        <input type="date" class="form-control" name="task_start_date_time" value="<?php echo $startdate; ?>" required>
                    </div>
            </div>
            <div class="row mb-3">
                    <label class="col-sm-3 col-form-label required">Estimate Time(hrs)</label>
                    <div class="col-sm-6">
                        <input type="number" class="form-control" name="task_estimate_time" value="<?php echo $estimatetime; ?>" required>
                    </div>
            </div>
            <div class="row mb-3">
                    <label for=employeeid class="col-sm-3 col-form-label required">Assignee</label>
                    <div class="col-sm-6">
                       <select class = "form-control" name=assigned_id id=employee>
                        <option value="">Select</option>
                        <?php foreach($employeedetail as $option){ ?>
                            <option value="<?= $option['employeeid']?>"> <?= "".$option['firstname']."".$option['lastname']."" ?> </option>
                            <?php } ?>
                      </select>
                    </div>
            </div>

            <div class="row mb-3">
                <div class="offset-sm-3 col-sm-3 d-grid">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
                <div class="col-sm-3 d-grid">
                    <a class="btn btn-outline-primary" href="/mytasksql/hello.php" role="button">Cancel</a>
                </div>
            </div>
       </form>
    </div>
</body>
</html>