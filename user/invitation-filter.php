<?php
  include "../custom/jheader.php";
  session_start();
    $cid=$_SESSION['ID'];
    include 'data.php';
    
    $sql = "SELECT * FROM details WHERE cid='$cid' ORDER BY date DESC LIMIT 4";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" name="viewport" content="width=device-width, initial-scale=1"/>
<title>Recruiter Details</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
<script type="text/javascript" src="https://cdn.datatables.net/1.10.25/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/1.10.25/js/dataTables.bootstrap5.min.js"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/js/bootstrap.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.10.25/css/dataTables.bootstrap5.min.js">

<script type="text/javascript">
    $(document).ready(function(){
    	$("#ajaxdata").load("allrecord.php");
    	$("#fetchval").change(function(){
    		var selected=$(this).val();
     		$("#ajaxdata").load("search.php",{selected_test: selected});
    	});
    	$("#refresh").click(function(){
    		$("#ajaxdata").load("allrecord.php");
    	});
    
    });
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
           table-layout: auto;
           margin: 25px 30px;
           margin-right: -20px;
           color:black;
           margin-left:13%;

       }
       
.table-responsive {
    box-shadow: rgb(0 0 0 / 5%) 0px 20px 20px, rgb(0 0 0 / 12%) 0px 4px 6px, rgb(0 0 0 / 7%) 0px 6px 13px, rgb(0 0 0 / 5%) 0px -2px 5px;
    margin-left: -3%;
    margin-right: -45%;
    width: 95%;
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
    font-size: 19px;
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
    .table-responsive{
        width: 90% !important;
        /*margin-left: 20px;*/
        margin-top: 450px;
        margin-right: 10px;
        margin-left: -240px;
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
<style>
.dropContainer{
  height: 80px;
  display: grid;
  gap: 20px 20px;
  /*margin-bottom: 30px;*/
  margin-top: 20px;
  margin-left: 70px;
  margin-right: 5px;
  /*border: 1px solid black;*/
  /*margin-right: -100px;*/
}
.dropContainer > div {
  text-align: center;
  font-size: 14px;
  /*align-items: center;*/
}
.select{
  padding: 14px 20px 14px 20px;
  /*border: #808080;*/
}

.score{
    width: 35px;
    height: 20px;
    margin-right: 40px;
}

.opt{
    font-size: 15px;
    background-color: #fff;
    color: #000;
}
/*.colspan{*/
/*    margin-left: -40px;*/
/*}*/
</style>

<div class="container-xl" style="font-family: 'Varela Round', sans-serif; color: #566787;font-size: 13px;">
    
<div class="dropContainer">
    <!--<div class="col-lg-4">-->
    <form method="post" class="form-horizontal">
        
<select name="fetchval" class="form-control" id="fetchval">
    <option class="opt" value="" disabled="" selected="">Select Test- 1</option>
    <!--<option>---Select---</option>-->
    <?php 
    // $sql = "SELECT * FROM results WHERE cid=2006 ORDER BY Start_time DESC LIMIT 4";
    $sql_run1 = mysqli_query($con1,$sql);
    while($row = mysqli_fetch_assoc($sql_run1))
    {
        $id = $row["quiz_id"];
        $sql_test_name = "SELECT category FROM exam_category WHERE id='$id'";
        $result_test_name = mysqli_query($con1, $sql_test_name);
        // $sql_test_name = "SELECT DISTINCT(quiz_name) FROM results WHERE quiz_id='$id'";
        // $result_test_name = mysqli_query($con1, $sql_test_name);
        $row_test_name = mysqli_fetch_row($result_test_name);
        $test_name = $row_test_name[0];
        // $test_name = $row['quiz_name'];
    ?>
        
        <option value="<?php echo $test_name;?>"><?= $test_name; ?></option>
<?php
    }
    ?>
</select>

<button type="button" class="btn btn-primary" name="refresh" id="refresh">Refresh</button>
</form>
</div>
<br><br>
<!--</form>-->
<div id="ajaxdata">

</div>
    </div>
    </body>
    </html>