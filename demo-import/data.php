<?php
/**
 * Demo content taken from the original HTML.
 * Tokens: @img:file = imported attachment ID, @id:key = post ID, @url:key = permalink.
 */
defined( 'ABSPATH' ) || exit;

$img  = function ( $f ) { return '@img:' . $f; };
$link = function ( $title, $url = '#' ) { return array( 'title' => $title, 'url' => $url, 'target' => '' ); };
$rows = function ( $name, $values ) { return array_map( function ( $v ) use ( $name ) { return array( $name => $v ); }, $values ); };
$p    = function ( $text, $delay = '' ) { return '<p class="wow fadeInUp"' . ( $delay ? ' data-wow-delay="' . $delay . '"' : '' ) . '>' . $text . '</p>'; };
$ul   = function ( $items, $delay ) { return '<ul class="wow fadeInUp" data-wow-delay="' . $delay . '"><li>' . implode( '</li><li>', $items ) . '</li></ul>'; };
$imgs = function ( $files ) { return array_map( function ( $f ) { return array( 'image' => '@img:' . $f ); }, $files ); };
$socials = function ( $icons ) { return array_map( function ( $i ) { return array( 'icon' => 'fa-brands ' . $i, 'url' => '#' ); }, $icons ); };
$ids  = function ( $keys ) { return array_map( function ( $k ) { return '@id:' . $k; }, $keys ); };

$faq_questions = array( 'Why is faith a core value?', 'How does the church demonstrate love?', 'How is community fostered within the church?', 'What is the importance of spiritual growth?', 'How do these values shape church activities?' );
$faqs = function ( $word ) use ( $faq_questions ) {
	return array_map( function ( $q ) use ( $word ) {
		return array( 'question' => $q, 'answer' => "We demonstrate love through compassionate $word, supportive relationships, and inclusive community practices." );
	}, $faq_questions );
};

$d = array( 'pages' => array(), 'entries' => array() );

/* ---------- Services ---------- */
$support = 'Compassionate support for grief, relationships, and personal struggles. Join our monthly groups or schedule counseling.';
$special = 'Join us for special events, including holiday services, picnics, and community fundraisers throughout the year.';
$online  = 'Join our online services for live streams of Sunday worship, virtual Bible studies, and interactive prayer meetings from anywhere.';
$care    = 'Receive compassionate pastoral care through one-on-one counseling  and  visits, addressing spiritual needs and personal challenges with care.';
$services = array(
	'support-groups'  => array( 'support groups', 1, $support ),
	'special-events'  => array( 'special events', 2, $special ),
	'online-services' => array( 'online services', 3, $online ),
	'pastoral-care'   => array( 'pastoral care', 4, $care ),
	'sunday-worship'  => array( 'sunday worship', 1, $support ),
	'midweek-prayer'  => array( 'midweek prayer', 6, $special ),
	'family-service'  => array( 'family service', 7, $online ),
	'healing-service' => array( 'healing service', 8, $care ),
);
$service_content = $p( 'Join us for the Christmas Eve Candlelight Service to celebrate the birth of Jesus Christ. Enjoy an evening of carols, scripture readings, and worship in a avenix, candlelit setting. Bring family and friends to share in this beautiful tradition and experience the true spirit of Christmas together.', '0.2s' )
	. "\n" . $p( "Celebrate Jesus' birth at our Christmas Eve Candlelight Service with carols, scripture readings, and worship in a avenix, candlelit setting. Bring family and friends.", '0.4s' )
	. "\n" . $ul( array( 'Uplifting carols and scripture readings', 'Atmosphere avenix, candlelit setting', 'Fellowship Gather with family and friends', 'Reflect Embrace the true spirit of Christmas' ), '0.6s' );
foreach ( $services as $slug => $s ) {
	$d['entries'][ "service-$slug" ] = array( 'type' => 'service', 'title' => $s[0], 'slug' => $slug, 'group' => 'service', 'fields' => array(
		'card_icon'     => $img( "icon-service-{$s[1]}.svg" ),
		'card_text'     => $s[2],
		'slides'        => $imgs( array_fill( 0, 3, 'service-single-img.jpg' ) ),
		'entry_title'   => 'Christmas Eve Candlelight Service',
		'entry_content' => $service_content,
	) );
}

