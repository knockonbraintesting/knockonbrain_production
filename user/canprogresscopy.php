<?php
  include "../custom/jheader.php";
  session_start();
    $cid=$_SESSION['ID'];
    include 'data.php';
     
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport">
<title>Recruiter Details</title>
    <!--<script type="text/javascript" src="https://unpkg.com/xlsx@0.15.1/dist/xlsx.full.min.js"></script>-->
<!--<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto|Varela+Round">-->
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
<!--<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">-->
<!--pagination-->
<script type="text/javascript" src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap5.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap5.min.css">
<script>
      $(document).ready(function() {
    $('#table').DataTable( {
        "pagingType": "numbers"
    } );
} );
    </script>



<style>
body {
    background: #fff;
    font-size: 15px;
    margin-top: 0;
    /*margin-left:200px;*/
    /*background: #80d4ff;*/
}

  .tab{
           /*width: 100%;*/
           table-layout: fixed;
           margin: 25px 30px;
           color:black;
           margin-left:23%;
           
       }
.table-responsive {
    box-shadow: rgb(0 0 0 / 5%) 0px 20px 20px, rgb(0 0 0 / 12%) 0px 4px 6px, rgb(0 0 0 / 7%) 0px 6px 13px, rgb(0 0 0 / 5%) 0px -2px 5px;
    margin-left: 19%;
    width: 87%;
   /*padding:-50px -80px;*/
}
.table-wrapper {
    min-width: 960px;
    background: #fff;
    padding: 20px 20px;
    border-radius: 3px;
    box-shadow: 1px 1px 1px rgba(0,0,0,.05);
}
.table-title {
    padding-bottom: 15px;
    color: #fff;
    border-radius: 3px 3px 0 0;
}
.table-title h2 {
    margin: 5px 0 0;
    font-size: 24px;
}
.table-title .btn {
    color: #566787;
    float: right;
    font-size: 13px;
    background: #fff;
    border: none;
    min-width: 50px;
    border-radius: 2px;
    border: none;
    outline: none !important;
    margin-left: 10px;
}
.table-title .btn:hover, .table-title .btn:focus {
    color: #566787;
    background: #f2f2f2;
}
.table-title .btn i {
    float: left;
    font-size: 21px;
    margin-right: 5px;
}
.table-title .btn span {
    float: left;
    margin-top: 2px;
}
table.table tr th, table.table tr td {
    border-color: #e9e9e9;
    padding: 12px 15px;
    vertical-align: middle;
    width:20px;
    
}
table.table tr th:first-child {
    width: 60px;
}
table.table tr th:last-child {
    width: 100px;
}
table.table-striped tbody tr:nth-of-type(odd) {
    background-color: #fcfcfc;
}
table.table-striped.table-hover tbody tr:hover {
    background: #f5f5f5;
}
table.table th i {
    font-size: 13px;
    margin: 0 5px;
    cursor: pointer;
}	
table.table td:last-child i {
    opacity: 0.9;
    font-size: 22px;
    margin: 0 5px;
}
table.table td a {
    font-weight: bold;
    color: #566787;
    display: inline-block;
    text-decoration: none;
}
table.table td a:hover {
    color: #2196F3;
}
table.table td a.settings {
    color: #2196F3;
}
table.table td a.delete {
    color: #F44336;
}
table.table td i {
    font-size: 19px;
}
table.table .avatar {
    border-radius: 50%;
    vertical-align: middle;
    margin-right: 5px;
}
.status {
    font-size: 30px;
    margin: 2px 2px 0 0;
    display: inline-block;
    vertical-align: middle;
    line-height: 10px;
}
.text-success {
    color: #10c469;
}
.text-info {
    color: #62c9e8;
}
.text-warning {
    color: #FFC107;
}
.text-danger {
    color: #ff5b5b;
}
.hint-text {
    float: left;
    margin-top: 10px;
    font-size: 13px;
}
.loader-bg .loader-track {
    display: none;
}
#rec h1{
    font-size:2rem;
    font-weight:bolder;
    color:black;
    text-align:center;
    margin-top:-40px;
    margin-bottom: 20px;
    margin-left:20%;
}

@media (max-width: 600px){
    #rec h1{
        margin-top: 20px !important;
        margin-left: 0%;
    }
    .tab td{
        padding: 0px !important;
    }
    .table-responsive{
        width: 88% !important;
        margin-left: 20px;
    }
}

