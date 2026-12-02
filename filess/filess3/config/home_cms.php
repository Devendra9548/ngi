<?php

/*
|--------------------------------------------------------------------------
| Home Page CMS - section definitions
|--------------------------------------------------------------------------
| Naya section / field add karna ho to sirf yahin add karo, admin form
| apne aap ban jayega. Phir home.blade.php me $cms->get('section','key')
| ya $cms->items('section.group') se use karo.
|
| field types : text | textarea | html | url | number | image | video
| item columns: title, subtitle, description, image, image_mobile, link, button_text
*/

$img = fn ($label, $hint = null) => ['label' => $label, 'type' => 'image', 'hint' => $hint];

// har inner page ka top banner
$banner = fn () => [
    'banner_title' => ['label' => 'Banner title', 'type' => 'text'],
    'banner_text'  => ['label' => 'Banner sub-text', 'type' => 'text'],
    'banner_image' => ['label' => 'Banner background image', 'type' => 'image', 'hint' => 'Recommended 1920x600'],
];
$tag     = ['label' => 'Small tag', 'type' => 'text'];
$heading = ['label' => 'Heading', 'type' => 'text'];
$span    = ['label' => 'Heading (coloured part)', 'type' => 'text'];
$intro   = ['label' => 'Intro text', 'type' => 'textarea'];
$icon    = ['label' => 'Icon class', 'type' => 'text', 'hint' => 'Bootstrap icon, e.g. bi bi-laptop  (icons.getbootstrap.com)'];

