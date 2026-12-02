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
    ],
];
