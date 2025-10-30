
<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<?php
date_default_timezone_set("Asia/Kolkata");
session_start();
include 'config.php';
if (isset($_SESSION['user_nicename'])) {
    $email = $_SESSION['user_nicename'];
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
    include 'data.php';
    $cid = $_SESSION['ID'];
   $user = mysqli_query($con1, "SELECT * FROM users WHERE ID=$cid");

if (!$user) {
    die("Query Failed: " . mysqli_error($con1));
}

$user_date = mysqli_fetch_array($user);

if (!$user_date) {
    die("No user found with ID = $cid");
}

    $user_exp = $user_date['exp_date'];
    $user_reg = $user_date['user_registered'];
    $current = "2022-04-02";
    $user_type = $user_date['type'];
    $timestamp = date('Y-m-d H:i:s');
    if (isset($_POST['submit'])) {
        if ($user_exp > $timestamp) {//check whether trial period valid or not
            $tid = $_POST['checkboxName'];
            $lang = $_POST['language'] ?? null;
            $type = $_POST['psycho'] ?? null;
            $customExpDate = $_POST['expDate'];
            $one = 0;
            if ($lang != "")
                $one = 1;
            if ($type != "")
                $one = $one + 1;
            $sql_code = "SELECT count(lg) as counts FROM `code_result` WHERE cid='$cid' ";
            $sql_p = "SELECT count(email) as countss FROM `psycho_details` WHERE cid='$cid' and status='Attempted' ";
            $sql_tocheck = "SELECT count( quiz_name) as count FROM `results` WHERE cid='$cid' ";
            $result_tocheck = mysqli_query($con1, $sql_tocheck);
            $result_p = mysqli_query($con1, $sql_p);
            $result_code = mysqli_query($con1, $sql_code);
            $total_count = 0;
            if ($row = mysqli_fetch_assoc($result_tocheck)) {
                $total_count = $row['count'];
            }
            if ($row1 = mysqli_fetch_assoc($result_code)) {
                $total_count = $total_count + $row1['counts'];
            }
            if ($row2 = mysqli_fetch_assoc($result_p)) {
                $total_count = $total_count + $row2['countss'];
            }
            if (empty($_POST['address'])) {
                echo '<script language="javascript">';
                echo 'alert("Please enter email")';
                echo '</script>';
            } else if ($tid == NULL && $lang == "" && $type == "") {
                echo '<script language="javascript">';
                echo 'alert("Please select atleast 1 test")';
                echo '</script>';
            } else if (count($tid) > 4) {
                echo '<script language="javascript">';
                echo 'alert("Please select maximum 4 MCQ tests")';
                echo '</script>';
            }else if ($user_reg < $current and $user_type == 'trial') {
                ?>
                            <script>
                                window.addEventListener('load', function () {
                                    swal({
                                        title: "Free account candidate screening quota exhausted!",
                                        text: "Please subscribe premium plan to screen more candidates.",
                                        icon: "warning",
                                        buttons: "subscribe",
                                        dangerMode: true,
                                    })
                                        .then((willDelete) => {
                                            if (willDelete) {
                                                window.location.href = "https://knockonbrain.com/user/subscription.php";
                                            }
                                            else {
                                                console.log('no');
                                            }
                                        });
                                });
                            </script><?php
            } else if ($user_type == 'trial' and $total_count + count($tid) + $one > 250) {

                ?>
                                <script>
                                    window.addEventListener('load', function () {
                                        swal({
                                            title: "Invite Limit Exceeded!!",
                                            text: "You have reached the limit to conduct 250 tests in trial period. Please subscribe premium plan to screen more candidates.",
                                            icon: "warning",
                                            buttons: "subscribe",
                                            dangerMode: true,
                                        })
                                            .then((willDelete) => {
                                                if (willDelete) {
                                                    window.location.href = "https://knockonbrain.com/user/subscription.php";
                                                }
                                                else {
                                                    console.log('no');
                                                }
                                            });
                                    });

                                </script><?php
            } else {
                $address = $_POST['address'];
                $current_username = $_SESSION['user_nicename'];
                $exp = Date('Y-m-d H:i:s', strtotime("+$customExpDate hours"));
                $email = preg_split("/[\s,]+/", $address);
                $to = implode(",", $email);
                foreach ($email as $d) {
                    //echo "hiii";
                    $sql = "INSERT INTO psycho_details(cid,date,email,exp_date) VALUES(:cid,:timestamp,:d,:exp)";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute(['cid' => $cid, 'timestamp' => $timestamp, 'd' => $d, 'exp' => $exp]);
                   // echo "hiii";
                }
                foreach ($email as $d) {
                    foreach ($tid as $t) {
                        $sql = "INSERT INTO details(cid,quiz_id,date,email,exp_date) VALUES(:cid,:t,:timestamp,:d,:exp)";
                        $stmt = $pdo->prepare($sql);
                        $stmt->execute(['cid' => $cid, 't' => $t, 'timestamp' => $timestamp, 'd' => $d, 'exp' => $exp]);
                    }
                }
                
           if (!isset($_POST['lang']) || $_POST['lang'] === '') {
    $lang = ""; // NULL ke jagah empty string
} else {
    $lang = $_POST['lang'];
}

try {
    foreach ($email as $d) {
        $sql = "INSERT INTO code_details(cid, date, email, exp_date, lang) VALUES(:cid, :timestamp, :d, :exp, :lang)";
        $stmt = $pdo->prepare($sql);

        $stmt->bindValue(':cid', $cid, PDO::PARAM_INT);
        $stmt->bindValue(':timestamp', $timestamp, PDO::PARAM_STR);
        $stmt->bindValue(':d', $d, PDO::PARAM_STR);
        $stmt->bindValue(':exp', $exp, PDO::PARAM_STR);
        $stmt->bindValue(':lang', $lang, PDO::PARAM_STR);
        // Handle lang properly
        if ($lang === null){
            $stmt->bindValue(':lang', null, PDO::PARAM_NULL);
        } else{
            $stmt->bindValue(':lang', $lang, PDO::PARAM_STR);
        }
        $stmt->execute();
    }

             echo "Data inserted successfully.<br>"; // Check if this prints

    $data = array('tid' => $tid, 'lang' => $lang, 'type' => $type, 'date' => $timestamp);
    $build = http_build_query($data);
    echo "Redirecting to: https://knockonbrain.com/user/ainvitation.php?$build <br>"; // Debugging ke liye

    header("Location: https://knockonbrain.com/user/ainvitation.php?$build");
    exit; // Ensure script stops execution after redirection

} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage();
    die(); // Stop execution if error occurs
}
        } 
           }else {
            if ($user_type == 'trial' || $user_type == 'add-on1') {
                ?>
                <script>
                    window.addEventListener('load', function () {
                        swal({
                            title: "TRIAL HAS ENDED",
                            text: "If you want to continue then subscribe!",
                            icon: "warning",
                            buttons: "subscribe",
                            dangerMode: true,
                        })
                            .then((willDelete) => {
                                if (willDelete) {
                                    window.location.href = "https://knockonbrain.com/user/subscription.php";
                                }
                                else {
                                    console.log('no');
                                }
                            });
                    });
                </script>
                <?php
            } else {
                ?>
                <script>
                    window.addEventListener('load', function () {
                        swal({
                            title: "SUBSCRIPTION ENDED",
                            text: "Renew subscription to keep enjoying the services!",
                            icon: "warning",
                            buttons: "Renew",
                            dangerMode: true,
                        })
                            .then((willsubscribe) => {
                                if (willsubscribe) {
                                    window.location.href = "https://knockonbrain.com/user/subscription.php";
                                }
                                else {
                                    console.log('no');
                                }
                            });
                    });

                </script>
                <?php
            }
        }
    }
    if (isset($_POST['bitu'])) {
        if ($user_exp > $timestamp) {//check whether trial period valid or not
          $selected = $_POST['checkboxName'] ?? [];
          $lang = $_POST['language'] ?? null;
$type = $_POST['psycho'] ?? null;

            $customExpDate = $_POST['expDate'];
            $one = 0;
            if ($lang != "")
                $one = 1;
            if ($type != "")
                $one = $one + 1;
            $sql_code = "SELECT count(lg) as counts FROM `code_result` WHERE cid='$cid' ";
            $sql_p = "SELECT count(email) as countss FROM `psycho_details` WHERE cid='$cid' and status='Attempted' ";
            $sql_tocheck = "SELECT count( quiz_name) as count FROM `results` WHERE cid='$cid' ";
            $result_tocheck = mysqli_query($con1, $sql_tocheck);
            $result_p = mysqli_query($con1, $sql_p);
            $result_code = mysqli_query($con1, $sql_code);
            $total_count = 0;
            if ($row = mysqli_fetch_assoc($result_tocheck)) {
                $total_count = $row['count'];
            }
            if ($row1 = mysqli_fetch_assoc($result_code)) {
                $total_count = $total_count + $row1['counts'];
            }
            if ($row2 = mysqli_fetch_assoc($result_p)) {
                $total_count = $total_count + $row2['countss'];
            }
            $tid = $_POST['checkboxName'] ?? null;
            $lang = $_POST['lang'] ?? "";
            $type = $_POST['type'] ?? "";

            if ($tid == NULL && $lang == "" && $type == "") {
                echo '<script language="javascript">';
                echo 'alert("Please select atleast 1 test")';
                echo '</script>';
            } else if (count($tid) > 4) {
                echo '<script language="javascript">';
                echo 'alert("Please select maximum 4 MCQ tests")';
                echo '</script>';
            }else if ($user_reg < $current and $user_type == 'trial') {
                ?>
            <script>
            window.addEventListener('load', function () {
            swal({
                                    title: "Free account candidate screening quota exhausted!",
                                    text: "Please subscribe premium plan to screen more candidates.",
                                    icon: "warning",
                                    buttons: "subscribe",
                                    dangerMode: true,
            })
            .then((willDelete) => {
                                        if (willDelete) {
                                            window.location.href = "https://knockonbrain.com/user/subscription.php";
                                        }
                                        else {
                                            console.log('no');
                                        }
            });
            });

            </script><?php
            } else if ($user_type == 'trial' and $total_count + count($tid) + $one > 250) {
                ?>
                            <script>
                                window.addEventListener('load', function () {
                                    swal({
                                        title: "Invite Limit Exceeded!!",
                                        text: "You have reached the limit to conduct 250 tests in trial period. Please subscribe premium plan to screen more candidates.",
                                        icon: "warning",
                                        buttons: "subscribe",
                                        dangerMode: true,
                                    })
                                        .then((willDelete) => {
                                            if (willDelete) {
                                                window.location.href = "https://knockonbrain.com/user/subscription.php";
                                            }
                                            else {
                                                console.log('no');
                                            }
                                        });
                                });

                            </script><?php

            } else { 
                $customExpDate = $_POST['expDate'];
                $address = $_POST['address'];
                $current_username = $_SESSION['user_nicename'];
                $exp = Date('Y-m-d H:i:s', strtotime("+$customExpDate hours"));
                $email = preg_split("/[\s,]+/", $address);

                $to = implode(",", $email);
                foreach ($email as $d) {
                    //echo "hiii";
                    $lang = isset($lang) ? $lang : ''; // Empty string if null
                    $sql = "INSERT INTO psycho_details(cid,date,email,exp_date) VALUES(:cid,:timestamp,:d,:exp)";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute(['cid' => $cid, 'timestamp' => $timestamp, 'd' => $d, 'exp' => $exp]);
                    //echo "hiii";
                }
                foreach ($email as $d) {
                    foreach ($tid as $t) {
                        $sql = "INSERT INTO details(cid,quiz_id,date,email,exp_date) VALUES(:cid,:t,:timestamp,:d,:exp)";
                        $stmt = $pdo->prepare($sql);
                        $stmt->execute(['cid' => $cid, 't' => $t, 'timestamp' => $timestamp, 'd' => $d, 'exp' => $exp]);
                    }
                }
              foreach ($email as $d) {
    $sql = "INSERT INTO code_details(cid, date, email, exp_date, lang) 
            VALUES(:cid, :timestamp, :d, :exp, :lang)";
    $stmt = $pdo->prepare($sql);

    $stmt->bindValue(':cid', $cid, PDO::PARAM_INT);
    $stmt->bindValue(':timestamp', $timestamp, PDO::PARAM_STR);
    $stmt->bindValue(':d', $d, PDO::PARAM_STR);
    $stmt->bindValue(':exp', $exp, PDO::PARAM_STR);

    // NULL ki jagah empty string daal de
    $stmt->bindValue(':lang', ($lang === null ? '' : $lang), PDO::PARAM_STR);

    $stmt->execute();
}
                echo "$exp";
                $data = array('tid' => $tid, 'lang' => $lang, 'type' => $type, 'exp' => $exp, 'expDate' => $customExpDate);
                $build = http_build_query($data);
                header("Location:https://knockonbrain.com/user/copyurla.php?$build");
            }
        } else {
            if ($user_type == 'trial' || $user_type == 'add-on1') {
                ?>
                <script>
                    //alert message for trial end and subscription button
                    window.addEventListener('load', function () {
                        swal({
                            title: "TRIAL HAS ENDED",
                            text: "If you want to continue then subscribe!",
                            icon: "warning",
                            buttons: "subscribe",
                            dangerMode: true,
                        })
                            .then((willDelete) => {
                                if (willDelete) {
                                    window.location.href = "https://knockonbrain.com/user/subscription.php";
                                }
                                else {
                                    console.log('no');
                                }
                            });
                    });
                </script>
                <?php
            } else {
                ?>
                <script>
                    window.addEventListener('load', function () {
                        swal({
                            title: "SUBSCRIPTION ENDED",
                            text: "Renew subscription to keep enjoying the services!",
                            icon: "warning",
                            buttons: "Renew",
                            dangerMode: true,
                        })
                            .then((willsubscribe) => {
                                if (willsubscribe) {
                                    window.location.href = "https://knockonbrain.com/user/subscription.php";
                                }
                                else {
                                    console.log('no');
                                }
                            });
                    });

                </script>
                <?php
            }
        }
    }
    $tab_query = "SELECT * FROM `tab-menu` WHERE tabid != 4 ORDER BY tabid";
    $qquery = "SELECT * from exam_category ";
    $tab_result = mysqli_query($db, $tab_query);
    $qqresult = mysqli_query($db, $qquery);
    $tab_menu = '';
    $tab_content = '';
    $i = 0;
    // $cid=141;
    while ($row = mysqli_fetch_array($tab_result)) {
        if ($i == 0) {
            $tab_menu .= '<li class="active"><a href="#' . $row["tabid"] . '" data-toggle="tab">' . $row["Tab_name"] . '</a></li>';
            $tab_content .= '<div id="' . $row["tabid"] . '" class="tab-pane fade in active">';
        } else {
            $tab_menu .= '<li><a href="#' . $row["tabid"] . '" data-toggle="tab">' . $row["Tab_name"] . '</a></li>';
            $tab_content .= '<div id="' . $row["tabid"] . '" class="tab-pane fade">';
        }

        if ($row["tabid"] == 0) {
            $main_query = "SELECT * FROM main_category";
            $main_result = mysqli_query($db, $main_query);
            if (!$main_result) {
                die('Invalid query: ' . mysqli_error($db));
            }
            while ($main_row = mysqli_fetch_array($main_result)) {
                $mid = $main_row['mid'];
                if ($mid == 30 || $mid == 31) {
                    continue;
                }
                $tab_content .= '
            <div>
                <label style="color:#337ab7; white-space: pre; margin-right: 55%;">' . $main_row["mname"] . '</label> 
            </div>';
                $product_query = "SELECT * FROM exam_category WHERE main_category='" . $mid . "' AND (cid IS NULL) ORDER BY category";
                $product_result = mysqli_query($db, $product_query);
                if (!$product_result) {
                    die('Invalid query: ' . mysqli_error($db));
                }
                while ($sub_row = mysqli_fetch_array($product_result)) {
                    if ($sub_row["company"] != NULL) {
                        $tab_content .= '
                    <label class="col-md-5" style="margin-right:10px; margin-bottom: 5px;">
                        <input type="checkbox" name="checkboxName[]" value=' . $sub_row["id"] . '> ' . $sub_row["category"] . '-<span style="color:#1836af">' . $sub_row["company"] . '</span>
                    </label>';
                    } else {
                        $tab_content .= '
                    <label class="col-md-4" style="margin-left:-5px; padding-left:10px; margin-bottom: 5px;">
                        <input type="checkbox" name="checkboxName[]" value=' . $sub_row["id"] . '> ' . $sub_row["category"] . '
                    </label>';
                    }
                }
            }
        } elseif ($row["tabid"] == 1) {
            $tab_content .= '
        <div class="col-md-11" style="margin-bottom:15px;">
            <div class="col-md-4" style="margin-bottom:5px;"><label><input type="radio" name="language" value="C"> &nbspC </label></div>
            <div class="col-md-4" style="margin-bottom:5px;"><label><input type="radio" name="language" value="Cpp"> &nbspC++ </label></div>
            <div class="col-md-4" style="margin-bottom:5px;"><label><input type="radio" name="language" value="CSharp"> &nbspC# </label></div>
            <div class="col-md-4" style="margin-bottom:5px;"><label><input type="radio" name="language" value="Java"> &nbspJava </label></div>
            <div class="col-md-4" style="margin-bottom:5px;"><label><input type="radio" name="language" value="JavaScript"> &nbspJavaScript </label></div>
            <div class="col-md-4" style="margin-bottom:5px;"><label><input type="radio" name="language" value="PHP"> &nbspPHP </label></div>
            <div class="col-md-4" style="margin-bottom:5px;"><label><input type="radio" name="language" value="Python"> &nbspPython </label></div>
            <div class="col-md-4" style="margin-bottom:5px;"><label><input type="radio" name="language" value="Ruby"> &nbspRuby </label></div>
        </div>';
        } elseif ($row["tabid"] == 2) {
            $tab_content .= '
        <div class="col-md-11" style="margin-bottom:15px;">
            <label><input type="radio" name="psycho" value="MBTI"> Personality Assessment&nbsp</label>
        </div>';
        } elseif ($row["tabid"] == 3) {
            $main_query = "SELECT * FROM main_category";
            $main_result = mysqli_query($db, $main_query);
            if (!$main_result) {
                die('Invalid query: ' . mysqli_error($db));
            }
            $count = 0;
            while ($main_row = mysqli_fetch_array($main_result)) {
                $product_query = "SELECT * FROM exam_category WHERE cid='" . $cid . "' ORDER BY category";
                $product_result = mysqli_query($db, $product_query);
                $count++;
            }
            if (mysqli_num_rows($product_result) == 0) {
                $tab_content .= '
            <div class="col-md-11" style="margin-bottom:15px; margin-top:90px; margin-left:190px;">
                <button style="font-size:15px" class="createtest1"><a class="test" href="https://knockonbrain.com/custom/createtest.php" alt="sample Link"> Create Custom Test</a></button>
            </div>';
            } else {
                while ($sub_row = mysqli_fetch_array($product_result)) {
                    $tab_content .= '
                <label class="col-md-5" style="margin-right:10px; margin-bottom:5px; margin-top:20px;">
                    <input type="checkbox" name="checkboxName[]" value=' . $sub_row["id"] . '> ' . $sub_row["category"] . '
                </label>';
                }
                $tab_content .= '
            <div class="col-md-6" style="padding-bottom:20px; margin-top:90px; margin-left:180px;">
                <button style="font-size:15px" class="createtest"><a class="test" href="https://knockonbrain.com/custom/createtest.php" alt="sample Link"> Create More Tests</a></button>
            </div>';
            }
        } else {
            print ('in else loop');
        }
        $tab_content .= '<div style="clear:both"></div></div>';
        $i++;
    }
    ?>
    <script type="text/javascript">
        var Tawk_API = Tawk_API || {}, Tawk_LoadStart = new Date();
        (function () {
            var s1 = document.createElement("script"), s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = 'https://embed.tawk.to/61309803d6e7610a49b3408e/1feit3k4h';
            s1.charset = 'UTF-8';
            s1.setAttribute('crossorigin', '*');
            s0.parentNode.insertBefore(s1, s0);
        })();
    </script>
    <!DOCTYPE HTML>
    <html>
    <head>
        <!-- Google Tag Manager -->
        <script>(function (w, d, s, l, i) {
                w[l] = w[l] || []; w[l].push({
                    'gtm.start':
                        new Date().getTime(), event: 'gtm.js'
                }); var f = d.getElementsByTagName(s)[0],
                    j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : ''; j.async = true; j.src =
                        'https://www.googletagmanager.com/gtm.js?id=' + i + dl; f.parentNode.insertBefore(j, f);
            })(window, document, 'script', 'dataLayer', 'GTM-M2DF9WK');</script>
        <!-- End Google Tag Manager -->
        <title>Schedule Test</title>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="description"
            content="Free Datta Able Admin Template come up with latest Bootstrap 4 framework with basic components, form elements and lots of pre-made layout options" />
        <meta name="keywords"
            content="admin templates, bootstrap admin templates, bootstrap 4, dashboard, dashboard templets, sass admin templets, html admin templates, responsive, bootstrap admin templates free download,premium bootstrap admin templates, datta able, datta able bootstrap admin template, free admin theme, free dashboard template" />
        <meta name="author" content="CodedThemes" />
        <link rel=" icon" type="image/png" href="../images/favicon-logo1.png" />
        <!-- fontawesome icon -->
        <link rel="stylesheet" href="../datta-lite/assets/fonts/fontawesome/css/fontawesome-all.min.css">
        <!-- animation css -->
        <link rel="stylesheet" href="../datta-lite/assets/plugins/animation/css/animate.min.css">
        <!-- vendor css -->
        <link rel="stylesheet" href="../datta-lite/assets/css/style.css">
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
        <!--<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" />-->
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
        <!--<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>-->
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
        <link rel="shortcut icon" href="assets/images/favicon.ico" />
        <link rel=" icon" type="image/jpg" href="../images/fevicon.jpg" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.12.1/css/all.min.css">
        <script src="https://kit.fontawesome.com/80d99e7a2a.js" crossorigin="anonymous"></script>
        <style>
            html {
                font-size: revert;
            }

            body {
                font-family: "Open Sans", sans-serif !important;
                background-color: white;
                color: black;
                /*background-color: #f1f1f1;*/
                background-position: center;
                background-size: cover;
                background-image: linear-gradient(rgba(230, 234, 240, 0.2), rgba(245, 247, 250, 0.1)), url(bg.webp);
                overflow-x: hidden;
                overflow-y: hidden;

            }

            @media screen and (max-width: 768px) {
                .main {
                    margin-top: 12rem;
                    width: revert;
                    height: 190px;
                }

                .tab-content {
                    height: 370px;
                }

                body {
                    overflow-y: auto;
                }
            }

            .bitu {
                background: none !important;
                border: none;
                padding: 0 !important;
                /*optional*/
                font-family: arial, sans-serif;
                /*input has OS specific font-family*/
                color: #069;
                /*text-decoration: underline; */
                cursor: pointer;

            }

            .fixed-button {
                position: fixed;
                bottom: -50px;
                right: 30px;
                opacity: 0;
                z-index: 9;
                -webkit-transition: all 0.5s ease;
                transition: all 0.5s ease;
                -webkit-animation: pulse 2s infinite;
                animation: pulse 2s infinite;
                border-radius: 0.25rem;
                display: none;
            }

            /* The Modal (background) */
            .modal {
                display: none;
                /* Hidden by default */
                position: fixed;
                /* Stay in place */
                z-index: 1;
                /* Sit on top */
                padding-top: 170px;
                /* Location of the box */
                left: 0;
                top: 0;
                width: 100%;
                /* Full width */
                height: 100%;
                /* Full height */
                background-color: rgb(0, 0, 0);
                /* Fallback color */
                background-color: rgba(0, 0, 0, 0.4);
                /* Black w/ opacity */
            }

            /* Modal Content */
            .modal-content {
                line-height: 1.5rem;
                background-color: white;
                margin: auto;
                padding: 10px;
                border: 1px solid #888;
                width: 45%;
                border-radius: 5px;
                box-shadow: 0px 11px 35px 2px #2B3856;
            }

            .h2cl {
                font-size: 20px;
                margin-top: 10px;
            }

            .time1 {
                background-color: #fff;
                /*border: 2px solid #1de9b6;*/
                border: 2px solid #67B2E0;
                border-radius: 7px;
                /*border-radius: 4px solid ;*/
                color: #04366e;
            }

            .close1 {
                display: -webkit-box;
                display: -webkit-flex;
                display: -moz-box;
                display: -ms-flexbox;
                display: flex;
                justify-content: center;
                align-items: center;
                position: absolute;
                width: 2rem;
                height: 2rem;
                border: 1px solid #e7e7e7;
                border-radius: 50%;
                background: #fff;
                top: -13px;
                left: 100%;
                -webkit-transform: translateX(-50%);
                -moz-transform: translateX(-50%);
                -ms-transform: translateX(-50%);
                transform: translateX(-50%);
                background-color: black;
                color: white;
                font-size: 1.5rem;
            }

            .close1:hover,
            .close1:focus {
                background-color: #f2f2f2;
                color: red;
                text-decoration: none;
                cursor: pointer;
            }

            /*schedule test*/
            .card {
                box-shadow: -2px 8px 20px #2b3856;
                border-radius: 5px !important;
            }

            .contact100-form-symbol {
                display: -webkit-box;
                display: -webkit-flex;
                display: -moz-box;
                display: -ms-flexbox;
                display: flex;
                justify-content: center;
                align-items: center;
                position: absolute;
                width: 5rem;
                height: 5rem;
                border: 1px solid #e7e7e7;
                border-radius: 50%;
                background: #fff;
                top: -50px;
                left: 50%;

                -webkit-transform: translateX(-50%);
                -moz-transform: translateX(-50%);
                -ms-transform: translateX(-50%);
                transform: translateX(-50%);
            }

            .contact100-form-symbol img {
                max-width: 49px;
            }

            .info {
                float: right;
                background-color: #103F6E;
                color: white;
                width: 350px;
                padding: 20px 0px 200px 0px;
            }

            .info h4 {
                text-align: center;
                font-size: 20px;
                margin-bottom: 33px;
            }

            .info .icon {
                margin-bottom: 15px;
                padding-left: 35px;
            }

            .info .icon i {
                font-size: 25px;
                margin-right: 15px;
            }

            .rtest {
                float: right;
                font-size: 15px;
            }

            .grid-item {
                padding: 0 50px;
                font-weight: 800;
            }


            #address {
                border: 1px solid #e7e7e7;
                border-radius: 0px !important;
                padding: 10px 10px;

                margin-top: 10px;
                width: 100%;
                font-size: 12px;
                height: 142px;
                font-weight: normal;
                font-style: oblique;
                resize: none;
                overflow: auto;
            }

            #address:focus {
                box-shadow: 0 5px 25px #035753;
                outline: none;
                height: 142px;
            }

            label {
                margin-bottom: revert;
            }

            a {
                text-decoration: none;
            }

            a:hover {
                color: black;
                text-decoration: none;
                cursor: pointer;
            }

            .test {
                color: black;
            }

            .test:hover,
            .test:focus {
                color: white;
                transition: all 500ms ease;
            }

            .createtest1 {

                background: linear-gradient(-135deg, #1de9b6 0%, #1dc4e9 100%);

                border-radius: 5px;
                /*border-radius:0px!important;*/

                height: 50px;
                font-weight: bold;
                cursor: pointer;
                background-color: #edf6fa;
                border: 2px solid #1dc4e9;
                /*border-radius: 4px;*/
                appearance: none;
                padding: 8px 38px 10px 18px;
                -webkit-appearance: none;
                -moz-appearance: none;
                transition: 800ms ease all;
                /*transition: color 0.3s ease, background-color 0.3s ease, border-bottom-color 0.3s ease;*/
            }

            .createtest {
                background: linear-gradient(-135deg, #1de9b6 0%, #1dc4e9 100%);

                border-radius: 5px;
                /*border-radius:0px!important;*/
                /*margin-left:216px;*/
                height: 50px;

                font-weight: bold;
                cursor: pointer;
                background-color: #edf6fa;
                border: 2px solid #1dc4e9;
                /*border-radius: 4px;*/
                color: black;
                appearance: none;
                padding: 8px 38px 10px 18px;
                -webkit-appearance: none;
                -moz-appearance: none;
                transition: 800ms ease all;
                /*transition: color 0.3s ease, background-color 0.3s ease, border-bottom-color 0.3s ease;*/
            }
            .createtest:hover,
            .createtest:focus {
                color: white;
                transition: all 500ms ease;
            }
            .jbtn {
                background: linear-gradient(-135deg, #1de9b6 0%, #1dc4e9 100%);
                color: #fff;
                border: none;
                position: relative;
                height: 45px;
                margin-bottom: -20px;
                margin-top: -20px;
                font-size: 1em;
                padding: 0.1em 1em;
                cursor: pointer;
                transition: 800ms ease all;
                outline: none;
            }

            .jbtn:hover {
                background: #fff;
                color: #1dc4e9;
            }

            .jbtn:before,
            .jbtn:after {
                content: '';
                position: absolute;
                top: 0;
                right: 0;
                height: 2px;
                width: 0;
                background: linear-gradient(-135deg, #1de9b6 0%, #1dc4e9 100%);
                transition: 400ms ease all;
            }

            .jbtn:after {
                right: inherit;
                top: inherit;
                left: 0;
                bottom: 0;
            }

            .jbtn:hover:before,
            .jbtn:hover:after {
                width: 100%;
                transition: 800ms ease all;
            }

            @media screen and (max-width: 792px) {
                .modal-content {
                    margin-top: 20px;
                    width: 90%;
                }

            }

            @media screen and (max-width: 995px) {
                .card {
                    margin-top: 45px;
                }

                .grid-item {
                    padding: 0 10px;
                    font-weight: 800;
                }

            }
            .pcoded-navbar {
                display: block;
                z-index: 1029;
                position: fixed;
                -webkit-transition: all 0.3s ease-in-out;
                transition: all 0.3s ease-in-out;
                -webkit-box-shadow: 1px 0 20px 0 #3f4d67;
                box-shadow: 1px 0 20px 0 #3f4d67;
                width: 264px;
                height: 100vh;
                top: 0;
                background: #3f4d67;
                color: #a9b7d0;
            }

            .pcoded-navbar ul {
                padding-left: 0;
                list-style: none;
                margin-bottom: 0;
            }

            .pcoded-navbar.mob-open~.pcoded-header:before,
            .pcoded-navbar.mob-open~.pcoded-main-container:before,
            .pcoded-navbar.navbar-collapsed:hover~.pcoded-header:before,
            .pcoded-navbar.navbar-collapsed:hover~.pcoded-main-container:before {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0, 0, 0, 0) !important;
                z-index: 1;
            }

            .pcoded-navbar .pcoded-inner-navbar li.active>a,
            .pcoded-navbar .pcoded-inner-navbar li:focus>a,
            .pcoded-navbar .pcoded-inner-navbar li:hover>a {
                color: #1dc4e9;
            }

            .nav>li>a:focus,
            .nav>li>a:hover {
                text-decoration: none;
                background-color: revert;
            }

            .tab-content {
                margin-bottom: 15px;
                overflow-y: auto;
                height: 250px;
                width: 100%;
            }

            /* Metamask style */
            /* MetaMask button styles */

            #connectWallet.metamask-button {
                background-color: lightgray !important;
                color: black !important;
                font-weight: bold;
                text-align: center;
                padding: 10px 10px;
                font-size: 15px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                border: none;
                border-radius: 2px;
                text-decoration: none;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
                margin-left: 15px;
                font-family: "Nunito", sans-serif;
            }

            /* Hover effect for MetaMask button */

            #connectWallet.metamask-button:hover {
                background-color: #0d6efd !important;
                color: white !important;
            }

            /* Styling for the MetaMask fox icon within the button */

            #connectWallet .fox-icon {
                width: 28px;
                height: auto;
                margin-right: 10px;
            }

            /* Wallet address display styles */
            #walletAddress {
                background-color: lightgray;
                padding: 8px;
                color: black;
                font-weight: bold;
                font-size: 13px;
                display: none;
                align-items: center;
                border: 2px;
                border-radius: 8px;
                font-family: "Nunito", sans-serif;
                margin-left: 15px;
            }

            /* Hover effect for wallet address */

            #walletAddress:hover {
                background-color: #0d6efd !important;
                color: white !important;
            }
        </style>
    </head>

    <body>
        <!-- Google Tag Manager (noscript) -->
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M2DF9WK" height="0" width="0"
                style="display:none;visibility:hidden"></iframe></noscript>
        <!-- End Google Tag Manager (noscript) -->
        <!-- [ Pre-loader ] start -->
        <div class="loader-bg">
            <div class="loader-track">
                <div class="loader-fill"></div>
            </div>
        </div>
        <!-- [ Pre-loader ] End -->
        <!-- [ navigation menu ] start -->
        <nav class="pcoded-navbar">
            <div class="navbar-wrapper">
                <div class="navbar-brand header-logo">
                    <a href="https://knockonbrain.com/" class="b-brand">
                        <div class="b-bg">
                            <i class="feather icon-command"></i>
                        </div>
                        <span class="b-title">Knock On Brain</span>
                    </a>
                    <a class="mobile-menu" id="mobile-collapse" href="javascript:"><span></span></a>
                </div>
                <div class="navbar-content scroll-div">
                    <ul class="nav pcoded-inner-navbar">

                        <li class="nav-item pcoded-menu-caption">
                            <label>Schedule Test</label>
                        </li>

                        <li data-username="dashboard Default Ecommerce CRM Analytics Crypto Project" class="nav-item">
                            <a href="https://knockonbrain.com/user/assessment.php" class="nav-link "><span
                                    class="pcoded-micon"><i class="feather icon-edit"></i></span><span
                                    class="pcoded-mtext">Assessment</span></a>
                        </li>
                        <li data-username="dashboard Default Ecommerce CRM Analytics Crypto Project" class="nav-item">
                            <a href="https://knockonbrain.com/user/canprogress.php"
                                class="nav-link certification-link" style="margin-left: 6px;">
                                <span class="pcoded-mtext" style="font-size: 1em;">
                                    <i class="fas fa-chart-line" style="margin-right: 8px; font-size: 1.2em;"></i> Candidate
                                    Progress
                                </span>
                            </a>
                        </li>

                        <li class="nav-item pcoded-menu-caption">
                            <label>Customize</label>
                        </li>
                        <li data-username="form elements advance componant validation masking wizard picker select"
                            class="nav-item">
                            <a href="https://knockonbrain.com/custom/createtest.php" class="nav-link "><span class="pcoded-micon"><i
                                        class="feather icon-file-text"></i></span><span class="pcoded-mtext">Custom
                                    Test</span></span></a>
                        </li>

                        <li class="nav-item pcoded-menu-caption">
                            <label>Results</label>
                        </li>
                        <li data-username="Charts Morris" class="nav-item"><a href="https://knockonbrain.com/user/mcqresult.php"
                                class="nav-link "><span class="pcoded-micon"><i
                                        class="feather icon-pie-chart"></i></span><span class="pcoded-mtext">View MCQ
                                    Results</span></a></li>
                        <li data-username="Charts Morris" class="nav-item"><a href="https://knockonbrain.com/user/codingresult.php"
                                class="nav-link "><span class="pcoded-micon"><i
                                        class="feather icon-pie-chart"></i></span><span class="pcoded-mtext">View Coding
                                    Results</span></a></li>
                        <li data-username="Charts Morris" class="nav-item"><a href="https://knockonbrain.com/user/imresult.php"
                                class="nav-link "><span class="pcoded-micon"><i
                                        class="feather icon-pie-chart"></i></span><span class="pcoded-mtext">View
                                    Psychometric Results</span></a></li>
                        <li class="nav-item pcoded-menu-caption">
                            <label>Report</label>
                        </li>

                        <li data-username="Charts Morris" class="nav-item"><a href="https://knockonbrain.com/user/canreport.php"
                                class="nav-link "><span class="pcoded-micon"><i
                                        class="feather icon-pie-chart"></i></span><span class="pcoded-mtext">View
                                    Report</span></a></li>

                        <li class="nav-item pcoded-menu-caption">
                            <label>Personalization</label>
                        </li>
                        <li data-username="Charts Morris" class="nav-item"><a
                                href="https://knockonbrain.com/user/profile.php" class="nav-link "><span
                                    class="pcoded-micon"><i class="fa fa-user"></i></span><span
                                    class="pcoded-mtext">Profile</span></a></li>

                        <li data-username="Charts Morris" class="nav-item"><a
                                href="https://knockonbrain.com/user/subscription.php" class="nav-link "><span
                                    class="pcoded-micon"><i class='fas fa-dollar-sign'></i></span><span
                                    class="pcoded-mtext">Plan & Pricing</span></a></li>
                        <li class="nav-item pcoded-menu-caption">
                            <label>Exit</label>
                        </li>
                        <li data-username="Charts Morris" class="nav-item">
                            <a href="https://knockonbrain.com/user/logout.php" class="nav-link "><span
                                    class="pcoded-micon"><i class="feather icon-log-out"></i></span><span
                                    class="pcoded-mtext">Log Out</span></a>
                        </li>
                        <li data-username="Charts Morris" class="nav-item"><a
                                href="https://knockonbrain.com/user/instructions.php" class="nav-link "><span
                                    class="pcoded-micon"><i class="fas fa-info-circle"></i></span><span
                                    class="pcoded-mtext">Help ?</span></a></li>
                        <!-- metamask button -->
                        <div id="walletContainer">
                            <li><button id="connectWallet" class="btn metamask-button">
                                    <img src="../images/fox1.png" alt="Fox" class="fox-icon">
                                    Metamask
                                </button>

                            </li>
                            <li class="nav-item wallet-address" id="walletAddress" style="display: none;">
                                <div class="wallet-box">
                                    <span id="shortWalletAddress"></span>
                                </div>
                            </li>
                        </div>
                </div>
            </div>
        </nav>
        <!-- [ Header ] 
     -->
        <header class="navbar pcoded-header navbar-expand-lg navbar-light">
            <div class="m-header">
                <a class="mobile-menu" id="mobile-collapse1" href="javascript:"><span></span></a>
                <a href="https://knockonbrain.com/" class="b-brand">
                    <div class="b-bg">
                        <!--<img style="width:66px; height:45px; color: white;" src="../Knockonbrain logo.png" alt="" class="feather b-brand">-->
                        <i class="feather icon-command"></i>

                    </div>
                    <span class="b-title">Knock On Brain</span>
                </a>
            </div>
            <a class="mobile-menu" id="mobile-header" href="javascript:">
                <i class="feather icon-more-horizontal"></i>
            </a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav mr-auto">
                    <li><a href="javascript:" class="full-screen" onclick="javascript:toggleFullScreen()"><i
                                class="feather icon-maximize fa-2x"></i></a></li>

                </ul>
            </div>
        </header>
        <div class="pcoded-main-container">
            <div class="pcoded-wrapper">
                <div class="pcoded-content">
                    <div class="pcoded-inner-content">
                        <div class="main-body" style="margin-top: -30px;margin-bottom: -30px">
                            <div class="page-wrapper">
                                <!-- [ Main Content ] start -->
                                <div class="row justify-content-center">
                                    <!--[ daily sales section ] start-->
                                    <div class="col-md-10 col-xl-8 ">
                                        <div class="card daily-sales">

                                            <!--schedule test box-->
                                            <span class="contact100-form-symbol">
                                                <img src="flaticon.png" alt="SYMBOL-MAIL">
                                            </span>
                                            <div class="card-block" style="margin-bottom: -15px;margin-top: -17px;">
                                                <span
                                                    style="float: right; color:#1de9b6; cursor: pointer; margin-top:10px; margin-right:40px;"
                                                    id="myBtn" class="mybtn"><i style="font-size:23px;"
                                                        class="fa fa-info-circle"></i></span>
                                                <div class="head">
                                                    <h3 style="text-align: center;
                                                margin:10px 5px 5px 10px;
                                                font-weight: 600;
                                                margin-top: 15px;
                                                letter-spacing: 5px;
                                                margin-bottom: -20px;
                                                padding-left: 60px;
                                                font-size: 20px;
                                                line-height: 1.2;
                                                ">SCHEDULE TEST</h3>
                                                </div>
                                                <hr>

                                                <form name="f1" id="f1" method="POST" action="">

                                                    <div
                                                        style="margin-left: 50px; margin-bottom: 5px;margin-top: 5px; display: flex;">
                                                        <label for="validity"
                                                            style="font-size: 14px;color: #2e2d2d;margin-top: -10px" ;>Set
                                                            invitation expiry:</label>&nbsp;&nbsp;
                                                        <select class="time1" name="expDate" id="validity"
                                                            style="margin-top: -10px;margin-bottom: 8px">
                                                            <option value="4">4 hours</option>
                                                            <option value="8">8 hours</option>
                                                            <option value="12">12 hours</option>
                                                            <option value="24">24 hours</option>
                                                            <option value="48" selected>48 hours</option>
                                                        </select>
                                                    </div>

                                                    <div class="flex-container" style="margin-top: -10px">
                                                        <div class="grid-item">
                                                            <ul class="nav nav-tabs">
                                                                <?php
                                                                echo $tab_menu;
                                                                ?>
                                                            </ul>
                                                            <div class="tab-content" style="padding:0px 20px;">
                                                                </br>
                                                                <?php
                                                                echo $tab_content;
                                                                ?>
                                                            </div>

                                                        </div>

                                                    </div>


                                                    <br>
                                                    <div class="flex-container" style="margin-top: -20px">
                                                        <div class="grid-item">
                                                            <label>
                                                                <i
                                                                    class="fa fa-envelope icon"></i>&nbsp;&nbsp;&nbsp;Applicant
                                                                E-mail ID
                                                            </label>
                                                            <label class="fontclock" style="float:right;">

                                                                <i class="far fa-edit fa-xl"
                                                                    style="margin-top:7px;font-size: 12px;font-weight: normal;"></i>&nbsp;&nbsp;20
                                                                questions &nbsp;<i class="fa fa-clock-o fa-xl"
                                                                    style="margin-top:7px;font-size: 12px;font-weight: normal;"></i>&nbsp;&nbsp;30
                                                                mins&nbsp;&nbsp;
                                                            </label>
                                                        </div>
                                                        <div class="grid-item"><textarea type="text" class="text txtarea1"
                                                                id='address' name='address'
                                                                placeholder='You can invite upto 40 applicants at a time &#10 example:  &#10 anil@gmail.com, vashist@yahoo.com, neelam@knockonbrain.com &#10 Or &#10 anil@gmail.com  &#10 vashist@yahoo.com  &#10 neelam@knockonbrain.com'></textarea>
                                                        </div>

                                                    </div>

                                                    <br>
                                                    <center>


                                                        <div class="grid-item">
                                                            <p>Generate Public Link <button class="bitu" name="bitu"
                                                                    type="submit">Click Here!</button></p>
                                                        </div>
                                                    </center>
                                                    <br>

                                                    <center>
                                                        <div class="btnn">
                                                            <center>
                                                                <button type="submit" class="jbtn" name="submit"
                                                                    id="submit"><b>Send Invite</b>&nbsp;<i
                                                                        class="fa fa-arrow-right"></i></button>
                                                            </center>
                                                        </div>
                                                    </center>
                                                </form>
                                            </div>
                                            <!--schedule test box ends-->


                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!--Instructions--->
    <!-- The Modal -->
        <div id="myModal" class="modal">
            <!-- Modal content -->
            <div class="modal-content">
                <span class="close1">
                    &times;
                </span>

                <h2 class="h2cl">
                    <center>Instructions</center>
                </h2>
                <div class="image">

                    <ol class="list">
                        <li class="licl">You can select maximum upto 5 tests.</li>
                        <li class="licl">Invitation will remain valid till the time selected through drop-down, by default
                            it's 48 hours.</li>
                        <li class="licl">Each test has 20 question with time limit of 30 minutes.</li>
                        <li class="licl">Ask candidates to check promotions/spam folder as well for the test link in case of
                            email invites.</li>
                        <b>
                            <li class="licl">No monitoring required, as our tool is AI/ML integrated to detect either the
                                candidate has cheated or not & also records the test video which can be viewed in results.
                            </li>
                        </b>
                    </ol>
                </div>
            </div>
        </div>
        <!--End of Instructions-->

        <script>
            // Get the modal
            var modal = document.getElementById("myModal");

            // Get the button that opens the modal
            var btn = document.getElementById("myBtn");

            // Get the <span> element that closes the modal
            var span = document.getElementsByClassName("close1")[0];

            // When the user clicks the button, open the modal
            btn.onclick = function () {
                modal.style.display = "block";
            }

            // When the user clicks on <span> (x), close the modal
            span.onclick = function () {
                modal.style.display = "none";
            }
        </script>
        <script>
            document.addEventListener('DOMContentLoaded', async () => {
                const connectWallet = document.getElementById('connectWallet');
                const walletAddress = document.getElementById('walletAddress');
                let currentAccount = null;
                const { ethereum } = window;

                if (!connectWallet) {
                    console.error('Connect button not found');
                    return;
                }

                const polygonNetworkParams = {
                    chainId: '0x89',
                    chainName: 'Polygon Mainnet',
                    nativeCurrency: {
                        name: 'Polygon',
                        symbol: 'MATIC',
                        decimals: 18,
                    },
                    rpcUrls: ['https://rpc-mainnet.maticvigil.com/'],
                    blockExplorerUrls: ['https://polygonscan.com/'],
                };

                let walletConnected = false;

                const connectMetaMask = async () => {
                    try {
                        const isVPN = await checkVPN();
                        console.log('Is VPN:', isVPN);
                        if (isVPN) {
                            alert('VPN detected! Please disable your VPN to proceed.');
                            return;
                        }

                        const accounts = await ethereum.request({ method: 'eth_requestAccounts' });
                        currentAccount = accounts[0];

                        localStorage.setItem('walletAddress', currentAccount);
                        sendWalletToBackend(currentAccount);
                        updateWalletAddress();

                        connectWallet.style.display = 'none';
                    } catch (err) {
                        console.error('Error connecting to MetaMask:', err);
                    }
                };

                const checkVPN = async () => {
                    try {
                        const response = await fetch('https://ipinfo.io/json');
                        const data = await response.json();
                        const vpnProviderList = ['vpn', 'proxy', 'tor'];

                        const isVPN = vpnProviderList.some(provider => data.org.toLowerCase().includes(provider));
                        console.log('VPN Check Result:', isVPN);
                        return isVPN;
                    } catch (error) {
                        console.error('Error checking VPN status:', error);
                        return false;
                    }
                };

                const updateWalletAddress = () => {
                    if (!currentAccount) return;

                    const shortenedAccount = `${currentAccount.slice(0, 6)}...${currentAccount.slice(-4)}`;
                    document.getElementById('shortWalletAddress').innerText = shortenedAccount;
                    walletAddress.style.display = 'inline-block';

                    sendWalletToBackend(currentAccount);
                };

                const sendWalletToBackend = async (walletAddress) => {
                    try {
                        const response = await fetch('store_wallet.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ walletAddress: walletAddress })
                        });

                        const data = await response.json();
                        console.log('Response from server:', data);
                    } catch (error) {
                        console.error('Error sending wallet address to backend:', error);
                    }
                };

                ethereum.on('accountsChanged', (accounts) => {
                    const storedAccount = localStorage.getItem('walletAddress');

                    if (storedAccount && accounts.length > 0) {
                        const newAccount = accounts[0];

                        if (newAccount !== storedAccount) {
                            alert('Your wallet is locked for rewards. No account switching allowed.');
                            ethereum.request({ method: 'eth_requestAccounts' }).then((accounts) => {
                                if (accounts[0] === storedAccount) {
                                    currentAccount = storedAccount;
                                    updateWalletAddress();
                                } else {
                                    walletAddress.innerText = `${storedAccount.slice(0, 6)}...${storedAccount.slice(-4)}`;
                                    walletAddress.style.display = 'inline-block';
                                }
                            });
                        } else {
                            currentAccount = newAccount;
                            localStorage.setItem('walletAddress', currentAccount);
                            updateWalletAddress();
                        }
                    } else if (accounts.length === 0) {
                        walletAddress.style.display = 'none';
                    }
                });

                // Load wallet address if already connected
                const storedAccount = localStorage.getItem('walletAddress');
                if (storedAccount) {
                    currentAccount = storedAccount;
                    updateWalletAddress();
                    connectWallet.style.display = 'none';
                }

                // Attach the event listener correctly
                connectWallet.addEventListener('click', connectMetaMask);
            });
        </script>
        <script src="../datta-lite/assets/js/vendor-all.min.js"></script>
        <script src="../datta-lite/assets/plugins/bootstrap/js/bootstrap.min.js"></script>
        <script src="../datta-lite/assets/js/pcoded.min.js"></script>

    </body>
    <?php
} else {
    ?>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <link rel=" icon" type="image/jpg" href="../images/favicon-logo1.jpg" />
        <title>Login First</title>
        <style>
            body {
                background-color: white;
                color: black;
                background-size: cover;
                background-image: linear-gradient(rgba(230, 234, 240, 0.2), rgba(245, 247, 250, 0.1)), url(bg.webp);
                overflow: hidden;
            }

            .main {
                border-radius: 5px;
                background-color: #FFFFFF;
                width: 45%;
                height: 210px;
                margin: auto;
                margin-top: 7em;
                box-shadow: -2px 8px 20px #2b3856;
            }

            .logn {
                padding-top: 30px;
                padding-bottom: 5px;
                color: black;
                font-family: 'Ubuntu', sans-serif;
                font-weight: 500;
                font-size: 35px;
            }

            .jbtn {
                background: linear-gradient(-135deg, #1de9b6 0%, #1dc4e9 100%);

                border-radius: 5px;
                /*border-radius:0px!important;*/
                /*margin-left:216px;*/
                height: 50px;
                font-size: 100%;
                font-weight: bold;
                cursor: pointer;
                background-color: #edf6fa;
                border: 2px solid #1dc4e9;
                /*border-radius: 4px;*/
                color: black;
                appearance: none;
                padding: 8px 38px 10px 18px;
                -webkit-appearance: none;
                -moz-appearance: none;
                transition: 800ms ease all;
                /*transition: color 0.3s ease, background-color 0.3s ease, border-bottom-color 0.3s ease;*/
            }
            .jbtn:hover,
            .jbtn:focus {
                /*background:#fff;*/
                /* color:#135878;
      background: linear-gradient(-135deg, #fff 0%, #1de9b6 100%);*/
                /*border-radius:50%!important;*/
                color: white;
                transition: all 500ms ease;
            }


            @media screen and (max-width: 800px) {
                .tab-content {
                    height: 770px;
                }

                #address {
                    height: 240px;
                }

                #address:focus {
                    height: 240px;
                }
            }

            @media screen and (max-width: 500px) {

                .fontclock {
                    font-size: 10px;
                    float: left;
                }
            }
        </style>

    <body>
        <div class="main">
            <p class="logn" align="center">Please Login First</p>
            <center><button class="jbtn" align="center"
                    onclick="window.location.href = 'https://knockonbrain.com/register.php';"><b>LOG
                        IN</b>&nbsp;<i class="fa fa-arrow-right" aria-hidden="true"></i></button></center>
        </div>
    </body>
    <?php
}
?>
</html>
