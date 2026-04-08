<?php
get_header();

/* ── DATA ───────────────────────────────────────────────────────────────── */
$services = [

  'railings' => [
    'eyebrow'  => 'Railings, Fences & Columns',
    'title'    => 'Aluminium &',
    'title_em' => 'Glass Railing Systems.',
    'subtitle' => 'The Mester supplies and installs high-quality aluminium and glass railing systems, fences, privacy screens and structural columns for residential, commercial and custom projects across Ontario.',
    'hero_img' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1920&q=80',
    'abt_img'  => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=900&q=85',
    'badge'    => ['200+','Projects Installed'],
    'intro'    => 'Whether you\'re building a new deck, finishing a balcony, or securing a commercial property, The Mester fabricates and installs railing, fencing and column systems that are built to last. Every product we supply is rust-free, low-maintenance and engineered to exceed Ontario Building Code standards.',
    'intro2'   => 'From raw aluminium extrusion to final installation — we control every stage in-house. No subcontractors, no surprises. Just precision-built systems and expert installation every time.',
    'products' => [
      ['Picket Railings',         'Classic vertical picket railings for decks, balconies and porches in a wide range of powder coat finishes.'],
      ['Glass Railings',          'Framed and frameless glass panels using 10mm–12mm tempered safety glass for a modern, open look.'],
      ['Topless Glass Railings',  'Base-shoe glass systems with no top rail — completely unobstructed views for pools and high-end decks.'],
      ['Privacy Railings',        'Aluminium louver and horizontal bar railings that combine safety with maximum privacy.'],
      ['Stair Railings',          'Interior and exterior stair railings — straight, curved or switchback — built to exact measurements.'],
      ['Balcony & Deck Railings', 'Residential and commercial balcony railing systems with post, panel and spigot mounting options.'],
      ['Residential Fences',      'Strong, rust-free aluminium fencing for backyards, gardens and property boundaries.'],
      ['Commercial Fences',       'Heavy-gauge fencing for commercial properties, parking lots, warehouses and security perimeters.'],
      ['Pool Fences',             'Code-compliant pool safety fencing in glass, aluminium picket or combo configurations.'],
      ['Horizontal Slat Fences',  'Contemporary horizontal slat fence panels for modern homes and commercial properties.'],
      ['Structural Columns',      'Load-bearing aluminium columns for porch, deck and carport supports — square or round profile.'],
      ['Decorative Columns',      'Powder-coated decorative columns for entrance ways, sunrooms and commercial entrances.'],
    ],
    'features' => [
      ['Rust-Free for Life',       'shield',   'Aluminium never rusts, rots or corrodes — even in the harshest Ontario winters. Zero maintenance, maximum lifespan.'],
      ['Precision In-House Fab',   'tool',     'Every railing, fence and column is fabricated in our own facility to exact measurements. Perfect fit, first time.'],
      ['Supply & Installation',    'truck',    'We supply the materials and our certified team handles the full installation — one call covers everything.'],
      ['Code Compliant Always',    'check',    'All systems are fully compliant with Ontario Building Code and engineered for structural integrity and safety.'],
      ['Contractor Pricing',       'tag',      'Special contractor rates for builders, developers and property managers. Bulk orders welcome.'],
      ['Custom Fabrication',       'settings', 'Need something non-standard? We fabricate custom sizes, curves, profiles and finishes on request.'],
    ],
    'uses'    => ['Decks','Balconies','Porches','Stairs','Pool Enclosures','Commercial Buildings','Condo Buildings','Offices','Interior Staircases','Backyards','Parking Lots','Warehouses','Carports','Sunrooms'],
    'compare' => [
      ['Lifespan',       'Wood: 10–15 yrs',       'Aluminium: 30+ yrs'],
      ['Maintenance',    'Annual painting/stain',  'None — ever'],
      ['Rust / Rot',     '✗ Yes',                  '✓ Never'],
      ['Colour Options', 'Limited stains',         '100+ powder coats'],
      ['Code Compliant', 'Varies',                 '✓ Always'],
      ['Recyclable',     '✗ No',                   '✓ 100%'],
    ],
    'cta_title' => 'Need Railings, Fences or Columns for Your Project?',
    'cta_sub'   => 'Contact The Mester for a free quote. We typically respond within 24 hours.',
  ],

  'glass' => [
    'eyebrow'  => 'Glass Enclosures',
    'title'    => 'Glass',
    'title_em' => 'Enclosures & Systems.',
    'subtitle' => 'Custom glass systems for railings, showers, office partitions and architectural features. Tempered and laminated safety glass — supplied and installed by The Mester.',
    'hero_img' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=1920&q=80',
    'abt_img'  => 'https://images.unsplash.com/photo-1552321554-5fefe8c9ef14?w=900&q=85',
    'badge'    => ['400+','Glass Projects'],
    'intro'    => 'Glass railing systems provide a modern, luxury appearance while maintaining safety and strength. We use tempered safety glass throughout — rated for structural performance and long-term durability. Every panel is cut, edged and installed by our own team.',
    'intro2'   => 'From a single frameless shower to a full commercial curtain wall — The Mester handles glass projects of all scales. We supply, fabricate and install. One team, one contact, zero subcontracting.',
    'products' => [
      ['Framed Glass Railings',    'Full aluminium frame systems for maximum structural support — ideal for commercial and high-traffic applications.'],
      ['Frameless Glass Railings', 'Spigot or base-shoe mounted frameless panels for a sleek, invisible barrier effect.'],
      ['Top Rail Glass Systems',   'Continuous aluminium top rail with glass infill — a balanced blend of structure and transparency.'],
      ['Base Shoe Glass Systems',  'Floor-mounted base shoe channels hold glass panels with no visible hardware for a premium finish.'],
      ['Privacy Glass Panels',     'Frosted or tinted glass panels that provide privacy without blocking natural light.'],
      ['Tinted Glass',             'Bronze, grey and custom tinted glass for solar control and aesthetic purposes.'],
      ['Frosted Glass',            'Acid-etched or sandblasted frosted glass for bathrooms, offices and decorative screens.'],
      ['Clear Tempered Glass',     '10mm and 12mm clear tempered safety glass — the foundation of all our railing and enclosure systems.'],
      ['Shower Enclosures',        'Frameless and semi-frameless shower enclosures in custom sizes for residential and commercial bathrooms.'],
      ['Office Partitions',        'Floor-to-ceiling glass partition walls for open-plan offices with natural light.'],
      ['Skylights',                'Fixed and operable skylight systems for residential and commercial roofs.'],
      ['Curtain Wall Systems',     'Full glass exterior wall systems for commercial buildings and multi-storey residential projects.'],
    ],
    'features' => [
      ['Tempered Safety Glass',    'shield', 'All our glass is thermally tempered to safety standards — up to 5x stronger than standard glass.'],
      ['Custom Cut to Size',       'tool',   'Every panel is precision-cut in our facility to fit your exact opening. No stock sizes, no compromise.'],
      ['Frameless to Fully Framed','layers', 'We offer every system — frameless, semi-frameless and fully framed — to match any design requirement.'],
      ['Modern Luxury Look',       'star',   'Glass systems instantly elevate the appearance of any space — residential, commercial or hospitality.'],
      ['Low Maintenance',          'check',  'Tempered glass needs nothing more than an occasional clean. No painting, no rust, no rot.'],
      ['Supply & Installation',    'truck',  'We handle everything in-house — supply, fabrication and expert installation by our own certified team.'],
    ],
    'uses'    => ['Modern Homes','Deck Railings','Balcony Railings','Pool Fencing','Interior Railings','Office Partitions','Commercial Buildings','Shower Enclosures','Storefronts','Restaurant Partitions'],
    'compare' => [
      ['Appearance',     'Wood/Steel: Dated',   'Glass: Premium & modern'],
      ['Maintenance',    'Repainting needed',   'Wipe clean only'],
      ['Light',          'Blocks views',        '✓ Full transparency'],
      ['Strength',       'Standard',            '✓ 5× tempered strength'],
      ['Lifespan',       '10–20 years',         '30+ years'],
      ['Code Compliant', 'Varies',              '✓ Always'],
    ],
    'cta_title' => 'Ready to Elevate Your Space with Glass?',
    'cta_sub'   => 'Contact The Mester for a free site visit and glass enclosure quote.',
  ],

  'sunrooms' => [
    'eyebrow'  => 'Sunrooms',
    'title'    => 'Custom',
    'title_em' => 'Sunrooms.',
    'subtitle' => 'Fully enclosed glass and aluminium sunrooms that bring the outdoors in — year-round comfort, natural light and modern design for residential and commercial properties.',
    'hero_img' => 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=1920&q=80',
    'abt_img'  => 'https://images.unsplash.com/photo-1600585154526-990dced4db0d?w=900&q=85',
    'badge'    => ['150+','Sunrooms Built'],
    'intro'    => 'A Mester sunroom adds real living space to your home — fully enclosed, insulated and weather-sealed for Ontario winters and summers alike. We fabricate every aluminium extrusion and glass panel in-house, then our installation team handles the full build.',
    'intro2'   => 'From a compact patio enclosure to a full three-season room addition, we custom-design every sunroom to your exact dimensions, style and budget. No off-the-shelf kits — every Mester sunroom is built from raw material to your specs.',
    'products' => [
      ['Three-Season Sunrooms',   'Screened and glass-panelled rooms designed for spring, summer and fall — ventilated and comfortable.'],
      ['Four-Season Sunrooms',    'Fully insulated, thermally broken aluminium systems for year-round use in all Ontario weather.'],
      ['Patio Enclosures',        'Convert your existing patio or deck into a fully enclosed living space with glass walls and roof.'],
      ['Screen Rooms',            'Aluminium-framed screen enclosures that keep insects out while letting fresh air and light in.'],
      ['Glass Roof Sunrooms',     'Clear glass or polycarbonate roof systems that flood your new room with natural light.'],
      ['Attached Sunrooms',       'Structurally connected to your home — seamless access and a cohesive architectural look.'],
      ['Freestanding Pavilions',  'Stand-alone glass and aluminium pavilion structures for gardens, pools and commercial properties.'],
      ['Custom Configurations',   'L-shaped, curved, multi-level and any other custom sunroom configuration available on request.'],
    ],
    'features' => [
      ['Year-Round Comfort',      'sun',      'Four-season systems with thermally broken aluminium frames keep you warm in winter, cool in summer.'],
      ['Custom Built to Your Lot','tool',     'Every sunroom is measured and designed specifically for your property — no two are the same.'],
      ['Natural Light Maximised', 'star',     'Glass walls and optional glass roofing flood your new room with daylight from every angle.'],
      ['Rust-Free Structure',     'shield',   'Full aluminium framework — no wood rot, no rust, no repainting required. Built to last 30+ years.'],
      ['Permit Ready',            'check',    'We prepare all technical drawings and documentation to support your building permit application.'],
      ['Supply & Full Build',     'truck',    'From foundation planning to final seal — our team handles the complete sunroom installation.'],
    ],
    'uses'    => ['Residential Additions','Home Offices','Dining Rooms','Living Extensions','Pool Enclosures','Garden Rooms','Commercial Hospitality','Restaurant Patios'],
    'compare' => [
      ['Build Time',      'Traditional: 3–6 months', 'Mester: 4–8 weeks'],
      ['Maintenance',     'Wood: Annual painting',    'Aluminium: None'],
      ['Weather Seal',    'Varies by builder',        '✓ Fully sealed'],
      ['Custom Size',     'Limited',                  '✓ Any dimension'],
      ['Rust / Rot Free', '✗',                        '✓ Always'],
      ['Lifespan',        '10–20 years',              '30+ years'],
    ],
    'cta_title' => 'Ready to Add a Sunroom to Your Home?',
    'cta_sub'   => 'Book a free site visit and design consultation with The Mester today.',
  ],

  'awnings' => [
    'eyebrow'  => 'Awnings & Covers',
    'title'    => 'Awnings &',
    'title_em' => 'Porch Covers.',
    'subtitle' => 'Fixed and retractable aluminium awning systems and custom porch covers — protect your outdoor spaces from sun and rain while adding a sharp, finished look to any property.',
    'hero_img' => 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=1920&q=80',
    'abt_img'  => 'https://images.unsplash.com/photo-1600585154526-990dced4db0d?w=900&q=85',
    'badge'    => ['180+','Awnings Installed'],
    'intro'    => 'An awning or porch cover from The Mester does two things: it protects your outdoor living space from the elements, and it makes your property look sharp. Every system is fabricated from premium aluminium — rust-free, low-maintenance and built for the Ontario climate.',
    'intro2'   => 'We custom-size every awning and cover to your space. Fixed or retractable, flat or pitched, single panel or full porch — whatever your property needs, we fabricate and install it in-house.',
    'products' => [
      ['Fixed Aluminium Awnings',  'Permanent, powder-coated aluminium awnings for doors, windows, commercial storefronts and patios.'],
      ['Retractable Awnings',      'Motorised and manual retractable awning systems for patios and decks.'],
      ['Porch Covers',             'Custom aluminium porch roof covers — flat, single-slope or gabled.'],
      ['Deck Covers',              'Freestanding or attached aluminium deck covers with solid or louvred roof panels.'],
      ['Louvred Roof Systems',     'Adjustable louvred aluminium panels that control sunlight and airflow.'],
      ['Commercial Canopies',      'Heavy-duty aluminium canopy systems for storefronts, building entrances and commercial properties.'],
      ['Window Awnings',           'Small-profile aluminium window awnings that block direct sun and reduce indoor heat gain.'],
      ['Carport Covers',           'Standalone aluminium carport cover structures — single, double and custom widths available.'],
    ],
    'features' => [
      ['Weather Protected',        'shield',   'Quality aluminium construction stands up to Ontario rain, snow, hail and UV exposure without deteriorating.'],
      ['Custom Sizes & Colours',   'tool',     'Fabricated to your exact dimensions and available in 50+ powder coat colours to match your property.'],
      ['Retractable Options',      'settings', 'Manual or motorised retractable systems let you open up your space when the weather is perfect.'],
      ['Louvred Roof Systems',     'sun',      'Adjustable louvred panels give you full control over shade, airflow and privacy at any time of day.'],
      ['Commercial Grade',         'star',     'Heavy-gauge aluminium for commercial canopies and covers — rated for snow load and wind resistance.'],
      ['Fast Installation',        'truck',    'Most residential awning and cover installations are completed in one day with our in-house crew.'],
    ],
    'uses'    => ['Residential Patios','Decks','Front Porches','Commercial Entrances','Storefronts','Restaurants','Carports','Windows','Building Facades'],
    'compare' => [
      ['Lifespan',       'Fabric: 5–10 yrs',   'Aluminium: 25+ yrs'],
      ['Maintenance',    'Cleaning & repairs',  'None required'],
      ['Weather Proof',  'Fades and tears',     '✓ Fully weather proof'],
      ['Custom Size',    'Limited',             '✓ Any dimension'],
      ['Rust / Rot',     '✗',                   '✓ Never'],
      ['Appearance',     'Dated look',          '✓ Premium finish'],
    ],
    'cta_title' => 'Want to Protect and Upgrade Your Outdoor Space?',
    'cta_sub'   => 'Get a free measurement and quote from The Mester — usually within 48 hours.',
  ],

  'doors-windows' => [
    'eyebrow'  => 'Doors & Windows',
    'title'    => 'Aluminium Doors',
    'title_em' => '& Windows.',
    'subtitle' => 'Premium aluminium door and window systems for residential and commercial applications — durable, thermally efficient and designed to perform for decades without maintenance.',
    'hero_img' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=1920&q=80',
    'abt_img'  => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=900&q=85',
    'badge'    => ['300+','Units Installed'],
    'intro'    => 'Aluminium doors and windows from The Mester combine strength, thermal performance and sleek modern aesthetics. Our systems are built to handle the full range of Ontario weather — from winter freeze to summer heat — without warping, swelling or deteriorating.',
    'intro2'   => 'We supply and install a full range of commercial and residential aluminium window and door systems. Custom sizes, configurations and finishes are available for every project, large or small.',
    'products' => [
      ['Aluminium Sliding Doors',      'Smooth-gliding large-format sliding door systems for patios, balconies and commercial spaces.'],
      ['Aluminium Swing Doors',        'Hinged entry and interior doors in single, double and French door configurations.'],
      ['Aluminium Folding Doors',      'Bi-fold and multi-panel folding door systems that fully open a wall to outdoor living spaces.'],
      ['Commercial Storefront Doors',  'Heavy-duty aluminium doors for retail, commercial and institutional building entrances.'],
      ['Fixed Windows',                'Non-opening fixed light windows — maximum glazing area and unobstructed views.'],
      ['Casement Windows',             'Side-hinged windows that crank open outward for ventilation — popular in residential projects.'],
      ['Sliding Windows',              'Horizontal sliding sash windows — practical for kitchens, bathrooms and offices.'],
      ['Awning Windows',               'Top-hinged windows that open outward from the bottom — ventilation even in light rain.'],
      ['Tilt & Turn Windows',          'European-style windows that tilt inward for ventilation or swing fully open for cleaning.'],
      ['Commercial Window Systems',    'Curtain wall and ribbon window systems for commercial and multi-storey residential buildings.'],
      ['Aluminium Window Screens',     'Custom-cut aluminium insect screens to fit any window size — fixed or retractable.'],
      ['Custom Configurations',        'Non-standard shapes, sizes and configurations — arched, angled and custom profiles.'],
    ],
    'features' => [
      ['Thermally Broken Frames',  'shield',   'Thermally broken profiles reduce heat transfer — keeping your building warm in winter and cool in summer.'],
      ['Powder Coat Finish',       'tool',     'Premium powder coat in any RAL colour — weather resistant and guaranteed not to peel, chip or fade.'],
      ['Custom to Any Size',       'settings', 'We fabricate to any opening size — residential to commercial scale with no limits.'],
      ['Security Rated',           'star',     'Multi-point locking systems and heavy-gauge profiles provide superior security for all entry points.'],
      ['Low Maintenance',          'check',    'Aluminium never needs painting, swells or warps. A simple wipe-down is all that is ever required.'],
      ['Supply & Installation',    'truck',    'Complete service — we measure, fabricate, deliver and install. One team handles everything.'],
    ],
    'uses'    => ['Residential Homes','Commercial Buildings','Retail Stores','Office Buildings','Condos','Restaurants','Hotels','Institutional Buildings','Industrial Properties'],
    'compare' => [
      ['Lifespan',         'uPVC: 20–25 yrs',      'Aluminium: 30–40 yrs'],
      ['Maintenance',      'Periodic cleaning',     'Wipe only — no paint'],
      ['Strength',         'Standard',              '✓ Stronger frames'],
      ['Custom Sizes',     'Limited stock sizes',   '✓ Any dimension'],
      ['Recyclable',       '✗',                     '✓ 100%'],
      ['Commercial Grade', 'Not always',            '✓ Full range'],
    ],
    'cta_title' => 'Need Aluminium Doors or Windows for Your Project?',
    'cta_sub'   => 'Contact The Mester for a free measurement and quote.',
  ],

  'acp-cladding' => [
    'eyebrow'  => 'ACP Cladding',
    'title'    => 'ACP',
    'title_em' => 'Cladding Systems.',
    'subtitle' => 'Aluminium Composite Panel cladding for building facades, feature walls and custom elevations — modern aesthetics, superior weather resistance and minimal maintenance.',
    'hero_img' => 'https://images.unsplash.com/photo-1600585154526-990dced4db0d?w=1920&q=80',
    'abt_img'  => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=900&q=85',
    'badge'    => ['100+','Facades Clad'],
    'intro'    => 'ACP (Aluminium Composite Panel) cladding transforms the appearance of any building — residential or commercial — with a premium, contemporary finish that is built to last. The panels consist of two aluminium skins bonded to a solid core, making them lightweight, rigid and exceptionally weather-resistant.',
    'intro2'   => 'The Mester handles ACP cladding projects from design through to installation. We supply and cut all panels in-house and our installation team handles every aspect of the facade work. The result is a clean, precise cladding system that elevates your property\'s kerb appeal.',
    'products' => [
      ['Exterior Building Cladding',  'Full exterior facade cladding systems for commercial buildings, offices and residential properties.'],
      ['Feature Wall Panels',         'Interior and exterior feature wall panels — striking visual focal points for any property.'],
      ['Signage Backing Panels',      'Rigid, flat ACP panels used as backing for illuminated and non-illuminated building signage.'],
      ['Soffit Cladding',             'ACP panels used to clad the underside of eaves, overhangs and canopy soffits.'],
      ['Spandrel Panels',             'Opaque infill panels used in curtain wall systems between floors and around structural elements.'],
      ['Column Cladding',             'ACP panels cut and formed to clad structural columns for a clean, premium appearance.'],
      ['Retail Facade Panels',        'High-impact commercial facade systems for retail units, showrooms and restaurants.'],
      ['Custom Colour & Finish',      'Solid colours, brushed metal, wood grain, stone effect and custom PVDF finishes available.'],
    ],
    'features' => [
      ['Lightweight & Rigid',      'star',     'ACP panels are significantly lighter than solid metal or stone, reducing structural load without sacrificing rigidity.'],
      ['Weather Resistant',        'shield',   'PVDF coated faces resist UV fading, rain, salt air and temperature extremes — looking new for decades.'],
      ['Premium Finishes',         'tool',     'Available in 100+ solid colours plus brushed metal, wood grain, stone and custom PVDF finishes.'],
      ['Fire Retardant Options',   'check',    'FR core options available — compliant with commercial and high-rise building codes.'],
      ['Easy to Replace',          'settings', 'Individual panels can be replaced without disturbing the surrounding facade.'],
      ['Supply & Installation',    'truck',    'We supply, cut, form and install every panel. Complete ACP cladding service from one team.'],
    ],
    'uses'    => ['Commercial Buildings','Retail Facades','Office Buildings','Residential Exteriors','Feature Walls','Signage','Soffits','Column Cladding','Hotels','Restaurants'],
    'compare' => [
      ['Weight',         'Stone: Very heavy',        'ACP: Lightweight'],
      ['Maintenance',    'Stone/Brick: Mortar work', 'ACP: Wipe only'],
      ['Colour Options', 'Limited',                  '✓ 100+ finishes'],
      ['Install Speed',  'Weeks/months',             '✓ Fast panel system'],
      ['Lifespan',       '15–20 years',              '25–30+ years'],
      ['Fire Options',   'Standard only',            '✓ FR core available'],
    ],
    'cta_title' => 'Want to Transform Your Building Facade?',
    'cta_sub'   => 'Contact The Mester for a free ACP cladding consultation and quote.',
  ],

  'window-wells' => [
    'eyebrow'  => 'Window Wells',
    'title'    => 'Aluminium',
    'title_em' => 'Window Wells.',
    'subtitle' => 'Custom aluminium window well systems that protect basement windows, improve drainage and add natural light to lower-level spaces — fabricated and installed by The Mester.',
    'hero_img' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=1920&q=80',
    'abt_img'  => 'https://images.unsplash.com/photo-1600585154526-990dced4db0d?w=900&q=85',
    'badge'    => ['120+','Wells Installed'],
    'intro'    => 'Aluminium window wells from The Mester are custom-fabricated to fit your exact basement window opening. Unlike galvanized steel wells that rust, our aluminium wells will not corrode — ever. They are powder-coated for a clean, finished look that complements the rest of your property.',
    'intro2'   => 'A proper window well holds back soil so your basement window can open, channels water away from the foundation, and lets in natural light. The Mester designs each well to do all three correctly, with optional covers and drainage systems.',
    'products' => [
      ['Standard Aluminium Wells',    'Rectangular aluminium window wells — custom-cut to width and height to suit any basement window.'],
      ['Large Egress Wells',          'Deep, wide window wells designed for egress windows in finished basements and legal bedrooms.'],
      ['Curved / Semicircular Wells', 'Semicircular wells that maximise light while minimising the footprint against the foundation wall.'],
      ['Window Well Covers',          'Clear polycarbonate or aluminium grate covers that keep debris, animals and water out.'],
      ['Drainage Systems',            'Gravel base, drain tile and downspout connections to channel water away from the foundation.'],
      ['Stepped & Ladder Wells',      'Deep wells with built-in aluminium steps or ladder rungs for egress code compliance.'],
      ['Decorative Liner Panels',     'Textured and stone-effect interior liner panels that make the well brighter and more attractive.'],
      ['Custom Configurations',       'Any shape, depth or width — we fabricate window wells to fit non-standard openings on request.'],
    ],
    'features' => [
      ['Rust-Free Aluminium',      'shield', 'Unlike galvanized steel, our aluminium wells will never rust — even after decades of soil contact and moisture exposure.'],
      ['Custom Fabricated',        'tool',   'Every well is cut and formed to your exact window dimensions. No off-the-shelf sizes that almost fit.'],
      ['Natural Light Below Grade','sun',    'A properly sized and installed window well dramatically increases natural light in basement spaces.'],
      ['Drainage Integrated',      'check',  'We design gravel beds and drain tile into every installation to keep water away from your foundation.'],
      ['Egress Code Compliant',    'star',   'Our egress window wells meet Ontario Building Code minimum dimensions for legal basement bedrooms.'],
      ['Supply & Installation',    'truck',  'Excavation, well placement, backfill, drainage and cover — our team handles the complete installation.'],
    ],
    'uses'    => ['Basement Windows','Egress Windows','Legal Bedrooms','Foundation Protection','Drainage Control','Natural Light','Home Renovations','New Construction'],
    'compare' => [
      ['Rust Resistance','Steel: Rusts in 5–10 yrs', 'Aluminium: Never'],
      ['Lifespan',       'Steel: 10–15 years',        'Aluminium: 30+ yrs'],
      ['Maintenance',    'Painting required',          'None ever'],
      ['Custom Size',    'Limited stock sizes',        '✓ Any opening'],
      ['Weight',         'Heavy steel',                '✓ Lightweight'],
      ['Finish',         'Bare or painted',            '✓ Powder coated'],
    ],
    'cta_title' => 'Need Custom Window Wells for Your Property?',
    'cta_sub'   => 'The Mester fabricates and installs window wells to your exact specs. Get a free quote today.',
  ],

  'custom-elevations' => [
    'eyebrow'  => 'Custom Elevations',
    'title'    => 'Custom',
    'title_em' => 'Elevations & Facades.',
    'subtitle' => 'Full-building aluminium and glass facade systems for commercial, institutional and high-rise residential construction — engineered for precision, performance and lasting visual impact.',
    'hero_img' => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=1920&q=80',
    'abt_img'  => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=900&q=85',
    'badge'    => ['50+','Commercial Projects'],
    'intro'    => 'The exterior of your building is the first thing clients, tenants and visitors see. A custom aluminium and glass elevation from The Mester delivers a premium, high-end appearance that is also highly functional — thermally efficient, weather-sealed and built to last for decades without maintenance.',
    'intro2'   => 'We work with architects, developers and general contractors from design stage through to final installation. Our in-house team handles all technical drawings, fabrication and on-site installation — one point of contact for the entire facade package.',
    'products' => [
      ['Curtain Wall Systems',       'Structural aluminium and glass curtain wall systems for commercial buildings and high-rise projects.'],
      ['Stick-Built Curtain Walls',  'Field-assembled curtain wall systems built piece by piece on site — ideal for complex geometries.'],
      ['Unitised Curtain Walls',     'Factory-assembled modular panels installed as complete units — faster on-site installation.'],
      ['Structural Glazing',         'Silicone structural glazing systems where glass panels appear to float without visible framing.'],
      ['ACP Facade Cladding',        'Aluminium Composite Panel cladding systems that transform building exteriors with modern finishes.'],
      ['Mixed Material Facades',     'Combinations of glass, ACP, aluminium extrusions and stone effect panels for complex elevations.'],
      ['Commercial Storefronts',     'Ground-level storefront aluminium and glass systems for retail and commercial properties.'],
      ['High-Rise Window Packages',  'Large-volume window and spandrel packages for condominium and apartment construction.'],
    ],
    'features' => [
      ['Full Design Support',      'tool',     'We work from architectural drawings or help develop facade specifications in collaboration with your design team.'],
      ['In-House Fabrication',     'settings', 'All extrusions, panels and glass units are fabricated in our own facility — quality controlled at every stage.'],
      ['Thermally Efficient',      'shield',   'Thermally broken aluminium profiles and low-e glass options meet or exceed Ontario energy code requirements.'],
      ['Structurally Engineered',  'star',     'All curtain wall and facade systems are engineered for wind load, snow load and seismic requirements.'],
      ['On-Time Delivery',         'truck',    'We work to your construction schedule — fabrication and delivery timed to your installation windows.'],
      ['Single Point of Contact',  'check',    'One team handles design, supply and installation. No subcontracting, no coordination headaches.'],
    ],
    'uses'    => ['Commercial Buildings','Office Towers','Condominiums','Hotels','Retail Centres','Institutional Buildings','Mixed-Use Developments','Renovations & Refurbishments'],
    'compare' => [
      ['Design Flexibility',    'Standard: Limited',      'Custom: Unlimited'],
      ['Thermal Performance',   'Standard glazing',       '✓ Low-e + thermal break'],
      ['Maintenance',           'Periodic resealing',     '✓ Minimal upkeep'],
      ['Lead Time',             'Stock: Weeks',           'Custom: Per schedule'],
      ['Code Compliant',        'Varies',                 '✓ Fully engineered'],
      ['Support',               'Multiple trades',        '✓ One team'],
    ],
    'cta_title' => 'Planning a Commercial Facade or Custom Elevation?',
    'cta_sub'   => 'Talk to The Mester team early in your project — we work from concept through to installation.',
  ],

];