/* ---------- Ministries ---------- */
$ministry_content = $p( "Welcome to our Children's Ministry, where we nurture the spiritual growth of our youngest members in a fun and engaging environment. Our programs are designed to teach children about the love of Jesus through interactive Bible stories, worship, crafts, and games. We aim to create a safe and welcoming space where children can develop their faith, make new friends, and build a strong foundation in Christian values. Our dedicated team of volunteers is passionate about guiding each child on their spiritual journey. Join us and let your child experience the joy and excitement of learning about God's love!", '0.2s' )
	. "\n" . $p( 'Kids learn about Jesus through interactive Bible stories, worship, crafts, and games. Our dedicated volunteers provide a safe space for children to grow in faith, make friends, and build a foundation in Christian values.', '0.4s' )
	. "\n" . $p( "Whether it's through Sunday School, Vacation Bible School, or special events throughout the year, our goal is to support and inspire each child to grow closer to God and to understand His immense love for them. Join us and watch your child thrive in a community that celebrates their unique gifts and encourages their spiritual growth.", '0.6s' )
	. "\n<h2 class=\"text-anime-style-2\" data-cursor=\"-opaque\">Children's Ministry Features</h2>\n"
	. $p( 'Our Children\'s Ministry offers interactive Bible stories, spirited worship, creative crafts, and fun games in a safe, faith-building environment.', '0.8s' )
	. "\n" . $ul( array( 'Interactive Stories', 'Spirited Worship', 'Creative Crafts', 'Exciting Games', 'Dedicated Volunters', 'Safe Environment', 'Faith Development', 'Friendship Building' ), '1s' );
$ministries = array( 'childrens' => array( "Children's", 1 ), 'youth' => array( 'youth', 2 ), 'prayer' => array( 'prayer', 3 ), 'childrens-2' => array( "Children's", 1 ), 'youth-2' => array( 'youth', 2 ), 'prayer-2' => array( 'prayer', 3 ) );
foreach ( $ministries as $slug => $m ) {
	$d['entries'][ "ministry-$slug" ] = array( 'type' => 'ministry', 'title' => $m[0], 'slug' => $slug, 'group' => 'ministry', 'fields' => array(
		'header_title'  => 'prayer' === $slug ? 'Prayer Ministry' : '',
		'card_image'    => $img( "ministries-img-{$m[1]}.jpg" ),
		'slides'        => $imgs( array( 'ministries-img-1.jpg', 'ministries-img-2.jpg', 'ministries-img-3.jpg' ) ),
		'entry_title'   => "Welcome to Children's Ministry!",
		'entry_content' => $ministry_content,
		'entry_images'  => $imgs( array( 'ministry-entry-img-1.jpg', 'ministry-entry-img-2.jpg' ) ),
		'faqs'          => $faqs( 'ministry' ),
		'meeting_times' => $rows( 'text', array( 'Tuesdays, 12:30pm - 3:00pm', 'Thursdays, 9:00am - 11:00am' ) ),
		'schedule'      => $rows( 'text', array( '10:00 AM - Welcome kids and playtime', '10:20 AM - Worship', '10:35 AM - Large group lesson', '11:00 AM - Age group split off', '11:45 AM - Closing time' ) ),
		'location'      => $rows( 'text', array( 'Lorem ipsum is a placeholder text commonly used to demonstrate' ) ),
	) );
}

/* ---------- Sermons ---------- */
$sermon_content = $p( 'Join us for an inspiring sermon on "Start a New Way of Living." Discover how embracing faith can transform your life, guiding you towards a path of purpose, fulfillment, and joy. Through powerful scripture, heartfelt worship, and practical teachings, we will explore how to let go of past burdens, adopt a Christ-centered mindset, and live in alignment with God\'s plan. Whether you\'re seeking a fresh start or deeper spiritual growth, this sermon will provide the encouragement and tools you need to embark on a transformative journey. Come and experience the blessings of a renewed life in Christ.', '0.2s' )
	. "\n" . $p( "Discover how faith can transform your life. Learn to let go of past burdens, embrace a Christ-centered mindset, and live in alignment with God's plan. Experience the blessings of a renewed life in Christ.", '0.4s' )
	. "\n" . $p( "where we explore the profound impact of embracing faith in Christ. This sermon is designed to guide you through the process of letting go of past burdens and adopting a Christ-centered mindset, helping you to align your life with God's divine plan. Through engaging scripture, heartfelt worship, and practical teachings, you'll learn how to navigate life's challenges with a renewed sense of purpose and joy. Whether you're seeking a fresh start, deeper spiritual growth, or simply a more fulfilling path, this message will provide the tools and inspiration you need. Our community is dedicated to supporting each other on this journey, fostering an environment of love, support, and spiritual enrichment. Experience the peace, joy, and fulfillment that come from living a life renewed in faith. Don't miss this opportunity to start anew and discover the incredible blessings that await you in a Christ-centered life. Come and be a part of this life-changing experience. Are you feeling weighed down by the burdens of your past? Do you yearn for a fresh start and a new direction in life? Join us for an enlightening and transformative sermon titled \"Start a New Way of Living,\" where we delve into the remarkable journey of spiritual renewal and rediscovery through faith in Christ. This sermon will provide you with the tools and insights needed to embrace a new way of living, centered on the teachings and love of Jesus Christ.", '0.6s' );
