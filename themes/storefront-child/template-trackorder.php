<?php

/**
 * The template for displaying contact pages.
 *
 * Template Name: Track Order
 *
 * @package storefront
 */

get_header(); ?>




<div class="Home-bg-color">
    <div class="container">
        <div class="row">
            <div class="col-md-10 mx-auto trackorder-section">

                <?php the_content();  ?>

                <form action="" method="POST" class="trackorder-form">
                    <input type="hidden" name="findorder" value="true" />

                    <input type="text" name="ordernumber" value="" placeholder="Enter Order ID" required/> 

                    <input type="submit" name="submit" value="Track Your Order" />
                </form>


                <?php

                if (isset($_POST['findorder'])  && $_POST['findorder'] == true) { ?>

                    <div class="trackorder-response">

                        <?php

                        //$_POST['ordernumber']= 'ca12345';
                        //echo "show order section";


                        $ordernumber =    $_POST['ordernumber'];

                        // args
                        $args = array(
                            'posts_per_page'    => 1,
                            'post_type'     => 'orderdata',
                            'meta_key'      => 'custom_order_number',
                            'meta_value'    =>  $ordernumber
                        );

                        $the_query = new WP_Query($args);

                        if ($the_query->have_posts()) :
                            while ($the_query->have_posts()) : $the_query->the_post();

                                $psa_order_number =      get_field('psa_order_number');

                                if ($psa_order_number == null || empty($psa_order_number)) {
                                    echo "Order not found! Please check the order number.";
                                } else {
                                    //var_dump(extension_loaded('curl'));
                                    //exit;
                                    $curl = curl_init();
                                    curl_setopt_array($curl, array(
                                         CURLOPT_URL => "https://api.psacard.com/publicapi/order/GetProgress/$psa_order_number",
                                        CURLOPT_RETURNTRANSFER => true,
                                        CURLOPT_ENCODING => '',
                                        CURLOPT_MAXREDIRS => 10,
                                        CURLOPT_FAILONERROR => 0,
                                        CURLOPT_TIMEOUT => 0,
                                        CURLOPT_FOLLOWLOCATION => true,
                                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                                        CURLOPT_CUSTOMREQUEST => 'GET',
                                        CURLOPT_HTTPHEADER => array(
                                            'Authorization: Bearer QYjSBdfpkIvdzjEO2-dl6gxuiskjDpw0W-qmtuYLv52i0gFO18FpCEHLjbNCDT0llqtaldiZvKZubrDAjXB-d-7WTZlZngX4vxaYSQ-TXGE7zrEV28T7FjTzEkhGvz3ZInBRjWEwWGwpjHCOSsOZv98Ujw3Q7Qwp-wBImn_kS1zyA9A9miKY519iJe1TVmnfSzPfJXd76qqC2BzkvIwSnvQS6EjDcMU84R48Z_h98adg_kC1_D5pYKEsozEGlesiYETy6bNQksNFyJ5kE_gBjAXGBjoKAPNmH5V_58_8HXdSiojR',
                                            'Cookie: __cf_bm=CjbVkuz2w5VsydmvyRjEq.UOrujoshg6FOgXW2fPPFk-1709187215-1.0-AYhk8/917LlOFgMxGoiJDWO62QvRonpJfzceYr3eXoD2A11nJNZTI6TQXz7Zc4UjCub7tkVgwu5yhtQ10RSnYlhfeC0GrOVmlA9QaIHeMmKF'
                                        ),
                                    ));
                                    $response = curl_exec($curl);
                                    $response = json_decode($response);

                                    if (get_object_vars($response) && isset($response->orderNumber)) {
                                        // echo $response->orderNumber; 
                        ?>
                                        <div>
                                            <?php echo "<span>Order Number :</span> <span>" . $response->orderNumber . "</span>"; ?>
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

                                        <!-- <div>
                                            <?php
                                            // echo "<span>readyForLabelReview : </span><span>";
                                            // if ($response->readyForLabelReview) {
                                            //     echo "Yes";
                                            // } else {
                                            //     echo "No";
                                            // }
                                            // echo "</span>"; 
                                            ?>
                                        </div> -->

                                        <div>
                                            <?php echo "<span>gradesReady : </span><span>";
                                            if ($response->gradesReady) {
                                                echo "Yes";
                                            } else {
                                                echo "No";
                                            }
                                            echo "</span>"; ?>
                                        </div>

                                        <!-- <div>
                                            <?php
                                            //  echo "<span>readyForLabelReview : </span><span>";
                                            // if ($response->readyForLabelReview) {
                                            //     echo "Yes";
                                            // } else {
                                            //     echo "No";
                                            // }
                                            // echo "</span>"; 
                                            ?>
                                        </div> -->
                                        <!-- <div>
                                            <?php
                                            // echo "<span>accountingHold : </span><span>";
                                            // if ($response->accountingHold) {
                                            //     echo "Yes";
                                            // } else {
                                            //     echo "No";
                                            // }
                                            // echo "</span>"; 
                                            ?>
                                        </div> -->
                                        <!-- <div>
                                            <?php
                                            //  echo "<span>shipped : </span><span>";
                                            // if ($response->shipped) {
                                            //     echo "Yes";
                                            // } else {
                                            //     echo "No";
                                            // }
                                            // echo "</span>"; 
                                            ?>
                                        </div> -->
                                        <!-- <div>
                                            <?php
                                            // echo "<span>shipTrackingNumber : </span><span>";
                                            // if ($response->shipTrackingNumber) {
                                            //     echo "Yes";
                                            // } else {
                                            //     echo "No";
                                            // }
                                            // echo "</span>";
                                            ?>
                                        </div> -->
                                        <?php $orderProgressSteps = $response->orderProgressSteps;
                                        //print($orderProgressSteps);
                                        if (is_array($orderProgressSteps)) {
                                            foreach ($orderProgressSteps as $s) {
                                                ///var_dump($s);
                                                //echo "STEP";
                                                echo "<div><span>" . $s->step;
                                                echo " : </span><span>";
                                                if ($s->completed) {
                                                    echo "Yes";
                                                } else {
                                                    echo "No";
                                                }
                                                echo "</span></div>";
                                                // echo $s->step+ " : "+$s->completed;
                                            }
                                        } ?>
                        <?php } else {
                                        echo "Tracking information for this order not found! Please check later.";
                                    }

                                    curl_close($curl);
                                }


                            endwhile;

                        else :
                            echo "Order not found! Please check the order number.";

                        endif;
                        wp_reset_query();


                        // exit;

                        ?>

                    </div>
                <?php } ?>

            </div>
        </div>
    </div>
</div>

<?php
get_footer();