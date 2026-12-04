<?php
// Everything Kutitap offers, in one place: services, programmes and events.
// Used by the home page, About, Programmes (kutitap-world.php) and Events.
// Facts come from Kutitap's own pages (izarconnect.com/kutitap and the Kutitap sites);
// the wording is ours. Owner to approve before launch, and re-check dates and prizes.

// Where Kutitap is based (shown on Home, About and in the footer)
const KUTITAP_BASES = 'Manila & London';

// ---------- Services: shown as a "level up" path on the home page ----------
// lv = level number; each step builds on the one before.
const SERVICES = [
    ['lv' => 1, 'icon' => '🎬', 'title' => 'Find your look and voice',
     'text' => 'Content, personal branding and stream set-up for gamers, performers and talk hosts.'],
    ['lv' => 2, 'icon' => '🎓', 'title' => 'Train for the camera',
     'text' => 'Workshops on the tech side, going live with confidence and keeping your chat busy.'],
    ['lv' => 3, 'icon' => '🤝', 'title' => 'Get a manager in your corner',
     'text' => 'We represent our talents, help with deals and keep their schedule sane.'],
    ['lv' => 4, 'icon' => '🎉', 'title' => 'Step on stage',
     'text' => 'Tournaments, open stages and meet-ups where you can grow your community in real life.'],
    ['lv' => 5, 'icon' => '🏠', 'title' => 'Feel at home off-camera',
     'text' => 'Support beyond the screen: a home base and people to lean on when the stream ends.'],
];

// ---------- Programmes: the six names Kutitap works under ----------
// id    = anchor on kutitap-world.php; kind = label on the channel tile
// links = [label, url]; urls starting with "/" stay on this site
const KUTITAP_PROGRAMMES = [
    [
        'id' => 'alliance-de-gtk', 'icon' => '🎙️', 'kind' => 'Stream', 'color' => '#A799FF',
        'name' => 'Alliance de GTK',
        'text' => 'Our streamer collective, also called House of GTK: show feedback, group streams and a crew that cheers you on.',
        'more' => 'Alliance de GTK, or House of GTK, is where Kutitap streamers level up together. It runs as a small non-profit collective, so the focus stays on the streamers.',
        'list' => [
            'Feedback on what you stream, from gaming to talk and talent shows',
            'Group streams organised with other GTK members',
            'Building on-cam confidence and keeping your chat engaged',
        ],
        'links' => [
            ['Facebook', 'https://www.facebook.com/houseofGTK'],
            ['Instagram', 'https://www.instagram.com/houseofGTK'],
            ['Kumu', 'https://kumu.live/gtk'],
        ],
    ],
    [
        'id' => 'izar-connect-institute', 'icon' => '🧭', 'kind' => 'Learn', 'color' => '#38BDF8',
        'name' => 'Izar Connect Institute',
        'text' => 'Internships and training run with Izar Connect: real projects, done remotely.',
        'more' => 'Our learning arm. Together with Izar Connect we run a remote joint internship where students work on real projects in marketing, websites, design, e-commerce and more.',
        'links' => [
            ['Internship details', '/izar-connect.php'],
        ],
    ],
    [
        'id' => 'weekend-palooza', 'icon' => '🌴', 'kind' => 'Meet', 'color' => '#FFC93C',
        'name' => 'Weekend Palooza',
        'text' => 'A weekend away for creators and friends: performances, games and long dinners.',
        'more' => 'Streaming can be a solo job. Palooza is the opposite: a few days off-screen with the Kutitap crew and friends, with performances and plenty of time to just hang out.',
        'links' => [
            ['See Palooza on Events', '/events.php#palooza'],
        ],
    ],
    [
        'id' => 'homing-heroes', 'icon' => '🏡', 'kind' => 'Care', 'color' => '#34D399',
        'name' => 'Homing Heroes Mission',
        'text' => 'Support beyond the screen: helping creators feel at home, on and off camera.',
        'more' => 'Behind every good stream is a creator who is doing okay. Homing Heroes is how we look after the person, not just the channel: a home base and a community to lean on.',
        'links' => [
            ['Ask us about it', '/contact.php?topic=creator#contact-form'],
        ],
    ],
    [
        'id' => 'elite-media-mentors', 'icon' => '🌟', 'kind' => 'Mentor', 'color' => '#FB923C',
        'name' => 'Elite Media Mentors Guild',
        'text' => 'Mentoring that makes creators media-ready, and ready to lead others.',
        'more' => 'Experienced creators guiding newer ones. The Guild focuses on being media-ready (interviews, brand work, public speaking) and on growing into a leader for your own community.',
        'links' => [
            ['Ask about mentoring', '/contact.php?topic=creator#contact-form'],
        ],
    ],
    [
        'id' => 'mother-tony', 'icon' => '🛍️', 'kind' => 'Shop', 'color' => '#F472B6',
        'name' => 'Mother Tony’s Store',
        'text' => 'Kutitap’s own online shop: everyday home and personal finds, sold with a smile.',
        'more' => 'Mother Tony’s Store is Kutitap’s playful side business. Think everyday things for your home and for yourself, sold with a sense of humour.',
        'links' => [
            ['Shop on Shopee', 'https://shopee.ph/mothertony'],
            ['Facebook', 'https://www.facebook.com/mothertony'],
        ],
    ],
];

// ---------- Lakas ng Lima: Kutitap's Mobile Legends tournament ----------
const LAKAS_NG_LIMA = [
    'facts' => [
        ['Game', 'Mobile Legends: Bang Bang'],
        ['Format', 'Online, teams of five (plus one sub)'],
        ['Slots', '16 teams'],
        ['Dates', 'Next season: to be announced'],
    ],
    // How to join, in our words
    'steps' => [
        ['Build your squad', 'Five players and a team name. You can add one substitute.'],
        ['Follow the hosts', 'Follow Kutitap and House of GTK on Kumu, Facebook and Instagram.'],
        ['Captain signs up', 'One registration per team, with every player’s ML User ID, Server ID and Kumu name.'],
        ['Get the green light', 'The organisers check your details and message your captain to confirm.'],
    ],
    // Prize per team, in pesos
    'prizes' => [
        ['place' => 1, 'label' => 'Champions', 'amount' => '₱3,000', 'note' => '₱600 per player'],
        ['place' => 2, 'label' => '2nd place', 'amount' => '₱1,500', 'note' => '₱300 per player'],
        ['place' => 3, 'label' => '3rd place', 'amount' => '₱375',   'note' => 'per team'],
        ['place' => 4, 'label' => '4th place', 'amount' => '₱350',   'note' => 'per team'],
    ],
    // House rules, short version
    'rules' => [
        'A minimum Kumu level applies; invited players can be exempt.',
        'Play clean: no trash talk in the in-game chat.',
        'No lobby invites without the organisers’ OK.',
        'Disputes go to the organisers’ committee, and its decision is final.',
        'Prize money goes to the team captain after the tournament.',
    ],
    'links' => [
        ['How to join', 'https://izarconnect.com/kutitap/lakasnglima/howtojoin/'],
        ['Full mechanics', 'https://izarconnect.com/kutitap/lakasnglima/mechanics/'],
        ['Past winners', 'https://izarconnect.com/kutitap/lakasnglima/winners/'],
    ],
];
