<?php
declare(strict_types=1);

/**
 * ITCS333 A4 starter — contact form.
 * Requirements (see README rubric):
 *   - GET: render the form
 *   - POST: validate name (required, 2-60 chars), email (valid), message (required, 10-1000 chars)
 *   - invalid POST: re-render with inline errors + repopulated fields (200)
 *   - valid POST: redirect (302/303) to a success page (PRG)
 *   - escape all output with htmlspecialchars
 */

require_once __DIR__ . '/../src/validate.php';

$errors = [];

$name = '';
$email = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Validate name
    if (!validate_required($name)) {
        $errors['name'] = 'Name is required';
    } elseif (!validate_length($name, 2, 60)) {
        $errors['name'] = 'Name must be between 2 and 60 characters';
    }

    // Validate email
    if (!validate_email($email)) {
        $errors['email'] = 'Please enter a valid email';
    }

    // Validate message
    if (!validate_required($message)) {
        $errors['message'] = 'Message is required';
    } elseif (!validate_length($message, 10, 1000)) {
        $errors['message'] = 'Message must be between 10 and 1000 characters';
    }

    // PRG Pattern
    if (empty($errors)) {
        header('Location: index.php?success=1', true, 303);
        exit;
    }
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Contact Us</title>

    <style>
        .error {
            color: red;
        }
    </style>
</head>
<body>

<h1>Contact Us</h1>

<?php if (isset($_GET['success'])): ?>
    <p>Message sent successfully!</p>
<?php endif; ?>

<form method="post" action="index.php">

    <label>
        Name
        <input type="text" name="name" value="<?= e($name) ?>">
    </label>

    <?php if (isset($errors['name'])): ?>
        <div class="error"><?= e($errors['name']) ?></div>
    <?php endif; ?>

    <br>

    <label>
        Email
        <input type="email" name="email" value="<?= e($email) ?>">
    </label>

    <?php if (isset($errors['email'])): ?>
        <div class="error"><?= e($errors['email']) ?></div>
    <?php endif; ?>

    <br>

    <label>
        Message
        <textarea name="message"><?= e($message) ?></textarea>
    </label>

    <?php if (isset($errors['message'])): ?>
        <div class="error"><?= e($errors['message']) ?></div>
    <?php endif; ?>

    <br>

    <button type="submit">Send</button>

</form>

</body>
</html>