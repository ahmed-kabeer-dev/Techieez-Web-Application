<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
    <div class="navbar">
        <div class="logo">
            <a href="index.html"><img src="Images/logo.png" width="125px"></a>
        </div>
        <nav>
            <ul id="menuItems">
                <li><a href="index.html">Home</a></li>
                <li><a href="aboutus.html">About Us</a></li>
                <li><a href="products.html">Products</a></li>
                <li><a href="contactus.html">Contact Us</a></li>
                <li><a href="account.php">Account</a></li>
            </ul>
        </nav>
        <a href="cart.php"><img src="Images/cart.png" width="30px" height="30px"></a>
        <img src="Images/menu.png" class="menu-icon" onclick="menutoggle()">
    </div>

    <!---------------Single Product Details 3-------->
    <div class="small-container single-product">
        <div class="row">
            <div class="col-2">
                <img src="Images/fp2.jpg" width="100%" id="product-img">
                <div class="small-img-row">
                    <div class="small-img-col">
                        <img src="Images/fp2.jpg" width="100%" class="small-img">
                    </div>
                    <div class="small-img-col">
                        <img src="Images/fp22.webp" width="100%" class="small-img">
                    </div>
                    <div class="small-img-col">
                        <img src="Images/fp23.webp" width="100%" class="small-img">
                    </div>
                    <div class="small-img-col">
                        <img src="Images/fp24.webp" width="100%" class="small-img">
                    </div>
                </div>
            </div>
            <div class="col-2">
                <p>Home / Laptops</p>
                <h1>Lenovo IdeaCentre AIO 3 24IAP7 – i5</h1>
                <h4>Rs.269000</h4>

                <!-- Quantity and hidden product id (make sure the id is unique for this product) -->
                <input type="number" id="quantity" value="1">
                <input type="hidden" id="product-id" value="3">

                <!-- Add to Cart button -->
                <button id="add-to-cart" class="btn">Add to Cart</button>

                <h3>Product Details</h3>
                <p>- Intel Core i5-13420H Processor<br />
                    - 512GB M.2 NVMe SSD<br />
                    - 16GB DDR4-3200 RAM<br />
                    - FHD (1920&#215;1080), IPS Display<br />
                    - Intel UHD Graphics<br />
                    - Calliope Wireless Keyboard and Mouse</p>
            </div>
        </div>
    </div>

    <!---------------title-------->
    <div class="small-container">
        <div class="row row-2">
            <h2>Related Products</h2>
            <p>View More</p>
        </div>
    </div>

    <!---------------products-------->
    <div class="small-container">
        <div class="row">
            <div class="col-4">
                <img src="Images/fp1.webp" alt="">
                <h4>Asus TUF Gaming A15 - Ryzen 7</h4>
                <p>Rs.150000</p>
            </div>
            <div class="col-4">
                <img src="Images/fp2.jpg" alt="">
                <h4>Lenovo IdeaCentre AIO 3 24IAP7 - i5</h4>
                <p>Rs.250000</p>
            </div>
            <div class="col-4">
                <img src="Images/fp3.webp" alt="">
                <h4>Asus Zenbook DUO UX8406MA - Ultra 7</h4>
                <p>Rs.350000</p>
            </div>
            <div class="col-4">
                <img src="Images/fp4.webp" alt="">
                <h4>HP Envy 14 X360 2 in 1 fc0121TU - Ultra 7</h4>
                <p>Rs.160000</p>
            </div>

        </div>


    </div>


    <!-----------footer--------->
    <div class="footer">
        <div class="container">
            <div class="row">
                <div class="footer-col-1">
                    <h3>Download Our App</h3>
                    <p>Download App for Android and ios mobile phone.</p>
                    <div class="app-logo">
                        <img src="Images/googleplay.png">
                        <img src="Images/appstore.png">
                    </div>
                </div>
                <div class="footer-col-2">
                    <img src="Images/logo.jpg" alt="">
                    <p>Eez your shopping with techieez</p>
                </div>
                <div class="footer-col-3">
                    <h3>Useful Links</h3>
                    <ul>
                        <li>Coupons</li>
                        <li>Blog Post</li>
                        <li>Return Policy</li>
                        <li>Join Affliate</li>
                    </ul>
                </div>
                <div class="footer-col-4">
                    <h3>Follow Us</h3>
                    <ul>
                        <li>Facebook</li>
                        <li>Twitter</li>
                        <li>Instagram</li>
                        <li>Youtube</li>
                    </ul>
                </div>
            </div>
            <hr>
            <p class="copyright">Copyright 2024 - Techieez. All rights reserved</p>
        </div>
    </div>
    <!-----------Js for toggle menu--------->
    <script>
        var menuItems = document.getElementById("menuItems");

        menuItems.style.maxHeight = "0px";

        function menutoggle() {
            if (menuItems.style.maxHeight == "0px") {
                menuItems.style.maxHeight = "200px";
            }
            else {
                menuItems.style.maxHeight = "0px";
            }
        }
    </script>

    <!-----------Js for Product Gallery--------->
    <script>
        var ProductImg = document.getElementById("product-img");
        var SmallImg = document.getElementsByClassName("small-img");

        SmallImg[0].onclick = function () {
            ProductImg.src = SmallImg[0].src;
        }
        SmallImg[1].onclick = function () {
            ProductImg.src = SmallImg[1].src;
        }
        SmallImg[2].onclick = function () {
            ProductImg.src = SmallImg[2].src;
        }
        SmallImg[3].onclick = function () {
            ProductImg.src = SmallImg[3].src;
        }
    </script>
    <!-----------JavaScript to Handle Add to Cart via AJAX--------->
    <script>
        document.getElementById('add-to-cart').addEventListener('click', function (e) {
            e.preventDefault();  // Prevent any default action

            // Gather product details – update these values as needed for each product details page.
            var productId = document.getElementById('product-id').value;
            var productName = "Lenovo IdeaCentre AIO 3 24IAP7 – i5";
            var productPrice = 269000; // Use a numeric value without "Rs."
            var productImage = "Images/fp2.jpg"; // Use the main product image for the cart
            var quantity = parseInt(document.getElementById('quantity').value);

            // Build the product object
            var product = {
                id: productId,
                name: productName,
                price: productPrice,
                image: productImage,
                quantity: quantity
            };

            // Create an AJAX request to send the product data to add_to_cart.php
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "add_to_cart.php", true);
            xhr.setRequestHeader("Content-Type", "application/json;charset=UTF-8");

            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    var response = JSON.parse(xhr.responseText);
                    if (response.status === "success") {
                        alert("Product added to cart successfully!");
                    } else {
                        alert("There was an error adding the product to the cart.");
                    }
                }
            };

            xhr.send(JSON.stringify(product));
        });
    </script>
</body>

</html>