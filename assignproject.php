<?php
session_start();
include "db.php";
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL); 
$projectid="";
$assigned_days="";
$employeeid="";
$firstname="";
$projectname="";
$errorMessage="";

$employeedetail=[];
$employee_details="SELECT employeeid,firstname FROM Employees";
$result=$connection->query($employee_details);
while ($row = $result->fetch_array(MYSQLI_ASSOC)){
    $employeedetail[]=$row;
}

$projectdetail=[];
$project_details="SELECT projectid,projectname from Project";
$results = $connection->query($project_details);
while ($row = $results->fetch_array(MYSQLI_ASSOC)) {
    $projectdetail[] = $row;
}
    
if($_SERVER['REQUEST_METHOD'] == 'POST'){
 
        $assigned_days=$_POST['assigned_days'];
        $projectid=$_POST['projectid'];
        $employeeid=$_POST['employeeid'];
        
          if(empty($assigned_days) || empty($projectid) || empty($employeeid)){
            $errorMessage="All the fields are required";
          }
          else{
            $sql="INSERT INTO Assigned_project(assigned_days,projectid,employeeid)
                  VALUES('$assigned_days','$projectid','$employeeid')";
                if(mysqli_query($connection,$sql)){
                    $_SESSION['AssignedMessage']="Project assigned Successfully";
                }else{
                    $_SESSION['AssignedMessage']="Error".mysqli_error($connection);
                }

            header("location: /mytasksql/hello.php");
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
        <h2>Assign Project</h2>
        <form method="post">
            
                <div class="row mb-3">
                    <label class="col-sm-3 col-form-label required">Assigned Days</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="assigned_days" value="<?php echo $assigned_days; ?>"required >
                    </div>
                </div>
                 <div class="row mb-3">
                    <label for="projectid" class="col-sm-3 col-form-label required" >Project</label>
                    <div class="col-sm-6">
                        <select class ="form-control" name="projectid" id="project">
                                <option value="">Select </option>
                                
                                <?php foreach($projectdetail as $option){ ?>
                                    <option value ="<?= $option['projectid'] ?>">
                                        <?= $option['projectname'] ?>
                                    </option>
                                <?php  } ?>
                        </select>
                    </div>
                </div>
                <input type="hidden" name="employee_id" value="<?php echo $employeeid; ?>">
                <div class="row mb-3">
                    <label for="projectid" class="col-sm-3 col-form-label required" >Employees</label>
                    <div class="col-sm-6">
                        <select class ="form-control" name="employeeid" id="employee">
                                <option value="">Select </option>
                                
                                <?php foreach($employeedetail as $option){ ?>
                                    <option value ="<?= $option['employeeid'] ?>">
                                        <?= $option['firstname'] ?>
                                    </option>
                                <?php  } ?>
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