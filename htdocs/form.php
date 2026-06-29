<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Management System</title>
    <link rel="stylesheet" href="style.css" type="text/css" />
</head>
<body>
    <div class="container">
        <h1>Customer Management</h1>
        
        <!-- Success message -->
        <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
            <div class="alert alert-success">
                Customer added successfully!
            </div>
        <?php endif; ?>

        <!-- Error messages -->
        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <strong>Error:</strong> Please fix the following issues:
                <ul>
                    <?php foreach ($errors as $field => $error): ?>
                        <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="index.php" method="post">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
            
            <div class="form-group">
                <label for="name">Name:*</label>
                <input type="text" id="name" name="name" 
                       value="<?php echo htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                       required
                       maxlength="100"
                       pattern="[a-zA-Z\s\-\'\.]+">
                <?php if (!empty($errors['name'])): ?>
                    <span class="error-message"><?php echo htmlspecialchars($errors['name'], ENT_QUOTES, 'UTF-8'); ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="surname">Surname:*</label>
                <input type="text" id="surname" name="surname" 
                       value="<?php echo htmlspecialchars($_POST['surname'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                       required
                       maxlength="100"
                       pattern="[a-zA-Z\s\-\'\.]+">
                <?php if (!empty($errors['surname'])): ?>
                    <span class="error-message"><?php echo htmlspecialchars($errors['surname'], ENT_QUOTES, 'UTF-8'); ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="age">Age:*</label>
                <input type="number" id="age" name="age" 
                       value="<?php echo htmlspecialchars($_POST['age'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                       required
                       min="0"
                       max="120"
                       step="1">
                <?php if (!empty($errors['age'])): ?>
                    <span class="error-message"><?php echo htmlspecialchars($errors['age'], ENT_QUOTES, 'UTF-8'); ?></span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="phone_number">Phone Number:*</label>
                <input type="tel" id="phone_number" name="phone_number" 
                       value="<?php echo htmlspecialchars($_POST['phone_number'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                       required
                       maxlength="20"
                       pattern="[0-9\s\-\(\)\+]+">
                <?php if (!empty($errors['phone_number'])): ?>
                    <span class="error-message"><?php echo htmlspecialchars($errors['phone_number'], ENT_QUOTES, 'UTF-8'); ?></span>
                <?php endif; ?>
            </div>

            <input type="submit" value="Add Customer">
        </form>
    </div>
</body>
</html>