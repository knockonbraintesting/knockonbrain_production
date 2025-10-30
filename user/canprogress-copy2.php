<?php
    include "../custom/jheader.php";
    session_start();
    $cid = $_SESSION['ID'];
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
    <!--<script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.js"></script>-->
    <!--<script type="text/javascript" src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>-->
    <!--<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">-->
    <script type="text/javascript" src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap5.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap5.min.css">

    <!--<script>-->
    <!--    $(document).ready(function() {-->
    <!--        $('#table').DataTable({-->
    <!--            "pagingType": "numbers"-->
    <!--        });-->
    <!--    });-->
    <!--</script>-->
    <script>
    $(document).ready(function () {
    $('#table').DataTable({
        paging: true,
        "pagingType": "numbers"
        });
    });
    
    // function exportData(<?php echo "$attempt_status"; ?>){
        
    //     var attempt = <?php echo "$attempt_status"; ?>
    //     /* Get the HTML data using Element by Id */
    //     var table = document.getElementById("table");
     
    //     /* Declaring array variable */
    //     var rows =[];
    //     // for(var i=0, img; (img = imgs[i]) && (i < 12); i++)
    //       //iterate through rows of table
    //     for(var i=0,row; row = table.rows[i];i++){
    //         //rows would be accessed using the "row" variable assigned in the for loop
    //         //Get each cell value/column from the row
    //         column1 = row.cells[0].innerText;
    //         column2 = row.cells[1].innerText;
    //         column3 = row.cells[2].innerText;
    //         column4 = row.cells[3].innerText;
    //         column5 = row.cells[4].innerText;
    //         column6 = row.cells[5].innerText;
    //         column7 = row.cells[6].innerText;
            
    //         if(attempt == 0)
    //         column8 = "Not Attempted";
            
    //         else if(attempt == 1)
    //         column8 = "Partially Attempted";
            
    //         if(attempt == 2)
    //         column8 = "Attempted";
     
    //     /* add a new records in the array */
    //         rows.push(
    //             [
    //                 column1,
    //                 column2,
    //                 column3,
    //                 column4,
    //                 column5,
    //                 column6,
    //                 column7,
    //                 column8
    //             ]
    //         );
     
    //         }
    //         csvContent = "data:text/csv;charset=utf-8,";
    //          /* add the column delimiter as comma(,) and each row splitted by new line character (\n) */
    //         rows.forEach(function(rowArray){
    //             row = rowArray.join(",");
    //             csvContent += row + "\r\n";
    //         });
     
    //         /* create a hidden <a> DOM node and set its download attribute */
    //         var encodedUri = encodeURI(csvContent);
    //         var link = document.createElement("a");
    //         link.setAttribute("href", encodedUri);
    //         link.setAttribute("download", "CanProgress.csv");
    //         document.body.appendChild(link);
    //          /* download the data file named "Stock_Price_Report.csv" */
    //         link.click();
    // }
    
    </script>
   
    
    <!--// <script>-->
    <!--//     $(document).ready(function () {-->
    <!--//         $('#table').DataTable();-->
    <!--//         $('.dataTables_length').addClass('bs-select');-->
    <!--//     });-->
    <!--// </script>-->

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
           table-layout: auto;
           margin: 25px 30px;
           margin-right: -20px;
           color:black;
           margin-left:13%;

       }
       
    .table-responsive {
        box-shadow: rgb(0 0 0 / 5%) 0px 20px 20px, rgb(0 0 0 / 12%) 0px 4px 6px, rgb(0 0 0 / 7%) 0px 6px 13px, rgb(0 0 0 / 5%) 0px -2px 5px;
        margin-left: 19%;
        margin-right: 40%;
        margin-bottom: 20%;
        width: 78%;
        border-right: 3px solid white;
       /*padding:-50px -80px;*/
    }
    .table-wrapper {
        min-width: 1000px;
        background: #fff;
        padding: 2px 8px;
        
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
        font-size: 18px;
    }
    .table-title .btn {
        color: #566787;
        float: right;
        font-size: 13px;
        background: #fff;
        border: none;
        min-width: 5px;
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
        font-size: 15px;
        margin-right: 1px;
    }
    .table-title .btn span {
        float: left;
        margin-top: 2px;
    }
    table.table tr th, table.table tr td {
        border-color: #e9e9e9;
        padding: 12px 5px;
        vertical-align: middle;
        width: 1px;
    }
    table.table tr th:first-child {
        width: 1px;
    }
    table.table tr th:last-child {
        width: 1px;
    }
    table.table-striped tbody tr:nth-of-type(odd) {
        background-color: #fcfcfc;
    }
    table.table-striped.table-hover tbody tr:hover {
        background: #f5f5f5;
    }
    table.table th i {
        font-size: 8px;
        margin: 0 2px;
        cursor: pointer;
    }	
    table.table td:last-child i {
        opacity: 0.9;
        font-size: 15px;
        margin: 0 2px;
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
        font-size: 15px;
    }
    table.table .avatar {
        border-radius: 50%;
        vertical-align: middle;
        margin-right: 1px;
    }
    .status {
        font-size: 25px;
        margin: 2px 2px 0 0;
        display: inline-block;
        vertical-align: middle;
        line-height: 10px;
        margin-bottom: 15px;
        margin-top: 10px;
    }
    /*.bull{*/
    /*    margin-bottom: 10px;*/
    /*    margin-top: -10px;*/
    /*}*/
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
    
    .filter-btn{
        /*margin-top: -560px;*/
        margin-left: -30px;
        margin-right: 14px;
        width: 120px;
        height: 25px;
        margin-bottom: 20px;
        background-color: #4b4f4c;
        color: #fff;
        font-size: 12px;
        border: 2px #000;
    }
    
    .days{
        /*margin-left: 30px;*/
        width: 280px;
        height: 25px;
    }
    
    .container-xl{
        display: flex;
    }
    
    input[type=number]::-webkit-inner-spin-button, 
    input[type=number]::-webkit-outer-spin-button { 
      -webkit-appearance: none; 
      margin: 0; 
    }
    
    #rec h1{
        font-size:2rem;
        font-weight:bolder;
        color: #333232;
        text-align:center;
        margin-top:4px;
        margin-bottom: 30px;
        margin-left:14%;
    }
    
    @media (max-width: 600px){
        #rec h1{
            margin-top: 10px !important;
            margin-left: 0%;
        }
        .tab td{
            padding: 0px !important;
        }
        /*.table-responsive{*/
        /*    width: 90% !important;*/
            /*margin-left: 20px;*/
        /*    margin-top: 450px;*/
        /*    margin-right: 10px;*/
        /*    margin-left: -240px;*/
        /*}*/
        .table-responsive{
            width: 90% !important;
            margin-left: 20px;
            margin-top: 40px;
            margin-right: 10px;
            margin-left: 20px;
        }
        /*.dropContainer{*/
        /*    margin-left: -40px;*/
        /*    margin-right: -40px;*/
        /*}*/
        .select{
      padding: 24px 30px 24px 30px;
      /*border: #808080;*/
    }
    }

