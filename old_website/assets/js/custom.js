// PRELOADER 

$(window).on("load", function () {
  $(".preloader").fadeOut("slow");
});

// MODAL FUNCTIONS FOR POP UPS
$(document).ready(function () {
  // Check if the cookie exists
  if (!checkCookie()) {
    // Show the modal if the cookie doesn't exist
    $("#myModal").modal("show");
  }

  // Close the modal when the close button is clicked
  $(".modal__close").on("click", function () {
    $("#myModal").modal("hide");
    setCloseCookie(); // Set the cookie when closing the modal
  });

  // Close modal button action (sets the cookie)
  $(".btn-close").on("click", function () {
    setCloseCookie();
  });

  $(".btn-primary").on("click", function () {
    setCloseCookie();
  });
});

$(document).ready(function () {
  $("#hotelModal").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget);
    var hotelId = button.data("id");

    // Show loader and hide content
    $(".img-loader").show();
    $("#modal-content").hide();

    $.ajax({
      url: "fetch_hotel.php",
      method: "POST",
      data: {
        hotel_id: hotelId, // ✅ Fix here
      },
      dataType: "json",
      success: function (data) {
  if (!data.error) {
    $(".hotel_name").text(data.hotel_name);
    $("#hotel_image").attr(
      "src",
      "assets/images/hotels/" + data.hotel_image
    );
    $(".hotel_website").text(data.hotel_website);
    $(".hotel_website").attr("href", data.hotel_website); // Add this line
    $(".hotel_phone").text(data.hotel_phone);
    $(".hotel_address").text(data.hotel_address);

    $(".img-loader").hide();
    $("#modal-content").fadeIn();
  } else {
    $(".modal-body").html(
      '<p class="text-danger">' + data.error + "</p>"
    );
  }
},
      error: function () {
        $(".modal-body").html(
          '<p class="text-danger">An error occurred while loading hotel data.</p>'
        );
      },
    });
  });
});

// COUNTRY LIST OF THE WORLD





// SUBMIT FORM TO DATABASE


$(document).ready(function () {
  $("#signup-form").on("submit", function (e) {
    e.preventDefault(); // Prevent normal submission

    let isValid = true;

    // Reset all error messages
    $('span[id$="Error"]').text("");

    // Form field values
    const fname = $("#name").val().trim();
    const lname = $("#lname").val().trim();
    const country = $("#countryInput").val();
    const state = $("#stateInput").val();
    const phone = $("#phone").val().trim();
    const email = $("#email").val().trim();
    const type = $('input[name="type"]:checked').val();

    // First Name
    if (fname.length < 3 || fname.length > 15) {
      $("#nameError").text("First name must be between 3 and 15 characters");
      isValid = false;
    }

    // Last Name
    if (lname.length < 3 || lname.length > 15) {
      $("#lnameError").text("Last name must be between 3 and 15 characters");
      isValid = false;
    }

    // Country
    if (country === "") {
      $("#countryError").text("Please select a country");
      isValid = false;
    }

    // State
    if (state === "") {
      $("#stateError").text("Please select a state/region/province");
      isValid = false;
    }

    // Phone
    if (phone.length < 11 || phone.length > 20 || !/^\d+$/.test(phone)) {
      $("#phoneError").text("Enter a valid phone number");
      isValid = false;
    }

    // Email
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
      $("#emailError").text("Enter a valid email address");
      isValid = false;
    }

    if (!isValid) return;

    // AJAX Submission
    $.ajax({
      type: "POST",
      url: "process.php",
      data: {
        fname,
        lname,
        country,
        state,
        phone,
        mail: email,
        type,
      },
      success: function (response) {
        try {
          const data = JSON.parse(response);

          if (data.status === 200) {
            $("#signup-form")[0].reset();
            window.location.href =
              "registered?status=success&pageid=" + data.post_id + "&#id";
          } else if (data.status === 400) {
            alert("Phone number already exists.");
          } else if (data.status === 401) {
            alert("Email address already exists.");
          } else {
            console.error("Error Type:", data.error_type);
            console.error("MySQL Error:", data.mysql_error);
            alert("Something went wrong. Please try again.");
          }
        } catch (e) {
          console.error("Parsing error:", e);
          alert("Unexpected error. Please try again.");
        }
      },
      error: function (jqXHR, textStatus, errorThrown) {
        console.error("AJAX Error:", textStatus, errorThrown);
        alert("Network error. Please try again.");
        $("#signup-form")[0].reset();
        window.location.href = "registration?msg=error&#id";
      },
    });
  });
});





// PIN VERIFICATION PASSWORD

$(document).ready(function () {
  const inputs = $(".code-input");

  inputs.on("input", function () {
    const index = inputs.index(this);
    if ($(this).val().length > 0 && index < inputs.length - 1) {
      inputs.eq(index + 1).focus();
    }
  });

  inputs.on("keydown", function (e) {
    const index = inputs.index(this);
    if (e.key === "Backspace" && $(this).val().length === 0 && index > 0) {
      inputs.eq(index - 1).focus();
    }
  });

  $("#verificationForm").on("submit", function (event) {
    event.preventDefault();

    let code = inputs
      .map(function () {
        return $(this).val();
      })
      .get()
      .join("");
    // console.log(code);
    if (code) {
      $.ajax({
        type: "POST",
        url: "verify.php",
        data: { code: code },
        success: function (response) {
          const jsonResponse = JSON.parse(response);
          console.log(jsonResponse.message);
          console.log(jsonResponse.status);
          let status = jsonResponse.status;
          if (status == "success") {
            // alert("You've been granted access as an admin, page will reload in 10 seconds")
            $("#responseMessage").text(jsonResponse.message);
            $("#verificationForm")[0].reset();
            let reload = window.location.reload(true);
            setInterval(reload, 10000);
          } else if (status == "failed") {
            $("#verificationForm")[0].reset();
            // alert("The Authentication password you entered in invalid please try again")
            $("#responseMessage").text(jsonResponse.message);
          }
        },
      });
    } else {
      $("#responseMessage").text("Please enter a 6-digit verification code.");
    }
  });
});
