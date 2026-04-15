<?php include "header.php";


if ($_REQUEST['status'] == 'success') {


    if (isset($_REQUEST['pageid'])) {
        $qrcodeImage = $_REQUEST['pageid'];
    }
}


?>


<style>
    /* body {
    background-image: url("assets/images/bg_1.png");
    background-size: cover;
    background-position: 100% 100%;
    height: 100vh;
  } */


    .navbar {
        background: #0015bb;
    }

    .navbar-light .navbar-nav .nav-link {
        background: transparent;
    }
</style>





<style>
    .features {
        background-color: #232122;
        padding: 30px 20px;
        border-radius: 16px;
        margin-top: 20px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        position: relative;
        overflow: hidden;
    }

    .about__content {
        text-align: center;
        justify-content: center;
        align-items: center;
    }

    #loading {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 1000;
    }
</style>








<style>
    .runner-border {
        --offset: 3px;
        /* background: rgb(55, 21, 90); */
        /* border-radius: 50px; */
        position: relative;
        /* height: 75px; */
        /* width: 400px; */
        /* max-width: 100%; */
        overflow: hidden;
    }

    /* Conic gradient */
    .runner-border::before {
        content: '';
        background: conic-gradient(transparent 270deg, white, transparent);
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        aspect-ratio: 1;
        width: 100%;
        animation: rotate 2s linear infinite;
    }

    /* Overlay */
    .runner-border::after {
        content: 'DOWNLOAD QR CODE';
        background: inherit;
        border-radius: inherit;
        padding: 8px;
        position: absolute;
        inset: var(--offset);
        height: calc(100% - 2 * var(--offset));
        width: calc(100% - 2 * var(--offset));
    }

    .runner-border input {
        background: transparent;
        color: white;
        font-size: 1.5rem;
        position: absolute;
        inset: 0;
        z-index: 10;
        padding: 1.5rem;
    }

    @keyframes rotate {
        from {
            transform: translate(-50%, -50%) scale(1.4) rotate(0turn);
        }

        to {
            transform: translate(-50%, -50%) scale(1.4) rotate(1turn);
        }
    }
</style>



<div id="loading">
    <img src="img/loading.gif" alt="Loading..." width="50" height="50">
</div>


<!-- about -->
<section class="py-5 hero-framer">
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-lg-3">

                <div class="about__content ">
                    <h2 class="text-center " style="color: #fff; font-size: 28px; ">Registration Successful</h2>
                </div>
                <div></div>

                <div class="features features--second">

                    <div class="qrcode-image mt-lg-5" id="output"></div>

                    <div class="p-lg-3 mt-3">
                        <p class="text-white text-center ">Thank you for Successfully registering for the International Founders Conference 2026, We are
                            most certain that you will have an amazing time of learning,
                            transformation and reformation. Please kindly donwload the <b id="id"><i>QR CODE</i></b>
                            above as it
                            will be used as proof of verification for the conference, you also can add the date to your google calender by clicking on <b><i>MARK GOOGLE CALENDER</i></b></p>
                    </div>

                    <div class="col-md-12">
                        <button class="btn btn-primary text-white download_cta mt-3 runner-border" id="download-btn">
                            <span>DOWNLOAD QR CODE</span>
                        </button>

                        <button class="btn btn-primary text-white mt-3" onclick="addEventToGoogleCalendar()"><span>MARK
                                GOOGLE CALENDER</span></button>

                        <div class="mt-4">
                            <p class="text-white text-center">Thank you we celebrate you...</p>
                        </div>
                    </div>


                </div>

            </div>
        </div>
    </div>
</section>
<!-- end about -->


<?php include "footer.php"; ?>
<!-- Dropify CSS -->



<script>
    function showLoading() {
        document.getElementById('loading').style.display = 'block';
    }

    function hideLoading() {
        document.getElementById('loading').style.display = 'none';
    }

    function addEventToGoogleCalendar() {
        showLoading();
        var startDate = new Date('2026-07-21');
        var endDate = new Date('2026-07-23'); // End date is exclusive, so setting it to the next day
        var eventDetails = {
            'dates': {
                'start': startDate,
                'end': endDate
            },
            'title': 'IFC 2026 from 21st to 23rd July 2026',
            'location': 'The Master/s Place International Church',
            'description': 'International Founders Conference is a generational, definite and bespoke meeting to address Founders, Ministry Heads and those of the Five-Fold Ministry.'
        };
        var googleCalendarUrl = 'https://www.google.com/calendar/render?action=TEMPLATE&dates=' +
            formatDateTime(eventDetails.dates.start) + '/' + formatDateTime(eventDetails.dates.end) +
            '&location=' + encodeURIComponent(eventDetails.location) +
            '&text=' + encodeURIComponent(eventDetails.title) +
            '&details=' + encodeURIComponent(eventDetails.description);
        window.open(googleCalendarUrl);
        hideLoading();
    }

    function formatDateTime(date) {
        return date.toISOString().replace(/-|:|\.\d+/g, '');
    }

    jQuery(function() {
        var logoImg = new Image();
        logoImg.src = "assets/images/logo-light.png";
        logoImg.onload = function() {
            jQuery("#output").qrcode({
                text: "https://internationalfoundersconference.org/status/<?php echo $qrcodeImage; ?>",
                render: "canvas",
                mode: 1,
                ecLevel: "Q",
                minVersion: 1,
                maxVersion: 40,
                fill: "#000",
                background: "#fff",
                size: 200,
                quiet: 1,
                // mode: 1,
                mSize: 0.1,
                mPosX: 0.5,
                mPosY: 0.5,
                label: "998778",
                fontname: "sans",
                fontcolor: "#000",
                image: "logo-dark.png", // Specify the logo image
            });
        };

        $("#download-btn").on("click", function() {
            // Create an anchor, and set its href and download.
            var canvas = document.querySelector("#output canvas");
            var img = canvas.toDataURL("image/png");
            var dl = document.createElement("a");
            dl.setAttribute("href", img);
            dl.setAttribute("download", '<?php echo "$qrcodeImage.png" ?>');
            // simulate a click will start download the image, and name is qrcode.png.
            dl.click();
        });
    });
</script>