</style>
</head>

<body>

<!--<button>FILTER<button>-->

<div id="rec">
    <h1>Invited Candidates Status</h1>
</div>

<!--<!DOCTYPE html>-->
<!--<html>-->
<!--<body>-->
<!--<style>-->
<!--.dropContainer{-->
<!--  height: 80px;-->
<!--  display: grid;-->
<!--  gap: 20px 20px;-->
  <!--/*margin-bottom: 30px;*/-->
<!--  margin-top: 20px;-->
<!--  margin-left: 70px;-->
<!--  margin-right: 5px;-->
  <!--/*border: 1px solid black;*/-->
  <!--/*margin-right: -100px;*/-->
<!--}-->
<!--.dropContainer > div {-->
<!--  text-align: center;-->
<!--  font-size: 14px;-->
  <!--/*align-items: center;*/-->
<!--}-->
<!--.select{-->
<!--  padding: 14px 20px 14px 20px;-->
  <!--/*border: #808080;*/-->
<!--}-->



<!--.score{-->
<!--    width: 35px;-->
<!--    height: 20px;-->
<!--    margin-right: 40px;-->
<!--}-->

<!--.opt{-->
<!--    font-size: 15px;-->
<!--    background-color: #fff;-->
<!--    color: #000;-->
<!--}-->
<!--/*.colspan{*/-->
<!--/*    margin-left: -40px;*/-->
<!--/*}*/-->
<!--</style>-->