$sermons = array( 'Start a New Way of Living', "overcoming life's challenges", 'hope in times of trouble', 'building stronger faith', "embracing god's plan", 'the call to discipleship' );
foreach ( $sermons as $i => $title ) {
	$n = $i + 1;
	$d['entries'][ "sermon-$n" ] = array( 'type' => 'sermon', 'title' => $title, 'group' => 'sermon', 'terms' => array( 'sermon_category' => array( 'Pray' ) ), 'fields' => array(
		'card_image'    => $img( "sermons-img-$n.jpg" ),
		'speaker'       => 'John Due',
		'sermon_date'   => '20240803',
		'time_text'     => 'on 7:00 am - 11:00 am',
		'audio_url'     => 'https://demo.awaikenthemes.com/assets/videos/avenix-audio.mp3',
		'entry_title'   => 'Sermon Notes:-',
		'entry_content' => $sermon_content,
	) );
}

/* ---------- Campaigns ---------- */
$campaign_content = $p( "Support our kids by donating to our church's sports activities program. Your contributions provide equipment, uniforms, and opportunities for children to participate in healthy, fun, and team-building activities. Help us promote fitness, teamwork, and community spirit among our youth. Every donation makes a difference. Thank you for your generosity!", '0.2s' )
	. "\n" . $p( 'we can ensure every child has the chance to participate and grow. Every donation, big or small, makes a significant impact. Thank you for helping us nurture the physical and spiritual well-being of our children!', '0.4s' )
	. "\n" . $ul( array( 'Help kids participate in fun, healthy activities.', 'Teach kids valuable skills in cooperation.', 'Your donations fund essential sports gear.', 'Strengthen the bonds within our church.', 'Encourage physical activity and a healthy lifestyle.', 'Ensure all children have the opportunity to join.' ), '0.6s' );
$campaigns = array(
	array( 'Kids Sports Activity', "Find out which items we need for our chur5h's programs and services.", 40 ),
	array( 'Current Fundraising Campaigns', 'Find out how you can contribute to our ongoing fundraising efforts.', 98 ),
	array( 'endowment gifts', 'Learn about making endowment gifts to secure the future of our church.', 77 ),
	array( 'tithes and offerings', 'Understand the significance of regular tithes and offerings in sustaining.', 93 ),
	array( 'planned giving', 'Explore planned giving options to leave a lasting legacy for our church.', 60 ),
	array( 'community fundraisers', 'Join us in community fundraisers to support various church initiatives.', 80 ),
);
foreach ( $campaigns as $i => $c ) {
	$n = $i + 1;
	$d['entries'][ "campaign-$n" ] = array( 'type' => 'campaign', 'title' => $c[0], 'group' => 'campaign', 'fields' => array(
		'card_image'    => $img( "campaign-img-$n.jpg" ),
		'card_text'     => $c[1],
		'card_current'  => '$0',
		'card_target'   => '$9,870',
		'card_percent'  => $c[2],
		'percent'       => 68,
		'raised'        => '9,870',
		'donations'     => '00',
		'goal'          => '3000',
		'entry_title'   => "Donate for Kid's Sports Activities Today!",
		'entry_content' => $campaign_content,
		'entry_gallery' => array_map( $img, array( 'campaign-gallery-1.jpg', 'campaign-gallery-2.jpg', 'campaign-gallery-3.jpg', 'campaign-gallery-4.jpg' ) ),
	) );
}

/* ---------- Team ---------- */
$team = array( array( 'darlene robertson', 'head of worship team' ), array( 'sophia simmons', 'pastor' ), array( 'savannah nguyen', 'head of worship team' ), array( 'charlotte wilson', 'head of worship team' ), array( 'guy hawkins', 'head of worship team' ), array( 'eleanor pena', 'pastor' ), array( 'robert fox', 'head of worship team' ), array( 'arlene mcCoy', 'head of worship team' ) );
foreach ( $team as $i => $t ) {
	$n = $i + 1;
	$d['entries'][ "team-$n" ] = array( 'type' => 'team_member', 'title' => $t[0], 'group' => 'team', 'fields' => array(
		'photo'   => $img( "team-$n.jpg" ),
		'role'    => $t[1],
		'socials' => $socials( array( 'fa-facebook-f', 'fa-linkedin-in', 'fa-instagram', 'fa-x-twitter' ) ),
	) );
}

