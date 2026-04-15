<?php include "header.php"; ?>
<!-- Select2 (Custom Dropdowns) -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Select2 CSS & JS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<style>
option {
  color: #000000;
}
</style>

<link rel="stylesheet" href="assets/css/registration.css?ver=704">

<section class="py-5 hero-framer">
  <div class="container">
    <div class="row">
      <div class="col-md-10 offset-lg-1">

        <form class="form" id="signup-form" autocomplete="off" method="post">

          <div id="form__parallax" class="form__wrap">
            <div class="form__bg" data-depth="0.4"></div>
          </div>

          <div class="form__content">
            <div class="row">
              <div class="col-12">
                <h4 class="form__title"> Registration Now </h4>
              </div>

              <div class="col-12 col-md-4">
                <div class="form__group">
                  <label for="title" class="form__label">Select Title </label>
                  <select id="title" name="title" class="form__input form-select">
                    <option value="">Select Title</option>
                    <option value="C.E.O">C.E.O</option>
                    <option value="Founder">Founder</option>
                    <option value="Senior Pastor">Senior Pastor</option>
                    <option value="Assistant Pastor">Assistant Pastor</option>
                    <option value="Church Member">Church Member</option>
                    <option value="">Others</option>
                  </select>
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="form__group">
                  <label for="name" class="form__label">First Name</label>
                  <input id="name" type="text" name="fname" class="form__input" placeholder="First name" required minlength="3" maxlength="15" />
                  <span id="nameError" style="color: #ffa200;"></span>
                </div>
              </div>
              <div class="col-12 col-md-4">
                <div class="form__group">
                  <label for="lname" class="form__label">Last Name</label>
                  <input id="lname" type="text" name="lname" class="form__input" placeholder="Last name" required minlength="3" maxlength="15" />
                  <span id="lnameError" style="color: #ffa200;"></span>
                </div>
              </div>

              <div class="col-12 col-md-6">
                <div class="form__group">
                  <label for="countryInput" class="form__label">Select Country</label>
                  <select id="countryInput" class="form__input" style="width: 100%;">
                    <option value="">Select a Country</option>
                  </select>
                  <span id="countryError" style="color: #ffa200;"></span>
                </div>
              </div>

              <div class="col-12 col-md-6">
                <div class="form__group">
                  <label for="stateInput" class="form__label">Select State/Province</label>
                  <select id="stateInput" class="form__input" disabled style="width: 100%;">
                    <option value="">Select State</option>
                  </select>
                  <span id="stateError" style="color: #ffa200;"></span>
                </div>
              </div>


              <div class="col-12 col-md-6">
                <div class="form__group">
                  <label for="phone" class="form__label">Phone Number </label>
                  <input id="phone" type="text" name="phone" class="form__input" placeholder="0900 000 0000" minlength="11" maxlength="20" />
                  <span id="phoneError" style="color: #ffa200;"></span>
                </div>
              </div>

              <div class="col-12 col-md-6">
                <div class="form__group">
                  <label for="email" class="form__label">Email Address </label>
                  <input id="email" type="text" name="email" class="form__input" placeholder="example@domain.com" minlength="10" maxlength="150" />
                  <span id="emailError" style="color: #ffa200;"></span>
                </div>
              </div>

              <div class="col-12 col-md-12">
                <div class="form__group">
                  <label for="message" class="form__label"> Church / Organisation</label>
                  <input id="message" type="text" placeholder="Church / Organisation" name="institute" class="form__input" minlength="3" maxlength="150" />

                  <span id="instituteError" style="color: #ffa200;"></span>
                </div>
              </div>



              <div class="col-12 col-md-12 mt-1">
                <div class="form__group form__group--light">
                  <label class="form__label">How will you be attending the IFC:</label>

                  <ul class="form__radio">
                    <li>
                      <input id="type1" type="radio" name="type" checked="" value="1">
                      <label for="type1">I will be live at Venue</label>
                    </li>
                    <li>
                      <input id="type2" type="radio" name="type" value="0">
                      <label for="type2">I will be watching online</label>
                    </li>
                  </ul>
                </div>
              </div>

              <div class="col-12">
                <button type="submit"disabled id="submitBtn" name="submit_form" class="btn btn-primary text-white">
                  <span>SUBMIT</span>
                </button>
              </div>
            </div>
          </div>
        </form>


      </div>
    </div>
  </div>
</section>

<?php include "footer.php"; ?>
<!-- Dropify CSS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="assets/js/country.js?ver=504"></script>