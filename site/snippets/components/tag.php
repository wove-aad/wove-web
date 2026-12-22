<?php
/** Tag. Options: label, service ('labs' | 'strategy' | 'brand' | 'digital' | null). */
$service = $service ?? null;
?>
<span class="tag<?= $service ? ' tag--' . $service : '' ?>"><?= html($label ?? ucfirst((string) $service)) ?></span>
