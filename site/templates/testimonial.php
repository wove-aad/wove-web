<?php
/** Testimonials have no page of their own: go to their client, or home. */
go($page->client()->toPage()?->url() ?? site()->url(), 302);
