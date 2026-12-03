<?php
/**
 * NBN – Nate By Nature · Site content
 * ---------------------------------------------------------------------------
 * Single source of truth for genres, the music library, equipment, services,
 * gallery and FAQs. Pages render from these arrays, and the music library data
 * is passed to JavaScript automatically (see includes/footer.php).
 *
 * IMPORTANT: The tracks below are SAMPLE CONTENT (fictional titles/artists)
 * until Nate supplies the real library. Equipment entries are generic categories
 * — do not add brands/models/specs without client approval.
 */

return [

/* ------------------------------------------------------------------------
   Genres + sub-genres (library tabs, filters and form dropdowns)
   ------------------------------------------------------------------------ */
'genres' => [
    ['id' => 'house',    'name' => 'House',    'index' => '01', 'image' => 'assets/images/genre-house.webp',    'tagline' => 'Warm grooves, deep basslines',
     'subgenres' => ['Deep House', 'Tech House', 'Progressive House', 'Afro House']],
    ['id' => 'techno',   'name' => 'Techno',   'index' => '02', 'image' => 'assets/images/genre-techno.webp',   'tagline' => 'Driving, hypnotic, after-dark',
     'subgenres' => ['Melodic Techno', 'Peak Time Techno', 'Minimal Techno', 'Industrial Techno']],
    ['id' => 'hip-hop',  'name' => 'Hip-Hop',  'index' => '03', 'image' => 'assets/images/genre-hiphop.webp',   'tagline' => 'Breaks, bars and bounce',
     'subgenres' => ['Old School Hip-Hop', 'Contemporary Hip-Hop', 'Rap']],
    ['id' => 'rnb',      'name' => 'R&B',      'index' => '04', 'image' => 'assets/images/genre-rnb.webp',      'tagline' => 'Smooth, soulful, late-night',
     'subgenres' => ['Classic R&B', 'Contemporary R&B', 'Neo-Soul']],
    ['id' => 'pop',      'name' => 'Pop',      'index' => '05', 'image' => 'assets/images/genre-pop.webp',      'tagline' => 'Big hooks, everyone sings',
     'subgenres' => ['Dance Pop', 'Indie Pop', 'Pop Anthems']],
    ['id' => 'edm',      'name' => 'EDM',      'index' => '06', 'image' => 'assets/images/genre-edm.webp',      'tagline' => 'Builds, drops, hands up',
     'subgenres' => ['Big Room', 'Electro House', 'Festival Anthems']],
    ['id' => 'classics', 'name' => 'Classics', 'index' => '07', 'image' => 'assets/images/genre-classics.webp', 'tagline' => 'Timeless floor-fillers',
     'subgenres' => ['Disco Classics', "'80s Hits", "'90s Throwbacks", 'Soul & Funk']],
    ['id' => 'dance',    'name' => 'Dance',    'index' => '08', 'image' => 'assets/images/genre-dance.webp',    'tagline' => 'Feel-good, non-stop energy',
     'subgenres' => ['Nu-Disco', 'UK Garage', 'Disco House', 'Commercial Dance']],
    ['id' => 'other',    'name' => 'Other',    'index' => '09', 'image' => 'assets/images/genre-other.webp',    'tagline' => 'Something different',
     'subgenres' => ['Latin', 'Reggae & Dancehall', 'Amapiano', 'Drum & Bass']],
],

/* ------------------------------------------------------------------------
   Music library — SAMPLE tracks (fictional). bpm only tempos the synthesised preview.
   ------------------------------------------------------------------------ */
'tracks' => [
    ['id' => 't01', 'title' => 'Midnight Tides',      'artist' => 'Coralline',            'genre' => 'house',    'subgenre' => 'Deep House',           'duration' => '6:12', 'bpm' => 120, 'cover' => 1],
    ['id' => 't02', 'title' => 'Low Sun District',    'artist' => 'Orrin Vale',           'genre' => 'house',    'subgenre' => 'Tech House',           'duration' => '5:48', 'bpm' => 125, 'cover' => 2],
    ['id' => 't03', 'title' => 'Elevation Theory',    'artist' => 'Kaya Lune',            'genre' => 'house',    'subgenre' => 'Progressive House',    'duration' => '7:05', 'bpm' => 124, 'cover' => 3],
    ['id' => 't04', 'title' => 'Drum of the Dunes',   'artist' => 'Sahel Echo',           'genre' => 'house',    'subgenre' => 'Afro House',           'duration' => '6:31', 'bpm' => 122, 'cover' => 4],
    ['id' => 't05', 'title' => 'Concrete Bloom',      'artist' => 'Vektor Nine',          'genre' => 'techno',   'subgenre' => 'Industrial Techno',    'duration' => '6:44', 'bpm' => 134, 'cover' => 5],
    ['id' => 't06', 'title' => 'Signal / Noise',      'artist' => 'Halden Grey',          'genre' => 'techno',   'subgenre' => 'Minimal Techno',       'duration' => '7:20', 'bpm' => 128, 'cover' => 6],
    ['id' => 't07', 'title' => 'Afterimage',          'artist' => 'Mira Solenne',         'genre' => 'techno',   'subgenre' => 'Melodic Techno',       'duration' => '6:58', 'bpm' => 124, 'cover' => 7],
    ['id' => 't08', 'title' => 'Pressure Point',      'artist' => 'Unit Forty',           'genre' => 'techno',   'subgenre' => 'Peak Time Techno',     'duration' => '5:52', 'bpm' => 138, 'cover' => 8],
    ['id' => 't09', 'title' => 'Corner Tapes',        'artist' => 'Marlo Reed',           'genre' => 'hip-hop',  'subgenre' => 'Old School Hip-Hop',   'duration' => '3:41', 'bpm' => 92,  'cover' => 9],
    ['id' => 't10', 'title' => 'Gold Hour',           'artist' => 'Jaylen Cross',         'genre' => 'hip-hop',  'subgenre' => 'Contemporary Hip-Hop', 'duration' => '3:12', 'bpm' => 88,  'cover' => 10],
    ['id' => 't11', 'title' => 'Pen to Paper',        'artist' => 'Verse Kingsley',       'genre' => 'hip-hop',  'subgenre' => 'Rap',                  'duration' => '2:58', 'bpm' => 95,  'cover' => 11],
    ['id' => 't12', 'title' => 'Northside Bounce',    'artist' => 'Cass Avery',           'genre' => 'hip-hop',  'subgenre' => 'Contemporary Hip-Hop', 'duration' => '3:26', 'bpm' => 100, 'cover' => 12],
    ['id' => 't13', 'title' => 'Velvet Static',       'artist' => 'Amara June',           'genre' => 'rnb',      'subgenre' => 'Contemporary R&B',     'duration' => '3:47', 'bpm' => 84,  'cover' => 1],
    ['id' => 't14', 'title' => 'Slow Dance Sunday',   'artist' => 'The Lowell Sisters',   'genre' => 'rnb',      'subgenre' => 'Classic R&B',          'duration' => '4:05', 'bpm' => 76,  'cover' => 2],
    ['id' => 't15', 'title' => 'Honey & Smoke',       'artist' => 'Nia Rowe',             'genre' => 'rnb',      'subgenre' => 'Neo-Soul',             'duration' => '4:21', 'bpm' => 82,  'cover' => 3],
    ['id' => 't16', 'title' => 'Late Call',           'artist' => 'Theo Laurent',         'genre' => 'rnb',      'subgenre' => 'Contemporary R&B',     'duration' => '3:33', 'bpm' => 90,  'cover' => 4],
    ['id' => 't17', 'title' => 'Neon Hearts',         'artist' => 'Skye Alder',           'genre' => 'pop',      'subgenre' => 'Dance Pop',            'duration' => '3:18', 'bpm' => 118, 'cover' => 5],
    ['id' => 't18', 'title' => 'Paper Planes Club',   'artist' => 'Juniper Lane',         'genre' => 'pop',      'subgenre' => 'Indie Pop',            'duration' => '3:02', 'bpm' => 110, 'cover' => 6],
    ['id' => 't19', 'title' => 'Bright Side Avenue',  'artist' => 'Rosa Kai',             'genre' => 'pop',      'subgenre' => 'Pop Anthems',          'duration' => '3:29', 'bpm' => 120, 'cover' => 7],
    ['id' => 't20', 'title' => 'Weekend Satellite',   'artist' => 'Echo & Ivy',           'genre' => 'pop',      'subgenre' => 'Dance Pop',            'duration' => '3:11', 'bpm' => 122, 'cover' => 8],
    ['id' => 't21', 'title' => 'Mainstage Drop',      'artist' => 'Titan Pulse',          'genre' => 'edm',      'subgenre' => 'Big Room',             'duration' => '4:02', 'bpm' => 128, 'cover' => 9],
    ['id' => 't22', 'title' => 'Voltage Run',         'artist' => 'Kairo Flux',           'genre' => 'edm',      'subgenre' => 'Electro House',        'duration' => '3:55', 'bpm' => 128, 'cover' => 10],
    ['id' => 't23', 'title' => 'Hands to the Sky',    'artist' => 'Aurora Peak',          'genre' => 'edm',      'subgenre' => 'Festival Anthems',     'duration' => '4:18', 'bpm' => 126, 'cover' => 11],
    ['id' => 't24', 'title' => 'Laser Season',        'artist' => 'Nova Rift',            'genre' => 'edm',      'subgenre' => 'Big Room',             'duration' => '3:47', 'bpm' => 130, 'cover' => 12],
    ['id' => 't25', 'title' => 'Mirrorball Memories', 'artist' => 'The Starlight Revue',  'genre' => 'classics', 'subgenre' => 'Disco Classics',       'duration' => '4:44', 'bpm' => 116, 'cover' => 1],
    ['id' => 't26', 'title' => 'Cassette Summer',     'artist' => 'Vinyl Avenue',         'genre' => 'classics', 'subgenre' => "'80s Hits",            'duration' => '4:01', 'bpm' => 112, 'cover' => 2],
    ['id' => 't27', 'title' => "Rewind '96",          'artist' => 'Club Polaroid',        'genre' => 'classics', 'subgenre' => "'90s Throwbacks",      'duration' => '3:58', 'bpm' => 124, 'cover' => 3],
    ['id' => 't28', 'title' => 'Brass & Groove',      'artist' => 'The Hollow Funk Band', 'genre' => 'classics', 'subgenre' => 'Soul & Funk',          'duration' => '4:12', 'bpm' => 104, 'cover' => 4],
    ['id' => 't29', 'title' => 'Glitter Commute',     'artist' => 'Polly Prism',          'genre' => 'dance',    'subgenre' => 'Nu-Disco',             'duration' => '5:20', 'bpm' => 118, 'cover' => 5],
    ['id' => 't30', 'title' => 'Two Step Theory',     'artist' => 'Ashby Lane',           'genre' => 'dance',    'subgenre' => 'UK Garage',            'duration' => '4:36', 'bpm' => 132, 'cover' => 6],
    ['id' => 't31', 'title' => 'Floor Fillers Only',  'artist' => 'Rio Marquez',          'genre' => 'dance',    'subgenre' => 'Disco House',          'duration' => '5:05', 'bpm' => 122, 'cover' => 7],
    ['id' => 't32', 'title' => 'Pulse of the City',   'artist' => 'Lena Voss',            'genre' => 'dance',    'subgenre' => 'Commercial Dance',     'duration' => '3:44', 'bpm' => 126, 'cover' => 8],
    ['id' => 't33', 'title' => 'Cumbia Lights',       'artist' => 'Sol Moreno',           'genre' => 'other',    'subgenre' => 'Latin',                'duration' => '3:52', 'bpm' => 98,  'cover' => 9],
    ['id' => 't34', 'title' => 'Island Frequency',    'artist' => 'Kingston Bloom',       'genre' => 'other',    'subgenre' => 'Reggae & Dancehall',   'duration' => '3:39', 'bpm' => 96,  'cover' => 10],
    ['id' => 't35', 'title' => 'Log Drum Sunset',     'artist' => 'Thabo Night',          'genre' => 'other',    'subgenre' => 'Amapiano',             'duration' => '6:15', 'bpm' => 113, 'cover' => 11],
    ['id' => 't36', 'title' => 'Rolling Thunder',     'artist' => 'Vex Halcyon',          'genre' => 'other',    'subgenre' => 'Drum & Bass',          'duration' => '5:08', 'bpm' => 174, 'cover' => 12],
],

/* ------------------------------------------------------------------------
   Equipment — generic categories until the real gear list is supplied.
   ------------------------------------------------------------------------ */
'equipment' => [
    ['id' => 'controllers', 'index' => '01', 'name' => 'DJ Controllers', 'image' => 'assets/images/equip-controllers.webp', 'icon' => 'disc-3',
     'description' => 'Performance controllers for hands-on, seamless mixing, with jog wheels, pads and effects at the fingertips.',
     'detail' => 'The heart of every set. A performance controller puts mixing, looping, cueing and effects under direct control, so transitions stay tight and the music can react to the room in real time.',
     'points' => ['Smooth, beat-matched transitions', 'Live loops, cues and effects', 'Instant genre switching'],
     'alt' => 'Close-up of a DJ controller with jog wheels, faders and rotary knobs'],
    ['id' => 'mixers', 'index' => '02', 'name' => 'Professional Audio Mixers', 'image' => 'assets/images/equip-mixers.webp', 'icon' => 'sliders-vertical',
     'description' => 'Precise channel control, EQ and routing to shape every transition.',
     'detail' => 'A dedicated mixer gives fine control over levels and EQ, so every track sits at the right volume and tone, with clean routing for microphones and additional sources when an event needs them.',
     'points' => ['Balanced levels track to track', 'Clear EQ for any room', 'Inputs for microphones and extras'],
     'alt' => 'Rotary knobs and illuminated buttons on a professional audio mixer'],
    ['id' => 'speakers', 'index' => '03', 'name' => 'Professional Speakers', 'image' => 'assets/images/equip-speakers.webp', 'icon' => 'speaker',
     'description' => 'Clear, full-range sound that fills the room without losing detail.',
     'detail' => 'Sound that fills the space without distorting. Speaker choice and placement are matched to the venue so the music feels powerful on the dance floor and still comfortable for conversation nearby.',
     'points' => ['Full-range, distortion-free sound', 'Placement matched to the venue', 'Even coverage across the room'],
     'alt' => 'Studio monitor speaker on a desk with soft lighting'],
    ['id' => 'headphones', 'index' => '04', 'name' => 'DJ Headphones', 'image' => 'assets/images/equip-headphones.webp', 'icon' => 'headphones',
     'description' => 'Closed-back monitoring for accurate cueing in loud environments.',
     'detail' => 'Accurate monitoring is what makes the next track land perfectly. Closed-back DJ headphones isolate the cue from the room, even at full volume.',
     'points' => ['Precise cueing at any volume', 'Isolation in loud rooms', 'Seamless, on-beat mixing'],
     'alt' => 'Black over-ear DJ headphones on a dark surface'],
    ['id' => 'lighting', 'index' => '05', 'name' => 'Lighting Equipment', 'image' => 'assets/images/equip-lighting.webp', 'icon' => 'lamp-ceiling',
     'description' => 'Atmospheric lighting that moves with the music and sets the mood.',
     'detail' => 'Lighting turns sound into atmosphere. From subtle ambient washes to energetic beams on the dance floor, lighting can be shaped to the style of the event and the moment in the night.',
     'points' => ['Ambient to high-energy looks', 'Moves with the music', 'Styled to the event'],
     'alt' => 'Stage lighting beams cutting through haze above a crowd'],
    ['id' => 'accessories', 'index' => '06', 'name' => 'Audio Accessories', 'image' => 'assets/images/equip-accessories.webp', 'icon' => 'cable',
     'description' => 'Cabling, stands, interfaces and backups that keep the setup reliable.',
     'detail' => 'The details nobody sees, but everybody hears. Quality cabling, stands, power management and backups keep the setup tidy, safe and reliable from the first track to the last.',
     'points' => ['Tidy, safe cabling', 'Backup options on hand', 'Reliable from start to finish'],
     'alt' => 'Audio cables connected to a rack-mounted patch panel'],
],

/* ------------------------------------------------------------------------
   Services — proposed offerings (editable). 'event_type' must match one of
   the booking form options so "Enquire" can preselect it.
   ------------------------------------------------------------------------ */
'services' => [
    ['id' => 'dj-entertainment', 'name' => 'DJ Entertainment', 'icon' => 'disc-3', 'event_type' => 'DJ Entertainment',
     'image' => 'assets/images/service-dj-entertainment.webp', 'alt' => 'DJ with arm raised behind the decks under stage lights',
     'description' => 'Live DJ sets built around your crowd, reading the room and keeping the energy right all night.',
     'detail' => 'A live set that responds to the people in front of it. Music is selected and mixed in the moment, building energy when the floor is ready and easing back when the room needs it.',
     'ideal' => ['Venue and club nights', 'Social and community events', 'Any event that needs a soundtrack']],
    ['id' => 'private-events', 'name' => 'Private Events', 'icon' => 'gem', 'event_type' => 'Private Event',
     'image' => 'assets/images/service-private-events.webp', 'alt' => 'Crowd silhouetted against warm stage lighting',
     'description' => 'A tailored soundtrack for private gatherings, from relaxed background sets to a packed floor.',
     'detail' => 'Private events deserve music that feels personal. The set can move from relaxed background listening as guests arrive to a full dance floor later in the night, all shaped around your guest list.',
     'ideal' => ['Private functions', 'Home and venue gatherings', 'Intimate celebrations']],
    ['id' => 'parties', 'name' => 'Parties & Celebrations', 'icon' => 'party-popper', 'event_type' => 'Party & Celebration',
     'image' => 'assets/images/service-parties.webp', 'alt' => 'Celebrating crowd with hands raised under stage lights',
     'description' => 'Birthdays, milestones and celebrations with music that gets everyone moving.',
     'detail' => 'Milestones, birthdays and big nights out. Music that brings every generation onto the floor, with the key moments (entrances, speeches, the first dance or the cake) timed just right.',
     'ideal' => ['Birthdays and milestones', 'End-of-year parties', 'Celebrations of every size']],
    ['id' => 'custom-selection', 'name' => 'Custom Music Selection', 'icon' => 'list-music', 'event_type' => 'Custom Music Selection',
     'image' => 'assets/images/service-custom-selection.webp', 'alt' => 'DJ hands working the controls of a mixing console',
     'description' => 'Curated playlists and set direction shaped around your taste, theme and moments.',
     'detail' => 'Have a theme, an era or a mood in mind? Set direction and playlists are curated around your taste, with must-plays and do-not-plays respected throughout the event.',
     'ideal' => ['Themed events', 'Specific eras or genres', 'Must-play and do-not-play lists']],
    ['id' => 'song-requests', 'name' => 'Personalised Song Requests', 'icon' => 'message-square-heart', 'event_type' => 'Personalised Song Requests',
     'image' => 'assets/images/service-song-requests.webp', 'alt' => 'DJ adjusting a mixer in low blue light',
     'description' => "Send the tracks you love ahead of time so they're ready for the right moment.",
     'detail' => 'Send your favourite tracks ahead of time through the song request form, and add notes about when they should be played so they land at exactly the right moment.',
     'ideal' => ['Special-moment songs', 'Guest request lists', 'Dedications']],
    ['id' => 'music-experiences', 'name' => 'Music Experiences', 'icon' => 'sparkles', 'event_type' => 'Music Experience',
     'image' => 'assets/images/service-music-experiences.webp', 'alt' => 'DJ performing on stage through atmospheric haze',
     'description' => 'Atmosphere-first music experiences combining sound, lighting and timing.',
     'detail' => 'More than a playlist: an atmosphere. Sound, lighting and timing are brought together to create an experience that people feel as much as hear.',
     'ideal' => ['Launches and showcases', 'Atmosphere-led events', 'Sound and lighting together']],
],

/* ------------------------------------------------------------------------
   Gallery — 'size' controls the bento grid (wide / tall / std),
   'cat' drives the filter tabs on the gallery page.
   ------------------------------------------------------------------------ */
'gallery_categories' => ['performances' => 'Performances', 'equipment' => 'Equipment', 'atmosphere' => 'Atmosphere'],
'gallery' => [
    ['src' => 'assets/images/gallery-01.webp', 'size' => 'wide', 'cat' => 'equipment',    'alt' => 'Illuminated DJ mixer with glowing pads and controls'],
    ['src' => 'assets/images/gallery-02.webp', 'size' => 'tall', 'cat' => 'atmosphere',   'alt' => 'Light beams fanning out over a concert crowd'],
    ['src' => 'assets/images/gallery-03.webp', 'size' => 'tall', 'cat' => 'performances', 'alt' => 'Performer on a hazy stage in black and white'],
    ['src' => 'assets/images/gallery-04.webp', 'size' => 'std',  'cat' => 'equipment',    'alt' => 'Hand adjusting mixer knobs in warm light'],
    ['src' => 'assets/images/gallery-05.webp', 'size' => 'std',  'cat' => 'atmosphere',   'alt' => 'Crowd raising hands under golden stage lights'],
    ['src' => 'assets/images/gallery-06.webp', 'size' => 'wide', 'cat' => 'performances', 'alt' => "DJ hands on a controller's jog wheel and faders"],
    ['src' => 'assets/images/gallery-07.webp', 'size' => 'tall', 'cat' => 'performances', 'alt' => 'DJ mixing on a controller under violet lighting'],
    ['src' => 'assets/images/gallery-08.webp', 'size' => 'tall', 'cat' => 'atmosphere',   'alt' => 'Fan reaching toward a bright stage in blue light'],
    ['src' => 'assets/images/gallery-09.webp', 'size' => 'wide', 'cat' => 'equipment',    'alt' => 'Monochrome close-up of DJ mixer controls'],
    ['src' => 'assets/images/gallery-12.webp', 'size' => 'wide', 'cat' => 'equipment',    'alt' => 'DJ controller jog wheels and performance pads'],
    ['src' => 'assets/images/gallery-14.webp', 'size' => 'tall', 'cat' => 'equipment',    'alt' => 'Mixing desk faders and channel strips'],
    ['src' => 'assets/images/gallery-13.webp', 'size' => 'std',  'cat' => 'atmosphere',   'alt' => 'Crowd with hands raised in front of a misty stage'],
    ['src' => 'assets/images/gallery-15.webp', 'size' => 'std',  'cat' => 'performances', 'alt' => 'Outdoor stage lit through smoke above a crowd'],
],

/* ------------------------------------------------------------------------
   Booking form event types (services + Other)
   ------------------------------------------------------------------------ */
'event_types_extra' => ['Other'],

/* ------------------------------------------------------------------------
   How it works (services page)
   ------------------------------------------------------------------------ */
'process' => [
    ['icon' => 'mail-open',     'title' => 'Enquire',  'text' => 'Share the date, location and the kind of event you have in mind.'],
    ['icon' => 'messages-square','title' => 'Plan',    'text' => 'Talk through timings, key moments and the overall feel you want.'],
    ['icon' => 'list-music',    'title' => 'Curate',   'text' => 'Send song requests and must-plays so the music is shaped around you.'],
    ['icon' => 'audio-waveform','title' => 'Experience','text' => 'Enjoy the night while the music keeps the energy right.'],
],

/* ------------------------------------------------------------------------
   FAQs — general answers only (no pricing, availability or coverage claims)
   ------------------------------------------------------------------------ */
'faqs' => [
    ['q' => 'How do I check availability for my date?',
     'a' => 'Send a booking enquiry with your preferred date, location and event type. Nate will get back to you to confirm availability and talk through the details.'],
    ['q' => 'How much does a booking cost?',
     'a' => 'Every event is different, so pricing depends on things like the date, duration, location and setup required. Send an enquiry and you will receive a tailored response.'],
    ['q' => 'Can I request specific songs?',
     'a' => 'Yes. Use the song request page to pick tracks from the library, add any songs that are not listed, and leave notes about when you would like them played.'],
    ['q' => 'Can you play a mix of genres?',
     'a' => 'Absolutely. Sets can blend genres and eras to suit your crowd, from house and techno to hip-hop, R&B, pop and the classics.'],
    ['q' => 'Do you provide sound and lighting equipment?',
     'a' => 'Equipment requirements are discussed for each event so the setup suits the venue. Mention any specific needs in your enquiry.'],
    ['q' => 'Can I give a do-not-play list?',
     'a' => 'Yes. Include any songs or styles to avoid in the comments of your song request or booking enquiry.'],
],

];