/* ---------- Blog posts ---------- */
$post_body = implode( "\n\n", array(
	$p( 'Join us for the Christmas Eve Candlelight Service, a Avenix evening of carols, scripture readings, and heartfelt worship. Illuminate the night with candlelight as we celebrate the birth of Jesus Christ. Bring your family and friends to share in the warmth, joy, and peace of this special tradition.' ),
	$p( 'Magical evening that brings our community together to celebrate the birth of Jesus Christ. The service features beautiful carols, inspiring scripture readings, and heartfelt worship, all illuminated by the gentle glow of candlelight. This avenix and reflective experience offers a moment of peace and joy in the midst of the holiday season. Bring your family and friends to share in this cherished tradition, creating lasting memories and a deeper connection to the true meaning of Christmas. We look forward to welcoming you to this special night of worship and fellowship.', '0.2s' ),
	'<blockquote class="wow fadeInUp" data-wow-delay="0.4s"><p>Join us for the Christmas Eve Candlelight Service, a avenix evening of carols, scripture readings, and worship. Celebrate the birth of Jesus Christ in the warm glow of candlelight. This special service offers a peaceful and reflective atmosphere, perfect for bringing family and friends together to honor the true meaning of Christmas.</p></blockquote>',
	$p( 'Magical evening that brings our community together to celebrate the birth of Jesus Christ. The service features beautiful carols, inspiring scripture readings, and heartfelt worship, all illuminated by the gentle glow of candlelight. This avenix and reflective experience offers a moment of peace and joy in the midst of the holiday season. Bring your family and friends to share in this cherished tradition, creating lasting memories and a deeper connection to the true meaning of Christmas. We look forward to welcoming you to this special night of worship and fellowship.', '0.6s' ),
	'<h2 class="text-anime-style-3" data-cursor="-opaque">Christmas Eve Candlelight Service Celebrate with Us</h2>',
	$p( 'Celebrate with us at the Christmas Eve Candlelight Service. Experience a night of uplifting carols, meaningful scripture readings, and heartfelt worship, all in a avenix, candlelit atmosphere. Gather with family and friends to honor the birth of Jesus Christ and embrace the true spirit of Christmas in a warm, reflective setting.', '0.8s' ),
	$ul( array( 'Uplifting carols and scripture readings', 'Atmosphere avenix, candlelit setting', 'Fellowship Gather with family and friends', 'Reflect Embrace the true spirit of Christmas' ), '1s' ),
	$p( 'Join us for the Christmas Eve Candlelight Service as we celebrate the birth of Jesus Christ. Enjoy a avenix evening of beautiful carols, meaningful scripture readings, and heartfelt worship in a warm, candlelit setting. This special service is a perfect opportunity to gather with family and friends, reflecting on the true spirit of Christmas together.', '1.2s' ),
) );
$posts = array( "This Week's Sermon Embracing Forgiveness", 'Join Us for the Christmas Eve Candlelight Service', 'New Bible Study Series Starts This Sunday', 'Role of Worship in Our Spiritual Lives', 'How to Get Involved Joining Church Ministries and Programs', 'Inspiring Testimonies from Our Congregation' );
foreach ( $posts as $i => $title ) {
	$n = $i + 1;
	$d['entries'][ "post-$n" ] = array( 'type' => 'post', 'title' => $title, 'content' => $post_body, 'thumb' => "post-$n.jpg", 'date' => sprintf( '2024-07-26 10:%02d:00', 30 - $i ), 'tags' => array( 'worship', 'prayer', 'jesus', 'sermon' ), 'fields' => array() );
}

