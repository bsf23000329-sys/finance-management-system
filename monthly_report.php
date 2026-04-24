<?php
ob_start();

include('includes.php');
include('db.php');

require __DIR__ . '/vendor/autoload.php';
use Dompdf\Dompdf;

/* =========================
   DEFAULT FILTER FIRST
========================= */
$month = date('m');
$year = date('Y');

if (isset($_POST['month']) && isset($_POST['year']) && !isset($_POST['export_pdf'])) {
    $month = $_POST['month'];
    $year = $_POST['year'];
}

/* =========================
   PDF EXPORT (FIXED)
========================= */
if (isset($_POST['export_pdf'])) {

    $month = $_POST['month'];
    $year = $_POST['year'];

    // Income
    $income_query = "SELECT SUM(amount) AS total_income 
                     FROM income 
                     WHERE MONTH(income_date)=? AND YEAR(income_date)=?";
    $stmt = $conn->prepare($income_query);
    $stmt->bind_param("ii", $month, $year);
    $stmt->execute();
    $income = $stmt->get_result()->fetch_assoc()['total_income'] ?? 0;

    // Expense
    $expense_query = "SELECT SUM(amount) AS total_expenses 
                      FROM expenses 
                      WHERE MONTH(date)=? AND YEAR(date)=?";
    $stmt2 = $conn->prepare($expense_query);
    $stmt2->bind_param("ii", $month, $year);
    $stmt2->execute();
    $expense = $stmt2->get_result()->fetch_assoc()['total_expenses'] ?? 0;

    $savings = $income - $expense;

    $dompdf = new Dompdf();

    $html = "
    <h2 style='text-align:center;'>Monthly Financial Report</h2>
    <hr>
    <p><b>Month:</b> $month</p>
    <p><b>Year:</b> $year</p>
    <p><b>Total Income:</b> $income</p>
    <p><b>Total Expenses:</b> $expense</p>
    <p><b>Savings:</b> $savings</p>
    ";

    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    if (ob_get_length()) {
        ob_end_clean();
    }

    $dompdf->stream("monthly_report.pdf", ["Attachment" => 1]);
    exit;
}

/* =========================
   INCOME (NORMAL VIEW)
========================= */
$income_query = "SELECT SUM(amount) AS total_income 
                 FROM income 
                 WHERE MONTH(income_date)=? AND YEAR(income_date)=?";
$stmt = $conn->prepare($income_query);
$stmt->bind_param("ii", $month, $year);
$stmt->execute();
$total_income = $stmt->get_result()->fetch_assoc()['total_income'] ?? 0;

/* =========================
   EXPENSE
========================= */
$expense_query = "SELECT SUM(amount) AS total_expenses 
                  FROM expenses 
                  WHERE MONTH(date)=? AND YEAR(date)=?";
$stmt = $conn->prepare($expense_query);
$stmt->bind_param("ii", $month, $year);
$stmt->execute();
$total_expenses = $stmt->get_result()->fetch_assoc()['total_expenses'] ?? 0;

$savings = $total_income - $total_expenses;
?>

<!-- =========================
     UI START (NO CHANGE DESIGN)
========================= -->

<div class="col-md-10 p-4">
<div class="container mt-4">

<div class="card shadow-lg p-4">

    <h2 class="text-center text-primary mb-4">
        Monthly Financial Report
    </h2>

    <!-- FILTER -->
    <form method="POST" class="row g-3 mb-4 justify-content-center">

        <div class="col-md-3">
            <select name="month" class="form-select">
                <?php
                for ($m = 1; $m <= 12; $m++) {
                    $selected = ($m == $month) ? 'selected' : '';
                    echo "<option value='$m' $selected>" . date('F', mktime(0,0,0,$m,1)) . "</option>";
                }
                ?>
            </select>
        </div>

        <div class="col-md-3">
            <select name="year" class="form-select">
                <?php
                for ($y = 2022; $y <= date('Y'); $y++) {
                    $selected = ($y == $year) ? 'selected' : '';
                    echo "<option value='$y' $selected>$y</option>";
                }
                ?>
            </select>
        </div>

        <div class="col-md-2">
            <button type="submit" class="btn btn-success w-100">
                Generate
            </button>
        </div>

        <div class="col-md-2">
            <button type="submit" name="export_pdf" class="btn btn-danger w-100">
                Export PDF
            </button>
        </div>

    </form>

    <!-- CARDS -->
    <div class="row text-center">

        <div class="col-md-4 mb-3">
            <div class="card bg-success text-white shadow">
                <div class="card-body">
                    <h5>Total Income</h5>
                    <h3>$<?= number_format($total_income,2) ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card bg-danger text-white shadow">
                <div class="card-body">
                    <h5>Total Expenses</h5>
                    <h3>$<?= number_format($total_expenses,2) ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card bg-info text-white shadow">
                <div class="card-body">
                    <h5>Savings</h5>
                    <h3>$<?= number_format($savings,2) ?></h3>
                </div>
            </div>
        </div>

    </div>

</div>
</div>
</div>

<!-- FOOTER -->
<footer>
  <p>&copy; 2025 Personal Finance Management</p>
</footer>