<?php
// Use the model instead of direct database connection
require_once 'model.php';

// Get customers from the model
$result = getCustomers();

if ($result->num_rows > 0) {
    // Display data with XSS protection
    ?>
    <table>
        <thead>
        <tr>
            <th>Name</th>
            <th>Surname</th>
            <th>Age</th>
            <th>Phone Number</th>
        </tr>
        </thead>
        <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row["name"], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($row["surname"], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($row["age"], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($row["phone_number"], ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <?php
} else {
    echo "No results";
}

// Note: Connection is closed in model.php functions
?>