/* ---------- Pages ---------- */
$d['pages'] = array(
	'home' => array( 'title' => 'Home', 'slug' => 'home', 'template' => 'home', 'group' => 'home', 'fields' => array(
		'hero_subtitle' => 'make a difference today',
		'hero_title'    => 'Loving god, loving other and serving the world !',
		'hero_text'     => "Experience God's love and grace in a welcoming community where faith grows, hope thrives, and everyone is cherished.",
		'hero_buttons'  => array( array( 'button' => $link( 'join in person' ), 'highlighted' => 0 ), array( 'button' => $link( 'donate now' ), 'highlighted' => 1 ) ),
		'ticker_items'  => array_fill( 0, 5, array( 'icon' => $img( 'icon-sparkles.svg' ), 'text' => 'Love Your Neighbor as yourself' ) ),
		'home_about_button' => $link( 'read more about us', '@url:about' ),
		'worship_subtitle' => 'worship with us',
		'worship_title'    => 'Join us on Sunday at <span>8:00 & 9:00 AM</span>',
		'worship_feature_image' => $img( 'join-worship-img-1.jpg' ),
		'worship_feature_title' => 'youth worship',
		'worship_feature_text'  => 'Engaging teens in faith, fellowship, growth.',
		'worship_feature_link'  => $link( 'youth worship' ),
		'worship_items' => array(
			array( 'image' => $img( 'join-worship-img-2.jpg' ), 'title' => "children's worship", 'text' => 'Fun, faith-filled worship for kids ages 4-12.', 'link' => $link( "children's worship" ) ),
			array( 'image' => $img( 'join-worship-img-3.jpg' ), 'title' => 'sunday school worship', 'text' => 'Learning and worship for all ages.', 'link' => $link( 'sunday school worship' ) ),
			array( 'image' => $img( 'join-worship-img-4.jpg' ), 'title' => "children's worship", 'text' => 'Fun, faith-filled worship for kids ages 4-12.', 'link' => $link( "children's worship" ) ),
		),
		'mission_subtitle' => 'our mission',
		'mission_title'    => 'Our Mission to Serve, <span>Love, and Grow</span>',
		'mission_lead'     => "Our mission is to share God's love, foster spiritual growth, and serve our community with compassion and purpose.",
		'mission_text'     => "Our mission is to share God's love and grace by fostering spiritual growth, serving our community with compassion, and building meaningful relationships. We are dedicated to living out our faith through worship, outreach, and impactful service.",
		'mission_button'   => $link( 'contact now', '@url:contact' ),
		'mission_image'    => $img( 'mission-image.jpg' ),
		'mission_circle'   => $img( 'mission-life-circle-img.png' ),
		'services_subtitle' => 'services',
		'services_title'    => 'Loving god, helping others and serving the <span>world together</span>',
		'home_services'     => $ids( array( 'service-support-groups', 'service-special-events', 'service-online-services', 'service-pastoral-care' ) ),
		'ticker2_items'     => array_fill( 0, 5, array( 'icon' => $img( 'icon-asterisk.svg' ), 'text' => 'Hope Of All' ) ),
		'ministries_subtitle' => 'ministries',
		'ministries_title'    => 'Our Latest <span>Ministries</span>',
		'home_ministries'     => $ids( array( 'ministry-childrens', 'ministry-youth', 'ministry-prayer' ) ),
		'ministries_footer_text' => 'Explore the exciting new ways we are serving our community and growing together in faith with our latest ministry initiatives.',
		'ministries_footer_link' => $link( 'View All Ministries', '@url:ministries' ),
		'sermons_subtitle' => 'our sermons',
		'sermons_title'    => 'Our Latest <span>Sermons</span>',
		'home_sermons'     => $ids( array( 'sermon-1', 'sermon-2', 'sermon-3' ) ),
		'verse_subtitle'   => 'verse of the day',
		'verse_title'      => 'Life is a Church that Loves <span>God and People.</span>',
		'verse_text'       => 'Life is a church dedicated to loving God and serving people. We foster a welcoming community where faith and compassion drive everything we do, striving to make a positive impact both spiritually and socially. Join us in this journey.',
		'verse_button'     => $link( 'donate now' ),
		'cta_title'        => 'Get Involved and Stay Connected: Support Our Mission and Join Our Community Today!',
		'cta_button'       => $link( 'join group' ),
		'event_image'      => $img( 'event-image.jpg' ),
		'event_subtitle'   => 'up coming event',
		'event_title'      => 'Faith and Fellowship <span>Festival</span>',
		'event_details'    => array( array( 'icon' => 'fa-solid fa-calendar-days', 'text' => 'Aug 03, 2024 - 8:00 am - 5:00 pm' ), array( 'icon' => 'fa-solid fa-location-dot', 'text' => 'Bobst Library, 70 Washington Square South, New York' ) ),
		'event_text'       => 'The Faith and Fellowship Festival is a vibrant celebration featuring worship, community activities, and fellowship. Enjoy inspiring sermons, engaging workshops, and fun for all ages, fostering spiritual growth and connection.',
		'event_button'     => $link( 'join in person' ),
		'donate_video'     => 'https://www.youtube.com/watch?v=Y-x0efG1seA',
		'donate_subtitle'  => 'donate now',
		'donate_title'     => 'Support <span>Our Mission</span>',
		'donate_text'      => "Your generous support enables to continue its mission of spreading God's love and serving our community.",
		'blog_subtitle'    => 'latest post',
		'blog_title'       => 'Read Our <span>Latest Articles</span>',
		'home_posts'       => $ids( array( 'post-1', 'post-2', 'post-3' ) ),
		'newsletter_subtitle' => 'subscribe newsletter',
		'newsletter_title'    => 'Keep Up With Our <span>Latest News</span>',
		'newsletter_text'     => 'Subscribe to our newsletter to stay informed about upcoming events, inspiring messages, and the latest news from our church community.',
	) ),
	'about' => array( 'title' => 'About Us', 'slug' => 'about-us', 'template' => 'about', 'group' => 'about', 'header' => '<span>About</span> Us', 'fields' => array(
		'vm_subtitle' => 'vision mission',
		'vm_title'    => 'Building Faithful Community Through Love, Service, <span>Worship, and Fellowship.</span>',
		'vm_tabs'     => array_map( function ( $k ) use ( $img ) {
			$what = 'approach' === $k ? 'approach' : ( 'mission' === $k ? 'mission' : 'vision' );
			return array(
				'tab_label' => "our $what",
				'subtitle'  => "our $what",
				'title'     => 'Our Vision to Serve, <span>Love, and Grow</span>',
				'lead'      => "Our $what is to share God's love, foster spiritual growth, and serve our community with compassion and purpose.",
				'text'      => 'Our ' . ( 'approach' === $k ? 'approach' : 'vision' ) . ' is to serve our community with compassion, love unconditionally, and foster spiritual growth. Through dedicated service, heartfelt worship, and supportive fellowship, we strive to create a nurturing environment where individuals can deepen their faith, connect with others, and make a positive impact. Join us as we live out our commitment to serve, love, and grow together.',
				'image'     => $img( "our-$what-img.jpg" ),
			);
		}, array( 'vision', 'mission', 'approach' ) ),
		'wwd_subtitle' => 'what we do',
		'wwd_title'    => 'Living Our <span>Faith Together</span>',
		'wwd_items'    => array_map( function ( $t, $i ) use ( $img ) {
			return array( 'icon' => $img( 'icon-what-we-' . ( $i + 1 ) . '.svg' ), 'title' => $t, 'text' => 'Experience spiritual growth and meaningful connection through heartfelt worship and fellowship. Everyone is welcome to join us' );
		}, array( 'worship services', 'community outreach', 'educational programs' ), array( 0, 1, 2 ) ),
		'team_subtitle' => 'our team',
		'team_title'    => 'Meet Our <span>Pastors</span>',
		'team_members'  => $ids( array( 'team-1', 'team-2', 'team-3', 'team-4' ) ),
		'pm_image'      => $img( 'pastors-image.jpg' ),
		'pm_subtitle'   => 'pastors message',
		'pm_title'      => 'Your generosity makes a <span>profound impact</span>',
		'pm_lead'       => "Our mission is to share God's love, foster spiritual growth, and serve our community with compassion and purpose.",
		'pm_text'       => 'We would love to get to know you better. Feel free to reach out to us through our Contact Us page, or join us for one of our upcoming services or events. Our doors are always open, and we look forward to welcoming you into our church family.',
		'pm_signature'  => $img( 'pastors-signature.svg' ),
		'pm_role'       => 'senior pastor',
	) ),
	'services'   => array( 'title' => 'Services', 'slug' => 'services', 'template' => 'services', 'group' => 'services_page', 'fields' => array( 'services_list' => $ids( array_keys( array_filter( $d['entries'], function ( $e ) { return 'service' === $e['type']; } ) ) ) ) ),
	'blog'       => array( 'title' => 'Blog', 'slug' => 'blog', 'header' => 'Latest Articles', 'fields' => array() ),
	'campaigns'  => array( 'title' => 'Campaigns', 'slug' => 'campaigns', 'template' => 'campaigns', 'header' => 'Our Campaigns', 'group' => 'campaigns_page', 'fields' => array( 'campaigns_per_page' => 6 ) ),
	'sermons'    => array( 'title' => 'Sermons', 'slug' => 'sermons', 'template' => 'sermons', 'group' => 'sermons_page', 'fields' => array( 'sermons_per_page' => 6 ) ),
	'ministries' => array( 'title' => 'Ministries', 'slug' => 'ministries', 'template' => 'ministries', 'group' => 'ministries_page', 'fields' => array( 'ministries_per_page' => 6 ) ),
	'pastor'     => array( 'title' => 'Pastor', 'slug' => 'pastor', 'template' => 'pastor', 'group' => 'pastor_page', 'fields' => array( 'pastor_list' => $ids( array_map( function ( $n ) { return "team-$n"; }, range( 1, 8 ) ) ) ) ),
	'gallery'    => array( 'title' => 'Gallery', 'slug' => 'gallery', 'template' => 'gallery', 'group' => 'gallery_page', 'fields' => array( 'gallery' => array_map( function ( $n ) { return "@img:gallery-$n.jpg"; }, range( 1, 6 ) ) ) ),
	'contact'    => array( 'title' => 'Contact Us', 'slug' => 'contact-us', 'template' => 'contact', 'group' => 'contact_page', 'fields' => array(
		'contact_subtitle' => 'contact us',
		'contact_title'    => 'Reach Out to Our <span>Church Support</span>',
		'contact_text'     => "Contact us for support, information, or to get involved. We're here to help and welcome you to our community.",
		'contact_items'    => array(
			array( 'icon' => $img( 'icon-phone.svg' ), 'label' => 'give us a call', 'value' => '(+01) 789 859 654' ),
			array( 'icon' => $img( 'icon-mail.svg' ), 'label' => 'Send us a message', 'value' => 'info@domain.com' ),
			array( 'icon' => $img( 'icon-location.svg' ), 'label' => 'Visit our location', 'value' => '786 Maple Avenue Smalltown, USA 67890' ),
		),
		'map_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d96737.10562045308!2d-74.08535042841811!3d40.739265258395164!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c24fa5d33f083b%3A0xc80b8f06e177fe62!2sNew%20York%2C%20NY%2C%20USA!5e0!3m2!1sen!2sin!4v1703158537552!5m2!1sen!2sin',
	) ),
);

