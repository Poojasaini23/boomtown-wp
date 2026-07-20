<?php

/**
 * The template for displaying contact pages.
 *
 * Template Name: Grading
 *
 * @package storefront
 */

get_header(); ?>



<div class="Home-bg-color">

    <div class="container">
        <div class="row">
            <div class="col-md-10 mx-auto trackorder-section trading-section">


                <?php the_content();  ?>

                <form action="" method="POST" class="trackorder-form">
                    <input type="hidden" name="findorder" value="true" />

                    <input type="text" name="cert" value="" placeholder="Enter Cert ID"  required/>

                    <input type="submit" name="submit" value="Track Grading" />
                </form>


                <?php

                if (isset($_POST['findorder'])  && $_POST['findorder'] == true) {

                    $cert = $_POST['cert'];
                    // $cert = 87808223;
                    $SpecID = null;

                    $token = 'QYjSBdfpkIvdzjEO2-dl6gxuiskjDpw0W-qmtuYLv52i0gFO18FpCEHLjbNCDT0llqtaldiZvKZubrDAjXB-d-7WTZlZngX4vxaYSQ-TXGE7zrEV28T7FjTzEkhGvz3ZInBRjWEwWGwpjHCOSsOZv98Ujw3Q7Qwp-wBImn_kS1zyA9A9miKY519iJe1TVmnfSzPfJXd76qqC2BzkvIwSnvQS6EjDcMU84R48Z_h98adg_kC1_D5pYKEsozEGlesiYETy6bNQksNFyJ5kE_gBjAXGBjoKAPNmH5V_58_8HXdSiojR';

                ?>

                    <div class="show Images">
                        <?php
                        $curl = curl_init();

                        curl_setopt_array($curl, array(
                            CURLOPT_URL => 'https://api.psacard.com/publicapi/cert/GetImagesByCertNumber/' . $cert,
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_ENCODING => '',
                            CURLOPT_MAXREDIRS => 10,
                            CURLOPT_TIMEOUT => 0,
                            CURLOPT_FOLLOWLOCATION => true,
                            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                            CURLOPT_CUSTOMREQUEST => 'GET',
                            CURLOPT_HTTPHEADER => array(
                                "Authorization: Bearer $token"
                            ),
                        ));
                        //var_dump($response);

                        $response = curl_exec($curl);

                        // $sent_request = curl_getinfo($curl);


                        // var_dump($sent_request);
                        // echo "INFOCLOSED";

                        // if (curl_errno($curl)) {
                        //     echo "ERRORA";
                        //     echo $error_msg = curl_error($curl);
                        // }
                        $resultStatus = curl_getinfo($curl, CURLINFO_HTTP_CODE);
                        if ($resultStatus == 200) {
                            // echo "SUCCESS";

                            $response = json_decode($response);

                            if (is_array($response)) {
                                foreach ($response as $img) {
                        ?>
                                    <div>
                                        <img src="<?php echo $img->ImageURL; ?>" />
                                    </div>
                        <?php
                                }
                            }
                        }
                        curl_close($curl);
                        ?>
                    </div>

                    <!-- <div class="grading-content Images">
                        <?php // the_field("content"); 
                        ?>
                    </div> -->

                    <div class="grading-response">

                        <?php

                        //$_POST['ordernumber']= 'ca12345';
                        //echo "show order section";


                        $curl = curl_init();

                        curl_setopt($curl, CURLOPT_URL, "https://api.psacard.com/publicapi/cert/GetByCertNumber/$cert");
                        $authorization = "Authorization: bearer $token";
                        curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-Type: application/json', $authorization));
                        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

                        //var_dump($response);

                        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);

                        $response = curl_exec($curl);

                        $sent_request = curl_getinfo($curl);

                        // echo 'Curl error: ' . curl_error($curl);
                        // print curl_error($curl);

                        // var_dump($sent_request);
                        // echo "INFOCLOSED";

                        // if (curl_errno($curl)) {
                        //     echo "ERRORA";
                        //     echo $error_msg = curl_error($curl);
                        // }

                        $resultStatus = curl_getinfo($curl, CURLINFO_HTTP_CODE);
                        if ($resultStatus == 200) {
                            // echo "SUCCESS";

                            $response = json_decode($response);

                            if (get_object_vars($response) && isset($response->PSACert)) {
                                $SpecID = $response->PSACert->SpecID; ?>
                                <div>
                                    <?php echo "<span>Certificate Number :</span> <span>" . $response->PSACert->CertNumber . "</span>"; ?>
                                </div>
                                <!-- <div>
                                    <?php // echo "<span>Spec ID :</span> <span>" . $response->PSACert->SpecID . "</span>"; 
                                    ?>
                                </div>
                                <div>
                                    <?php // echo "<span>Spec Number :</span> <span>" . $response->PSACert->SpecNumber . "</span>"; 
                                    ?>
                                </div>
                                <div>
                                    <?php // echo "<span>Label Type :</span> <span>" . $response->PSACert->LabelType . "</span>"; 
                                    ?>
                                </div>
                                <div>
                                    <?php // echo "<span>Reverse Bar Code :</span> <span>" . $response->PSACert->ReverseBarCode . "</span>"; 
                                    ?>
                                </div> -->
                                <div>
                                    <?php echo "<span>Year :</span> <span>" . $response->PSACert->Year . "</span>"; ?>
                                </div>
                                <div>
                                    <?php echo "<span>Brand :</span> <span>" . $response->PSACert->Brand . "</span>"; ?>
                                </div>
                                <div>
                                    <?php echo "<span>Category :</span> <span>" . $response->PSACert->Category . "</span>"; ?>
                                </div>
                                <div>
                                    <?php echo "<span>CardNumber :</span> <span>" . $response->PSACert->CardNumber . "</span>"; ?>
                                </div>
                                <div>
                                    <?php echo "<span>Subject :</span> <span>" . $response->PSACert->Subject . "</span>"; ?>
                                </div>
                                <!-- <div>
                                    <?php // echo "<span>Variety :</span> <span>" . $response->PSACert->Variety . "</span>"; 
                                    ?>
                                </div> -->
                                <div>
                                    <?php echo "<span>Is PSADNA :</span> <span>" . $response->PSACert->IsPSADNA . "</span>"; ?>
                                </div>
                                <div>
                                    <?php echo "<span>Is Dual Cert :</span> <span>" . $response->PSACert->IsDualCert . "</span>"; ?>
                                </div>
                                <div>
                                    <?php echo "<span>Grade Description :</span> <span>" . $response->PSACert->GradeDescription . "</span>"; ?>
                                </div>
                                <div>
                                    <?php echo "<span>Card Grade :</span> <span>" . $response->PSACert->CardGrade . "</span>"; ?>
                                </div>
                                <div>
                                    <?php echo "<span>Total Population :</span> <span>" . $response->PSACert->TotalPopulation . "</span>"; ?>
                                </div>
                                <div>
                                    <?php echo "<span>Total Population With Qualifier :</span> <span>" . $response->PSACert->TotalPopulationWithQualifier . "</span>"; ?>
                                </div>
                                <div>
                                    <?php echo "<span>Population Higher :</span> <span>" . $response->PSACert->PopulationHigher . "</span>"; ?>
                                </div>

                                <!-- <div>
                                    <?php
                                    // echo "<span>Problem Order : </span><span>";
                                    // if ($response->problemOrder) {
                                    //     echo "Yes";
                                    // } else {
                                    //     echo "No";
                                    // }
                                    // echo "</span>"; 
                                    ?>
                                </div> -->
                        <?php
                            } else {
                                echo "Tracking information for this order not found! Please check later.";
                            }
                        } else {
                            // echo "FAILED <br>";
                            // the request did not complete as expected. common errors are 4xx
                            // (not found, bad request, etc.) and 5xx (usually concerning
                            // errors/exceptions in the remote script execution)

                            // die('Request failed: HTTP status code: ' . $resultStatus);

                            // echo "Request Failed: HTTP status code: ". $resultStatus;

                            echo "Cert ID not found! Please check cert Id";
                        }

                        curl_close($curl);

                        ?>
                    </div>

                <?php } ?>

            </div>
        </div>
    </div>
</div>



<?php
get_footer();