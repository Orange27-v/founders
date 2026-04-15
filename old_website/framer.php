<?php include "header.php"; ?>

<!-- Link your separate canvas stylesheet -->
<link rel="stylesheet" href="assets/css/canvas-style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropify/0.2.2/css/dropify.min.css">

<style>
  body {
    background-image: url("assets/images/bg_1.png");
    background-size: cover;
    background-position: 100% 100%;
    height: 100vh;
  }
</style>

<section class="py-5 hero-framer">
  <div class="container">
    <div class="row">
      <div class="col-md-8 offset-lg-2">
        <div class="card shadow-sm p-4 text-center">
          <h2 class="mb-3 text-primary">Photo Merger</h2>
          <p class="text-muted">Upload an image, position it inside the frame, and merge.</p>

          <!-- Canvas Container -->
          <div class="canvas-container mx-auto">
            <canvas id="canvas"></canvas>
          </div>

          <!-- File Upload -->
          <input type="file" id="imageInput" class="dropify" data-allowed-file-extensions="png jpg jpeg" />

          <!-- Merge Button -->
          <button onclick="mergeImages()" class="btn btn-primary mt-3 w-100">
            Merge & Download
          </button>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include "footer.php"; ?>
<!-- Dropify CSS -->

<!-- Dropify JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropify/0.2.2/js/dropify.min.js"></script>

<!-- FabricJS CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/fabric.js/5.3.0/fabric.min.js"></script>


<script>
  $('.dropify').dropify();
</script>



<script>
  const canvas = new fabric.Canvas("canvas", {
    width: 500,
    height: 500,
    preserveObjectStacking: true,
  });

  let frame, mainImage;

  // Load Frame Image
  fabric.Image.fromURL("assets/images/frame.png", function(img) {
    frame = img;
    frame.scaleToWidth(400);
    frame.set({
      selectable: false,
      evented: false
    });
    canvas.setBackgroundImage(frame, canvas.renderAll.bind(canvas));
  });

  // Handle Image Upload
  document.getElementById("imageInput").addEventListener("change", function(event) {
    const reader = new FileReader();
    reader.onload = function(e) {
      fabric.Image.fromURL(e.target.result, function(img) {
        // Remove previous image if exists
        if (mainImage) {
          canvas.remove(mainImage);
        }

        // Match image size and position to the frame
        img.scaleToWidth(400); // or match your frame width
        img.set({
          left: 50, // adjust to your actual frame border
          top: 50, // adjust to match top border
          selectable: true,
          hasRotatingPoint: true,
        });

        canvas.add(img);
        mainImage = img;
      });
    };
    reader.readAsDataURL(event.target.files[0]);
  });


  // Merge and Download
  function mergeImages() {
    if (!mainImage) {
      alert("Please upload an image first.");
      return;
    }

    mainImage.set({
      selectable: false,
      evented: false
    });
    canvas.renderAll();

    const mergedImage = canvas.toDataURL("image/png");

    mainImage.set({
      selectable: true,
      evented: true
    });
    canvas.renderAll();

    const link = document.createElement("a");
    link.href = mergedImage;
    link.download = "merged_image.png";
    link.click();
  }
</script>