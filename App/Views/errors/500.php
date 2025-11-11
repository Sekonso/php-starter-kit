<?php

$dev_mode = $_ENV['APP_DEVELOPMENT'];

if ($dev_mode == 'DEV') {
    $message = html($error->getMessage());
    $file = html($error->getFile());
    $line = html($error->getLine());
    $trace = html($error->getTraceAsString());
}

?>

<div class="container">
    <h1>500 - Internal Server Error</h1>

    <?php if ($dev_mode === 'DEV'): ?>
        <p><strong>Message:</strong> <?= $message ?></p>
        <p><strong>File:</strong> <?= $file ?></p>
        <p><strong>Line:</strong> <?= $line ?></p>

        <div class="trace">
            <strong>Stack Trace:</strong>
            <pre><?= $trace ?></pre>
        </div>
    <?php endif; ?>
</div>