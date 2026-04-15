<?php
session_start();
include "header.php";

$today = '2026-07-23';
$cur_date = date('Y-m-d');
if ($cur_date > $today) {
   session_destroy();
} else {
   $admin_user = $_SESSION['success'];
}

if (isset($_SERVER['REDIRECT_URL'])) {
   $code = str_replace("-", " ", $_GET['code']);
}



$array = mysqli_query($con, "SELECT * FROM submission_values WHERE participant_id = '$code' ");
while ($rar = mysqli_fetch_array($array)) {
   $participant_id = $rar['participant_id'];
   $title = $rar['title'];
   $firstname = $rar['firstname'];
   $lastname = $rar['lastname'];
   $country = $rar['country'];
   $state = $rar['state'];
   $phone_number = $rar['phone_number'];
   $email_address = $rar['email_address'];
   $organisation = $rar['organisation'];
   $options = $rar['options'];
}

$attendee_id = mysqli_real_escape_string($con, $participant_id);
$attendee_title = mysqli_real_escape_string($con, $title);
$attendee_firstname = mysqli_real_escape_string($con, $firstname);
$attendee_lastname = mysqli_real_escape_string($con, $lastname);
$participant_country = mysqli_real_escape_string($con, $country);
$attendee_state = mysqli_real_escape_string($con, $state);
$attendee_phone_number = mysqli_real_escape_string($con, $phone_number);
$attendee_organisation = mysqli_real_escape_string($con, $organisation);
$attendee_email_address = mysqli_real_escape_string($con, $email_address);
$attendee_options = mysqli_real_escape_string($con, $options);




$query = "SELECT * FROM attendance WHERE participant_id = '$code' AND DATE(datetime) = CURDATE() ";
$result = mysqli_query($con, $query);
if (mysqli_num_rows($result) > 0) {
   while ($row = mysqli_fetch_assoc($result)) {
      $user_id = $row['participant_id'];
   }
}


if ((empty($user_id)) & (!empty($attendee_id)) & ($admin_user)) {
   mysqli_query($con, "INSERT INTO `attendance`(`participant_id`, `title`, `firstname`, `lastname`, `country`, `state`, `phone_number`, `email_address`, `organisation`) VALUES ('$attendee_id','$attendee_title','$attendee_firstname','$attendee_lastname',
   '$participant_country','$attendee_state','$attendee_phone_number','$attendee_email_address',
   '$attendee_organisation')");
}


?>


<style>
   .navbar {
      background: #0015bb;
   }

   .navbar-light .navbar-nav .nav-link {
      background: transparent;
   }

   .code-inputs {
      display: flex;
      justify-content: space-between;
      margin-bottom: 20px;
   }

   .code-input {
      width: 40px;
      height: 40px;
      text-align: center;
      font-size: 18px;
      border: 1px solid #ccc;
      border-radius: 4px;

   }





   #warning-group {
      animation: 0.32s ease-in-out 1.03s warning-group;
      transform-origin: center;
   }

   #warning-group #exclamation {
      animation: 0.34s cubic-bezier(0.65, 0, 1, 1) 0.8s forwards exclamation;
      stroke-dasharray: 0, 30px;
      stroke-linecap: round;
   }

   #warning-group #outline {
      animation: 0.38s ease-in outline;
      transform: rotate(0deg);
      transform-origin: center;
   }

   #warning-group #yellow-background {
      animation: 0.35s ease-in 0.35s forwards background;
      transform: none;
      transform-origin: center;
   }

   @keyframes outline {
      from {
         stroke-dasharray: 0, 345.576px;
      }

      to {
         stroke-dasharray: 345.576px, 345.576px;
      }
   }

   @keyframes background {
      from {
         transform: scale(1);
      }

      to {
         transform: scale(0);
      }
   }

   @keyframes exclamation {
      from {
         stroke-dasharray: 0, 30px;
      }

      to {
         stroke-dasharray: 30px, 30px;
      }
   }

   @keyframes warning-group {
      from {
         transform: scale(1);
      }

      50% {
         transform: scale(1.09);
      }

      to {
         transform: scale(1);
      }
   }




   #check-group {
      animation: 0.32s ease-in-out 1.03s check-group;
      transform-origin: center;
   }

   #check-group #check {
      animation: 0.34s cubic-bezier(0.65, 0, 1, 1) 0.8s forwards check;
      stroke-dasharray: 0, 75px;
      stroke-linecap: round;
      stroke-linejoin: round;
   }

   #check-group #outline {
      animation: 0.38s ease-in outline;
      transform: rotate(0deg);
      transform-origin: center;
   }

   #check-group #white-circle {
      animation: 0.35s ease-in 0.35s forwards circle;
      transform: none;
      transform-origin: center;
   }

   @keyframes outline {
      from {
         stroke-dasharray: 0, 345.576px;
      }

      to {
         stroke-dasharray: 345.576px, 345.576px;
      }
   }

   @keyframes circle {
      from {
         transform: scale(1);
      }

      to {
         transform: scale(0);
      }
   }

   @keyframes check {
      from {
         stroke-dasharray: 0, 75px;
      }

      to {
         stroke-dasharray: 75px, 75px;
      }
   }

   @keyframes check-group {
      from {
         transform: scale(1);
      }

      50% {
         transform: scale(1.09);
      }

      to {
         transform: scale(1);
      }
   }



   #not-found-group {
      animation: 0.32s ease-in-out 1.03s not-found-group;
      transform-origin: center;
   }

   #not-found-group #magnifying-glass {
      animation: 0.34s cubic-bezier(0.65, 0, 1, 1) 0.8s forwards magnifying-glass;
      stroke-dasharray: 0, 200px;
      stroke-linecap: round;
   }

   #not-found-group #cross {
      animation: 0.38s ease-in cross;
      transform: rotate(0deg);
      transform-origin: center;
   }

   #not-found-group #magnifying-glass-background {
      animation: 0.35s ease-in 0.35s forwards background;
      transform: none;
      transform-origin: center;
   }

   @keyframes cross {
      from {
         stroke-dasharray: 0, 50px;
      }

      to {
         stroke-dasharray: 50px, 50px;
      }
   }

   @keyframes background {
      from {
         transform: scale(1);
      }

      to {
         transform: scale(0);
      }
   }

   @keyframes magnifying-glass {
      from {
         stroke-dasharray: 0, 200px;
      }

      to {
         stroke-dasharray: 200px, 200px;
      }
   }

   @keyframes not-found-group {
      from {
         transform: scale(1);
      }

      50% {
         transform: scale(1.09);
      }

      to {
         transform: scale(1);
      }
   }


   @media screen and (max-width: 300px) {
    .mtx-5 {
        margin-top: 1rem !important;
    }
    .mbx-5 {
        margin-bottom: 5rem !important;
    }
}

