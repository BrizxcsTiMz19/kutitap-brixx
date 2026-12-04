<?php
// Old address: the Services page was replaced by About Us (how Kutitap helps streamers).
// A permanent (301) redirect keeps old links and search results working.
header('Location: /about.php#how-we-help', true, 301);
exit;
