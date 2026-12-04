<?php
// Old address: the Services page was replaced by the "Level up" section on the home page.
// A permanent (301) redirect keeps old links and search results working.
header('Location: /#level-up', true, 301);
exit;
