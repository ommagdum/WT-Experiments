<!DOCTYPE html>
<html>
<head>
    <title>Matrix Addition</title>
    <style>
        table {
            border-collapse: collapse;
            margin: 10px 0;
        }
        td, th {
            border: 1px solid #000;
            padding: 5px 10px;
            text-align: center;
        }
        input[type="number"] {
            width: 50px;
        }
    </style>
</head>

<body>
    <h2>Matrix Addition Web Application</h2>

    <form method="post">
        <label>Number of Rows: </label>
        <input type="number" name="rows" required>
        <br><br>
        <label>Number of Columns: </label>
        <input type="number" name="cols" required>
        <br><br>
        <input type="submit" name="submitSize" value="Submit">
    </form>

    <?php
    if (isset($_POST['submitSize'])) {
        $rows = $_POST['rows'];
        $cols = $_POST['cols'];

        echo '<form method="post">';
        echo '<input type="hidden" name="rows" value="' . $rows . '">';
        echo '<input type="hidden" name="cols" value="' . $cols . '">';

        echo '<h3>Matrix A:</h3>';
        echo '<table>';
        for ($i = 0; $i < $rows; $i++) {
            echo '<tr>';
            for ($j = 0; $j < $cols; $j++) {
                echo '<td><input type="number" name="matrixA[' . $i . '][' . $j . ']" required></td>';
            }
            echo '</tr>';
        }
        echo '</table>';

        echo '<h3>Matrix B:</h3>';
        echo '<table>';
        for ($i = 0; $i < $rows; $i++) {
            echo '<tr>';
            for ($j = 0; $j < $cols; $j++) {
                echo '<td><input type="number" name="matrixB[' . $i . '][' . $j . ']" required></td>';
            }
            echo '</tr>';
        }
        echo '</table>';

        echo '<input type="submit" name="addMatrices" value="Add Matrices">';
        echo '</form>';
    }

    if (isset($_POST['addMatrices'])) {
        $rows = $_POST['rows'];
        $cols = $_POST['cols'];
        $matrixA = $_POST['matrixA'];
        $matrixB = $_POST['matrixB'];
        $result = [];

        for ($i = 0; $i < $rows; $i++) {
            for ($j = 0; $j < $cols; $j++) {
                $result[$i][$j] = $matrixA[$i][$j] + $matrixB[$i][$j];
            }
        }

        echo '<h3>Resultant Matrix (A + B):</h3>';
        echo '<table>';
        for ($i = 0; $i < $rows; $i++) {
            echo '<tr>';
            for ($j = 0; $j < $cols; $j++) {
                echo '<td>' . $result[$i][$j] . '</td>';
            }
            echo '</tr>';
        }
        echo '</table>';
    }
    ?>
</body>
</html>