@media screen and (min-width: 340px) and (max-width: 359px) {
    .mtx-5 {
        margin-top: 1rem !important;
    }
    .mbx-5 {
        margin-bottom: 6rem !important;
    }
}

@media screen and (min-width: 360px) and (max-width: 375px) {
    .mtx-5 {
        margin-top: 1rem !important;
    }
    .mbx-5 {
        margin-bottom: 10rem !important;
    }
}

@media screen and (min-width: 376px) and (max-width: 412px) {
    .mtx-5 {
        margin-top: 8rem !important;
    }
    .mbx-5 {
        margin-bottom: 8rem !important;
    }
}

@media screen and (min-width: 413px) and (max-width: 575px) {
    .mtx-5 {
        margin-top: 9rem !important;
    }
    .mbx-5 {
        margin-bottom: 9rem !important;
    }
}

@media screen and (min-width: 576px) and (max-width: 767px) {
    .mtx-5 {
        margin-top: 10rem !important;
    }
    .mbx-5 {
        margin-bottom: 10rem !important;
    }
}

@media screen and (min-width: 768px) and (max-width: 991px) {
    .mtx-5 {
        margin-top: 11rem !important;
    }
    .mbx-5 {
        margin-bottom: 11rem !important;
    }
}

@media screen and (min-width: 992px) and (max-width: 1119px) {
    .mtx-5 {
        margin-top: 12rem !important;
    }
    .mbx-5 {
        margin-bottom: 12rem !important;
    }
}

@media screen and (min-width: 1120px) and (max-width: 1399px) {
    .mtx-5 {
        margin-top: 13rem !important;
    }
    .mbx-5 {
        margin-bottom: 13rem !important;
    }
}

@media screen and (min-width: 1400px) and (max-width: 1599px) {
    .mtx-5 {
        margin-top: 14rem !important;
    }
    .mbx-5 {
        margin-bottom: 14rem !important;
    }
}

@media screen and (min-width: 1599px) and (max-width: 1799px) {
    .mtx-5 {
        margin-top: 15rem !important;
    }
    .mbx-5 {
        margin-bottom: 15rem !important;
    }
}/* Default styles for larger screens (e.g., desktops) - 1280px and up */
/* These values are assumed from your initial "15rem" request, applied globally */


/* Styles for medium devices (e.g., tablets in landscape, small laptops) */
/* From 1024px up to 1279px */
@media screen and (min-width: 1024px) and (max-width: 1279px) {
    .mtx-5 {
        margin-top: 10rem !important; /* Slightly less margin for medium screens */
    }
    .mbx-5 {
        margin-bottom: 10rem !important;
    }
}
</style>


