<?php
session_start();
$cid = $_SESSION['ID'];

include 'config.php';
?>
<?php
$rid = $_GET['rid'];
$condition = mysqli_query($con, "SELECT * FROM `results` WHERE result_id=$rid");
$data = mysqli_fetch_array($condition);
$ques = $data['ques'];
$ans1 = $data['answer'];
$quiz_name = $data['quiz_name'];
$durmin = $data['durmin'];
$dursec = $data['dursec'];
$quesarray = unserialize($ques);
$ansarray = unserialize($ans1);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Google Tag Manager -->
    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-M2DF9WK');
    </script>
    <!-- End Google Tag Manager -->
    <title>Result</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <style>
        p {
            box-sizing: border-box;
            width: 90%;
            margin-left: 60px;
            border: 1px solid #0951d6;
            border-radius: 5px;
            background: #36a8f5;
            color: white;
            padding: 12px;
        }

        .green input[type='radio']:after {
            width: 12px;
            height: 12px;
            border-radius: 15px;
            top: -5px;
            left: 1px;
            position: relative;
            background-color: #32a866;
            content: '';
            display: inline-block;
            visibility: visible;
            border: 2px solid #32a866;
        }

        .red input[type='radio']:after {
            width: 12px;
            height: 12px;
            border-radius: 15px;
            top: -5px;
            left: 1px;
            position: relative;
            background-color: red;
            content: '';
            display: inline-block;
            visibility: visible;
            border: 2px solid red;
        }

        .badge {
            margin-top: 50px;
            float: right;
            margin-right: 80px;
            padding: 10px;
        }

        .t {
            float: right;
            margin-right: -15px;
        }

        @media (max-width: 580px) {

            .green input[type='radio']:after {
                width: 14px;
                height: 14px;
                margin-right: 2px;
                border-radius: 15px;
                top: -2.5px;
                left: 1px;
                position: relative;
                background-color: #32a866;
                display: inline-block;
                visibility: visible;
                border: 2px solid #32a866;
            }

            .red input[type='radio']:after {
                width: 14px;
                height: 14px;
                border-radius: 15px;
                top: -2.5px;
                left: 1px;
                position: relative;
                background-color: red;
                display: inline-block;
                visibility: visible;
                border: 2px solid red;
            }

            #option1 {
                margin-top: 2px;
                margin-left: -30px;
            }

            p {
                width: 85%;
                margin-left: 30px;
            }

            .badge {
                margin-top: 30px;
                margin-right: 20px;
            }

            .t {
                margin-right: -60px;
            }
        }
    </style>
</head>

