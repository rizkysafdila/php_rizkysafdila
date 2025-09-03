<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOAL A-1</title>
</head>
<body>
    <?php
    
    if (isset($_POST['step1'])) {
        $rows = (int)$_POST['rows'];
        $cols = (int)$_POST['cols'];
        ?>
        <form method="post">
            <?php
            for ($i = 1; $i <= $rows; $i++) {
                for ($j = 1; $j <= $cols; $j++) {
                    echo "$i.$j: <input type='text' name='data[$i][$j]' /> ";
                }
                echo "<br/>";
            }
            ?>
            <input type="hidden" name="rows" value="<?= $rows ?>">
            <input type="hidden" name="cols" value="<?= $cols ?>">
            <input type="submit" name="step2" value="SUBMIT">
        </form>
        <?php
    }
    
    elseif (isset($_POST['step2'])) {
        $rows = (int)$_POST['rows'];
        $cols = (int)$_POST['cols'];
        $data = $_POST['data'];

        echo "<h3>Hasil Input:</h3>";
        echo "<div style='border:1px solid #000; padding:10px;'>";
        for ($i = 1; $i <= $rows; $i++) {
            for ($j = 1; $j <= $cols; $j++) {
                $val = htmlspecialchars($data[$i][$j] ?? '');
                echo "$i.$j : $val<br/>";
            }
        }
        echo "</div>";
    }
    
    else {
        ?>
        <form method="post">
            <label>Inputkan Jumlah Baris:</label>
            <input type="number" name="rows" required>
            <br/>
            <label>Inputkan Jumlah Kolom:</label>
            <input type="number" name="cols" required>
            <br/>
            <input type="submit" name="step1" value="SUBMIT">
        </form>
        <?php
    }
    ?>
</body>
</html>