/* ── ICONS ───────────────────────────────────────────────────────────────── */
function mester_sdi_icon($n) {
  $i = [
    'shield'   => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
    'tool'     => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>',
    'truck'    => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>',
    'check'    => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>',
    'tag'      => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>',
    'settings' => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>',
    'star'     => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>',
    'sun'      => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>',
    'layers'   => '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>',
  ];
  return $i[$n] ?? $i['check'];
}

$slug = get_post_field('post_name', get_post());
$d    = $services[$slug] ?? $services['railings'];
?>

<!-- ═══ HERO ═══════════════════════════════════════════════════════════ -->
<div class="sdi-hero">
  <div class="sdi-hero-bg"><img src="<?php echo esc_url($d['hero_img']); ?>" alt="<?php the_title_attribute(); ?>"></div>
  <div class="sdi-hero-overlay"></div>
  <div class="sdi-hero-content max-w">
    <nav class="sdi-breadcrumb">
      <a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span>/</span>
      <a href="<?php echo esc_url(home_url('/services/')); ?>">Services</a><span>/</span>
      <span><?php the_title(); ?></span>
    </nav>
    <p class="sdi-eyebrow"><?php echo esc_html($d['eyebrow']); ?></p>
    <h1 class="sdi-hero-title"><?php echo esc_html($d['title']); ?> <em><?php echo esc_html($d['title_em']); ?></em></h1>
    <p class="sdi-hero-sub"><?php echo esc_html($d['subtitle']); ?></p>
    <div class="sdi-hero-btns">
      <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn-gold">Get a Free Quote</a>
      <a href="<?php echo esc_url(home_url('/portfolio/')); ?>" class="btn btn-outline">View Our Work</a>
    </div>
  </div>