</style>
</head>

<body>

<div id="rec">
    <h1>Invited Candidates Status</h1>
</div>
   
<div class="container-xl" style="font-family: 'Varela Round', sans-serif; color: #566787;font-size: 13px;">
    <div class="table-responsive">
        <div class="table-wrapper">
        
            <table class="table table-striped table-hover" id="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Email</th>						
                        <th>Test1</th>
                        <th>Test2</th>
                        <th>Test3</th>
                        <th>Test4</th>
                        <!--<th>Test5</th>-->
                        <!--<th>Status</th>-->
                        <!--<th>Action</th>-->
                    </tr>
                </thead>
               <tbody>
                     <?php
                            
                            // Selecting all emails of a cid, i.e all candidates who have been sent a test by this cid
                            $sql_email = "Select email from(
                                    (SELECT email, date FROM details where cid=$cid ORDER BY date )
                                    UNION
                                    (SELECT email, date FROM code_details where cid=$cid ORDER BY date )
                                    UNION
                                    (SELECT email, date FROM psycho_details where cid=$cid ORDER BY date )) as tableee45 GROUP BY email ORDER BY date desc";
                                    
                            $result_email = mysqli_query($con1, $sql_email);
                            
                            $email_count = 0; //variable for counting number of emails
                            
                            while($row = mysqli_fetch_assoc($result_email))
                            {
                                
                                $emails[$email_count] = $row['email']; //putting all emails in an array
                                
                                $test_sent_count = 0;
                                
                                //selecting quiz id of MCQ tests and status of particular emails, latest 4 mcq tests will be fetched
                                $sql = "SELECT DISTINCT(quiz_id), email, status FROM details WHERE cid='$cid' AND email='$emails[$email_count]' ORDER BY date DESC LIMIT 4"; 
                            
                                $result = mysqli_query($con1, $sql);
                                
                                $i = 0;
                                
                                while($row = mysqli_fetch_assoc($result))
                                {
                                    $mcq_array[$i] = $row['quiz_id']; // putting latest 4 mcq tests in an array
                                    $i++;
                                }
                                
                                $test_sent_count += count($mcq_array);
                                
                                //traversing the mcq array 
                                for($j = 0; $j < count($mcq_array); $j++)
                                {
                                    $sql_name = "SELECT category from exam_category WHERE id='$mcq_array[$j]'"; // selecting mcq test name
                                    $result_name = mysqli_query($con1, $sql_name);
                                    
                                    $sql_status = "SELECT status from details WHERE cid='$cid' AND email='$emails[$email_count]' AND quiz_id='$mcq_array[$j]'"; // selecting status
                                    $result_status = mysqli_query($con1, $sql_status);
                                    
                                    $sql_score = "SELECT scoreper from results WHERE cid='$cid' AND email='$emails[$email_count]' AND quiz_id='$mcq_array[$j]'"; // selecting score percentage
                                    $result_score = mysqli_query($con1, $sql_score);
                                    
                                    //fetching mcq test name and putting it in this array
                                    $row_name = mysqli_fetch_row($result_name);
                                    $name_array[$j] = $row_name[0];
                                    
                                    //fetching mcq test status and putting it in this array
                                    $row_status = mysqli_fetch_row($result_status);
                                    $status_array[$j] = $row_status[0];
                                    
                                    //fetching mcq test score and putting it in this array
                                    $row_score = mysqli_fetch_row($result_score);
                                    $score_array[$j] = $row_score[0];
                                }
                                
                                // //selecting coding language
                                // $sql_code = "SELECT lang FROM code_details WHERE cid='$cid' AND email='$emails[$email_count]' ORDER BY date DESC LIMIT 1";
                                // $result_code = mysqli_query($con1, $sql_code);
                                // $row_code = mysqli_fetch_row($result_code);
                                // $code_name = $row_code[0]; // fetching code language name
                                
                                // if($code_name != "")
                                //     $test_sent_count++;
                                
                                // //selecting coding test status
                                // $sql_code_status = "SELECT status FROM code_details WHERE cid='$cid' AND email='$emails[$email_count]' AND lang='$code_name' ORDER BY date DESC";
                                // $result_code_status = mysqli_query($con1, $sql_code_status);
                                // $row_code_status = mysqli_fetch_row($result_code_status);
                                // $code_status = $row_code_status[0]; //fetching coding test status
                                
                                // if($code_status == "Attempted")
                                // {
                                //     //selecting code test score
                                //     $sql_code_score = "SELECT res_per FROM code_result WHERE cid='$cid' AND email='$emails[$email_count]' AND lg='$code_name'";
                                //     $result_code_score = mysqli_query($con1, $sql_code_score);
                                //     $row_code_score = mysqli_fetch_row($result_code_score);
                                //     $code_score = $row_code_score[0]; //fetching coding test score
                                // }
                                
                                // //selecting psychometric test details
                                // $sql_psycho = "SELECT * FROM psycho_details WHERE cid='$cid' AND email='$emails[$email_count]' ORDER BY date DESC LIMIT 1";
                                // $result_psycho = mysqli_query($con1, $sql_psycho);
                                // $num_rows_psycho = mysqli_num_rows($result_psycho);
                                
                                // //if any psychometric test was sent to an email, then find out its status
                                // if($num_rows_psycho == 1)
                                // {
                                //     $sql_psycho_status = "SELECT status FROM psycho_details WHERE cid='$cid' AND email='$emails[$email_count]' ORDER BY date DESC";
                                //     $result_psycho_status = mysqli_query($con1, $sql_psycho_status);
                                //     $row_psycho_status = mysqli_fetch_row($result_psycho_status);
                                //     $psycho_status = $row_psycho_status[0];
                                //     $test_sent_count++;
                                // }
                                
                                // $attempted_test_count = 0; //variable for counting number of attempted tests by a candidate
                                
                                echo "<tr>";
                                    
                                    $sno = $email_count + 1;
                                    echo "<tr><td>$sno</td>";
                                    echo "<td> $emails[$email_count] </td>"; //display email
                                    
                                    for($k = 0; $k < 4; $k++) // loop to display latest 4 mcq tests
                                    {
                                        if($status_array[$k]=="Attempted")//if status is attempted, change font colour of mcq test name to green and display test score
                                        {
                                            echo "<td style='color:#59c23c';>" . $name_array[$k] . ": " . $score_array[$k] . " % </td>";
                                            
                                            $attempted_test_count++;
                                        }
                                        else //if status is not attempted then print test name
                                            echo "<td>" . $name_array[$k] . "</td>";
                                    }
                                    
                                    // if($code_status=="Attempted") //if coding test status is attempted, then print coding language name with green colour
                                    // {
                                    //     echo "<td style='color:#59c23c';>" . $code_name . ": " . $code_score . " %</td>";
                                        
                                    //     $attempted_test_count++;
                                    // }
                                    // else
                                    //     echo "<td>" .$code_name. "</td>"; //else display coding language name normally
                                        
                                    // if($num_rows_psycho == 1 && $psycho_status == "Attempted") //if psychometric test was sent and its attempted, display it with green colour
                                    // {
                                    //     echo "<td style='color:#59c23c';>Personality Assessment</td>";
                                        
                                    //     $attempted_test_count++;
                                    // }
                                    
                                    // else if($num_rows_psycho == 1 && $psycho_status == "Not Attempted") //if psychometric test was sent but wasn't attempted, display it normally
                                    //     echo "<td>Personality Assessment</td>";
                                    // else
                                    //     echo "<td></td>"; //if no test was sent, then display empty column
                                    
                                    // if($attempted_test_count == 0) // not attempted
                                    //     echo "<td style='color: #ff5b5b; text-align: center; font-size: 20px;'>●<td>";
                                        
                                    // else if($attempted_test_count > 0 && $attempted_sent_count < $test_sent_count) //partially attempted
                                    //     echo "<td style='color: #FFC107; text-align: center; font-size: 20px;'>●<td>";
                                        
                                    // else if($attempted_test_count == $test_sent_count) // completed
                                    //     echo "<td style='color: #10c469; text-align: center; font-size: 20px;'>●<td>";
                                    
                                echo "</tr>";
                                
                                $email_count++; //increment email count to run the loop and perform actions for next email
                            }
                        ?>
                   
                </tbody>
            </table>
        </div>
    </div>
</div>     
</body>
</html>