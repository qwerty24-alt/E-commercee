<?php
include 'db.php';

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_img = $_POST['product_img'];
    $product_price = $_POST['product_price'];
    $product_stocks = $_POST['product_stocks'];
}

if(isset($_POST ['submit'])) {
    $sql = "INSERT INTO products (product_id, product_name, product_img, product_price, product_stocks)
            VALUES ('$product_id', '$product_name', '$product_img', '$product_price', '$product_stocks')";
    
    if($conn->query($sql) === TRUE) {
        echo "<script> alert ('New product added successfully'); window.location.href='admin.php'</script>";
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>

<html>
    <link rel="stylesheet" href="admin.css">
    <body>
            <div class="body">
            <form action="admin.php" method="post">
        
            <div class="search_bar">
            <label for="search" id="search"> Search By:</label>
                    <select name="search" id="searchBy" >
                        <option value="Select" disabled selected>Select</option>
                        <option value="product_id"> Product ID</option>
                        <option value="product_name"> Product Name</option>
                        <option value="product_price"> Price</option>
                        <option value="product_stocks"> Stocks</option>
                        <option value="product_img"> Image</option>
                    </select>
                    <input type="text" id="searchBar">
            </div>
            
                <div id="record">
                    <h2> PRODUCT REGISTRATION</h2>
                    <label>Product ID:</label>
                        <input type="number" name="product_id" id="product_id" required> <br>

                    <label>Product Name:</label>
                        <input type="text" name="product_name" id="product_name" required> <br>

                    <label id="imglabel">Product Image:</label><br>
                        <input type="file" name="product_img" id="product_img" required> <br>

                    <label>Price:</label>
                        <input type="number" name="product_price" id="product_price" required> <br> 

                    <label>Stocks:</label> <br>
                        <input type="number" name="product_stocks" id="product_stocks" required min="1"> <br> 

                    <input type="submit" name="submit" value="Submit" id="register"> <br>
                    <input type="submit" name="Update" value="Update" >
                    </form>
            </center>
                </div>
            <br>
            <table id="data">
                <thead>
                    <tr>
                        <th style="border-radius: 10px 0 0 0;"> Product ID</th>
                        <th> Product Name</th>
                        <th> Price</th>
                        <th> Stocks</th>
                        <th style="border-radius: 0 10px 0 0;"> Image</th>
                    </tr>
                </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM products";
                        $result = $conn->query($sql);  // Fixed: Use $conn instead of $con

                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo "
                                        <tr id='datatable'>
                                        <td>{$row['product_id']}</td>
                                        <td>{$row['product_name']}</td>
                                        <td>{$row['product_price']}</td>
                                        <td>{$row['product_stocks']}</td>
                                        <td>{$row['product_img']}</td>
                                        </tr>";               
                            }
                        } else {
                            echo "<tr><td colspan='5'> No records found</td></tr>";
                        }
                        ?>
                    </tbody>
            </table>
                    
            <script>
            document.addEventListener("DOMContentLoaded", function () {
                const searchBar = document.getElementById("searchBar");
                const searchBy = document.getElementById("searchBy");

                searchBar.addEventListener("input", filterTable); 
                searchBy.addEventListener("change", filterTable);
                
            function filterTable() {
                const term = searchBar.value.toLowerCase(); 
                const category = searchBy.value.toLowerCase();
                const rows = document.querySelectorAll("#data tbody tr");

                const columnIndex = getColumnIndex(category);

                rows.forEach(row => {
                    const cell = row.querySelector(`td:nth-child(${columnIndex})`);
                    if (cell && cell.textContent.toLowerCase().includes(term)) {
                        row.style.display = ""; 
                    } 
                    else {
                        row.style.display = "none"; 
                    }   
            });         
            }


            function getColumnIndex(columnName) {
                switch (columnName) {
                    case "product_id": return 1;
                    case "product_name": return 2;
                    case "product_price": return 3;
                    case "product_stocks": return 4;
                    case "product_img": return 5;
                    default: return 1;
                }
            }
            });



                fetch('fetch_product.php')  
                .then(response => response.json())
                .then(data => {
                    const tbody = document.querySelector("table tbody");
                    tbody.innerHTML = "";

                    data.forEach(product => {  
                        const row = document.createElement("tr");
                        row.innerHTML = `
                            <td>${product.product_id}</td>
                            <td>${product.product_name}</td>
                            <td>${product.product_price}</td>
                            <td>${product.product_stocks}</td>
                            <td>${product.product_img}</td>
                            `;
                        tbody.appendChild(row);
                    });
                })
                .catch(error => console.error("Error fetching data:", error));


                document.addEventListener("DOMContentLoaded", function () {
                    const rows = document.querySelectorAll("table tbody tr");

                    rows.forEach(row => {
                        row.addEventListener("click", function () {
                            const cells = row.querySelectorAll("td");

                            document.getElementById("product_id").value = cells[0].textContent;
                            document.getElementById("product_name").value = cells[1].textContent;
                            document.getElementById("product_price").value = cells[2].textContent;
                            document.getElementById("product_stocks").value = cells[3].textContent;

                             document.getElementById("product_img").style.display = "none";
                            document.getElementById("imglabel").style.display = "none";
                        }) 
                    })
                })
            </script>
            </div>
                </body>
</html>