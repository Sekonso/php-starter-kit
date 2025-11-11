<?php
$message = html($error?->getMessage() ?? 'Page not Found');

?>
<div class="container">
    <h2><?= $message ?></h2>
</div>