<nav>
    <a href="index.php">Dashboard</a> |

    <a href="customers.php">Customers</a> |

    <a href="computers.php">Computers</a> |

    <a href="transactions.php">Transactions</a>

    <?php if (strpos($_SERVER['SCRIPT_NAME'], '/admin/') === false): ?>
        | <a href="history.php">History</a>
    <?php endif; ?>

    | <a href="<?= BASE_URL ?>/auth/signout.php">Sign Out</a>

</nav>
<hr>