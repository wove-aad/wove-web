<?php
/** Announcements have no page of their own: go to their link, or home. */
go($page->link()->or(site()->url())->value(), 302);
