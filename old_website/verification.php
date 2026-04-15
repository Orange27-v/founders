<?php include "header.php"; ?>
<style>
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
            margin-top: 5rem !important;
        }

        .mbx-5 {
            margin-bottom: 15rem !important;
        }
    }

    @media screen and (min-width: 375px)  {
        .mtx-5 {
            margin-top: 10rem !important;
        }

        .mbx-5 {
            margin-bottom: 20rem !important;
        }
    }
    
    @media screen and (min-width: 376px) and (max-width: 412px) {
        .mtx-5 {
            margin-top: 10rem !important;
        }

        .mbx-5 {
            margin-bottom: 20rem !important;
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
    }

</style>
<section class="section section--verification mtx-5  mbx-5 mt-5 mb-5">
    <div class="container">
        <div class="row">

            <div class="col-12 col-lg-12 ">

                <form class="form" Method="post" autocomplete="off">
                    <div class="form__content ">
                        <div class="row">

                            <div class="col-12 col-lg-12 col-md-12">
                                <div class="form__group">
                                    <label for="message" class="form__label"> Manual Verification </label>
                                    <input id="searchInput" type="text" placeholder="Enter Name, Church / Organisation, phone, email..." name="participant" class="form__input" minlength="3" maxlength="150" />
                                </div>
                            </div>
                        </div>
                </form>


                <div id="searchResults" class="mt-5"></div>


            </div>



            <!-- end about -->
        </div>
    </div>
    </div>
</section>
<!-- end about -->


<?php include "footer.php"; ?>


<script>
    $(document).ready(function() {
        $('#searchInput').on('input', function() {
            $('#searchResults').html('<p style="font-size:14px; color:#fff;" > <img style="height:25px; width:25px;" src="assets/images/loading.gif" alt="Loading...">    Searching Registration Directory... </p>').show();

            var searchKeyword = $(this).val();
            if (searchKeyword !== '') {
                $.ajax({
                    type: 'POST',
                    url: 'search.php',
                    data: {
                        keyword: searchKeyword
                    },
                    success: function(response) {
                        $('#searchResults').html(response);
                    }
                });
            } else {
                $('#searchResults').html('');
            }
        });
    });
</script>

