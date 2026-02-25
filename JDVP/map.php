<?php
$conn = new mysqli(hostname: "localhost", username: "root", password: "", database: "map");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$search = "";
if (isset($_GET['search'])) {
    $search = $_GET["search"];
}

if ($search != "") {
    $stmt = $conn->prepare("SELECT * FROM countries WHERE name LIKE ?");
    $like = "%" . $search . "%";
    $stmt->bind_param("s", $like);
    $stmt->execute();
    $result = $stmt->get_result();
}
else {
    $result = $conn->query("SELECT * FROM countries");
}

$countries = [];
while ($row = $result->fetch_assoc()) {
    $countries[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        * {
            margin: 0;
            padding: 0;
        }
        body {
            margin: 0;
            background-color: #f0f0f0;
        }
        .parent {
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .nav {
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.5);
            border-radius: 0  0 10px 10px;
            text-align: center;
            padding: 20px;
        }
        .nav input {
            width: 300px;
            padding: 8px;
            border-radius: 8px;
            border: 1px solid rgb(233, 230, 230);
            transition: border-color 0.2s ease-in-out;
        }
        .nav input:hover {
            border-color: rgb(177, 176, 176); 
        }
        .nav input:focus {
            border-color: rgb(177, 176, 176);
            outline: none;
        }
        .nav button {
            padding: 8px 16px;
            border-radius: 8px;
            border: none;
            background-color: #007BFF;
            color: white;
            cursor: pointer;
            margin-left: 2%;
            transition: background-color 0.2s ease-in-out;
        }
        .nav button:hover {
            background-color: #0056b3;
        }

        .container {
            width: 900px;
            margin: 40px;
            background: white;
            padding: 20px;
            border: 1px solid black;
            position: relative;
            border-radius: 20px;
        }
        .content {
            overflow: hidden;
            position: relative;
            width: 100%;
        }
        .slides {
            display: flex;
            transition: transform 0.5s ease-in-out;
            width: 100%;
        }
        .slide {
            min-width: 100%;
            text-align: center;
        }
        .slide img {
            width: 100%;
            max-width: 400px;
            height: auto;
            border: 2px solid #333;
        }
        .country-info {
            margin-top: 10px;
            font-size: 20px;
            text-align: center;
            padding: 15px;
            width: 400px;
            margin: 0 auto;
        }
        .nav-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            font-size: 40px;
            color: white;
            padding: 5px;
            background: rgba(0, 0, 0, 0.5);
            cursor: pointer;
            user-select: none;
        }
        .prev {
            left: 10px;
        }
        .next {
            right: 10px;
        }
        .country-info b {
            display: block;
            font-size: 24px;
            margin-bottom: 5px;
        }
        .country-info span {
            display: block;
            font-size: 18px;
            color: #555;
        }
    </style>
</head>
<body>
    <main>
        <section>
            <div class="nav">
                <form method="GET">
                    <input type="search" placeholder="Search" name="search" value="<?= htmlspecialchars($search)?>">
                    <button>Search</button>
                </form>
            </div>
        <div class="parent">
            <div class="container">
                <?php if (count($countries) > 0): ?>
                
                <div class="content">
                    <div class="slides" id="slides">
                        <?php foreach ($countries as $country): ?>
                            <div class="slide">
                               <img style="border-radius:20px;" src="img/<?= $country['img'] ?>">
                               <div class="country-info">
                                    <b><?= $country['name'] ?></b> 
                                    <span><?= $country['capital'] ?></span>
                               </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="nav-btn prev" onclick="moveSlide(-1)"> &#10094;</div>
                    <div class="nav-btn next" onclick="moveSlide(1)"> &#10095;</div>
                </div>

                <?php  else: ?>
                    <h2 style="text-align: center;"> No Country Found</h2>
                <?php endif; ?>
            </div>
        </div>
        </section>
    </main>
    <script>
        let index = 0;

        function moveSlide(step) {
            const slides = document.getElementById("slides");
            const totalSlides = document.querySelectorAll(".slide").length;

            index += step;

            if (index < 0) index = totalSlides - 1;
            if (index >= totalSlides) index = 0;

            slides.style.transform = 'translateX(' + (-index * 100) + '%)';
            }
    </script>

</body>
</html>