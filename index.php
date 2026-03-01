<?php
include "fungsi.php";

$gaji = "";
$bonus = "";
$total = "";

if (isset($_POST['hitung'])) {
    $gaji = $_POST['gaji'];
    $bonus = $_POST['bonus'];

    $total = hitungGaji($gaji, $bonus);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Hitung Gaji</title>
</head>
<body style="background-color:#e6e6e6; padding:20px; font-family:Arial;">

    <h2>Form Hitung Gaji</h2>

    <form method="POST">
        <label>Gaji:</label><br>
        <input type="number" step="0.01" name="gaji"
                value="<?php echo $gaji; ?>" required><br><br>

        <label>Bonus:</label><br>
        <input type="number" step="0.01" name="bonus"
                value="<?php echo $bonus; ?>" required><br><br>

        <button type="submit" name="hitung">Hitung</button>
    </form>

    <h3>Hasil</h3>

    <?php
    if ($total !== "") {
        echo "Total gaji = " . number_format($total, 2);
    }
    ?>

</body>
</html>