/* ---------- Options (group => fields) ---------- */
$d['options'] = array(
	'header_footer' => array(
		'preloader_icon' => $img( 'loader.svg' ),
		'header_logo'    => $img( 'logo.svg' ),
		'header_favicon' => $img( 'favicon.png' ),
		'header_button'  => $link( 'donate now' ),
		'breadcrumb_home_label' => 'home',
		'services_page'   => '@id:services',
		'ministries_page' => '@id:ministries',
		'sermons_page'    => '@id:sermons',
		'campaigns_page'  => '@id:campaigns',
		'footer_logo'     => $img( 'footer-logo.svg' ),
		'footer_text'     => "Lorem Ipsum is simply dummy text of printing and typesetting industry. Lorem Ipsum has been the industry's.",
		'social_links'    => $socials( array( 'fa-facebook-f', 'fa-x-twitter', 'fa-linkedin-in', 'fa-instagram' ) ),
		'footer_menu_1_title'  => 'quick links',
		'footer_menu_2_title'  => 'our services',
		'footer_contact_title' => 'contact',
		'footer_contacts' => array(
			array( 'icon' => $img( 'icon-phone.svg' ), 'text' => '(+0) 789 345 012' ),
			array( 'icon' => $img( 'icon-mail.svg' ), 'text' => 'domain@gmail.com' ),
			array( 'icon' => $img( 'icon-location.svg' ), 'text' => '24/11 Robert Road,New York,USA' ),
		),
		'footer_copyright' => 'Copyright 2024 Avenix. All Rights Reserved.',
	),
	'common' => array(
		'about_image_1'  => $img( 'about-us-img-1.jpg' ),
		'about_image_2'  => $img( 'about-us-img-2.jpg' ),
		'about_subtitle' => 'about us',
		'about_title'    => 'Faith, hope, and love in <span>action every day</span>',
		'about_paragraphs' => $rows( 'text', array( "We are a vibrant community of believers dedicated to worship, fellowship, and service. Our mission is to share God's love, grow in faith, and make a positive impact in the world through compassionate outreach and meaningful connections.", 'Our church is a welcoming place where everyone can find support, inspiration, and a sense of belonging. Together, we strive to live out our faith and make a difference.' ) ),
		'about_items'    => array_map( function ( $t, $i ) use ( $img ) { return array( 'icon' => $img( "icon-about-list-$i.svg" ), 'title' => $t ); }, array( "share god's love", 'foster spiritual growth', 'serve our community', 'build strong relationships' ), array( 1, 2, 3, 4 ) ),
		'counters'       => array_map( function ( $n, $t ) { return array( 'number' => $n, 'suffix' => '+', 'title' => $t, 'text' => 'Our oldest member is Mary Thompson, who is 95 years old and has been attending since 1945.' ); }, array( '350', '98', '148', '58' ), array( 'oldest member', 'youth retreats', 'tech workshops', 'christmas concert' ) ),
		'core_subtitle'  => 'our core value',
		'core_title'     => 'Foundations of Our Faith and <span>Community Life</span>',
		'core_faqs'      => $faqs( 'service' ),
		'core_slides'    => $imgs( array_fill( 0, 3, 'core-value-img.jpg' ) ),
		'core_single_heading' => 'Our Core Value',
	),
	'single_options' => array(
		'service_sidebar_title' => 'our services',
		'service_sidebar_list'  => $ids( array( 'service-support-groups', 'service-online-services', 'service-pastoral-care', 'service-sunday-worship', 'service-midweek-prayer' ) ),
		'service_cta_icon'      => $img( 'icon-sidebar-cta.svg' ),
		'service_cta_title'     => "We're Here Help",
		'service_cta_text'      => "Need assistance? We're here to help with support, guidance, and resources. Reach out to us anytime.",
		'service_cta_button'    => $link( 'contact now', '@url:contact' ),
		'sermon_about_title'    => 'about the sermons',
		'sermon_from_label'     => 'Sermon From',
		'sermon_category_label' => 'Categories',
		'sermon_date_label'     => 'Date & Time',
		'share_title'           => 'Share This Sermon :',
		'give_title'            => '<span>give</span> today',
		'give_text'             => "Every time you give to find Faith Church, you're helping fulfill the mission.",
		'times_title'           => 'meeting times',
		'schedule_title'        => 'schedule',
		'location_title'        => 'location',
		'error_header_title'    => 'Page Not Found',
		'error_crumb'           => '404 error',
		'error_image'           => $img( '404-error-img.png' ),
		'error_title'           => '<span>Oops!</span> Page Not Found',
		'error_text'            => 'The page you are looking for does not exist',
		'error_button'          => $link( 'Back To Home', '@url:home' ),
	),
);