</div>

<!-- ═══ INTRO 2-COL ════════════════════════════════════════════════════ -->
<section class="sdi-intro-section">
  <div class="max-w">
    <div class="sdi-intro-grid">
      <div class="sdi-intro-image reveal">
        <img src="<?php echo esc_url($d['abt_img']); ?>" alt="<?php the_title_attribute(); ?>">
        <div class="sdi-intro-badge">
          <span class="sdi-badge-num"><?php echo esc_html($d['badge'][0]); ?></span>
          <span class="sdi-badge-lbl"><?php echo esc_html($d['badge'][1]); ?></span>
        </div>
      </div>
      <div class="reveal reveal-delay-2">
        <span class="section-label"><?php the_title(); ?></span>
        <h2 class="section-title">Why Choose <em>The Mester?</em></h2>
        <div class="gold-line"></div>
        <p class="sdi-body"><?php echo esc_html($d['intro']); ?></p>
        <p class="sdi-body" style="margin-top:20px;"><?php echo esc_html($d['intro2']); ?></p>
        <div style="margin-top:36px;display:flex;gap:16px;flex-wrap:wrap;">
          <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn-gold">Request a Free Quote</a>
          <a href="<?php echo esc_url(home_url('/portfolio/')); ?>" class="btn btn-outline">View Our Portfolio</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══ PRODUCTS WE SUPPLY ════════════════════════════════════════════ -->
