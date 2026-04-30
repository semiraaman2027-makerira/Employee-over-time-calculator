<?php
session_start();
require 'functions.php';

if (!isset($_SESSION['employees'])) {
    $_SESSION['employees'] = [];
}

// ADD EMPLOYEE
if (isset($_POST['add_employee'])) {
    $name = $_POST['name'];
    $wage = (float)$_POST['wage'];
    $hours = (int)$_POST['hours'];

    if ($wage >= 10 && $hours >= 0 && $hours <= 60) {
        $_SESSION['employees'][] = [
            'name' => $name,
            'hourly_wage' => $wage,
            'regular_hours' => $hours,
            'overtime_logs' => []
        ];
    }
}

// ADD OVERTIME
if (isset($_POST['add_overtime'])) {
    $index = $_POST['employee_index'];
    $ot = (int)$_POST['overtime'];

    if ($ot >= 0 && $ot <= 20) {
        $_SESSION['employees'][$index]['overtime_logs'][] = $ot;
    }
}

// RESET
if (isset($_POST['reset'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}

$employees = $_SESSION['employees'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee Overtime Tracker</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<h1><i class="fa-solid fa-clock"></i> Employee Overtime Tracker</h1>

<div class="container">

<!-- ADD EMPLOYEE -->
<div class="card">
<h3><i class="fa-solid fa-user-plus"></i> Add Employee</h3>
<form method="POST">
<input type="text" name="name" placeholder="Full Name" required>
<input type="number" name="wage" placeholder="Hourly Wage ($)" required>
<input type="number" name="hours" placeholder="Regular Hours (0-60)" required>
<button name="add_employee"><i class="fa-solid fa-plus"></i> Add Employee</button>
</form>
</div>

<!-- LOG OVERTIME -->
<div class="card">
<h3><i class="fa-solid fa-clock"></i> Log Overtime</h3>
<form method="POST">
<select name="employee_index">
<?php foreach ($employees as $i => $emp): ?>
<option value="<?= $i ?>"><?= $emp['name'] ?></option>
<?php endforeach; ?>
</select>
<input type="number" name="overtime" placeholder="Overtime Hours (0-20)" required>
<button name="add_overtime">Add Overtime</button>
</form>
</div>

<!-- ACTIONS -->
<div class="card">
<h3><i class="fa-solid fa-gear"></i> Actions</h3>
<form method="POST">
<button name="reset" class="danger">Reset All Data</button>
</form>
</div>

</div>

<!-- STATS -->
<div class="stats">
<div>Total Employees: <?= count($employees) ?></div>
<div>Top Employee: <?= getTopEmployee($employees) ?></div>
<div>Avg OT Pay: $<?= number_format(getAverageOvertime($employees),2) ?></div>
<div>Total Payout: $<?= number_format(getTotalPayout($employees),2) ?></div>
</div>

<!-- TABLE -->
<h2>Employee Summary</h2>
<table>
<tr>
<th>Name</th>
<th>Regular Hours</th>
<th>Hourly Wage</th>
<th>Total OT Hours</th>
<th>OT Pay</th>
<th>Total Wage</th>
</tr>

<?php foreach ($employees as $emp): ?>
<tr>
<td><?= $emp['name'] ?></td>
<td><?= $emp['regular_hours'] ?></td>
<td>$<?= $emp['hourly_wage'] ?></td>
<td><?= array_sum($emp['overtime_logs']) ?></td>
<td>$<?= calculateOvertimePay($emp) ?></td>
<td>$<?= calculateTotalWage($emp) ?></td>
</tr>
<?php endforeach; ?>

</table>

</body>
</html>