/* ---------- Menus: [ label, target, parent label, css class ] ---------- */
$d['menus'] = array(
	'primary' => array( 'name' => 'Avenix Header', 'items' => array(
		array( 'Home', '@id:home' ),
		array( 'About Us', '@id:about' ),
		array( 'Services', '@id:services' ),
		array( 'Pages', '#' ),
		array( 'Service Details', '@id:service-support-groups', 'Pages' ),
		array( 'Blog', '@id:blog', 'Pages' ),
		array( 'Blog Details', '@id:post-1', 'Pages' ),
		array( 'Sermons', '@id:sermons', 'Pages' ),
		array( 'Sermons Details', '@id:sermon-1', 'Pages' ),
		array( 'Campaigns', '@id:campaigns', 'Pages' ),
		array( 'Campaign Details', '@id:campaign-1', 'Pages' ),
		array( 'Ministries', '@id:ministries', 'Pages' ),
		array( 'Ministries Details', '@id:ministry-prayer', 'Pages' ),
		array( 'pastor', '@id:pastor', 'Pages' ),
		array( 'Gallery', '@id:gallery', 'Pages' ),
		array( '404', '@home:404/', 'Pages' ),
		array( 'Contact Us', '@id:contact' ),
		array( 'donate now', '#', '', 'highlighted-menu' ),
	) ),
	'footer_1' => array( 'name' => 'Avenix Quick Links', 'items' => array(
		array( 'home', '@id:home' ), array( 'our chruch', '@id:about' ), array( 'services', '@id:services' ), array( 'event', '#' ), array( 'news', '@id:blog' ),
	) ),
	'footer_2' => array( 'name' => 'Avenix Our Services', 'items' => array(
		array( 'support groups', '@id:service-support-groups' ), array( 'special events', '@id:service-special-events' ), array( 'online services', '@id:service-online-services' ), array( 'pastoral care', '@id:service-pastoral-care' ), array( 'sunday worship', '@id:service-sunday-worship' ),
	) ),
	'footer_3' => array( 'name' => 'Avenix Footer Bottom', 'items' => array(
		array( 'term & condition', '#' ), array( 'support', '#' ), array( 'privacy policy', '#' ),
	) ),
);

return $d;
