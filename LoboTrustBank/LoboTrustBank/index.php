<?php
include 'classes/Account.php';
include 'classes/Customer.php';

$accounts = [];

$accounts[] = new Account("100234567", "Savings", 15000);
$accounts[] = new Account("100987654", "Checking", -2500);
$accounts[] = new Account("101112223", "Business", 50000);
$accounts[] = new Account("101334455", "Emergency Fund", 0);

$customer = new Customer("Dwayne Lobo", $accounts);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Lobo Trust Bank</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="bank-card">
    <h1>Lobo Trust Bank</h1>
    <h2>Customer: <?php echo $customer->name; ?></h2>

    <table>
        <tr>
            <th>Account Number</th>
            <th>Type</th>
            <th>Balance</th>
        </tr>

        <?php foreach ($customer->accounts as $account): ?>
            <tr>
                <td><?php echo $account->accountNumber; ?></td>
                <td><?php echo $account->accountType; ?></td>
                <td class="<?php echo $account->getBalanceStatus(); ?>">
                    ₱<?php echo number_format($account->balance, 2); ?>
                </td>
            </tr>
        <?php endforeach; ?>

    </table>
</div>

</body>
</html>