<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M2DF9WK" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M2DF9WK" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <?php
    if ($quesarray != "") {
    ?>
        <div style="font-family: 'Open Sans',sans-serif; margin-top: 50px;">
            <h2 style="text-align: center;"> <?php echo $quiz_name; ?> </h2>
            <div style="float: right; margin-right: 90px;font-size:larger" class="t">
                <label>Duration : </label>
                <?php
                if ($durmin < 10) {
                    echo "0" . $durmin . " min ";
                } else {
                    echo $durmin . " min ";
                }
                if ($dursec < 10) {
                    echo "0" . $dursec . " sec";
                } else {
                    echo $dursec . " sec";
                }
                ?>
            </div>
            <br>
            <?php
            $index = 1;
            $i = 0;
            foreach ($quesarray as $key) {
                $Question = mysqli_query($con, "SELECT * FROM questions WHERE id=$key");
                $data = mysqli_fetch_array($Question);
                $dataq = $data['question'];
                $code=$data['code'];
                $dataopt1 = $data['opt1'];
                $dataopt2 = $data['opt2'];
                $dataopt3 = $data['opt3'];
                $dataopt4 = $data['opt4'];
                $datacans = $data['answer'];
                $value = $ansarray[$i++];
            ?>
                <p>
                    <?php
                    echo $index++ . ". " . $dataq;
                    ?>
                </p>
                <div style="margin-left: 80px; margin-top: -10px;">

                    <?php
                    
                    if ($value == $datacans) {
                        echo '<div class="d badge badge-success">CORRECT ANSWER</div><br>';
                    } else if($value == "null"){
                        echo '<div class="d badge badge-warning">NOT-ATTEMPTED</div><br>';
                    }else {
                        echo '<div class="d badge badge-danger">WRONG ANSWER</div>';
                    }
                    ?>
                <pre style="background-color: #f5f5f5; padding: 10px; border-radius: 5px;"><?php echo htmlspecialchars($code); ?></pre>

                    <?php

                    if ($value == $dataopt1) {
                        if ($datacans == $dataopt1) {
                            echo '<div class="green">';
                            echo '<input type="radio" id="option1"><font color="green">&nbsp;&nbsp;' . $dataopt1 . '</font><br><br>';
                            echo '</div>';
                        } else {
                            echo '<div class="red">';
                            echo '<input type="radio" id="option1"><font color="red">&nbsp;&nbsp;' . $dataopt1 . '</font><br><br>';
                            echo '</div>';
                        }
                    } else if ($datacans == $dataopt1) {
                        echo '<div class="green">';
                        echo '<input type="radio" class="temp" id="option1"><font color="green">&nbsp;&nbsp;' . $dataopt1 . '</font><br><br>';
                        echo '</div>';
                    } else {
                        echo '<input type="radio" class="temp" id="option1">&nbsp;&nbsp;' . $dataopt1 . '<br><br>';
                    }

                    if ($value == $dataopt2) {
                        if ($datacans == $dataopt2) {
                            echo '<div class="green">';
                            echo '<input type="radio" id="option1"><font color="green">&nbsp;&nbsp;' . $dataopt2 . '</font><br><br>';
                            echo '</div>';
                        } else {
                            echo '<div class="red">';
                            echo '<input type="radio" id="option1"><font color="red">&nbsp;&nbsp;' . $dataopt2 . '</font><br><br>';
                            echo '</div>';
                        }
                    } else if ($datacans == $dataopt2) {
                        echo '<div class="green">';
                        echo '<input type="radio" id="option1"><font color="green">&nbsp;&nbsp;' . $dataopt2 . '</font><br><br>';
                        echo '</div>';
                    } else {
                        echo '<input type="radio" id="option1">&nbsp;&nbsp;' . $dataopt2 . '<br><br>';
                    }

                    if ($value == $dataopt3) {
                        if ($datacans == $dataopt3) {
                            echo '<div class="green">';
                            echo '<input type="radio" id="option1">&nbsp;&nbsp;<font color="green">' . $dataopt3 . '</font><br><br>';
                            echo '</div>';
                        } else {
                            echo '<div class="red">';
                            echo '<input type="radio" id="option1">&nbsp;&nbsp;<font color="red">' . $dataopt3 . '</font><br><br>';
                            echo '</div>';
                        }
                    } else if ($datacans == $dataopt3) {
                        echo '<div class="green">';
                        echo '<input type="radio" id="option1"><font color="green">&nbsp;&nbsp;' . $dataopt3 . '</font><br><br>';
                        echo '</div>';
                    } else {
                        echo '<input type="radio" id="option1">&nbsp;&nbsp;' . $dataopt3 . '<br><br>';
                    }

                    if ($value == $dataopt4) {
                        if ($datacans == $dataopt4) {
                            echo '<div class="green">';
                            echo '<input type="radio" id="option1">&nbsp;&nbsp;<font color="green">' . $dataopt4 . '</font><br><br>';
                            echo '</div>';
                        } else {
                            echo '<div class="red">';
                            echo '<input type="radio" id="option1">&nbsp;&nbsp;<font color="red">' . $dataopt4 . '</font><br><br>';
                            echo '</div>';
                        }
                    } else if ($datacans == $dataopt4) {
                        echo '<div class="green">';
                        echo '<input type="radio" id="option1"><font color="green">&nbsp;&nbsp;' . $dataopt4 . '</font><br><br>';
                        echo '</div>';
                    } else {
                        echo '<input type="radio" id="option1">&nbsp;&nbsp;' . $dataopt4 . '<br><br>';
                    }

                    ?>


                </div>
        </div>
    <?php

            }
        } else {
    ?>
    <div style="margin-top:20%;">

        <center>
            <h1>ANSWER SHEET NOT AVAILABLE</h1>
        </center>
        <br>
        <center>
            <h2>Reason: This feature is added from 12-03-2022 </h2>
        </center>

    </div>
<?php

        }

?>
</body>

</html>