<!--</body>-->
<!--</html>-->



<div class="container-xl" style="font-family: 'Varela Round', sans-serif; color: #566787;font-size: 13px;">
    
<!--<div class="dropContainer">-->
<!--<div>-->
<!--<select id="days" name="days" style="margin-top: 20px; margin-right: 40px">-->
    <!--style="background-color: #000; color: #fff"-->
<!--    <option class="opt" value="notest">No. of days</option>-->
<!--    <option class="opt" value="html">7 Days</option>-->
<!--    <option class="opt" value="css">15 Days</option>-->
<!--    <option class="opt" value="js">1 Month</option>-->
<!--</select>-->
<!--<input type="number" class="score" placeholder="">-->
<!--</div>-->

<!--<div>-->
<!--<select id="test1" name="test1" >-->
    <!--style="background-color: #343a40; color: #fff"-->
<!--    <option class="opt" value="notest">Select Test - 1</option>-->
<!--    <option class="opt" value="html">HTML</option>-->
<!--    <option class="opt" value="css">CSS</option>-->
<!--    <option class="opt" value="js">JS</option>-->
<!--</select>-->
<!--<label for="fname">First name:</label>-->
<!--<input type="text" class="score" name="percentage" placeholder="" min="1" max="100">-->
<!--</div>-->

<!--<div>-->
<!--<select id="test2" name="test2">-->
     <!--style="background-color: #343a40; color: #fff"-->
<!--    <option class="opt" value="notest">Select Test - 2</option>-->
<!--    <option class="opt" value="html">HTML</option>-->
<!--    <option class="opt" value="css">CSS</option>-->
<!--    <option class="opt" value="js">JS</option>-->
<!--</select>-->
<!--<input type="text" class="score" name="percentage" placeholder="" min="1" max="100">-->
<!--onclick="background-color: #a0dbde;"-->
<!--</div>-->


<!--<div class="filter_btn">-->
    <!--<button class="filter-btn" style="margin-left: 1000px">APPLY FILTER</button>-->
<!--</div>-->
<!--<div>-->
<!--<select id="test3" name="test3" >-->
    <!--style="background-color: #383838; color: #fff"-->
<!--    <option class="opt" value="notest">Select Test - 3</option>-->
<!--    <option class="opt" value="html">HTML</option>-->
<!--    <option class="opt" value="css">CSS</option>-->
<!--    <option class="opt" value="js">JS</option>-->
<!--</select>-->
<!--<input type="text" class="score" name="percentage" placeholder="" min="1" max="100">-->
<!--</div>-->

<!--<div>-->
<!--<select id="test4" name="test4" >-->
    <!--style="background-color: #383838; color: #fff"-->
<!--    <option class="opt" value="notest">Select Test - 4</option>-->
<!--    <option class="opt" value="html">HTML</option>-->
<!--    <option class="opt" value="css">CSS</option>-->
<!--    <option class="opt" value="js">JS</option>-->
<!--</select>-->
<!--<input type="text" class="score" name="percentage" placeholder="" min="1" max="100">-->
<!--</div>-->

<!--<div>-->
<!--<select id="test5" name="test5" >-->
    <!--style="background-color: #000; color: #fff"-->
<!--    <option class="opt" value="notest">Select Test - 5</option>-->
<!--    <option class="opt" value="html">HTML</option>-->
<!--    <option class="opt" value="css">CSS</option>-->
<!--    <option class="opt" value="js">JS</option>-->
<!--</select>-->
<!--<input type="text" class="score" name="percentage" placeholder="" min="1" max="100">-->
<!--</div>-->