<section class="section mt-1 mb-5 mbx-5  mtx-5 ">
   <div class="container">
      <div class="row  justify-content-center">
         <!-- about -->
         <?php if (!$admin_user) { ?>

            <div class="d-flex justify-content-center align-items-center min-vh-100 ">
               <div class="card shadow-sm p-lg-4" style="max-width: 500px; width: 100%;">
                  <div class="card-body">
                     <h4 class="card-title text-center mb-4">Enter Verification Code </h4>
                     <form id="verificationForm">
                        <div class="code-inputs d-flex justify-content-between mb-3">
                           <input type="text" maxlength="1" class="code-input form-control text-center mx-1">
                           <input type="text" maxlength="1" class="code-input form-control text-center mx-1">
                           <input type="text" maxlength="1" class="code-input form-control text-center mx-1">
                           <input type="text" maxlength="1" class="code-input form-control text-center mx-1">
                           <input type="text" maxlength="1" class="code-input form-control text-center mx-1">
                           <input type="text" maxlength="1" class="code-input form-control text-center mx-1">
                        </div>
                        <div class="text-center mb-3">
                           <button class="btn btn-primary text-white w-100" type="submit">Continue Verification</button>
                        </div>
                        <div class="text-center">
                           <p class="text-danger" id="responseMessage"></p>
                        </div>
                     </form>
                  </div>
               </div>
            </div>



         <?php } elseif ($admin_user) { ?>


            <div class="col-12 col-lg-8">
               <div class="reg-options">
                  <div class="data-info">
                     <h2 style="text-transform:uppercase;">
                        <?php if ($title) {
                           echo "attending as a $title ";
                        } else {
                           echo "Oops Something went wrong";
                        } ?> </h2>


                     <div>
                        <div class=" justify-content-center text-center">




                           <?php
                           if ($participant_id) {

                              if (empty($user_id)) { ?>

                                 <svg width="155px" height="155px" viewBox="0 0 133 133" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <g id="check-group" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                       <circle id="filled-circle" fill="#07b481" cx="66.5" cy="66.5" r="54.5" />
                                       <circle id="white-circle" fill="#FFFFFF" cx="66.5" cy="66.5" r="55.5" />
                                       <circle id="outline" stroke="#07b481" stroke-width="4" cx="66.5" cy="66.5" r="54.5" />
                                       <polyline id="check" stroke="#FFFFFF" stroke-width="5.5" points="41 70 56 85 92 49" />
                                    </g>
                                 </svg>

                                 <div class="justify-content-center text-center" >
                                    <p style="font-size:20px; text-transform:capitalize;">Welcome <?php echo $firstname; ?>, to The International Founder's Conference 2026</p>

                                    <!-- <a href="verification" class="button-btn" type="button">
                                       <span style="color:#333 !important;">Verify Another Participant</span>
                                    </a> -->
                                 </div>

                              <?php }; ?>



                              <?php if (!empty($user_id)) { ?>
                                 <svg width="155px" height="155px" viewBox="0 0 133 133" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <g id="warning-group" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                       <circle id="yellow-background" fill="#00000" cx="66.5" cy="66.5" r="54.5" />
                                       <circle id="white-background" fill="#fff" cx="66.5" cy="66.5" r="55.5" />
                                       <circle id="outline" stroke="#000" stroke-width="4" cx="66.5" cy="66.5" r="54.5" />
                                       <line id="exclamation" stroke="#000" stroke-width="5.5" x1="66.5" y1="40" x2="66.5" y2="80" />
                                       <circle id="exclamation-dot" fill="#000" cx="66.5" cy="95" r="5.5" />
                                    </g>
                                 </svg>

                                 <div class="justify-content-center text-center" >
                                    <p style="font-size:20px; text-transform:capitalize;"><?php echo $firstname; ?>, You have been verified already </p>

                                    <!-- <a href="verification" class="button-btn" type="button">
                                       <span style="color:#333 !important;">Verify Another Participant</span>
                                    </a> -->
                                 </div>


                              <?php
                              }
                           } elseif (!$participant_id) {
                              ?>




                              <svg width="155px" height="155px" viewBox="0 0 133 133" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                 <g id="not-found-group" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <circle id="magnifying-glass-background" fill="#000" cx="66.5" cy="66.5" r="54.5" />
                                    <circle id="white-background" fill="#000" cx="66.5" cy="66.5" r="55.5" />


                                    <line id="cross-line1" stroke="#FFFFFF" stroke-width="4" x1="50" y1="50" x2="83" y2="83" />
                                    <line id="cross-line2" stroke="#FFFFFF" stroke-width="4" x1="83" y1="50" x2="50" y2="83" />
                                 </g>
                              </svg>

                              <div class="justify-content-center text-center" >
                                 <p style="font-size:20px; text-transform:capitalize;">Participant not found in entries </p>


                                 <!-- <a href="verification" class="button-btn" type="button">
                                    <span style="color:#333 !important;">Verify Another Participant</span>
                                 </a> -->
                              </div>




                           <?php } ?>

                        </div>
                     </div>

                  </div>
               </div>

            </div>

         <?php } ?>
      </div>

   </div>

</section>




<?php

include "footer.php";
