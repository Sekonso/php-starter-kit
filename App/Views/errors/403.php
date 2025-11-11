<?php
$message = html($error?->getMessage() ?? 'Forbidden Access');

?>
<div class="container">
    <h2><?= $message ?></h2>
</div>