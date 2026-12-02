<?php

namespace Database\Seeders;

use App\Models\HomeContent;
use App\Models\HomeItem;
use App\Services\HomeCms;
use Illuminate\Database\Seeder;

/**
 * About, Team, Gallery, Blog, Contact, Privacy, Terms ka maujooda content DB me daalta hai.
 * Home page ko touch nahi karta (wo HomeCmsSeeder me hai).
 *
 *   php artisan db:seed --class=PagesCmsSeeder
 */
class PagesCmsSeeder extends Seeder
{
    private function c(string $section, array $values): void
    {
        foreach ($values as $key => $value) {
            HomeContent::updateOrCreate(['section' => $section, 'key' => $key], ['value' => $value]);
        }
    }

    private function items(string $path, array $rows): void
    {
        HomeItem::where('section', $path)->delete();
        foreach ($rows as $i => $row) {
            $item = new HomeItem(['section' => $path, 'sort_order' => $i + 1, 'is_active' => true]);
            foreach ($row as $k => $v) {
                $item->setField($k, $v);
            }
            $item->save();
        }
    }

    private function json(string $name): array
    {
        return json_decode(file_get_contents(database_path("seeders/data/$name.json")), true);
    }

    public function run(): void
    {
        $this->c('global', [
            'address' => 'Plot No. 36, Portion Left, Ground Floor, Block-F14, Phase II, Model Town, Delhi – 110009',
        ]);

        /* ---------------------------------------------------- ABOUT */
        $this->c('about_banner', ['banner_title' => 'About Us', 'banner_text' => 'We are here always..', 'banner_image' => '/assets/imgs/banners/about-us.webp']);
        $this->c('about_intro', [
            'text' => 'Earth Initiative Foundation is a registered non-governmental organization working to strengthen education and child development through Corporate Social Responsibility (CSR) initiatives. Under its flagship CSR programme, NextGen Impact, the Foundation has launched the \'Build My School Mission\' in Rajasthan, guided by the philosophy: "Let\'s not just build school, let\'s build a childhood worth remembering."',
            'image' => '/assets/imgs/3/2%20(12).webp',
        ]);
        $this->items('about_story.rows', [
            ['title' => 'About Us', 'subtitle' => '', 'image' => '/assets/imgs/3/2%20(38).webp', 'description' => 'The mission focuses on strengthening government schools in under-served rural areas by upgrading learning infrastructure and improving basic student amenities. A commitment to equitable, joyful, and technology-enabled education for children from rural and economically weaker backgrounds.'],
            ['title' => 'Our Vision', 'subtitle' => 'OurVision', 'image' => '/assets/imgs/3/2%20(47).webp', 'description' => 'A future where every government school inspires curiosity, nurtures creativity, and empowers every child through joyful learning, scientific exploration, innovation, and life skills to reach their fullest potential.'],
            ['title' => 'Our Mission', 'subtitle' => '', 'image' => '/assets/imgs/3/2%20(35).webp', 'description' => 'Our mission is to create spaces where children feel safe, inspired, and excited to learn every day.'],
        ]);

        $this->c('about_objectives', ['tag' => 'Our Mission', 'heading' => 'Project', 'heading_span' => 'Objectives', 'intro' => 'Creating meaningful and sustainable change through technology, education, and community development.']);
        $this->items('about_objectives.cards', [
            ['icon' => 'bi bi-laptop', 'title' => 'Bridging the Digital Divide', 'description' => 'To bridge the digital divide by introducing modern, interactive teaching technology in government schools.'],
            ['icon' => 'bi bi-droplet', 'title' => 'Safe Drinking Water', 'description' => 'To provide safe and clean drinking water facilities for students and staff.'],
            ['icon' => 'bi bi-mortarboard', 'title' => 'Better Learning Environment', 'description' => 'To create a more inspiring, safe, and technology-enabled learning environment for children in rural Rajasthan.'],
            ['icon' => 'bi bi-person-workspace', 'title' => 'Faculty Capacity Building', 'description' => 'To build the capacity of school faculty through hands-on training on the use of the installed technology.'],
            ['icon' => 'bi bi-people', 'title' => 'Building Sustainable Partnerships', 'description' => 'To strengthen the partnership between civil society, CSR partners, and government schools for long-term, sustainable impact.'],
        ]);

        $this->c('about_components', ['tag' => 'What We Deliver', 'heading' => 'Project', 'heading_span' => 'Components', 'intro' => 'Key interventions designed to transform classrooms, improve infrastructure, and empower teachers.']);
        $this->items('about_components.items', [
            ['icon' => 'bi bi-display', 'label' => 'DIGITAL LEARNING', 'title' => 'AI Interactive Flat Panel Display', 'description' => 'An AI-enabled Interactive Flat Panel Display was installed in each school to enable digital and interactive learning. The Smartboard allows teachers to deliver multimedia-based lessons, access digital content, and make classroom learning more engaging and effective for students.'],
            ['icon' => 'bi bi-droplet-half', 'label' => 'HEALTH & HYGIENE', 'title' => 'Water Cooler with RO Unit', 'description' => 'A water cooler with RO unit was installed at each school to ensure a safe and clean drinking water facility for students and staff, addressing a basic but critical infrastructure gap in government school premises.'],
            ['icon' => 'bi bi-person-video3', 'label' => 'CAPACITY BUILDING', 'title' => 'Faculty Training', 'description' => 'A short, hands-on training session was conducted for school faculty at each location on the operation and effective classroom use of the Smartboard, ensuring the technology is put to sustained use after installation.'],
        ]);

        $this->c('about_schools', ['tag' => 'Project Reach', 'heading' => 'Schools Covered', 'heading_span' => 'Under the Project', 'intro' => 'The project was implemented across three government schools spread over two districts of Rajasthan — Churu and Nagaur.', 'head_label' => 'HEAD OF INSTITUTION']);
        $this->items('about_schools.schools', [
            ['icon' => 'bi bi-building', 'title' => 'Government Senior Secondary School', 'description' => 'Address: Near Municipality, Sahwa, Churu, Rajasthan – 331302', 'head_name' => 'Shri Mangilal Ji', 'head_role' => 'Principal'],
            ['icon' => 'bi bi-mortarboard', 'title' => 'Government Upper Primary School No. 3', 'description' => 'Address: Near Ramdev Temple, Sahwa, Churu, Rajasthan', 'head_name' => 'Smt. Pramila', 'head_role' => 'Headmistress'],
            ['icon' => 'bi bi-bank', 'title' => 'Shaheed Sumer Singh Sankhla Govt. Senior Secondary School', 'description' => 'Address: Jhatera, G.P. – Jhadisara, District Nagaur, Rajasthan', 'head_name' => 'Shri Bhag Chand Tiawri', 'head_role' => 'Principal'],
        ]);
        $this->items('about_schools.stats', [
            ['icon' => 'bi bi-buildings', 'title' => '03', 'description' => 'Government Schools'],
            ['icon' => 'bi bi-geo-alt', 'title' => '02', 'description' => 'Districts Covered'],
            ['icon' => 'bi bi-map', 'title' => 'Rajasthan', 'description' => 'Project State'],
        ]);

        $this->c('about_method', ['tag' => 'How We implemented', 'heading' => 'Implementation', 'heading_span' => 'Methodology', 'intro' => 'A structured, collaborative approach ensuring that every intervention reaches the schools effectively and sustainably.']);
        $this->items('about_method.steps', [
            ['icon' => 'bi bi-search', 'title' => 'School Identification', 'description' => 'Government schools in rural and economically weaker areas of Churu and Nagaur districts were identified in consultation with local authorities and school administration.'],
            ['icon' => 'bi bi-file-earmark-check', 'title' => 'Permission & Coordination', 'description' => 'Formal letters of permission and cooperation were sent to the Principal/Headmistress of each identified school, seeking approval for the site visit, survey, and installation.'],
            ['icon' => 'bi bi-clipboard2-check', 'title' => 'Site Visit & Survey', 'description' => 'A site visit/survey was conducted at each school to assess infrastructure, identify suitable space for installation, and check electrical points and other requirements.'],
            ['icon' => 'bi bi-tools', 'title' => 'Installation', 'description' => 'The AI Interactive Flat Panel Display (Smartboard) and Water Cooler were installed at each of the three schools.'],
            ['icon' => 'bi bi-person-video3', 'title' => 'Faculty Orientation', 'description' => 'A short training/orientation session was organized for teachers on operating the Smartboard for effective classroom use.'],
            ['icon' => 'bi bi-check2-circle', 'title' => 'Handover & Follow-up', 'description' => 'The facilities were formally handed over to the school administration, with a commitment to periodic follow-up to ensure continued and effective usage.'],
        ]);

        $this->c('about_outcomes', ['tag' => 'The Change We Aim To Create', 'heading' => 'Expected Impact', 'heading_span' => '& Outcomes', 'intro' => 'The project is designed to create meaningful change beyond infrastructure — improving learning, well-being, teacher capacity, and long-term educational outcomes.']);
        $this->items('about_outcomes.items', [
            ['icon' => 'bi bi-lightning-charge-fill', 'label' => 'LEARNING EXPERIENCE', 'title' => 'Enhanced Classroom Engagement', 'description' => 'Enhanced classroom engagement through interactive, technology-driven teaching methods.'],
            ['icon' => 'bi bi-droplet-fill', 'label' => 'HEALTH & WELL-BEING', 'title' => 'Improved Access to Safe Water', 'description' => 'Improved access to safe drinking water, contributing to better student health and attendance.'],
            ['icon' => 'bi bi-stars', 'label' => 'INCLUSIVE EDUCATION', 'title' => 'A More Inspiring Environment', 'description' => 'A more inspiring and dignified learning environment for children from rural and economically weaker backgrounds.'],
            ['icon' => 'bi bi-person-check-fill', 'label' => 'FACULTY DEVELOPMENT', 'title' => 'Strengthened Teaching Capacity', 'description' => 'Strengthened capacity of teaching staff to integrate digital tools into everyday classroom instruction.'],
            ['icon' => 'bi bi-globe2', 'label' => 'SUSTAINABLE CSR', 'title' => 'Long-Term Collaborative Impact', 'description' => 'A visible, lasting example of collaborative CSR impact in the education sector of rural Rajasthan.'],
        ]);

        $this->c('about_cta', [
            'heading_a' => 'Let\'s build a', 'heading_b' => 'better childhood.', 'bg_word' => 'IMPACT',
            'text' => 'The Build My School Mission is bringing smarter learning, better facilities and new possibilities to government schools across India. With our CSR partners, NextGen Impact continues to work towards creating school environments where every child can learn, imagine and grow with confidence.',
            'button_text' => 'Donate Now', 'button_link' => '#donate',
            'note' => 'Every contribution can help create a better learning environment.',
        ]);
        $this->items('about_cta.stats', [
            ['title' => '03', 'label' => 'Schools<br> supported'],
            ['title' => '01', 'label' => 'Mission<br> growing'],
            ['title' => '∞', 'label' => 'Possibilities<br> ahead'],
        ]);

        /* ---------------------------------------------------- TEAM */
        $this->c('team', [
            'banner_title' => 'Our Team', 'banner_text' => 'We are here always..', 'banner_image' => '/assets/imgs/our-team.jpeg',
            'tag' => 'Our Team', 'heading' => 'Meet Our', 'heading_span' => '- Team',
            'para' => 'Meet the passionate people working together to create meaningful change and lasting impact.',
        ]);
        $member = [
            'image' => '/assets/imgs/teams/sainshringdi-hojai.png', 'title' => 'Sainshringdi Hojai', 'subtitle' => 'Treasurer',
            'organisation' => 'Earth Initiative Foundation',
            'description' => 'Sainshringdi Hojai, Treasurer of Earth Initiative Foundation, brings a diverse perspective shaped by her Northeast Indian roots and upbringing in mainland India. Inspired by her life experiences, she is committed to social impact, inclusive education, and giving back to society.',
            'focus' => 'Social impact, inclusive education, community giving',
            'email' => '', 'phone' => '',
            'facebook' => 'https://www.facebook.com/', 'x' => 'https://x.com/', 'linkedin' => 'https://www.linkedin.com/', 'instagram' => 'https://www.instagram.com/',
        ];
        // abhi site par 3 same placeholder cards hain - admin se asli members daalo
        $this->items('team.members', [$member, $member, $member]);

        /* ---------------------------------------------------- GALLERY */
        $this->c('gallery', [
            'banner_title' => 'Our Gallery', 'banner_text' => 'Moments of Hope, Compassion & Change..', 'banner_image' => '/assets/imgs/3/2%20(50).webp',
            'tag' => 'Our Gallery', 'heading' => 'Stories Through', 'heading_span' => 'Pictures',
            'para' => 'Every picture tells a story of hope, compassion and positive change. Explore some of the memorable moments from our work and community initiatives.',
        ]);
        $this->items('gallery.images', array_map(fn ($u) => [
            'image' => $u, 'category' => 'Chuharpur Khadar', 'tag' => 'Education', 'alt' => 'Children learning together',
        ], $this->json('gallery')));

        /* ---------------------------------------------------- BLOG */
        $this->c('blog_page', [
            'banner_title' => 'Our Blogs', 'banner_text' => 'Stories That Inspire Change...', 'banner_image' => '/assets/imgs/contact/13.jpeg',
            'eyebrow' => 'Explore', 'toolbar_title' => 'Our Latest Stories', 'search_placeholder' => 'Search stories...', 'per_page' => '8',
        ]);

        /* ---------------------------------------------------- CONTACT */
        $this->c('contact', [
            'banner_title' => 'Reach Out.', 'banner_text' => 'We are here always..', 'banner_image' => '/assets/imgs/contact/12.jpeg',
            'support_heading' => 'General', 'support_span' => 'Support', 'support_image' => '/assets/imgs/contact/7.webp',
            'card_line1' => 'Ready To Bring The Change?', 'card_line2' => 'Let\'s get to work.', 'card_image' => '/assets/imgs/contact/3.webp', 'card_button' => 'Contact Us Now',
            'cp_heading' => 'Child Protection', 'cp_span' => 'Code Of Conduct', 'cp_text' => 'Child Protection Code Of Conduct For Children of India.', 'cp_image' => '/assets/imgs/contact/5.webp',
            'office_heading' => 'Our Registered', 'office_span' => 'Offices', 'office_label' => 'Our Address', 'office_button' => 'Need Help? Get in Touch',
        ]);

        /* ---------------------------------------------------- POLICIES */
        foreach (['privacy', 'terms'] as $key) {
            $d = $this->json($key);
            $sections = $d['sections'];
            unset($d['sections']);
            $this->c($key, $d);
            $this->items("$key.sections", array_map(fn ($s) => [
                'title' => $s['title'], 'subtitle' => $s['anchor'], 'description' => $s['body'],
            ], $sections));
        }

        HomeCms::flush();
    }
}
