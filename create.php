<?php
session_start();
include "db.php";
error_reporting( E_ALL );
ini_set('display_errors', '1');
ini_set('display_startup_errors', 1);

//variable declare
$firstname="";
$lastname="";
$phone="";
$address="";
$email="";
$highest_educational_qualification="";
$technology="";
$total_work_experience="";
$salary_per_month="";
$deptid="";
$errorMessage="";
$successMessage="";

$departdetail=[];
$dept_details="SELECT deptid,deptname from Department";
$result = $connection->query($dept_details);
//$row=$result->fetch_assoc(); print_r($row); die();
while ($row = $result->fetch_array(MYSQLI_ASSOC)) {
    $departdetail[] = $row;
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $firstname=$_POST['firstname'];
        $lastname=$_POST['lastname'];
        $phone=$_POST['phone'];
        $address=$_POST['address'];
        $email=$_POST['email'];
        $highest_educational_qualification=$_POST['highest_educational_qualification'];
        $technology=$_POST['technology'];
        $total_work_experience=$_POST['total_work_experience'];
        $salary_per_month=$_POST['salary_per_month'];
        $deptid=$_POST['deptid'];


                if(empty($firstname) || empty($lastname) || empty($phone) || empty($address) || empty($email) || 
                empty($total_work_experience)|| empty($salary_per_month) || empty($deptid)){

                    $errorMessage="All fields are required";
                }else{
                    $sql="INSERT INTO Employees(firstname,lastname,phone,address,email,highest_educational_qualification,
                                            technology,total_work_experience,salary_per_month,deptid)".
                        "VALUES('$firstname','$lastname','$phone','$address','$email','$highest_educational_qualification',
                                '$technology','$total_work_experience','$salary_per_month','$deptid')";
                   if (mysqli_query($connection,$sql)){
                        $_SESSION['AddedMessage']="Employee added Successfully";
                   }else{
                        $_SESSION['AddedMessage']="Error".mysqli_error($connection);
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
        <h1>Add Employee</h1>
        <form method='post'>
            <div class="row mb-3">
                    <label class="col-sm-3 col-form-label required">FirstName</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="firstname" value="<?php echo $firstname; ?>" required>
                    </div>
            </div>
            <div class="row mb-3">
                    <label class="col-sm-3 col-form-label required">LastName</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="lastname" value="<?php echo $lastname; ?>" required>
                    </div>
            </div>
            <div class="row mb-3">
                    <label class="col-sm-3 col-form-label required">Phone</label>
                    <div class="col-sm-6">
                        <input type="tel" pattern="[0-9]{10}" maxlength="10" class="form-control" name="phone" value="<?php echo $phone; ?>" required>
                    </div>
            </div>
            <div class="row mb-3">
                    <label class="col-sm-3 col-form-label required">Address</label>
                    <div class="col-sm-6">
                        <textarea name="address"  class="form-control" rows="5" cols="40"><?php echo $address;?></textarea>
                    </div>
            </div>
            <div class="row mb-3">
                    <label class="col-sm-3 col-form-label required">Email</label>
                    <div class="col-sm-6">
                        <input type="email" class="form-control" name="email" value="<?php echo $email; ?>" required>
                    </div>
            </div>
            <div class="row mb-3">
                    <label class="col-sm-3 col-form-label ">Highest Educational Qualification</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="highest_educational_qualification" value="<?php echo $highest_educational_qualification; ?>">
                    </div>
            </div>
            <div class="row mb-3">
                    <label class="col-sm-3 col-form-label ">Technology</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="technology" value="<?php echo $technology; ?>">
                    </div>
            </div>
            <div class="row mb-3">
                    <label class="col-sm-3 col-form-label required">Total Work Experience</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="total_work_experience" value="<?php echo $total_work_experience; ?>" required>
                    </div>
            </div>
            <div class="row mb-3">
                    <label class="col-sm-3 col-form-label required">Salary Per Month</label>
                    <div class="col-sm-6">
                        <input type="text" class="form-control" name="salary_per_month" value="<?php echo $salary_per_month; ?>" required>
                    </div>
            </div>
            <div class="row mb-3">
                 <label for="deptid" class="col-sm-3 col-form-label required" >Department</label>
                 <div class="col-sm-6">
                    <select class ="form-control" name="deptid" id="dept">
                            <option value="">Select </option>
                            
                            <?php foreach($departdetail as $option){ ?>
                                <option value ="<?= $option['deptid'] ?>">
                                    <?= $option['deptname'] ?>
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