<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="../JDVP/assets/js/color-modes.js"></script>
    <link href="../JDVP/assets/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="/carousel/carousel.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <header>
        <nav>
            <a href="index.php"><img src="samsung.png" alt="Samsung Logo" id="logo"></a>
            <span><a href="index.php" id="hover-line" class="active">PRODUCTS</a> </span>

            <input type="search" placeholder="Search">           
            <button id="cart"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="21" fill="dark" class="bi bi-bag" viewBox="0 0 15 16">
  <path d="M8 1a2.5 2.5 0 0 1 2.5 2.5V4h-5v-.5A2.5 2.5 0 0 1 8 1m3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4zM2 5h12v9a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1z"/>
</svg></button>
        </nav>
    </header>

    <main>
        <div style="text-align: center; padding: 10px;">
            <label>Members earn up to 5x Rewards</label>
            <label><a style="color: darkslateblue; text-decoration:underline; margin-left: 30px; cursor:pointer;">Learn More</a></label>
        </div>

        <section>
      <div id="myCarousel" class="carousel slide mb-6" data-bs-ride="carousel">
        <div class="carousel-indicators">
          <button
            type="button"
            data-bs-target="#myCarousel"
            data-bs-slide-to="0"
            class="active"
            aria-current="true"
            aria-label="Slide 1"
          ></button>
          <button
            type="button"
            data-bs-target="#myCarousel"
            data-bs-slide-to="1"
            aria-label="Slide 2"
          ></button>
          <button
            type="button"
            data-bs-target="#myCarousel"
            data-bs-slide-to="2"
            aria-label="Slide 3"
          ></button>
        </div>
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="banner3.jpg" class="carousel-imgs">

          </div>
          <div class="carousel-item">
          <img src="banner2.jpg" class="carousel-imgs">
           
              <rect
                width="100%"
                height="100%"
                fill="var(--bs-secondary-color)"
              ></rect>
            </svg>
           
          </div>
          <div class="carousel-item">
          <img src="banner1.jpg" class="carousel-imgs">
          
              <rect
                width="100%"
                height="100%"
                fill="var(--bs-secondary-color)"
              ></rect>
            </svg>
           
          </div>
        </div>
        <button
          class="carousel-control-prev"
          type="button"
          data-bs-target="#myCarousel"
          data-bs-slide="prev"
        >
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button
          class="carousel-control-next"
          type="button"
          data-bs-target="#myCarousel"
          data-bs-slide="next"
        >
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
        </section>
        
<section>
  <?php 
    include 'db.php';

    $sql = "SELECT * FROM products";
    $result = $conn->query(query: $sql);
  ?>
      <div class="product-grid">
        <?php 
          if($result->num_rows > 0) {
            while($product = $result->fetch_assoc()) {
        ?>
        <div class="product-card">
        <!-- IMAGE HOLDER-->
         <div class="img-holder">
          <img src="images/<?php echo $product['product_img']; ?>">
         </div>

         <!-- NAME HOLDER-->
          <div class="label-box" style="margin-top:10px;">
            <b>Product Name:</b><?php echo $product['product_name']; ?>
          </div>

        <!-- PRICE HOLDER-->
           <div class="label-box">
            <b> Price:</b><label>Php </label><?php echo number_format(num:$product['product_price'], decimals:2); ?>
          </div>

          <!-- STOCK HOLDER-->
           <div class="label-box">
            <b> Stocks Available:</b><?php echo $product['product_stocks']; ?>
          </div>
            
          <!-- BUTTONS-->
          <div class="btn-group" style="margin-bottom:10px;">
            <button class="add-cart" onclick="addToCart(<?php echo $product['product_id']; ?>)">
              Add to Cart
            </button>

           <button style="margin-left: 15px;" class="buy-now" 
                onclick = "openBuyNow(<?php echo $product ['product_id']; ?>, 
                                      '<?= $product['product_img']; ?>',
                                      '<?php echo addslashes(string: $product ['product_name']);?>',
                                      <?php echo $product ['product_price']; ?>,
                                      <?php echo $product ['product_stocks']; ?>)">
              Buy Now
            </button>
           
          </div>
        </div>
        <?php 
          }
        } else {
          echo "<p>No Products Available</p>";
        }
        $conn->close();
        ?>
      </div>
        
       <div class="modal fade" id="buyNowModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered"> 
          <div class="modal-content">

          <div class="modal-header">
            <h5 class="modal-title"> Purchase Product</h5>
            <button class="btn-close" type="button" data-bs-dismiss="modal"></button>
          </div>

          <div class="modal-body text-center">
            <form id="buyNowForm" method="POST" action="buy.php">
              
              <input type="hidden" name="product_id" id="modalProductId">
              


            <img id="modalProductImg"
                src=""
                class=""
                style="max-height:200px; object-fit:contain;">

                 <p><strong>Product:</strong> <span id="modalProductName"></span></p>
                 <input type="hidden" name="product_name" id="modalProductNameHidden">

                 <p><strong>Price:</strong> Php<span id="modalProductPrice"></span></p>
                 <input type="hidden" name="product_price" id="modalProductPriceHidden">

                 <p><strong>Available Stocks:</strong> <span id="modalProductStocks"></span></p>
                 <input type="hidden" name="product_stocks" id="modalProductStocksHidden">

                <div class="mb-3 text-start">
                  <label>Quantity:</label>
                  <input type="number" name="quantity" id="modalQuantity" value="1" min="0" oninput="updateTotal()">
                  <input type="hidden" name="total_order" id="total_order"> <br>

                  <label>Name:</label>
                  <input style="margin-left: 17px;" type="text" name="customer_name" id="modalName" required>



                  <p>
                    <strong>Total Amount:</strong>
                    Php<span id="modalTotalAmount">0.00</span>
                    <input type="hidden" name="total_amount" id="modalTotalAmountHidden">
                  </p>

                

                </div>
                <button type="submit" class="btn btn-success w-100"> Confirm Purchase </button>
                </form>
               </div>
            
          </div>

          </div>

        </div>

       </div>

 

</section> 

 <footer>
      <p>&copy; 2024 SAMSUNG. All rights reserved.</p>
  </footer>


      </main>
    <script src="../JDVP/assets/dist/js/bootstrap.bundle.min.js">
    </script>
    <script>
       let currentPrice = 0;

       function openBuyNow(id, img, name, price, stocks) {
    currentPrice = price;

    document.getElementById("modalProductId").value = id;
    document.getElementById("modalProductImg").src = "images/" + img;  
    document.getElementById("modalProductName").innerText = name;
    document.getElementById("modalProductNameHidden").value = name;
    document.getElementById("modalProductPrice").innerText = price.toFixed(2);  // Display unit price
    document.getElementById("modalProductPriceHidden").value = price.toFixed(2);  // Hidden input for form
    document.getElementById("modalName").innerText = "";  
    document.getElementById("modalProductStocks").innerText = stocks;

    document.getElementById("modalQuantity").value = 1;

    updateTotal();

    let modal = new bootstrap.Modal(document.getElementById('buyNowModal'));
    modal.show();
}

function updateTotal() {
    let qty = document.getElementById("modalQuantity").value;
    let total = currentPrice * qty;

    document.getElementById("modalTotalAmount").innerText = total.toFixed(2);  // Display total
    document.getElementById("modalTotalAmountHidden").value = total.toFixed(2);  // Hidden input for form
    document.getElementById("total_order").value = qty;  // This is correct for quantity
}
      </script>
</body>
</html>