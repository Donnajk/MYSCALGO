<?php 
session_start();
include "db.php";
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL); 
           
           if (isset($_SESSION['AddedMessage'])) {
             echo $_SESSION['AddedMessage'] ;
             unset($_SESSION['AddedMessage']);
         }
       
       
           if (isset($_SESSION['Message'])) {
             echo $_SESSION['Message'] ;
             unset($_SESSION['Message']);
         }
        
      
           if (isset($_SESSION['DeleteMessage'])) {
             echo $_SESSION['DeleteMessage'] ;
             unset($_SESSION['DeleteMessage']);
         }
        
        
           if (isset($_SESSION['AssignedMessage'])) {
             echo $_SESSION['AssignedMessage'] ;
             unset($_SESSION['AssignedMessage']);
         }
 
           if(isset($_SESSION['ProjectMessage'])){
            echo $_SESSION['ProjectMessage'];
            unset($_SESSION['ProjectMessage']);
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
       

            
            <h1>Employee Management System</h1>
                 <div class="button-container">
        
                    <div class="left-content">
                            <a class="btn btn-success" href='/mytasksql/create.php' role="button">Add Employee</a>
                            <a class="btn btn-success" href='/mytasksql/assignproject.php' role="button">Assign Project</a>
                            <a class="btn btn-success" href='/mytasksql/project.php' role="button">Project</a>
                    </div>
                    <form method="post" class="search-form">
                        <input type="text"   placeholder="Search Here..." name="search" value="<?php if (isset($_POST['search'])) {echo $_POST['search']; }?>">
                        <button type="submit" class="submit-button">Submit</button>
                             
                    </form>

                </div>
                <table class="table">
                    <thead>
                        <tr>
                            
                            <th>Sl.No</th>
                            <th>FirstName</th> 
                            <th>LastName</th>
                            <th>Email</th>
                            <th>Technology</th>
                            <th>work_experience</th>
                            <th>Created at</th>
                            <th>Action</th>

                        </tr>
                    <thead>
                    <tbody>
                        <?php  
                    
                            $sql = "SELECT * FROM Employees ORDER BY created_at DESC";
                            $results = $connection->query($sql);
            
                            if (!$results) {
                                die("Invalid query: " . $connection->error);
                            }

                            
                            if (isset($_POST['search'])) {
                                $searchkeyword = $_POST['search'];
                                $sql="SELECT * FROM Employees where firstname LIKE '%$searchkeyword%' OR lastname LIKE '%$searchkeyword%' OR email LIKE '%$searchkeyword%'";
                                $results=$connection->query($sql);
                                
                            }
                            $count = 1;
                            while($row = $results->fetch_assoc()) {
                                echo "
                                <tr>
                                    <td>{$count}</td>
                                    <td>{$row['firstname']}</td>
                                    <td>{$row['lastname']}</td>
                                    <td>{$row['email']}</td>
                                    <td>{$row['technology']}</td>
                                    <td>{$row['total_work_experience']}</td>
                                    <td>{$row['created_at']}</td>

                                     <td>
                                       <a class='btn btn-primary btn-sm' href='/mytasksql/edit.php?id={$row['employeeid']}'>Edit</a>
                                       <a class='btn btn-danger btn-sm' href='/mytasksql/delete.php?id={$row['employeeid']}'>Delete</a>
                                    </td>
                                
                                </tr>

                                ";
                                $count++;
                            }
                    

                        ?>  
                    </tbody>
                                  
</body>
</html>