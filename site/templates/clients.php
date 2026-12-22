<?php
/** Clients are listed on the Work page. */
go(page('work')?->url() ?? site()->url(), 302);
