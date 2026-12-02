<?php

namespace Database\Seeders;

use App\Models\HomeContent;
use App\Models\HomeItem;
use App\Services\HomeCms;
use Illuminate\Database\Seeder;

/**
 * Current hardcoded home page content ko database me daal deta hai,
 * taaki seed ke baad site bilkul pehle jaisi dikhe.
 * Dobara run karoge to purana home content reset ho jayega.
 *
 *   php artisan db:seed --class=HomeCmsSeeder
 */
class HomeCmsSeeder extends Seeder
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
            HomeItem::create($row + ['section' => $path, 'sort_order' => $i + 1, 'is_active' => true]);
        }
    }

    public function run(): void
    {
        $this->c('global', [
            'phone' => '+91 91273 65136',
            'email' => 'info@nextgenimpact.com',
            'instagram' => 'https://www.instagram.com/p/DeJR-YHCMtE/?xtok=dWY2MDFhanM0YWEw',
            'youtube' => 'https://www.youtube.com/@EarthInitiativeFoundation',
            'donate_link' => 'javascript:void(0)',
            'preloader_text' => 'Creating change that last...',
        ]);

        $this->items('hero.slides', [
            ['image' => '/assets/imgs/banners/new/7.webp', 'image_mobile' => '/assets/imgs/banners/mb/3-mb.webp', 'title' => 'Banner'],
            ['image' => '/assets/imgs/banners/new/5.webp', 'image_mobile' => '/assets/imgs/banners/mb/2-mb.webp', 'title' => 'Banner'],
            ['image' => '/assets/imgs/banners/new/6.webp', 'image_mobile' => '/assets/imgs/banners/mb/1-mb.webp', 'title' => 'Banner'],
        ]);

        $this->c('focus', [
            'tag' => 'About Us',
            'heading' => 'Build My School Mission',
            'heading_span' => '- INDIA',
            'quote' => '"Let\'s not just build school, let\'s build a childhood worth remembering"',
        ]);
        $this->items('focus.cards', [
            ['image' => '/assets/imgs/digital-learning.svg', 'title' => 'Digital Learning'],
            ['image' => '/assets/imgs/safe-drinking-water.svg', 'title' => 'Safe Drinking Water'],
            ['image' => '/assets/imgs/faculty-training.svg', 'title' => 'Faculty Training'],
            ['image' => '/assets/imgs/better-classrooms.svg', 'title' => 'Better Classrooms'],
            ['image' => '/assets/imgs/sustainable-impact.svg', 'title' => 'Sustainable Impact'],
        ]);

        $this->c('about', [
            'image' => '/assets/imgs/1/student-reading.webp',
            'heading' => 'NextGen Impact',
            'heading_span' => '- A Unit of Earth Initiative Foundation',
            'para1' => 'Earth Initiative Foundation is a registered non-governmental organization working to strengthen education and child development through Corporate Social Responsibility initiatives.',
            'para2' => 'Under its flagship CSR programme, NextGen Impact, the Foundation launched the Build My School Mission in Rajasthan to create safe, inspiring and technology-enabled learning environments for children from rural and economically weaker backgrounds.',
            'button_text' => 'Read Our Story',
            'button_link' => '#',
        ]);

        $this->c('goal', [
            'heading' => 'Our Future Goal -',
            'heading_span' => 'Building Better Schools, Across India',
            'para1' => 'The Build My School Mission begins with strengthening government schools in underserved communities. With a vision to expand to more schools, NextGen Impact is working towards a future where every child can learn in an environment that inspires curiosity, creativity and confidence.',
            'para2' => 'Expand the Build My School Mission to more government schools, creating safe, inspiring and technology-enabled learning spaces for children across India.',
            'button_text' => 'Read Our Story',
            'button_link' => '#',
        ]);

        $this->c('numbers', [
            'image' => '/assets/imgs/web/DSC_0022.webp',
            'heading' => 'Every Number Tells',
            'heading_span' => 'A Story',
            'intro' => 'A focused intervention across <strong>government schools in rural Rajasthan</strong> is creating better opportunities for children through digital learning, safe drinking water and teacher training.',
        ]);
        $this->items('numbers.stats', [
            ['title' => '3', 'description' => 'Government Schools Covered'],
            ['title' => '2', 'description' => 'Districts Reached'],
            ['title' => '3', 'description' => 'AI Interactive Smartboards Installed'],
            ['title' => '3', 'description' => 'RO Water Coolers Installed'],
            ['title' => '2', 'description' => 'Schools with Faculty Training'],
            ['title' => '1', 'description' => 'Mission for Better Childhood'],
        ]);

        $this->c('stories', [
            'heading' => 'Success',
            'heading_span' => 'Stories',
            'button_text' => 'Read More Stories',
            'button_link' => '#',
        ]);
        $this->items('stories.cards', [
            ['image' => '/assets/imgs/1/20.webp', 'title' => 'Smart Learning Begins', 'description' => 'AI Interactive Flat Panel Displays were installed to make classroom learning more engaging, interactive and effective.'],
            ['image' => '/assets/imgs/1/21.webp', 'title' => 'Safe Drinking Water', 'description' => 'RO-enabled water coolers were installed to provide students and staff with safe and clean drinking water.'],
            ['image' => '/assets/imgs/1/22.webp', 'title' => 'Empowering Teachers', 'description' => 'Faculty received hands-on orientation on operating and using Smartboards effectively in classroom teaching.'],
            ['image' => '/assets/imgs/1/23.webp', 'title' => 'Better Learning Environment', 'description' => 'The initiative is helping create more inspiring, safe and technology-enabled learning spaces for rural children.'],
        ]);

        $this->c('impact', [
            'tag' => 'Our Work',
            'heading' => 'Our Areas of',
            'heading_span' => 'Impact',
            'video' => '/assets/videos/2.mp4',
        ]);
        $this->items('impact.areas', [
            ['image' => '/assets/imgs/works/1.webp', 'title' => 'EDUCATION'],
            ['image' => '/assets/imgs/works/2.webp', 'title' => 'SAFE WATER'],
            ['image' => '/assets/imgs/works/3.webp', 'title' => 'FACULTY DEVELOPMENT'],
            ['image' => '/assets/imgs/works/4.webp', 'title' => 'CHILD DEVELOPMENT'],
        ]);

        $this->c('mission', [
            'quote' => '"At NextGen Impact, we believe that better infrastructure can create better opportunities for children to learn, explore and grow."',
            'main_image' => '/assets/imgs/web/DSC_0231.webp',
            'main_text' => 'Be Part of the Mission.',
            'side_image_1' => '/assets/imgs/web/DSC_0181.webp',
            'side_image_2' => '/assets/imgs/web/DSC_0263.webp',
            'text' => 'Together, we can help create government schools where children have access to better learning technology, safe drinking water and supportive learning environments.',
            'number' => '3 Schools',
            'last_text' => '<strong>Already supported through the Build My School Mission - India.</strong>',
            'button_text' => 'Support the Mission - Donate Now',
            'button_link' => '#',
            'divider_image' => '/assets/imgs/bg-girls.webp',
        ]);

        $this->c('actions', ['heading' => 'Take', 'heading_span' => 'Actions']);
        $this->items('actions.cards', [
            ['image' => '/assets/imgs/1/21.webp', 'button_text' => 'Support a School', 'link' => '#'],
            ['image' => '/assets/imgs/1/22.webp', 'button_text' => 'Join the Mission', 'link' => '#'],
        ]);

        $this->c('testimonials', ['bg_title' => 'Testimonials', 'heading' => 'What Donor', 'heading_span' => 'Says']);
        $this->items('testimonials.slides', [
            ['description' => 'I truly appreciate Bal Raksha Bharat for the incredible work they do in standing up for those in need. It’s heartening to see how small acts of kindness can bring real change. When each of us contributes in our own way, we help build a more caring and united world.', 'title' => 'Pradhuman Gangwar', 'subtitle' => 'Gujarat'],
            ['description' => 'It’s a simple contribution from my end, but it brings me immense happiness and fulfillment. I truly admire the heartfelt efforts of your organization in uplifting children in need. Your selfless service is inspiring, and I hope more people come forward to support this cause.', 'title' => 'Rahul Sharma', 'subtitle' => 'Delhi'],
            ['description' => 'I truly appreciate Bal Raksha Bharat for the incredible work they do in standing up for those in need. It’s heartening to see how small acts of kindness can bring real change. When each of us contributes in our own way, we help build a more caring and united world.', 'title' => 'Ankit Joshi', 'subtitle' => 'Uttarakhand'],
        ]);
        $this->items('testimonials.left_images', array_map(fn ($n) => ['image' => "/assets/imgs/reviews/$n.webp"], [1, 2, 3, 4, 5]));
        $this->items('testimonials.right_images', array_map(fn ($n) => ['image' => "/assets/imgs/reviews/$n.webp"], [6, 7, 8, 9, 2]));

        $this->c('blogs', ['heading' => 'Our', 'heading_span' => 'Blogs', 'count' => '4', 'button_text' => 'Read More Stories']);

        $this->c('faq', ['heading' => 'FAQs']);
        $this->items('faq.items', [
            ['title' => 'What is the Build My School Mission?', 'description' => 'Build My School Mission is an initiative under NextGen Impact focused on strengthening government schools in underserved rural areas through improved learning infrastructure and basic student amenities.'],
            ['title' => 'Where has the project been implemented?', 'description' => 'The project has been implemented across three government schools in Churu and Nagaur districts of Rajasthan.'],
            ['title' => 'What facilities were provided?', 'description' => 'Each school received an AI Interactive Flat Panel Display (Smartboard) and a water cooler with RO unit.'],
            ['title' => 'Was teacher training provided?', 'description' => 'Yes. Hands-on orientation was conducted for school faculty on operating and effectively using the Smartboard.'],
            ['title' => 'What is the expected impact?', 'description' => 'The project aims to improve classroom engagement, access to safe drinking water, teaching capacity and the overall learning environment.'],
            ['title' => 'Who are the CSR partners?', 'description' => 'GEM Enviro Management Ltd. (Green Earth Movement) and Securocrop are the CSR partners supporting the initiative.'],
        ]);

        HomeCms::flush();
    }
}
