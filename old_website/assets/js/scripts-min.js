$(document).ready(function () {
  //  UNIQUE IMAGE SLIDER STACK IMAGES

  const imageArray = [
    "assets/images/3.png",
    "assets/images/4.png",
    "assets/images/4a.png",
    "assets/images/5.png",
    "assets/images/6.png",
    "assets/images/7.png",
    "assets/images/8.png",
    "assets/images/9.png",
    // "assets/images/10.png",
    "assets/images/1.png",
    "assets/images/2.png",
  ];

  const $container = $("#cardContainer");

  function createCard(src, tiltClass) {
    return $("<div>")
      .addClass("speaker-slider")
      .addClass(tiltClass)
      .append(
        $("<img>").addClass("img-fluid").attr("src", src).attr("alt", "speaker")
      );
  }

  function buildCards() {
    $container.empty();
    $.each(imageArray, function (index, src) {
      const tiltClass = index % 2 === 0 ? "tilt-left" : "tilt-right";
      const $card = createCard(src, tiltClass).css({
        top: index * 5 + "px",
        left: index * 5 + "px",
      });
      $container.append($card);
    });
  }

  function cycleCards() {
    const $cards = $container.find(".speaker-slider");
    if ($cards.length > 0) {
      const $topCard = $cards.last();
      $topCard.addClass("slide-out");

      setTimeout(function () {
        $topCard.remove();
        const movedImage = imageArray.pop();
        imageArray.unshift(movedImage);
        buildCards();
      }, 1000); // Matches CSS transition duration
    }
  }

  buildCards();
  setInterval(cycleCards, 5000);

  // SLICK SLIDER

  $(".product-slider").slick({
    infinite: true,
    slidesToShow: 3,
    slidesToScroll: 1,
    autoplay: true, // Enable autoplay
    autoplaySpeed: 1000, // Autoplay speed in milliseconds (adjust as needed)
    speed: 500, // Transition speed in milliseconds
    dots: true, // Show navigation dots
    arrows: true, // Show navigation arrows
    pauseOnHover: false, // Pause autoplay on hover
    pauseOnFocus: false, // Pause autoplay when focused
    responsive: [
      {
        breakpoint: 1024,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1,
          infinite: true,
        },
      },
      {
        breakpoint: 600,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1,
          infinite: true,
        },
      },
      {
        breakpoint: 480,
        settings: {
          slidesToShow: 1,
          slidesToScroll: 1,
          infinite: true,
        },
      },
      //   {
      //     breakpoint: 360,
      //     settings: {
      //       slidesToShow: 2,
      //       slidesToScroll: 1,
      //       infinite: true,
      //     },
      //   },
    ],
  });

  // PRELOADER
  $(document).ready(() => {
    // Show preloader when the page starts loading
    $(".preloader").fadeIn();

    // Hide preloader and reveal content when page fully loads
    $(window).on("load", () => {
      $(".preloader").fadeOut(800, () => {
        $("body").addClass("loaded"); // Add class to fade in content smoothly
      });
    });
  });

  $(".hotel-slider").slick({
    slidesToShow: 4, // Show 3 cards at a time
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 1000,
    arrows: true, // Show next/prev arrows
    dots: true, // Show navigation dots
    responsive: [
      {
        breakpoint: 1024,
        settings: { slidesToShow: 4 }, // Show 2 slides on tablets
      },
      {
        breakpoint: 768,
        settings: { slidesToShow: 1 }, // Show 1 slide on mobile
      },
    ],
  });
});
