<?php
  session_start();
    $cid=$_SESSION['ID'];
    require('data.php');
?>
<style>
body {
    background: #fff;
    font-size: 15px;
    margin-top: 0;
    /*margin-left:200px;*/
    /*background: #80d4ff;*/
}

.table-responsive {
    box-shadow: rgb(0 0 0 / 5%) 0px 20px 20px, rgb(0 0 0 / 12%) 0px 4px 6px, rgb(0 0 0 / 7%) 0px 6px 13px, rgb(0 0 0 / 5%) 0px -2px 5px;
    margin-left: -3%;
    margin-right: -45%;
    width: 95%;
    border-right: 3px solid white;
   /*padding:-50px -80px;*/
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
</style>
<table  class="table table-striped table-responsive">
	<tr>
		<th style="padding-right: 0px">S.No.</th>
        <th style="padding-right: 0px ">Name</th>						
        <th style="padding-right: 0px">Test-1</th>
        <th style="padding-right: 0px">Test-2</th>
        <th style="padding-right: 0px">Test-3</th>
        <th style="padding-right: 0px">Test-4</th>
	</tr>
	<?php
// 	$db = new db;
// 	$result=$db->getRecords();
    $query="SELECT * FROM results WHERE cid='$cid' ORDER BY Start_time DESC";
	$result=mysqli_query($con1,$query);
	$sno = 1;
	while($row=mysqli_fetch_array($result)){
		echo "<tr>
			<td>".$sno."</td>
			<td>".$row['can_name']."</td>
			<td>".$row['quiz_name']."</td>
			<td>".$row['quiz_name']."</td>
			<td>".$row['quiz_name']."</td>
			<td>".$row['quiz_name']."</td>
		</tr>";
		$sno = $sno + 1;
	}
	?>
</table>