<section class="sdi-products-section">
  <div class="max-w">
    <div class="reveal" style="text-align:center;">
      <span class="section-label">Products We Supply &amp; Install</span>
      <h2 class="section-title">Our Full <em><?php the_title(); ?> Range</em></h2>
      <div class="gold-line" style="margin:24px auto;"></div>
      <p class="sdi-section-intro">Every product below is available for supply only or complete supply-and-install. Contractor pricing and bulk orders available.</p>
    </div>
    <div class="sdi-product-grid">
      <?php foreach ($d['products'] as $i => $prod) :
        $dc = 'reveal' . ($i % 3 > 0 ? ' reveal-delay-' . ($i % 3) : '');
      ?>
      <div class="sdi-product-card <?php echo $dc; ?>">
        <div class="sdi-product-num"><?php printf('%02d', $i + 1); ?></div>
        <h3 class="sdi-product-name"><?php echo esc_html($prod[0]); ?></h3>
        <p class="sdi-product-desc"><?php echo esc_html($prod[1]); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══ KEY FEATURES ══════════════════════════════════════════════════ -->
<section class="sdi-features-section">
  <div class="max-w">
    <div class="reveal" style="text-align:center;">
      <span class="section-label">What Sets Us Apart</span>
      <h2 class="section-title">The Mester <em>Difference</em></h2>
      <div class="gold-line" style="margin:24px auto;"></div>
    </div>
    <div class="sdi-feature-grid">
      <?php foreach ($d['features'] as $i => $feat) :
        $dc = 'reveal' . ($i % 3 > 0 ? ' reveal-delay-' . ($i % 3) : '');
      ?>
      <div class="sdi-feature-card <?php echo $dc; ?>">
        <div class="sdi-feature-icon"><?php echo mester_sdi_icon($feat[1]); ?></div>
        <h3 class="sdi-feature-title"><?php echo esc_html($feat[0]); ?></h3>
        <p class="sdi-feature-desc"><?php echo esc_html($feat[2]); ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══ APPLICATIONS ══════════════════════════════════════════════════ -->
