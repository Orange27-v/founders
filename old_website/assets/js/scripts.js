// Get the current date and time in Lagos time zone
function getCurrentDateInLagos() {
  const lagosOffset = 60 * 60 * 1000; // Lagos time zone offset in milliseconds (+1 hour)
  const currentDate = new Date();
  const lagosTime = new Date(currentDate.getTime() + lagosOffset);
  return lagosTime;
}

// Calculate the initial countdown date (January 3, 2024) in Lagos time zone
const initialCountDownDate = new Date("January 1, 2026");
initialCountDownDate.setHours(0); // Set the initial countdown date to midnight
initialCountDownDate.setMinutes(0);
initialCountDownDate.setSeconds(0);
initialCountDownDate.setMilliseconds(0);

// Set the date we're counting down to (May 1, 2024 00:00:00)
const countDownDate = new Date("July 21, 2026 00:00:00").getTime();

// Update the countdown every 1 second
const countdownInterval = setInterval(function () {
  // Get the current date and time in Lagos time zone
  const currentDate = getCurrentDateInLagos().getTime();

  const remainingDays = Math.abs(
    Math.floor(
      (initialCountDownDate.getTime() - (currentDate + 1)) /
        (1000 * 60 * 60 * 24)
    )
  );

  // Calculate the remaining time
  const distance = countDownDate - currentDate;

  // Calculate days, hours, minutes, and seconds
  const days = Math.floor(distance / (1000 * 60 * 60 * 24));
  const hours = Math.floor(
    (distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)
  );
  const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
  const seconds = Math.floor((distance % (1000 * 60)) / 1000);

  // const remainingDays = Math.floor(Math.abs((initialCountDownDate.getTime()) / (1000 * 60 * 60 * 24) - currentDate ));

  // Display the countdown using jQuery
  $("#days").html(days);
  $("#hours").html(hours);
  $("#minutes").html(minutes);
  $("#seconds").html(seconds);

  // Display remaining days
  // $("#remainingdays").html(remainingDays);

  // Display remaining days
  document.getElementById("remainingdays").innerHTML = remainingDays;

  // If the countdown is over, display a message
  if (distance < 0) {
    clearInterval(countdownInterval);
    $("#timer").html("EXPIRED");
  }
}, 1000);









     function setCloseCookie() {
       const expiryDate = new Date();
       expiryDate.setTime(expiryDate.getTime() + 60 * 1000); // Set cookie expiry for 1 day
       document.cookie =
         "modalClosed=true; expires=" + expiryDate.toUTCString() + "; path=/";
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