return [
    'sections' => [

        'global' => [
            'label' => 'Site Info (Header / Footer)',
            'icon'  => 'fa-gear',
            'desc'  => 'Top bar phone, email, social links, Donate button aur preloader text.',
            'fields' => [
                'phone'          => ['label' => 'Phone', 'type' => 'text'],
                'email'          => ['label' => 'Email', 'type' => 'text'],
                'instagram'      => ['label' => 'Instagram URL', 'type' => 'url'],
                'youtube'        => ['label' => 'YouTube URL', 'type' => 'url'],
                'address'        => ['label' => 'Registered office address', 'type' => 'textarea'],
                'donate_link'    => ['label' => 'Donate Now button link', 'type' => 'url'],
                'preloader_text' => ['label' => 'Preloader tagline', 'type' => 'text'],
            ],
        ],

        'hero' => [
            'label' => 'Hero Banner Slider',
            'icon'  => 'fa-images',
            'desc'  => 'Sabse upar ke slider ki images (desktop + mobile).',
            'fields' => [],
            'groups' => [
                'slides' => [
                    'label' => 'Slide',
                    'fields' => [
                        'image'        => $img('Desktop image', 'Recommended 1920x800 webp'),
                        'image_mobile' => $img('Mobile image', 'Recommended 800x900 webp'),
                        'title'        => ['label' => 'Alt text (SEO)', 'type' => 'text'],
                    ],
                ],
            ],
        ],

        'focus' => [
            'label' => 'About Intro + Focus Cards',
            'icon'  => 'fa-circle-info',
            'desc'  => '"Build My School Mission" heading aur neeche ke circle cards.',
            'fields' => [
                'tag'          => ['label' => 'Small tag', 'type' => 'text'],
                'heading'      => ['label' => 'Heading', 'type' => 'text'],
                'heading_span' => ['label' => 'Heading (coloured part)', 'type' => 'text'],
                'quote'        => ['label' => 'Quote line', 'type' => 'textarea'],
            ],
            'groups' => [
                'cards' => [
                    'label' => 'Card',
                    'fields' => [
                        'image' => $img('Icon / illustration'),
                        'title' => ['label' => 'Label', 'type' => 'text'],
                    ],
                ],
            ],
        ],

        'about' => [
            'label' => 'About - NextGen Impact',
            'icon'  => 'fa-people-group',
            'desc'  => 'Image + text wala pehla about block.',
            'fields' => [
                'image'        => $img('Image'),
                'heading'      => ['label' => 'Heading', 'type' => 'text'],
                'heading_span' => ['label' => 'Heading (coloured part)', 'type' => 'text'],
                'para1'        => ['label' => 'Paragraph 1', 'type' => 'html'],
                'para2'        => ['label' => 'Paragraph 2', 'type' => 'html'],
                'button_text'  => ['label' => 'Button text', 'type' => 'text'],
                'button_link'  => ['label' => 'Button link', 'type' => 'url'],
            ],
        ],

        'goal' => [
            'label' => 'Our Future Goal (India map)',
            'icon'  => 'fa-bullseye',
            'desc'  => 'Future goal text. Map code page me hi rehta hai.',
            'fields' => [
                'heading'      => ['label' => 'Heading', 'type' => 'text'],
                'heading_span' => ['label' => 'Heading (coloured part)', 'type' => 'text'],
                'para1'        => ['label' => 'Paragraph 1', 'type' => 'html'],
                'para2'        => ['label' => 'Paragraph 2', 'type' => 'html'],
                'button_text'  => ['label' => 'Button text', 'type' => 'text'],
                'button_link'  => ['label' => 'Button link', 'type' => 'url'],
            ],
        ],

        'numbers' => [
            'label' => 'Every Number Tells A Story (Counters)',
            'icon'  => 'fa-chart-simple',
            'desc'  => 'Left image, intro text aur counters.',
            'fields' => [
                'image'        => $img('Left image'),
                'heading'      => ['label' => 'Heading', 'type' => 'text'],
                'heading_span' => ['label' => 'Heading (coloured part)', 'type' => 'text'],
                'intro'        => ['label' => 'Intro paragraph', 'type' => 'html'],
            ],
            'groups' => [
                'stats' => [
                    'label' => 'Counter',
                    'fields' => [
                        'title'       => ['label' => 'Number', 'type' => 'number'],
                        'description' => ['label' => 'Label', 'type' => 'text'],
                    ],
                ],
            ],
        ],

        'stories' => [
            'label' => 'Success Stories',
            'icon'  => 'fa-star',
            'desc'  => 'Success story cards (image, title, text).',
            'fields' => [
                'heading'      => ['label' => 'Heading', 'type' => 'text'],
                'heading_span' => ['label' => 'Heading (coloured part)', 'type' => 'text'],
                'button_text'  => ['label' => 'Button text', 'type' => 'text'],
                'button_link'  => ['label' => 'Button link', 'type' => 'url'],
            ],
            'groups' => [
                'cards' => [
                    'label' => 'Story',
                    'fields' => [
                        'image'       => $img('Image'),
                        'title'       => ['label' => 'Title', 'type' => 'text'],
                        'description' => ['label' => 'Short text', 'type' => 'textarea'],
                        'link'        => ['label' => 'Link (optional)', 'type' => 'url'],
                    ],
                ],
            ],
        ],

        'impact' => [
            'label' => 'Areas of Impact + Video',
            'icon'  => 'fa-hand-holding-heart',
            'desc'  => 'Impact areas icons aur neeche ka video.',
            'fields' => [
                'tag'          => ['label' => 'Small tag', 'type' => 'text'],
                'heading'      => ['label' => 'Heading', 'type' => 'text'],
                'heading_span' => ['label' => 'Heading (coloured part)', 'type' => 'text'],
                'video'        => ['label' => 'Video (mp4)', 'type' => 'video'],
            ],
            'groups' => [
                'areas' => [
                    'label' => 'Area',
                    'fields' => [
                        'image' => $img('Image'),
                        'title' => ['label' => 'Label', 'type' => 'text'],
                    ],
                ],
            ],
        ],

        'mission' => [
            'label' => 'Be Part of the Mission (Donate block)',
            'icon'  => 'fa-handshake-angle',
            'desc'  => 'Quote, 3 images, schools count aur Donate button.',
            'fields' => [
                'quote'         => ['label' => 'Top quote', 'type' => 'textarea'],
                'main_image'    => $img('Big left image'),
                'main_text'     => ['label' => 'Text on big image', 'type' => 'text'],
                'side_image_1'  => $img('Right image 1'),
                'side_image_2'  => $img('Right image 2'),
                'text'          => ['label' => 'Main text', 'type' => 'textarea'],
                'number'        => ['label' => 'Highlight (e.g. 3 Schools)', 'type' => 'text'],
                'last_text'     => ['label' => 'Last line', 'type' => 'html'],
                'button_text'   => ['label' => 'Button text', 'type' => 'text'],
                'button_link'   => ['label' => 'Button link', 'type' => 'url'],
                'divider_image' => $img('Girls divider image (below block)'),
            ],
        ],

        'actions' => [
            'label' => 'Take Actions',
            'icon'  => 'fa-bolt',
            'desc'  => 'Do bade action cards (Support a School / Join the Mission).',
            'fields' => [
                'heading'      => ['label' => 'Heading', 'type' => 'text'],
                'heading_span' => ['label' => 'Heading (coloured part)', 'type' => 'text'],
            ],
            'groups' => [
                'cards' => [
                    'label' => 'Action card',
                    'max'   => 2,
                    'fields' => [
                        'image'       => $img('Image'),
                        'button_text' => ['label' => 'Button text', 'type' => 'text'],
                        'link'        => ['label' => 'Button link', 'type' => 'url'],
                    ],
                ],
            ],
        ],

        'testimonials' => [
            'label' => 'Testimonials',
            'icon'  => 'fa-comments',
            'desc'  => 'Donor reviews aur dono side ki faces (5-5).',
            'fields' => [
                'bg_title'     => ['label' => 'Big background word', 'type' => 'text'],
                'heading'      => ['label' => 'Heading', 'type' => 'text'],
                'heading_span' => ['label' => 'Heading (coloured part)', 'type' => 'text'],
            ],
            'groups' => [
                'slides' => [
                    'label' => 'Testimonial',
                    'fields' => [
                        'description' => ['label' => 'Review text', 'type' => 'textarea'],
                        'title'       => ['label' => 'Name', 'type' => 'text'],
                        'subtitle'    => ['label' => 'Place', 'type' => 'text'],
                    ],
                ],
                'left_images' => [
                    'label' => 'Left face',
                    'max'   => 5,
                    'fields' => ['image' => $img('Photo')],
                ],
                'right_images' => [
                    'label' => 'Right face',
                    'max'   => 5,
                    'fields' => ['image' => $img('Photo')],
                ],
            ],
        ],

        'blogs' => [
            'label' => 'Our Blogs (home page)',
            'icon'  => 'fa-blog',
            'desc'  => 'Blogs ab automatic latest blogs se aate hain. Yahan sirf heading/count.',
            'fields' => [
                'heading'      => ['label' => 'Heading', 'type' => 'text'],
                'heading_span' => ['label' => 'Heading (coloured part)', 'type' => 'text'],
                'count'        => ['label' => 'How many latest blogs', 'type' => 'number'],
                'button_text'  => ['label' => 'Button text', 'type' => 'text'],
            ],
        ],

        'faq' => [
            'label' => 'FAQs',
            'icon'  => 'fa-circle-question',
            'desc'  => 'Questions aur answers.',
            'fields' => [
                'heading' => ['label' => 'Heading', 'type' => 'text'],
            ],
            'groups' => [
                'items' => [
                    'label' => 'FAQ',
                    'fields' => [
                        'title'       => ['label' => 'Question', 'type' => 'text'],
                        'description' => ['label' => 'Answer', 'type' => 'textarea'],
                    ],
                ],
            ],
        ],
        /* ============================ ABOUT PAGE ============================ */

        'about_banner' => [
            'label' => 'Banner', 'icon' => 'fa-image', 'desc' => 'About page ka top banner.',
            'fields' => $banner(),
        ],

        'about_intro' => [
            'label' => 'Intro paragraph + image', 'icon' => 'fa-align-center', 'desc' => 'Banner ke neeche ka bada paragraph aur image.',
            'fields' => [
                'text'  => ['label' => 'Paragraph', 'type' => 'textarea'],
                'image' => $img('Image'),
            ],
        ],

        'about_story' => [
            'label' => 'About / Vision / Mission rows', 'icon' => 'fa-eye', 'desc' => 'Image + text rows (left-right alternate hote hain).',
            'fields' => [],
            'groups' => [
                'rows' => [
                    'label' => 'Row',
                    'fields' => [
                        'title'    => ['label' => 'Tag (About Us / Our Vision ...)', 'type' => 'text'],
                        'subtitle' => ['label' => 'Anchor id (menu link ke liye, optional)', 'type' => 'text', 'hint' => 'e.g. OurVision'],
                        'description' => ['label' => 'Text', 'type' => 'textarea'],
                        'image'    => $img('Image'),
                    ],
                ],
            ],
        ],

        'about_objectives' => [
            'label' => 'Project Objectives', 'icon' => 'fa-bullseye', 'desc' => 'Numbered objective cards.',
            'fields' => ['tag' => $tag, 'heading' => $heading, 'heading_span' => $span, 'intro' => $intro],
            'groups' => [
                'cards' => [
                    'label' => 'Objective',
                    'fields' => [
                        'icon' => $icon,
                        'title' => ['label' => 'Title', 'type' => 'text'],
                        'description' => ['label' => 'Text', 'type' => 'textarea'],
                    ],
                ],
            ],
        ],

        'about_components' => [
            'label' => 'Project Components', 'icon' => 'fa-cubes', 'desc' => 'What We Deliver list.',
            'fields' => ['tag' => $tag, 'heading' => $heading, 'heading_span' => $span, 'intro' => $intro],
            'groups' => [
                'items' => [
                    'label' => 'Component',
                    'fields' => [
                        'icon' => $icon,
                        'label' => ['label' => 'Small label (DIGITAL LEARNING)', 'type' => 'text'],
                        'title' => ['label' => 'Title', 'type' => 'text'],
                        'description' => ['label' => 'Text', 'type' => 'textarea'],
                    ],
                ],
            ],
        ],

        'about_schools' => [
            'label' => 'Schools Covered', 'icon' => 'fa-school', 'desc' => 'School cards aur neeche ki stats strip.',
            'fields' => ['tag' => $tag, 'heading' => $heading, 'heading_span' => $span, 'intro' => $intro,
                         'head_label' => ['label' => 'Label above head name', 'type' => 'text']],
            'groups' => [
                'schools' => [
                    'label' => 'School',
                    'fields' => [
                        'icon' => $icon,
                        'title' => ['label' => 'School name', 'type' => 'text'],
                        'description' => ['label' => 'Address', 'type' => 'textarea'],
                        'head_name' => ['label' => 'Head of institution - name', 'type' => 'text'],
                        'head_role' => ['label' => 'Head of institution - designation', 'type' => 'text'],
                    ],
                ],
                'stats' => [
                    'label' => 'Stat',
                    'max' => 3,
                    'fields' => [
                        'icon' => $icon,
                        'title' => ['label' => 'Value', 'type' => 'text'],
                        'description' => ['label' => 'Label', 'type' => 'text'],
                    ],
                ],
            ],
        ],

        'about_method' => [
            'label' => 'Implementation Methodology', 'icon' => 'fa-list-check', 'desc' => 'Step-by-step timeline.',
            'fields' => ['tag' => $tag, 'heading' => $heading, 'heading_span' => $span, 'intro' => $intro],
            'groups' => [
                'steps' => [
                    'label' => 'Step',
                    'fields' => [
                        'icon' => $icon,
                        'title' => ['label' => 'Title', 'type' => 'text'],
                        'description' => ['label' => 'Text', 'type' => 'textarea'],
                    ],
                ],
            ],
        ],

        'about_outcomes' => [
            'label' => 'Expected Impact & Outcomes', 'icon' => 'fa-chart-line', 'desc' => 'Journey timeline.',
            'fields' => ['tag' => $tag, 'heading' => $heading, 'heading_span' => $span, 'intro' => $intro],
            'groups' => [
                'items' => [
                    'label' => 'Outcome',
                    'fields' => [
                        'icon' => $icon,
                        'label' => ['label' => 'Small label (LEARNING EXPERIENCE)', 'type' => 'text'],
                        'title' => ['label' => 'Title', 'type' => 'text'],
                        'description' => ['label' => 'Text', 'type' => 'textarea'],
                    ],
                ],
            ],
        ],

        'about_cta' => [
            'label' => 'Closing Donate block', 'icon' => 'fa-heart', 'desc' => '"Let\'s build a better childhood" block.',
            'fields' => [
                'heading_a' => ['label' => 'Heading line 1', 'type' => 'text'],
                'heading_b' => ['label' => 'Heading line 2 (bold)', 'type' => 'text'],
                'bg_word'   => ['label' => 'Big background word', 'type' => 'text'],
                'text'      => ['label' => 'Description', 'type' => 'textarea'],
                'button_text' => ['label' => 'Button text', 'type' => 'text'],
                'button_link' => ['label' => 'Button link', 'type' => 'url'],
                'note'      => ['label' => 'Note beside button', 'type' => 'text'],
            ],
            'groups' => [
                'stats' => [
                    'label' => 'Number',
                    'max' => 3,
                    'fields' => [
                        'title' => ['label' => 'Number / symbol', 'type' => 'text'],
                        'label' => ['label' => 'Label (<br> se line break)', 'type' => 'html'],
                    ],
                ],
            ],
        ],

        /* ============================ OUR TEAM ============================ */

        'team' => [
            'label' => 'Team Page', 'icon' => 'fa-people-group',
            'desc' => 'Banner, heading aur team members. Ye members About page ke Team section me bhi dikhte hain.',
            'fields' => $banner() + ['tag' => $tag, 'heading' => $heading, 'heading_span' => $span, 'para' => $intro],
            'groups' => [
                'members' => [
                    'label' => 'Member',
                    'fields' => [
                        'image' => $img('Photo', 'Square photo, 400x400'),
                        'title' => ['label' => 'Name', 'type' => 'text'],
                        'subtitle' => ['label' => 'Designation', 'type' => 'text'],
                        'organisation' => ['label' => 'Organisation', 'type' => 'text'],
                        'description' => ['label' => 'Bio', 'type' => 'textarea'],
                        'focus' => ['label' => 'Focus areas', 'type' => 'text'],
                        'email' => ['label' => 'Email (khali = hide)', 'type' => 'text'],
                        'phone' => ['label' => 'Phone (khali = hide)', 'type' => 'text'],
                        'facebook' => ['label' => 'Facebook URL (khali = hide)', 'type' => 'url'],
                        'x' => ['label' => 'X / Twitter URL', 'type' => 'url'],
                        'linkedin' => ['label' => 'LinkedIn URL', 'type' => 'url'],
                        'instagram' => ['label' => 'Instagram URL', 'type' => 'url'],
                    ],
                ],
            ],
        ],

        /* ============================ GALLERY ============================ */

        'gallery' => [
            'label' => 'Gallery Page', 'icon' => 'fa-photo-film',
            'desc' => 'Banner, heading aur photos. Bahut saari photos ek saath "Bulk upload" se daalo.',
            'fields' => $banner() + ['tag' => $tag, 'heading' => $heading, 'heading_span' => $span, 'para' => $intro],
            'groups' => [
                'images' => [
                    'label' => 'Photo',
                    'bulk'  => 'image',
                    'fields' => [
                        'image' => $img('Photo'),
                        'category' => ['label' => 'Category (filter button banta hai)', 'type' => 'text'],
                        'tag' => ['label' => 'Label on photo', 'type' => 'text'],
                        'alt' => ['label' => 'Alt text (SEO)', 'type' => 'text'],
                    ],
                ],
            ],
        ],

        /* ============================ BLOG ============================ */

        'blog_page' => [
            'label' => 'Blog Listing Page', 'icon' => 'fa-blog',
            'desc' => 'Banner aur toolbar text. Blogs khud ko "Blogs" menu se add/edit karo.',
            'fields' => $banner() + [
                'eyebrow'     => ['label' => 'Small text (Explore)', 'type' => 'text'],
                'toolbar_title' => ['label' => 'Toolbar title', 'type' => 'text'],
                'search_placeholder' => ['label' => 'Search placeholder', 'type' => 'text'],
                'per_page'    => ['label' => 'Blogs per page', 'type' => 'number'],
            ],
        ],

        /* ============================ CONTACT ============================ */

        'contact' => [
            'label' => 'Contact Page', 'icon' => 'fa-address-book',
            'desc' => 'Phone / email / address "Header & Footer" (Site Info) se aate hain.',
            'fields' => $banner() + [
                'support_heading' => ['label' => 'Support heading', 'type' => 'text'],
                'support_span'    => ['label' => 'Support heading (coloured)', 'type' => 'text'],
                'support_image'   => $img('Support left image'),
                'card_line1'      => ['label' => 'Right card line 1', 'type' => 'text'],
                'card_line2'      => ['label' => 'Right card line 2', 'type' => 'text'],
                'card_image'      => $img('Right card image'),
                'card_button'     => ['label' => 'Right card button text', 'type' => 'text'],
                'cp_heading'      => ['label' => 'Form section heading', 'type' => 'text'],
                'cp_span'         => ['label' => 'Form section heading (coloured)', 'type' => 'text'],
                'cp_text'         => ['label' => 'Form left text', 'type' => 'text'],
                'cp_image'        => $img('Form left image'),
                'office_heading'  => ['label' => 'Offices heading', 'type' => 'text'],
                'office_span'     => ['label' => 'Offices heading (coloured)', 'type' => 'text'],
                'office_label'    => ['label' => 'Address label', 'type' => 'text'],
                'office_button'   => ['label' => 'Offices button text', 'type' => 'text'],
            ],
        ],

        /* ============================ POLICIES ============================ */

        'privacy' => [
            'label' => 'Privacy Policy', 'icon' => 'fa-shield-halved',
            'desc' => 'Sections add / edit / reorder karo. Contents list apne aap ban jati hai.',
            'fields' => $banner() + [
                'summary_title' => ['label' => 'Summary box title', 'type' => 'text'],
                'summary'       => ['label' => 'Summary text', 'type' => 'richhtml'],
                'toc_title'     => ['label' => 'Contents title', 'type' => 'text'],
                'note'          => ['label' => 'Footer note', 'type' => 'text'],
            ],
            'groups' => [
                'sections' => [
                    'label' => 'Section',
                    'fields' => [
                        'title'    => ['label' => 'Section title', 'type' => 'text'],
                        'subtitle' => ['label' => 'Anchor id (e.g. collect)', 'type' => 'text'],
                        'description' => ['label' => 'Content (HTML allowed: p, ul, li, table, b, a ...)', 'type' => 'richhtml'],
                    ],
                ],
            ],
        ],

        'terms' => [
            'label' => 'Terms & Conditions', 'icon' => 'fa-file-contract',
            'desc' => 'Sections add / edit / reorder karo. Contents list apne aap ban jati hai.',
            'fields' => $banner() + [
                'summary_title' => ['label' => 'Summary box title', 'type' => 'text'],
                'summary'       => ['label' => 'Summary text', 'type' => 'richhtml'],
                'toc_title'     => ['label' => 'Contents title', 'type' => 'text'],
                'note'          => ['label' => 'Footer note', 'type' => 'text'],
            ],
            'groups' => [
                'sections' => [
                    'label' => 'Section',
                    'fields' => [
                        'title'    => ['label' => 'Section title', 'type' => 'text'],
                        'subtitle' => ['label' => 'Anchor id (e.g. donations)', 'type' => 'text'],
                        'description' => ['label' => 'Content (HTML allowed: p, ul, li, table, b, a ...)', 'type' => 'richhtml'],
                    ],
                ],
            ],
        ],
    ],

    /* ---------------------------------------------------------------
     | Admin me dikhne wale page-tabs (sidebar + tabs)
     * --------------------------------------------------------------- */
    'pages' => [
        'home' => ['label' => 'Home', 'icon' => 'fa-house', 'url' => '/',
            'sections' => ['hero', 'focus', 'about', 'goal', 'numbers', 'stories', 'impact', 'mission', 'actions', 'testimonials', 'blogs', 'faq']],
        'about' => ['label' => 'About Us', 'icon' => 'fa-circle-info', 'url' => '/about',
            'sections' => ['about_banner', 'about_intro', 'about_story', 'about_objectives', 'about_components', 'about_schools', 'about_method', 'about_outcomes', 'about_cta']],
        'team' => ['label' => 'Our Team', 'icon' => 'fa-people-group', 'url' => '/our-team', 'sections' => ['team']],
        'gallery' => ['label' => 'Gallery', 'icon' => 'fa-photo-film', 'url' => '/gallery', 'sections' => ['gallery']],
        'blog' => ['label' => 'Blog Page', 'icon' => 'fa-blog', 'url' => '/blog', 'sections' => ['blog_page']],
        'contact' => ['label' => 'Contact Us', 'icon' => 'fa-address-book', 'url' => '/contact-us', 'sections' => ['contact']],
        'privacy' => ['label' => 'Privacy Policy', 'icon' => 'fa-shield-halved', 'url' => '/privacy-policy', 'sections' => ['privacy']],
        'terms' => ['label' => 'Terms & Conditions', 'icon' => 'fa-file-contract', 'url' => '/terms-and-conditions', 'sections' => ['terms']],
        'site' => ['label' => 'Header & Footer', 'icon' => 'fa-gear', 'url' => '/', 'sections' => ['global']],
    ],
];