<section class="sdi-uses-section">
  <div class="max-w">
    <div class="sdi-uses-inner reveal">
      <div>
        <span class="section-label">Applications</span>
        <h2 class="section-title">Where We <em>Install</em></h2>
        <div class="gold-line"></div>
        <p class="sdi-body" style="margin-top:24px;">Our <?php the_title(); ?> systems are used across a wide range of residential, commercial and custom projects. We take on jobs of any scale — from a single residential installation to full commercial contracts.</p>
        <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn-gold" style="margin-top:36px;">Discuss Your Project</a>
      </div>
      <div class="sdi-uses-tags">
        <?php foreach ($d['uses'] as $use) : ?>
        <span class="sdi-use-tag"><?php echo esc_html($use); ?></span>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- ═══ COMPARISON ════════════════════════════════════════════════════ -->
<section class="sdi-compare-section">
  <div class="max-w">
    <div class="reveal" style="text-align:center;">
      <span class="section-label">How We Compare</span>
      <h2 class="section-title">Aluminium vs <em>The Alternatives</em></h2>
      <div class="gold-line" style="margin:24px auto;"></div>
    </div>
    <div class="sdi-table-wrap reveal">
      <table class="sdi-compare-table">
        <thead>
          <tr><th>Feature</th><th>Alternative</th><th class="sdi-th-gold">The Mester — Aluminium</th></tr>
        </thead>
        <tbody>
          <?php foreach ($d['compare'] as $row) : ?>
          <tr>
            <td class="sdi-td-feat"><?php echo esc_html($row[0]); ?></td>
            <td class="sdi-td-alt"><?php echo esc_html($row[1]); ?></td>
            <td class="sdi-td-gold"><?php echo esc_html($row[2]); ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- ═══ PROCESS ═══════════════════════════════════════════════════════ -->