<!--<div>-->
<!--<select id="test6" name="test6">-->
    <!--style="background-color: #000; color: #fff"-->
<!--    <option class="opt" value="notest">Select Test - 6</option>-->
<!--    <option class="opt" value="html">HTML</option>-->
<!--    <option class="opt" value="css">CSS</option>-->
<!--    <option class="opt" value="js">JS</option>-->
<!--</select>-->
<!--<input type="text" class="score" name="percentage" placeholder="" min="1" max="100">-->





<!--</div>-->
<!--<div>-->
<!--        <button class="filter-btn" style="background-color: #1dd0d9; border: #04a9f5; color: #fff">APPLY FILTER</button>-->
<!--        <form action="/action_page.php">-->
<!--</div>-->


<!--</form>-->
<!--<script>-->
<!--// $(document).ready(function(){-->
<!--// $("input[name='percentage']").on('input', function() {-->
<!--//     $(this).val(function(i, v) {-->
<!--//      return v.replace('%','') + '%';  });-->
<!--//     });-->
<!--// });-->
<!--</script>-->
</div>
    <div class="table-responsive">
        <div class="table-wrapper">
        <br>
        <span class="status text-success">&bull;</span> Completed
        <span class="status text-warning">&nbsp;&nbsp;&bull;</span> Partially - Completed
        <span class="status text-danger">&nbsp;&nbsp;&bull;</span> Not - Completed
            <table class="table table-striped table-hover" id="table">

                <thead >
                    <tr>
                        <th style="padding-right: 15px">S.No.</th>
                        <th style="padding-right: 0px">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;E-mail</th>						
                        <th style="padding-right: 10px">MCQ Test-1</th>
                        <th style="padding-right: 10px">MCQ Test-2</th>
                        <th style="padding-right: 10px">MCQ Test-3</th>
                        <th style="padding-right: 0px">MCQ Test-4</th>
                        <th style="padding-right: 30px">Coding</th>
                        <!--<th style="padding-right: 20px;">Psychometric</th>-->
                        <th style="padding-left: 5px">Status</th>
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
                            
                            $mcq_csv[0] = -1;
                            $mcq_csv_count = 1;
                            
                            $attempt_status[0] = -1;
                            $name_arr[0][0] = -1;
                            $name_arr[0][1] = -1;
                            $name_arr[0][2] = -1;
                            $name_arr[0][3] = -1;
                            
                            $score_arr[0][1] = -1;
                            $score_arr[0][2] = -1;
                            $score_arr[0][3] = -1;
                            $score_arr[0][4] = -1;
                            
                            while($row = mysqli_fetch_assoc($result_email))
                            {
                                
                                $emails[$email_count] = $row['email']; //putting all emails in an array
                                
                                $test_sent_count = 0;
                                
                                //selecting quiz id of MCQ tests and status of particular emails, latest 4 mcq tests will be fetched
                                $sql = "SELECT DISTINCT(quiz_id), email FROM details WHERE cid='$cid' AND email='$emails[$email_count]' ORDER BY date DESC LIMIT 4"; 
                            
                                $result = mysqli_query($con1, $sql);
                                
                                $i = 0;
                                
                                while($row = mysqli_fetch_assoc($result))
                                {
                                    $mcq_array[$i] = $row['quiz_id']; // putting latest 4 mcq tests in an array
                                    $i++;
                                }
                                
                                $test_sent_count = $test_sent_count + count($mcq_array);
                                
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
                                    
                                    $mcq_csv_name[$email_count+1][$j] = $name_array[$j];
                                    $mcq_csv_score[$email_count+1][$j] = $score_array[$j];
                                }
                                
                                //slecting coding language
                                $sql_code = "SELECT lang FROM code_details WHERE cid='$cid' AND email='$emails[$email_count]' ORDER BY date DESC LIMIT 1";
                                $result_code = mysqli_query($con1, $sql_code);
                                $row_code = mysqli_fetch_row($result_code);
                                $code_name = $row_code[0]; // fetching code language name
                                
                                // updating coding test attempted status
                                $sql_code_attempt = "SELECT count(*) FROM code_result WHERE cid='$cid' AND email='$emails[$email_count]' AND lg='$code_name'";
                                $result_code_attempt = mysqli_query($con1, $sql_code_attempt);
                                $row_code_attempt = mysqli_fetch_row($result_code_attempt);
                                $code_attempt = $row_code_attempt[0];
                                
                                if($code_attempt > 0)
                                {
                                    $sql_attempt_status = "SELECT status from code_details WHERE cid='$cid' AND email='$emails[$email_count]' AND lang='$code_name'";
                                    $result_attempt_status = mysqli_query($con1, $sql_attempt_status);
                                    $row_attempt_status = mysqli_fetch_row($result_attempt_status);
                                    $code_attempt_status = $row_attempt_status[0];
                                    $sql_update_attempt = "UPDATE code_details SET status='Attempted' WHERE cid='$cid' AND email='$emails[$email_count]' AND lang='$code_name'";
                                    $result = mysqli_query($con1, $sql_update_attempt);
                                    $code_attempt_status = "Attempted";
                                }
                                
                                if($code_name != "")
                                    $test_sent_count++;
                                
                                //selecting coding test status
                                $sql_code_status = "SELECT status FROM code_details WHERE cid='$cid' AND email='$emails[$email_count]' AND lang='$code_name' ORDER BY date DESC";
                                $result_code_status = mysqli_query($con1, $sql_code_status);
                                $row_code_status = mysqli_fetch_row($result_code_status);
                                $code_status = $row_code_status[0]; //fetching coding test status
                                
                                if($code_status == "Attempted")
                                {
                                    //selecting code test score
                                    $sql_code_score = "SELECT res_per FROM code_result WHERE cid='$cid' AND email='$emails[$email_count]' AND lg='$code_name'";
                                    $result_code_score = mysqli_query($con1, $sql_code_score);
                                    $row_code_score = mysqli_fetch_row($result_code_score);
                                    $code_score = $row_code_score[0]; //fetching coding test score
                                }
                                
                                //selecting psychometric test details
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
                                
                                $attempted_test_count = 0; //variable for counting number of attempted tests by a candidate
                                    
                                $sno = $email_count + 1;
                                echo "<tr><td>$sno</td>";
                                echo "<td> $emails[$email_count] </td>"; //display email
                                
                                for($k = 0; $k < 4; $k++) // loop to display latest 4 mcq tests
                                {
                                    if($status_array[$k]=="Attempted")//if status is attempted, change font colour of mcq test name to green and display test score
                                    {
                                        echo "<td style='color:#59c23c';>" . $name_array[$k] . ": " . $score_array[$k] . "% </td>";
                                        $attempted_test_count++;
                                    }
                                    else //if status is not attempted then print test name
                                        echo "<td>" . $name_array[$k] . "</td>";
                                }
                                
                                if($code_status=="Attempted") //if coding test status is attempted, then print coding language name with green colour
                                {
                                    echo "<td style='color:#59c23c';>" . $code_name . ": " . $code_score . "%</td>";
                                    
                                    $attempted_test_count++;
                                }
                                else
                                    echo "<td>" . $code_name . "</td>"; //else display coding language name normally
                                    
                                // if($num_rows_psycho == 1 && $psycho_status == "Attempted") //if psychometric test was sent and its attempted, display it with green colour
                                // {
                                //     echo "<td style='color:#59c23c';>Personality Assessment</td>";
                                    
                                //     $attempted_test_count++;
                                // }
                                
                                // else if($num_rows_psycho == 1 && $psycho_status == "Not Attempted") //if psychometric test was sent but wasn't attempted, display it normally
                                //     echo "<td>Personality Assessment</td>";
                                // else
                                //     echo "<td></td>"; //if no test was sent, then display empty column
                                
                                if($attempted_test_count == 0){ // not attempted
                                    echo "<td style='color: #fa051d; text-align: center; font-size: 20px;'>●</td></tr>";
                                    $attempt_status[$email_count+1] = 0;
                                }
                                    
                                else if($attempted_test_count > 0 && $attempted_test_count < $test_sent_count){ //partially attempted
                                    echo "<td style='color: #F7CA18; text-align: center; font-size: 20px;'>●</td></tr>";
                                    $attempt_status[$email_count+1] = 1;
                                }
                                    
                                else if($attempted_test_count == $test_sent_count){ // completed
                                    echo "<td style='color: #10c469; text-align: center; font-size: 20px;'>●</td></tr>";
                                    $attempt_status[$email_count+1] = 2;
                                }
                                
                                $email_count++; //increment email count to run the loop and perform actions for next email
                            }
                        ?>

                    </tbody>
                </table>
                
                <script>
                    
                    // let mcq_score = <?php echo json_encode($mcq_csv); ?>;
                    // console.log(mcq_score);
                    
                    let attempt3 = <?php echo json_encode($attempt_status); ?>;
                    
                    let name_arr = <?php echo json_encode($mcq_name_arr); ?>;
                    console.log(name_arr);
                    
                    let score_arr = <?php echo json_encode($mcq_name_arr); ?>;
                    console.log(score_arr);
                    
                    function exportData(attempt){
                    /* Get the HTML data using Element by Id */
                    var table = document.getElementById("table");
                 
                    /* Declaring array variable */
                    var rows =[];
                    // for(var i=0, img; (img = imgs[i]) && (i < 12); i++)
                      //iterate through rows of table
                    for(var i=0,row ; row = table.rows[i] ; i++){
                        //rows would be accessed using the "row" variable assigned in the for loop
                        //Get each cell value/column from the row
                        
                        let test_head1 = "MCQ-Test1";
                        let test_head2 = "MCQ-Test2";
                        let test_head3 = "MCQ-Test3";
                        let test_head4 = "MCQ-Test4";
                        
                        let test1 = name_arr[i][0];
                        let test2 = name_arr[i][1];
                        let test3 = name_arr[i][2];
                        let test4 = name_arr[i][3];
                        
                        let score1 = name_arr[i][0];
                        let score2 = name_arr[i][1];
                        let score3 = name_arr[i][2];
                        let score4 = name_arr[i][3];
                        
                        let currAttemptStatus = -2;
                        
                        if(attempt3[i] == -1)
                            currAttemptStatus = "Status";
                        
                        if(attempt3[i] == 0)
                            currAttemptStatus = "Not Attempted";
                        
                        else if(attempt3[i] == 1)
                            currAttemptStatus = "Partially Attempted";
                        
                        else if(attempt3[i] == 2)
                            currAttemptStatus = "Attempted";
                        
                        console.log(currAttemptStatus);
                        
                        column1 = row.cells[0].innerText;
                        column2 = row.cells[1].innerText;
                        
                        if(i==0){
                            column3 = test_head1;
                        }
                        else{
                            column3 = test1;
                        }
                        
                        
                        column4 = score1;
                        column5 = test2;
                        column6 = score2;
                        column7 = test3;
                        column8 = score3;
                        column9 = test4;
                        column10 = score4;
                        column8 = currAttemptStatus;

                 
                    /* add a new records in the array */
                        rows.push(
                            [
                                column1,
                                column2,
                                column3,
                                column4,
                                column5,
                                column6,
                                column7,
                                column8
                            ]
                        );
                 
                        }
                        csvContent = "data:text/csv;charset=utf-8,";
                         /* add the column delimiter as comma(,) and each row splitted by new line character (\n) */
                        rows.forEach(function(rowArray){
                            row = rowArray.join(",");
                            csvContent += row + "\r\n";
                        });
                 
                        /* create a hidden <a> DOM node and set its download attribute */
                        var encodedUri = encodeURI(csvContent);
                        var link = document.createElement("a");
                        link.setAttribute("href", encodedUri);
                        link.setAttribute("download", "CanProgress.csv");
                        document.body.appendChild(link);
                         /* download the data file named "Stock_Price_Report.csv" */
                        link.click();
                }
                
            </script>
            
            <button class="btn btn-primary" type="button" onclick="exportData()">EXPORT</button>
            
            </div>
        </div>
    </div>
</body>
</html>