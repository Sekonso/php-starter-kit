<?php
$message = html($error?->getMessage() ?? 'Aunothorized Access');

?>
<div class="container">
    <h2><?= $message ?></h2>
</div>