<section class="sdi-process-section">
  <div class="max-w">
    <div class="reveal" style="text-align:center;">
      <span class="section-label">How It Works</span>
      <h2 class="section-title">From First Call to <em>Final Inspection</em></h2>
      <div class="gold-line" style="margin:24px auto;"></div>
    </div>
    <div class="sdi-process-grid">
      <div class="sdi-process-step reveal">
        <div class="sdi-step-num">01</div>
        <h3 class="sdi-step-title">Free Consultation</h3>
        <p class="sdi-step-desc">We visit your site, take precise measurements and discuss your exact requirements. No commitment required at this stage.</p>
      </div>
      <div class="sdi-process-step reveal reveal-delay-1">
        <div class="sdi-step-num">02</div>
        <h3 class="sdi-step-title">Quote &amp; Design</h3>
        <p class="sdi-step-desc">We prepare a detailed, fixed-price quote with full drawings. Transparent pricing — no hidden costs, no surprises on completion.</p>
      </div>
      <div class="sdi-process-step reveal reveal-delay-2">
        <div class="sdi-step-num">03</div>
        <h3 class="sdi-step-title">In-House Fabrication</h3>
        <p class="sdi-step-desc">Our team fabricates every component in our own facility to exact spec — from raw material to finished product, controlled at every step.</p>
      </div>
      <div class="sdi-process-step reveal reveal-delay-3">
        <div class="sdi-step-num">04</div>
        <h3 class="sdi-step-title">Expert Installation</h3>
        <p class="sdi-step-desc">Our certified installers complete the job cleanly and on schedule. We do a full site walkthrough with you before we leave.</p>
      </div>
    </div>
  </div>
</section>

<!-- ═══ CTA ═══════════════════════════════════════════════════════════ -->
<section class="cta-section">
  <div class="cta-bg"><img src="https://images.unsplash.com/photo-1600585154526-990dced4db0d?w=1920&q=80" alt="The Mester"></div>
  <div class="cta-content">
    <div>
      <h2><?php echo esc_html($d['cta_title']); ?></h2>
      <p><?php echo esc_html($d['cta_sub']); ?></p>
    </div>
    <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn-gold">Get a Free Quote</a>
  </div>
</section>

<?php get_footer(); ?>
