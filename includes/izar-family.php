<?php
// The Izar Connect family and Kutitap's spaces on izarconnect.com.
// Summarised from izarconnect.com (December 2026). Re-check before launch: their pages can change.
// 'color' is only a decorative stripe on each tile.

const IZAR_FAMILY = [
    [
        'name'  => 'Terraland Europe',
        'tag'   => 'Your Property, Our Priority',
        'text'  => 'A boutique advisory company rooted in the UK, with operations in the Philippines: it helps UK and European owners manage, maintain and buy property in the Philippines.',
        'url'   => 'https://izarconnect.com/terralandeurope/',
        'color' => '#34D399',
    ],
    [
        'name'  => 'Tinig UK',
        'tag'   => 'Untold stories of Filipinos in the UK',
        'text'  => 'A Community Interest Company that keeps telling the stories of the Filipino community in the UK, through its socials, resources and podcast.',
        'url'   => 'https://izarconnect.com/tiniguk/',
        'color' => '#F472B6',
    ],
    [
        'name'  => 'Kutitap Collective',
        'tag'   => 'That’s us!',
        'text'  => 'The family member for live streamers: we help creators grow, shine and get noticed.',
        'url'   => 'https://izarconnect.com/kutitap/',
        'color' => '#FFC93C',
    ],
    [
        'name'  => 'Joint Internship Program',
        'tag'   => '3 organisations, 1 internship',
        'text'  => 'A remote internship shared by Terraland Europe, Kutitap Collective and Tinig UK.',
        'url'   => 'https://izarconnect.com/jointinternship/',
        'color' => '#A799FF',
    ],
];

// What Kutitap runs, grouped our own way: Grow, Play, Meet, Shop.
// Facts (names, dates, places, links) were checked against izarconnect.com (December 2026);
// the wording is our own. Owner to approve before launch.
// 'id'    = anchor on kutitap-world.php (e.g. /kutitap-world.php#lakas-ng-lima)
// 'kind'  = short label on the channel tile; 'color' = the tile's screen colour
// 'more'  = longer text for kutitap-world.php; 'list' and 'facts' are optional extras there
// 'links' = [label, url] pairs shown as buttons on kutitap-world.php
const KUTITAP_SPACES = [
    [
        'id'    => 'house-of-gtk',
        'icon'  => '🎙️',
        'kind'  => 'Grow',
        'name'  => 'House of GTK',
        'text'  => 'Our streamer collective: coaching on your shows, group streams and a crew that cheers you on.',
        'more'  => 'House of GTK is where Kutitap streamers level up together. It’s run as a small non-profit collective, so the focus stays on the streamers, not on selling a service.',
        'list'  => [
            'Feedback on what you stream, from gaming to talk and talent shows',
            'Group streams organised with other GTK members',
            'Building on-cam confidence and keeping your chat engaged',
        ],
        'links' => [
            ['Facebook', 'https://www.facebook.com/houseofGTK'],
            ['Instagram', 'https://www.instagram.com/houseofGTK'],
            ['Kumu', 'https://kumu.live/gtk'],
        ],
        'color' => '#A799FF',
    ],
    [
        'id'    => 'lakas-ng-lima',
        'icon'  => '🎮',
        'kind'  => 'Play',
        'name'  => 'Lakas ng Lima',
        'text'  => 'Our Mobile Legends: Bang Bang tournament. Squad up with four friends and play for the title.',
        'more'  => '“Lakas ng lima” means “the strength of five”: one for every hero on a Mobile Legends team. It’s Kutitap’s way of bringing streamers, players and fans into the same arena.',
        'links' => [
            ['How to join', 'https://izarconnect.com/kutitap/lakasnglima/howtojoin/'],
            ['Mechanics', 'https://izarconnect.com/kutitap/lakasnglima/mechanics/'],
            ['Prizes', 'https://izarconnect.com/kutitap/lakasnglima/prizes/'],
            ['Winners', 'https://izarconnect.com/kutitap/lakasnglima/winners/'],
        ],
        'color' => '#34D399',
    ],
    [
        'id'    => 'weekend-palooza',
        'icon'  => '🎉',
        'kind'  => 'Meet',
        'name'  => 'Weekend Palooza',
        'text'  => 'Our weekend get-together: music, games and real-life time with fellow creators.',
        'more'  => 'Streaming can be a solo job. Palooza is the opposite: a few days off-screen with the Kutitap crew and friends, with performances and plenty of time to just hang out.',
        'facts' => [
            ['Last edition', 'Weekend Palooza 2025, 8–10 February 2025'],
            ['Where', 'A farm resort in Bamban, Tarlac'],
        ],
        'links' => [
            ['2025 agenda', 'https://izarconnect.com/kutitap/palooza/agenda/'],
        ],
        'color' => '#FFC93C',
    ],
    [
        'id'    => 'mother-tony',
        'icon'  => '🛍️',
        'kind'  => 'Shop',
        'name'  => 'Mother Tony’s Store',
        'text'  => 'Kutitap’s own online shop: everyday home and personal finds, sold with a smile.',
        'more'  => 'Mother Tony’s Store is Kutitap’s playful side business. Think everyday things for your home and for yourself, with a sense of humour in how they’re sold.',
        'links' => [
            ['Shop on Shopee', 'https://shopee.ph/mothertony'],
            ['Facebook', 'https://www.facebook.com/mothertony'],
        ],
        'color' => '#F472B6',
    ],
];
