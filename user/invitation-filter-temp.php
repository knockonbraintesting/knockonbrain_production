<?php
  include "../custom/jheader.php";
  session_start();
    $cid=$_SESSION['ID'];
    include 'data.php';
    
    $sql = "SELECT * FROM details WHERE cid='$cid' ORDER BY date DESC LIMIT 4";
    // include 'nav-copy.php';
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
    	$("#fetchtest").change(function(){
    		var selected=$(this).val();
     		$("#score_div").load("score.php",{selected_test: selected});
    	});
    	$("#refresh").click(function(){
    		$("#ajaxdata").load("allrecord.php");
    	});
    
    });
</script>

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
           table-layout: auto;
           margin: 25px 30px;
           margin-right: -20px;
           color:black;
           margin-left:23%;
       }
       
.table-responsive {
    box-shadow: rgb(0 0 0 / 5%) 0px 20px 20px, rgb(0 0 0 / 12%) 0px 4px 6px, rgb(0 0 0 / 7%) 0px 6px 13px, rgb(0 0 0 / 5%) 0px -2px 5px;
    margin-left: -3%;
    margin-right: -350%;
    width: 95%;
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
    width:1px;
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

.btn-primary{
    background: linear-gradient(-135deg, #1de9b6 0%, #1dc4e9 100%);
    /*margin-top: -560px;*/
    margin-left: -30px;
    margin-right: 14px;
    width: 140px;
    height: 35px;
    margin-bottom: 20px;
    /*background-color: #14C38E;*/
    background-color: #edf6fa;
    border-radius: 8px;
    color: #fff;
    font-size: 14px;
    border: 2px #000;
}

.days{
    /*margin-left: 30px;*/
    width: 20px;
    height: 30px;
    font-size: 16px;
}

.container-xl{
    display: flex;
}

input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

#rec h1{
    font-size:2rem;
    font-weight:bolder;
    color: #808080;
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
        margin-top: 500px;
        /*margin-right: 100px;*/
        margin-left: -270px;
    }
    .dropContainer{
        margin-left: -70px;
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
  margin-left: 90px;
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
  /*border: #18978F;*/
}

.test{
    background-color: #fff;
    border: 2px solid #1de9b6;
    border-radius: 3px solid ;
    color: #04366e;
}

.score{
    width: 38px;
    height: 20px;
    border-radius: 3px;
    margin-right: 40px;
    border: 2px solid #1de9b6;
    background-color: #fff;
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

<!--</body>-->
<!--</html>-->

<div class="container-xl" style="font-family: 'Varela Round', sans-serif; color: #566787;font-size: 13px;">
    
<div class="dropContainer">
<form method="post" class="form-horizontal">
<!--<select class="test" id="days" name="days" style="width: 152px; font-size: 14px; border-radius: 3px">-->
    <!--style="background-color: #000; color: #fff"-->
<!--    <option class="opt" value="notest">No. of days</option>-->
<!--    <option class="opt" value="html">7 Days</option>-->
<!--    <option class="opt" value="css">15 Days</option>-->
<!--    <option class="opt" value="js">1 Month</option>-->
<!--</select>-->
<div>
<select id="fetchtest" name="fetchtest" class="form-control">
    <!--style="background-color: #b2b1e3; border: #3330E4;border-width: thick; border-radius: 3px; color: #fff"-->
    <!--style="background-color: #343a40; color: #fff"-->
    <option class="opt" value="" disabled="" selected="">Select Test- 1</option>
    <?php 
    $sql_run1 = mysqli_query($con1,$sql);
    while($row = mysqli_fetch_assoc($sql_run1))
    {
        $id = $row["quiz_id"];
        $sql_test_name = "SELECT category FROM exam_category WHERE id='$id'";
        $result_test_name = mysqli_query($con1, $sql_test_name);
        $row_test_name = mysqli_fetch_row($result_test_name);
        $test_name = $row_test_name[0];
    ?>
        
        <option value="<?php echo $test_name;?>"><?= $test_name; ?></option>
<?php
    }
    ?>
</select>
<!--<label for="fname">First name:</label>-->
<!--<input type="number" class="score" placeholder="">-->
</div>
<div id="score_div">
						
</div>
        <button type="button" class="btn btn-primary" name="refresh" id="refresh">REFRESH</button>
</form>

</div>
<br><br>
    <div id='ajaxdata'>
			
		</div>
</div>     
</body>
</html>
    
                     <?php
                //   $count=1;
//                      $query="Select DISTINCT(email), date from(
//             (SELECT email, date FROM details where cid=$cid ORDER BY date)
//             UNION
//             (SELECT email, date FROM code_details where cid=$cid ORDER BY date)
//             UNION
//             (SELECT email, date FROM psycho_details where cid=$cid ORDER BY date)) as tableee45 GROUP BY email ORDER BY date desc";
    
                    
//                     $data = mysqli_query($con1, $query);
        
//                   while(($result=mysqli_fetch_array($data))){
//                     echo "<tr><td> ".$count++."</td>";
//                     $var_tempemail=$result[0];
                    
//                     $date=array();
//                     $stmt1=mysqli_query($con1,"SELECT SUBSTRING(date, 1, 10) from details where cid=$cid and email='$var_tempemail' group by date order by date desc");
//                     $dataz=mysqli_fetch_array($stmt1);
//                      array_push($date, $dataz[0]);
                     
//                     $stmt1=mysqli_query($con1,"SELECT SUBSTRING(date, 1, 10)  from code_details where cid=$cid and email='$var_tempemail' group by date order by date desc");
//                     $dataz=mysqli_fetch_array($stmt1);
//                      array_push($date, $dataz[0]);
                     
//                      $stmt1=mysqli_query($con1,"SELECT SUBSTRING(date, 1, 10) from psycho_details where cid=$cid and email='$var_tempemail' group by date order by date desc");
//                     $dataz=mysqli_fetch_array($stmt1);
//                      array_push($date, $dataz[0]);
                     
//                     rsort($date);
//                     $realdate=$date[0];
                    
//                     $namearr=array();
//                     $namearr2=array();
// 	                $a=0;
                    
//                     // Fetching test names
//                     $queryinside=mysqli_query($con1,"SELECT * from details where cid=$cid and email='$var_tempemail' and date like '$realdate%' group by quiz_id ORDER BY date desc LIMIT 3");

//                     while($dataz=mysqli_fetch_array($queryinside)){
//                         array_push($namearr,$dataz['quiz_id']);
//                         array_push($namearr2,$dataz['status']);
//                         $a++; 
//                     }
                    
//                     $queryinside2=mysqli_query($con1,"SELECT * from code_details where lang IS NOT NULL cid=$cid and email='$var_tempemail' and date like '$realdate%' group by id");

//                     while($datay=mysqli_fetch_array($queryinside2)){
//                         array_push($namearr,416);
//                         array_push($namearr2,$datay['status']);
//                         $a++; 
//                     }
                    
//                     $queryinside3=mysqli_query($con1,"SELECT * from psycho_details where cid=$cid and email='$var_tempemail' and date like '$realdate%' group by id");

//                     while($datax=mysqli_fetch_array($queryinside3)){
//                         array_push($namearr,417);
//                         array_push($namearr2,$datax['status']);
//                         $a++; 
//                     }
//                      echo "<td>$var_tempemail</td>";
//                      $i=0;
//                      for($k=0;$k<count($namearr);$k++){
//                           $i++;
//                           $value=$namearr[$k];
                         
//                             if($value==416){
//                                 $stmt=mysqli_query($con1,"SELECT lang from code_details where cid=$cid and email='$var_tempemail'  and date like '$realdate%' group by id");

//                             $dataw=mysqli_fetch_array($stmt);
//                           if($namearr2[$k]=="Attempted")
//                             echo "<td style='color:green';> Coding: ".$dataw[0]."</td>";
//                             else
//                             echo "<td> Coding: ".$dataw[0]."</td>";
//                             }
                        
//                             else{
//                                 $stmt=mysqli_query($con1,"SELECT category from exam_category where id='$value'");

//                     $dataw=mysqli_fetch_array($stmt);
//                     if($namearr2[$k]=="Attempted")
//                             echo "<td style='color:#0dd12d';>".$dataw[0]." </td>";
//                             else
//                              echo "<td> ".$dataw[0]."</td>";
                    
                   
//                             }
//                       }
                  
// $neg=0;
// foreach($namearr2 as $value2){
    
//     if($value2=="Not Attempted"){
//         $neg++;
//     }
// }
// if($neg==0){
//      $status="Completed";
// }

// else if($neg==count($namearr2)){
//     $status="Not Completed";
// }
// else{
//     $status="Partially Completed";
// }


// $i=count($namearr2);

//     while($i!=5){
//         echo "<td> - </td>";
//         $i++;
//     }


// if($status=="Completed"){
?>
<!--<td><span class="status text-success">&bull;</span> </td>-->
<?php
// }
// elseif($status=="Not Completed"){
   ?>
<!--<td><span class="status text-danger">&bull;</span></td>-->
<?php 
// }
// else{
    ?>
<!--<td><span class="status text-warning">&bull;</span> </td>-->
<?php 
// }
//                       echo "</tr>";
                        
//                   }
                    ?>
                   
<!--                </tbody>-->
<!--            </table>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>     -->
<!--</body>-->
<!--</html>-->