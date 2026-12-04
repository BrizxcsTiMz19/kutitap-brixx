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
        'facts' => [['Type', 'Non-profit'], ['Live on', 'Kumu'], ['Runs', 'Lakas ng Lima']],
        'list' => [
            'Programme and content consulting: what to stream, and how to shape a show',
            'Smoother streams: set-up, sound and fewer glitches',
            'Personal growth: on-cam confidence and keeping your chat engaged',
        ],
        'links' => [
            ['Lakas ng Lima tournament', '/events.php#lakas-ng-lima'],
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
        'facts' => [['Format', 'Internships'], ['Style', 'Real projects, remote'], ['With', 'Izar Connect']],
        'list' => [
            'Learn by doing: you work on real projects, not practice tasks',
            'A supervisor guides you along the way',
            'You finish by presenting what you made',
        ],
        'links' => [
            ['Internship details', '/izar-connect.php'],
        ],
    ],
    [
        'id' => 'weekend-palooza', 'icon' => '🌴', 'kind' => 'Meet', 'color' => '#FFC93C',
        'name' => 'Weekend Palooza',
        'text' => 'A weekend away for creators and friends: performances, games and long dinners.',
        'more' => 'Streaming can be a solo job. Palooza is the opposite: a few days off-screen with the Kutitap crew and friends, with performances and plenty of time to just hang out.',
        'facts' => [['Editions', '2023 · 2025'], ['Last one', '8–10 Feb 2025'], ['Entry', 'By invitation']],
        'links' => [
            ['See the 2025 agenda', '/events.php#palooza'],
        ],
    ],
    [
        'id' => 'homing-heroes', 'icon' => '🏡', 'kind' => 'Care', 'color' => '#34D399',
        'name' => 'Homing Heroes Mission',
        'text' => 'Support beyond the screen: helping creators feel at home, on and off camera.',
        'more' => 'Behind every good stream is a creator who is doing okay. Homing Heroes is how we look after the person, not just the channel: a home base and a community to lean on.',
        'facts' => [['Focus', 'Support beyond the screen'], ['Status', 'Full details soon']],
        'links' => [
            ['Ask us about it', '/contact.php?topic=creator#contact-form'],
        ],
    ],
    [
        'id' => 'elite-media-mentors', 'icon' => '🌟', 'kind' => 'Mentor', 'color' => '#FB923C',
        'name' => 'Elite Media Mentors Guild',
        'text' => 'Mentoring that makes creators media-ready, and ready to lead others.',
        'more' => 'Experienced creators guiding newer ones. The Guild focuses on being media-ready (interviews, brand work, public speaking) and on growing into a leader for your own community.',
        'facts' => [['Focus', 'Media-ready creators'], ['Status', 'Full details soon']],
        'links' => [
            ['Ask about mentoring', '/contact.php?topic=creator#contact-form'],
        ],
    ],
    [
        'id' => 'mother-tony', 'icon' => '🛍️', 'kind' => 'Shop', 'color' => '#F472B6',
        'name' => 'Mother Tony’s Store',
        'text' => 'Kutitap’s own online shop: caps, shades, bags, shoes and other everyday finds.',
        'more' => 'Mother Tony’s Store is Kutitap’s playful side business, open since 2024. Think everyday things for yourself and your home, sold with a sense of humour.',
        'facts' => [['Since', '2024'], ['Open on', 'Shopee'], ['Coming to', 'Lazada · FB Marketplace']],
        'list' => [
            'Caps and sunglasses',
            'Bags and shoes',
            'Other everyday finds for you and your home',
        ],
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
        ['Register by', 'Until all slots are filled'],
        ['Hosted with', 'House of GTK'],
    ],
    // What the captain needs before registering
    'ready' => [
        'Five players and a team name (one sub is optional)',
        'Every player’s ML User ID and Server ID',
        'Every player’s Kumu username',
        'About five minutes for the captain to fill in the form',
    ],
    'payout' => 'Prize money is sent to the team captain’s account two days after the tournament ends. Only winning captains are asked for payout details.',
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
        ['Kumu level', 'Every player needs Kumu Mango Level 3 or higher. Players invited by the organisers, or with special circumstances, can be exempt.'],
        ['Follow the hosts', 'All players follow the hosts’ Kumu accounts before the first match.'],
        ['Chat off', 'In-game chat stays off. Trash talk by voice or chat during a match means instant disqualification.'],
        ['Lobbies', 'No lobby invites without the organisers’ OK.'],
        ['Disputes', 'A three-person committee settles disputes, and its decision is final.'],
        ['Last word', 'The organisers have the final say on anything the rules don’t cover.'],
    ],
    'links' => [
        ['How to join', 'https://izarconnect.com/kutitap/lakasnglima/howtojoin/'],
        ['Full mechanics', 'https://izarconnect.com/kutitap/lakasnglima/mechanics/'],
        ['Past winners', 'https://izarconnect.com/kutitap/lakasnglima/winners/'],
    ],
];

// ---------- Weekend Palooza: the creators' getaway ----------
const PALOOZA = [
    'facts' => [
        ['Editions', '2023 · 2025'],
        ['Last one', '8–10 Feb 2025'],
        ['Where', 'Bamban, Tarlac'],
        ['Entry', 'By invitation'],
        ['Dress code', 'Come as you are'],
    ],
    'venue' => 'Don Miguel Bonsai Farm and Private Resort, Bamban, Tarlac',
    // The 2025 programme, day by day: [time, what]
    'agenda' => [
        ['day' => 'Sat', 'date' => '8 Feb', 'title' => 'Arrive and warm up', 'items' => [
            ['3–5 PM', 'Pool party with a live DJ'],
            ['Evening', 'Lounge & Legends: Mobile Legends battles and an open stage'],
        ]],
        ['day' => 'Sun', 'date' => '9 Feb', 'title' => 'The big night', 'items' => [
            ['Until 2 PM', 'Dive In & Chill: a slow morning by the pool'],
            ['Evening', 'The 2025 Soirée, festival theme: singing, dance, spoken poetry and drag'],
        ]],
        ['day' => 'Mon', 'date' => '10 Feb', 'title' => 'Goodbyes', 'items' => [
            ['Morning', 'Cheers to New Beginnings: a farewell brunch'],
        ]],
    ],
    // What people perform on the open stage
    'acts' => ['🎤 Singing', '💃 Dance', '📜 Spoken poetry', '👠 Drag', '😂 Stand-up', '🎸 Instruments'],
];
