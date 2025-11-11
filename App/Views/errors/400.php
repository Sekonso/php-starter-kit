<?php
$message = html($error?->getMessage() ?? 'Bad Request');

?>
<div class="container">
    <h2><?= $message ?></h2>
</div>