<?php
sf_meta([]);
get_header();
$home = sf_page('home');
foreach (['hero', 'manifesto', 'industries', 'services', 'process', 'work', 'pricing'] as $section) sf_part("home-{$section}", ['home' => $home]);
if ($home['testimonials']['show'] && sf_collection('testimonials')) sf_part('home-testimonials', ['home' => $home]);
sf_part('faq', ['class' => 'px-4 pb-24 md:px-6 md:pb-[120px] xl:px-10 xl:pb-[180px] bg-fog']);
sf_part('home-blog', ['home' => $home]);
sf_part('next-step');
sf_part('home-contact', ['home' => $home]);
get_footer();
