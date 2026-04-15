<footer class="footer text-center py-3 ">
    <div class="container">
        <ul class="nav justify-content-center mb-2">
            <li class="nav-item">
                <a class="nav-link text-white" href="home#about">About</a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="home#speakers">Speakers</a>
            </li>
           
            <li class="nav-item">
                <a class="nav-link text-white" href="#registration">Register</a>
            </li>
            
        </ul>
        <p class="text-white mb-0">&copy; The International Founders Conference</p>
    </div>
</footer>

<!-- jQuery (Bootstrap 4 requires this) -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<!-- GSAP (No conflict, works independently) -->
<script type="text/javascript"
    src="https://cdnjs.cloudflare.com/ajax/libs/jquery.qrcode/1.0/jquery.qrcode.min.js"></script>

<!-- Slick Carousel (No conflict, works fine with jQuery) -->
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>


<script src="assets/js/custom.js?ver=35361"></script>
<script src="assets/js/scripts.js?ver=5361"></script>
<script src="assets/js/scripts-min.js?ver=5361"></script>

<script>
    // Function to set a cookie when the modal is closed
    function setCloseCookie() {
        const expiryDate = new Date();
        expiryDate.setTime(expiryDate.getTime() + (24 * 60 * 60 * 1000)); // Set cookie expiry for 1 day
        document.cookie = "modalClosed=true; expires=" + expiryDate.toUTCString() + "; path=/";
    }

    // Function to check if the cookie exists (i.e., the modal has been closed within the past 24 hours)
    function checkCookie() {
        const cookies = document.cookie.split("; ");
        for (let i = 0; i < cookies.length; i++) {
            const cookie = cookies[i].split("=");
            if (cookie[0] === "modalClosed" && cookie[1] === "true") {
                return true; // Modal has been closed recently, don't show it
            }
        }
        return false; // No cookie or cookie expired, show the modal
    }




    // jQuery document ready function
</script>


<script>

</script>





 article modal 
<div class="modal fade" id="hotelModal" tabindex="-1" aria-labelledby="hotelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title hotel_name" id="hotelModalLabel">Hotel Details</h5>
                <a href="#" class="modal__close" data-dismiss="modal" type="button">
                    <i class="fa fa-times" aria-hidden="true"></i>
                </a>
            </div>
            <div class="modal-body text-center">
                <div class="img-loader">
                    <img id="loading" class="loading-img" src="assets/images/loading.gif" alt="Loading..." />
                </div>
                <div id="modal-content" style="display: none;">
                    <img src="" class="hotel_image img-fluid rounded mb-3" id="hotel_image" alt="Hotel Image">
                    <p><strong>Website:</strong>
                        <a href="#" class="hotel_website" target="_blank" rel="noopener noreferrer"></a>
                    </p>
                    <p><strong>Phone:</strong> <span class="hotel_phone"></span></p>
                    <p><strong>Address:</strong> <span class="hotel_address"></span></p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- end article modal -->


<!-- count down timer  -->
<!--<div id="myModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">-->
<!--    <div class="modal-dialog modal-dialog-centered" role="document">-->
<!--        <div class="modal-content">-->
<!--            <div class="modal-body">-->
<!--                <div class="row text-center justify-content-center">-->
<!--                    <div class="p-4">-->
<!--                        <h2 class="text-center">Countdown to the Event</h2>-->
<!--                        <p class="text-center">The countdown to the event is on! Join us for an unforgettable experience.</p>-->
<!--                    </div>-->
<!--                    <div class="count-timer-ctn">-->
<!--                        <div class="box-countdown-timer">-->
<!--                            <div id="days">100</div>-->
<!--                            <div class="box-count-text">Days</div>-->
<!--                        </div>-->
<!--                        <div class="box-countdown-timer">-->
<!--                            <div id="hours">11</div>-->
<!--                            <div class="box-count-text">Hours</div>-->
<!--                        </div>-->
<!--                        <div class="box-countdown-timer">-->
<!--                            <div id="minutes">18</div>-->
<!--                            <div class="box-count-text">Minutes</div>-->
<!--                        </div>-->
<!--                        <div class="box-countdown-timer">-->
<!--                            <div id="seconds">0</div>-->
<!--                            <div class="box-count-text">Seconds</div>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                </div>-->

<!--                <div class="row justify-content-center mb-4">-->
<!--                    <div class="col-md-6">-->
<!--                        <button type="button" class="btn btn-primary text-white" data-dismiss="modal" onclick="setCloseCookie()">Close and Continue</button>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
<!--    </div>-->
<!--</div>-->

</body>

</html>