<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results</title>

    <style>
        table {
            border-collapse: collapse;
            width: 80%;
        }

        th, td {
            border: 1px solid black;
            padding: 5px;
            text-align: left;
        }

        th {
            background-color: #eeeeee;
        }
    </style>
</head>

<body>

    <h1>Search Results</h1>

    <?php

    require_once("settings.php");

    $conn = mysqli_connect($host, $user, $pwd, $sql_db);

    if (!$conn) {
        die("<p>Database connection failed.</p>");
    }

    if (isset($_GET['model']) && $_GET['model'] != "") {

        $model = mysqli_real_escape_string($conn, $_GET['model']);

        $sql = "SELECT * FROM cars WHERE model LIKE '%$model%'";

        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {

            echo "<table>";

            echo "<tr>";
            echo "<th>ID</th>";
            echo "<th>Make</th>";
            echo "<th>Model</th>";
            echo "<th>Price</th>";
            echo "<th>Year</th>";
            echo "</tr>";

            while ($row = mysqli_fetch_assoc($result)) {

                echo "<tr>";

                echo "<td>" . $row['car_id'] . "</td>";
                echo "<td>" . $row['make'] . "</td>";
                echo "<td>" . $row['model'] . "</td>";
                echo "<td>" . $row['price'] . "</td>";
                echo "<td>" . $row['yom'] . "</td>";

                echo "</tr>";
            }

            echo "</table>";

        } else {

            echo "<p>No matching cars found.</p>";
        }

    } else {

        echo "<p>Please enter a model to search.</p>";
    }

    mysqli_close($conn);

    ?>

    <p><a href="search_form.php">Back to Search</a></p>

</body>
</html>