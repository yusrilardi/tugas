<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Payroll Service</title>
    <link rel="stylesheet" href="styless/styles.css"> 
</head>
<body>

<div class="container">
    <h2>Payroll Service</h2>

    <form method="POST" class="form-box">
        <label>Gaji Pokok:</label>
        <input type="number" name="gaji_pokok" placeholder="Masukkan gaji..." required>

        <label>Performance Rating (Bonus):</label>
        <select name="bonus">
            <option value="0.1">10%</option>
            <option value="0.2">20%</option>
            <option value="0.3">30%</option>
        </select>

        <button type="submit">Hitung</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $gaji = $_POST["gaji_pokok"];
        $bonus_rate = $_POST["bonus"];

        $pajak = $gaji * 0.10;
        $bpjs = $gaji * 0.05;
        $bonus = $gaji * $bonus_rate;

        $gaji_bersih = $gaji - $pajak - $bpjs + $bonus;
    ?>

    <table class="tabel-payroll">
        <tr>
            <th>Keterangan</th>
            <th>Jumlah</th>
        </tr>
        <tr>
            <td>Gaji Pokok</td>
            <td>Rp <?= number_format($gaji, 0, ',', '.') ?></td>
        </tr>
        <tr>
            <td>Pajak 10%</td>
            <td>Rp <?= number_format($pajak, 0, ',', '.') ?></td>
        </tr>
        <tr>
            <td>BPJS 5%</td>
            <td>Rp <?= number_format($bpjs, 0, ',', '.') ?></td>
        </tr>
        <tr>
            <td>Bonus</td>
            <td>Rp <?= number_format($bonus, 0, ',', '.') ?></td>
        </tr>
        <tr class="total-row">
            <td><b>Gaji Bersih</b></td>
            <td><b>Rp <?= number_format($gaji_bersih, 0, ',', '.') ?></b></td>
        </tr>
    </table>

    <?php } ?>

</div>

</body>
</html>