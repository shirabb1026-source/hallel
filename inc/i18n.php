<?php
/**
 * Language helpers for the Hebrew (default, RTL) / English (LTR) site.
 *
 * English copy lives here as defaults, so every English page reads well even
 * before anything is typed into the English fields in wp-admin. Anything that
 * is saved in an English field in wp-admin always wins over these defaults.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function hallel_lang() {
	return function_exists( 'pll_current_language' ) ? (string) pll_current_language() : '';
}

function hallel_is_en() {
	return 'en' === hallel_lang();
}

/** Pick the Hebrew or English string for the current page. */
function hallel_t( $he, $en ) {
	return hallel_is_en() ? $en : $he;
}

/** "Forward" arrow for buttons: points left in Hebrew, right in English. */
function hallel_arrow() {
	return is_rtl() ? '←' : '→';
}

function hallel_has_hebrew( $value ) {
	return is_string( $value ) && preg_match( '/[\x{0590}-\x{05FF}]/u', $value );
}

/** Language of a post (used in wp-admin, where there is no "current" page language). */
function hallel_post_lang( $post_id ) {
	return function_exists( 'pll_get_post_language' ) ? (string) pll_get_post_language( $post_id ) : '';
}

/**
 * Turn a link to a Hebrew page into the link to its English translation when
 * the visitor is on the English site. External links, anchors-only links and
 * pages without an English translation are left as they are.
 */
function hallel_lang_url( $url ) {
	if ( ! hallel_is_en() || ! is_string( $url ) || '' === $url || '#' === $url[0] ) { return $url; }
	$parts = wp_parse_url( $url );
	if ( false === $parts ) { return $url; }
	$home_host = wp_parse_url( home_url(), PHP_URL_HOST );
	if ( ! empty( $parts['host'] ) && $parts['host'] !== $home_host ) { return $url; }
	$path = isset( $parts['path'] ) ? trim( $parts['path'], '/' ) : '';
	$frag = isset( $parts['fragment'] ) ? '#' . $parts['fragment'] : '';
	if ( 'en' === $path || 0 === strpos( $path, 'en/' ) ) { return $url; }
	if ( '' === $path ) {
		return ( function_exists( 'pll_home_url' ) ? pll_home_url( 'en' ) : home_url( '/' ) ) . $frag;
	}
	if ( 'articles' === $path ) {
		$link = get_post_type_archive_link( 'hallel_article' );
		return $link ? $link . $frag : $url;
	}
	$post_id = url_to_postid( home_url( '/' . $path . '/' ) );
	if ( $post_id && function_exists( 'pll_get_post' ) ) {
		$translated = pll_get_post( $post_id, 'en' );
		if ( $translated ) { return get_permalink( $translated ) . $frag; }
	}
	return $url;
}

/** Header / footer menu link for one of the fixed items (home, about, projects, contact). */
function hallel_nav_url( $item ) {
	return hallel_lang_url( hallel_content_url( 'nav_' . $item . '_url' ) );
}

/** English default for a field: group is 'content', 'about', or 'project:{hebrew-slug}'. */
function hallel_en_default( $group, $key ) {
	$all = hallel_en_defaults();
	if ( 0 === strpos( $group, 'project:' ) ) {
		$slug = substr( $group, 8 );
		return isset( $all['project'][ $slug ][ $key ] ) ? $all['project'][ $slug ][ $key ] : null;
	}
	return isset( $all[ $group ][ $key ] ) ? $all[ $group ][ $key ] : null;
}

function hallel_en_defaults() {
	static $defaults = null;
	if ( null !== $defaults ) { return $defaults; }
	$defaults = array(
		'content' => array(
			'header_cta_text' => 'Donate',
			'nav_home' => 'Home', 'nav_about' => 'About Us', 'nav_projects' => 'Our Projects', 'nav_partners' => 'Partners', 'nav_contact' => 'Contact Us',
			'hero_title_1' => 'Creativity. Zionism.', 'hero_title_2' => 'Meaning.',
			'hero_text' => 'Through film, we tell the stories of who we are, where we come from, and where we hope to go.',
			'hero_bold' => 'The Hallel Foundation gives creators the space, the tools and the courage to turn their story into cinema.',
			'hero_tagline' => 'The future begins with the story we choose to tell.',
			'story_title_1' => 'Cinema that tells', 'story_title_2' => 'the', 'story_title_accent' => 'Israeli story',
			'story_lead' => 'The Hallel Foundation was founded with one goal: to encourage and advance meaningful, value-driven films that tell Israel\'s story from a wide range of perspectives.',
			'story_text_1' => 'We believe creative work is not only a means of personal expression, but a force that sparks dialogue, shapes culture and influences our identity and our future. That is why we work to give creators space, tools and the courage to create in their own voice — free, bold and diverse work that stays true to who they are.',
			'story_text_2' => 'The Hallel Foundation seeks to widen the circle of voices heard in Israeli cinema, and to make room for stories, perspectives and creators who don\'t always find their place in the mainstream conversation.',
			'initiatives_title' => 'Initiatives and', 'initiatives_accent' => 'social action',
			'initiatives_sub' => 'We work to give room to new voices, support creators and connect cinema, people and Israeli society.',
			'init_1_title' => 'Nurturing and mentoring creators',
			'init_1_text' => 'Professional mentoring for young creators, practical tools and support throughout the creative process — from the first idea to the finished film.',
			'init_2_title' => 'Community and cultural impact',
			'init_2_text' => 'Building connections between creators, communities and different groups in society, and encouraging dialogue that brings forward voices and stories that don\'t always find a place.',
			'init_3_title' => 'Social initiatives and action',
			'init_3_text' => 'Encouraging diverse, independent and unapologetic work that gives creators the freedom to tell their story their own way.',
			'init_4_title' => 'Film development and production',
			'init_4_text' => 'Supporting the development and production of films with meaningful content that bring different stories and perspectives to the forefront.',
			'projects_title' => 'Our', 'projects_accent' => 'projects',
			'projects_sub' => 'This is what it looks like on the ground: projects that give new voices a place and help stories become films.',
			'partners_title' => 'Our', 'partners_accent' => 'partners', 'partners_sub' => 'Partners on the journey, in creation and in impact.',
			'partner_1_alt' => 'Sha\'ar HaNegev', 'partner_2_alt' => 'Darca', 'partner_3_alt' => 'Film School', 'partner_4_alt' => 'Ma\'aleh', 'partner_5_alt' => 'Kfar Aza', 'partner_6_alt' => 'Sapir College',
			'trustees_title' => 'Board of', 'trustees_accent' => 'Trustees',
			'trustees_sub' => 'The people who guide the Hallel Foundation and keep it on its path.',
			'trustee_1_name' => 'Lorem Ipsum', 'trustee_1_role' => 'CEO of the association',
			'trustee_2_name' => 'Lorem Ipsum', 'trustee_2_role' => 'CEO of the association',
			'trustee_3_name' => 'Lorem Ipsum', 'trustee_3_role' => 'CEO of the association',
			'trustee_4_name' => 'Lorem Ipsum', 'trustee_4_role' => 'CEO of the association',
			'trustee_5_name' => 'Lorem Ipsum', 'trustee_5_role' => 'CEO of the association',
			'ourstory_title' => 'The story', 'ourstory_title_2' => 'of the', 'ourstory_accent' => 'Hallel Foundation',
			'ourstory_text_1' => 'Our story was born from the realization that the soundtrack of Israeli cinema had become too one-note over the years, leaving many voices and stories outside.',
			'ourstory_text_2' => 'The Hallel Foundation is here to throw the doors wide open, to give new voices legitimacy and to bring the true mosaic of who we all are to the screen.',
			'ourstory_tagline' => 'Hallel Foundation. Israeli cinema, unapologetic.',
			'form_title' => 'Have a story?', 'form_title_accent' => 'Tell us.',
			'form_name' => 'Name', 'form_phone' => 'Phone', 'form_email' => 'Email', 'form_message' => 'Message', 'form_submit' => 'Send',
			'form_notice_success' => 'Your message was sent. We\'ll get back to you soon.',
			'form_notice_error' => 'We couldn\'t send your message. Please try again.',
			'footer_accessibility' => 'Accessibility statement', 'footer_privacy' => 'Privacy policy',
		),
		'about' => array(
			'hero_1' => 'About Us', 'hero_2' => 'Your story', 'hero_3' => 'deserves to be heard.',
			'hero_4' => '<p>Some filmmakers carry a story that is truly theirs, but early in their careers it\'s hard to find a place for it. The Hallel Foundation was founded to help these stories reach the screen.</p>',
			'story_1' => 'Where did it all begin?', 'story_2' => 'There\'s room for more voices', 'story_3' => 'in our cinema.',
			'story_text' => '<p>The Hallel Foundation was born out of a love for cinema and a belief that a film can touch our lives here — what matters to us, what challenges us and the way we understand ourselves as a society.</p><p>A film is a creator\'s personal voice, and at the same time part of the Israeli story we all share. That is why it matters to us to support filmmakers from the start, when a new voice is still searching for its place.</p><p>We want creators to feel that someone believes in them, even when their story is different from what we\'re used to seeing — so they can create from what truly matters to them, and let that story reach an audience.</p>',
			'principles_1' => 'What matters to us along the way?', 'principles_2' => 'Trusting the creator.', 'principles_3' => 'Giving the story room.',
			'principles_5' => 'A story with meaning',
			'principles_6' => '<p>We believe in work that touches life here, provokes thought and leaves something behind even after the screen goes dark.</p>',
			'principles_8' => 'The creator\'s voice comes first',
			'principles_9' => '<p>The foundation has no agenda it wants to impose on a film. It matters to us that the work stays true to the person who makes it, even when it is uncomfortable or unexpected.</p>',
			'principles_11' => 'Room for those who haven\'t been heard',
			'principles_12' => '<p>Over the years, only some voices were heard in cinema. We want to widen the circle and make real room for a different point of view.</p>',
			'timeline_1' => 'After October 7, 2023', 'timeline_2' => 'More than ever,', 'timeline_3' => 'we need to hear different voices.',
			'timeline_text' => '<p>Since October 7, the question of which voices we hear — and which we don\'t — has become more urgent for us. We saw how important it is to make room for questions, for different perspectives and for stories that don\'t follow the beaten path.</p><p>It isn\'t always easy to hear a voice that challenges what is familiar to us. But that is exactly where a real conversation can begin. We want to give creators the confidence to bring their story as they see it — honestly, without apology.</p>',
		),
		'project' => array(
			'kamim-mehadash' => array(
				'hero_kicker' => 'Project 01 · Processing, creation and rehabilitation',
				'hero_title_1' => 'Rising', 'hero_title_accent' => 'Again.',
				'hero_lead' => '<p>Stories of injury, rehabilitation and hope from the heroes of the war — in their own voices.</p>',
				'teaser_kicker' => 'Processing · Creation · Rehabilitation',
				'teaser_lead' => 'When the camera becomes a tool for processing, creation and rehabilitation.',
				'teaser_link_text' => 'Explore the project',
				'story1_label' => 'About the project', 'story1_title_1' => 'Behind every injury', 'story1_title_accent' => 'there is a person and a story.',
				'story1_text' => '<p>The “Swords of Iron” war left many wounded in body and soul. Behind every injury there is a person, a family and the challenges of recovery and rehabilitation — a story worth listening to and giving room.</p><p>“Rising Again” is a project documenting the personal stories of soldiers wounded in the war. Through a series of short films, participants will be able to tell about their injury, about the lives that changed and about the hope that accompanies them on the road ahead.</p><p>The project explores how filmmaking can help participants process their experiences and support their recovery.</p>',
				'goals_kicker' => 'Why we do it', 'goals_title_1' => 'Giving the story room.', 'goals_title_accent' => 'And keeping it for tomorrow.',
				'goal_1_title' => 'Listening to the personal voice',
				'goal_1_text' => '<p>Giving the wounded a stage to tell, in their own way and words, what they went through, and raising awareness of the challenges they face in rehabilitation.</p>',
				'goal_2_title' => 'Preserving the stories',
				'goal_2_text' => '<p>Creating an authentic human archive for future generations — for memory, for inspiration and for getting to know the people behind the events of the war.</p>',
				'goal_3_title' => 'Connecting creation and action',
				'goal_3_text' => '<p>Connecting the world of cinema with meaningful social action, and enabling students to take part in documenting an important Israeli story.</p>',
				'story2_label' => 'The Kfar Aza pilot', 'story2_title_1' => 'Starting in Kfar Aza.', 'story2_title_accent' => 'Learning together for what comes next.',
				'story2_text' => '<p>The proposed first stage focuses on soldiers wounded in the battles at Kfar Aza, and includes a group of about 38 soldiers. Their stories carry deep personal, national and historical meaning.</p><p>The pilot is meant to build a sensitive, tailored way of working, to produce a first series of films and to learn from the encounter between participants, creators and professional mentors.</p><p>Drawing on the experience gained, we will explore expanding the project to wounded soldiers from other combat arenas and building partnerships to support the road ahead.</p>',
				'process_kicker' => 'From first meeting to film', 'process_title_1' => 'A short film.', 'process_title_accent' => 'A story of a whole life.',
				'step_1_title' => 'Meeting and listening',
				'step_1_text' => '<p>Each film will focus on one wounded soldier or a small group. The research will give room to the moment of injury, the personal and emotional experience, the rehabilitation process and the look ahead.</p>',
				'step_2_title' => 'Filming and editing',
				'step_2_text' => '<p>Under the proposed plan, students from the film school at Sapir College will lead the research, filming, editing and production, accompanied by the teaching staff and industry professionals. Each student or team will be responsible for one film of up to about 12 minutes.</p>',
				'step_3_title' => 'Bringing the story to an audience',
				'step_3_text' => '<p>The goal is to produce a series of quality films and make them accessible on a shared digital platform, with the option of screenings at festivals, educational institutions and media channels.</p>',
			),
			'livuy-prachei-yetzira' => array(
				'hero_kicker' => 'Project 02 · Mentoring · Cinema · The next generation',
				'hero_title_1' => 'Mentoring', 'hero_title_accent' => 'young creators.',
				'hero_lead' => '<p>The program pairs high school students in film programs with film school students who mentor them as they develop and produce their final films.</p>',
				'teaser_kicker' => 'Mentoring · Cinema · The next generation',
				'teaser_lead' => 'Professional mentoring for young creators by film students.',
				'teaser_link_text' => 'Explore the project',
				'story1_label' => 'About the project', 'story1_title_1' => 'Mentoring the next generation', 'story1_title_accent' => 'of creators.',
				'story1_text' => '<p>The project will take its first steps with students from three schools: Ma\'aleh, Sapir and Torat HaChaim. The program aims to make the professional tools the film students are learning accessible to high-school students.</p><p>This way, high-school students in film tracks can bring out their very best. In return for their mentoring, the film students will receive a scholarship toward their creative work and tuition.</p>',
			),
		),
	);
	return $defaults;
}

/**
 * One-time update of English copy that was already saved in the editor
 * (saved values win over the built-in defaults). A saved value is changed
 * only while it still equals the old wording, so manual edits are kept.
 */
function hallel_en_copy_changes() {
	return array(
		array( 'content', 'hero_bold', 'Hallel Foundation gives creators the space, the tools and the courage to turn their story into cinema.', 'The Hallel Foundation gives creators the space, the tools and the courage to turn their story into cinema.', false ),
		array( 'content', 'story_lead', 'Hallel Foundation was founded with one goal: to encourage and advance meaningful, value-driven cinema that tells the Israeli story in all its shades.', 'The Hallel Foundation was founded with one goal: to encourage and advance meaningful, value-driven cinema that tells the Israeli story in all its shades.', false ),
		array( 'content', 'story_text_1', 'We believe creative work is not only a means of personal expression, but a force that sparks dialogue, shapes culture and influences our identity and our future. That is why we work to give creators space, tools and the courage to create from their own voice — free, bold, diverse work that stays true to them.', 'We believe creative work is not only a means of personal expression, but a force that sparks dialogue, shapes culture and influences our identity and our future. That is why we work to give creators space, tools and the courage to create in their own voice — free, bold and diverse work that stays true to who they are.', false ),
		array( 'content', 'story_text_2', 'Hallel Foundation seeks to widen the circle of voices heard in Israeli cinema, and to make room for stories, perspectives and creators who don\'t always find their place in the mainstream conversation.', 'The Hallel Foundation seeks to widen the circle of voices heard in Israeli cinema, and to make room for stories, perspectives and creators who don\'t always find their place in the mainstream conversation.', false ),
		array( 'content', 'init_1_text', 'Building connections between creators, communities and different groups in society, and encouraging dialogue that brings forward voices and stories that don\'t always get a place.', 'Building connections between creators, communities and different groups in society, and encouraging dialogue that brings forward voices and stories that don\'t always find a place.', false ),
		array( 'content', 'partner_4_alt', 'Ma\'ale', 'Ma\'aleh', false ),
		array( 'content', 'ourstory_text_2', 'Hallel Foundation is here to throw the doors wide open, to give legitimacy to new voices and to bring the real mosaic of all of us to the screen.', 'The Hallel Foundation is here to throw the doors wide open, to give new voices legitimacy and to bring the true mosaic of who we all are to the screen.', false ),
		array( 'about', 'hero_4', '<p>Some creators carry a true story, but at the start of the road it\'s hard to find it a place. Hallel Foundation was founded to help these stories reach the screen.</p>', '<p>Some creators carry a story that is truly theirs, but at the start of the road it\'s hard to find a place for it. The Hallel Foundation was founded to help these stories reach the screen.</p>', false ),
		array( 'about', 'story_text', '<p>Hallel Foundation was born out of', '<p>The Hallel Foundation was born out of', true ),
		array( 'project:kamim-mehadash', 'step_2_text', '<p>According to the proposal, students from the film school at Sapir College will lead the research, filming, editing and production, accompanied by the teaching staff and professionals. Each student or team will be responsible for one film, up to about 12 minutes long.</p>', '<p>Under the proposed plan, students from the film school at Sapir College will lead the research, filming, editing and production, accompanied by the teaching staff and industry professionals. Each student or team will be responsible for one film of up to about 12 minutes.</p>', false ),
		array( 'project:livuy-prachei-yetzira', 'hero_lead', '<p>The program gives young creators who must make a final-project film professional mentoring from film students at film schools across the country.</p>', '<p>The program pairs young creators who are required to make a final film project with film students from film schools across the country, who mentor them professionally.</p>', false ),
		array( 'project:livuy-prachei-yetzira', 'story1_text', '<p>The project will take its first steps with students from 3 schools: Ma\'ale, Sapir and Torat HaChaim. The program aims to make the professional tools the students learn accessible to high-school students.</p><p>This way, students in film tracks can bring out their very best. In recognition of their mentoring, the students will receive a scholarship to support their creative work and tuition.</p>', '<p>The project will take its first steps with students from three schools: Ma\'aleh, Sapir and Torat HaChaim. The program aims to make the professional tools the film students are learning accessible to high-school students.</p><p>This way, high-school students in film tracks can bring out their very best. In return for their mentoring, the film students will receive a scholarship toward their creative work and tuition.</p>', false ),
	);
}
function hallel_en_norm( $v ) {
	return trim( preg_replace( '/\s+/u', ' ', str_replace( array( "\u{2019}", '&#8217;', '&#039;' ), "'", (string) $v ) ) );
}
function hallel_en_apply_change( $value, $old, $new, $partial ) {
	if ( ! is_string( $value ) || '' === $value ) { return $value; }
	// Values saved from the editor are plain text (paragraphs split by blank lines).
	if ( false === strpos( $value, '<' ) && false !== strpos( $old, '<p>' ) ) {
		$plain = function ( $h ) { return trim( wp_strip_all_tags( str_replace( '</p><p>', "\n\n", $h ) ) ); };
		$old = $plain( $old ); $new = $plain( $new );
		if ( $partial ) { return false !== strpos( hallel_en_norm( $value ), hallel_en_norm( $old ) ) ? str_replace( hallel_en_norm( $old ), hallel_en_norm( $new ), hallel_en_norm( $value ) ) : $value; }
		return hallel_en_norm( $value ) === hallel_en_norm( $old ) ? $new : $value;
	}
	$nv = hallel_en_norm( $value ); $no = hallel_en_norm( $old );
	if ( $partial ) { return false !== strpos( $nv, $no ) ? str_replace( $no, hallel_en_norm( $new ), $nv ) : $value; }
	return $nv === $no ? $new : $value;
}
add_action( 'admin_init', function () {
	if ( (int) get_option( 'hallel_en_copy_rev', 0 ) >= 3 || ! function_exists( 'pll_get_post' ) ) { return; }
	$changes = hallel_en_copy_changes();
	// Home page (one meta field per key).
	$home = (int) get_option( 'page_on_front' );
	$home_en = $home ? (int) pll_get_post( $home, 'en' ) : 0;
	// About page (array in _hallel_about_content).
	$about = get_page_by_path( 'about' );
	$about_en = $about ? (int) pll_get_post( $about->ID, 'en' ) : 0;
	$about_vals = $about_en ? get_post_meta( $about_en, '_hallel_about_content', true ) : null;
	$project_vals = array();
	foreach ( $changes as $c ) {
		list( $group, $key, $old, $new, $partial ) = $c;
		if ( 'content' === $group && $home_en ) {
			$v = get_post_meta( $home_en, '_hallel_' . $key, true );
			$n = hallel_en_apply_change( $v, $old, $new, $partial );
			if ( $n !== $v ) { update_post_meta( $home_en, '_hallel_' . $key, $n ); }
		} elseif ( 'about' === $group && is_array( $about_vals ) && isset( $about_vals[ $key ] ) ) {
			$about_vals[ $key ] = hallel_en_apply_change( $about_vals[ $key ], $old, $new, $partial );
		} elseif ( 0 === strpos( $group, 'project:' ) ) {
			$src = get_page_by_path( substr( $group, 8 ), OBJECT, 'hallel_project' );
			$en = $src ? (int) pll_get_post( $src->ID, 'en' ) : 0;
			if ( ! $en ) { continue; }
			if ( ! isset( $project_vals[ $en ] ) ) { $project_vals[ $en ] = get_post_meta( $en, '_hallel_project_content', true ); }
			if ( is_array( $project_vals[ $en ] ) && isset( $project_vals[ $en ][ $key ] ) ) {
				$project_vals[ $en ][ $key ] = hallel_en_apply_change( $project_vals[ $en ][ $key ], $old, $new, $partial );
			}
		}
	}
	if ( is_array( $about_vals ) ) { update_post_meta( $about_en, '_hallel_about_content', $about_vals ); }
	foreach ( $project_vals as $id => $vals ) { if ( is_array( $vals ) ) { update_post_meta( $id, '_hallel_project_content', $vals ); } }
	hallel_copy_rev3( $home, $home_en );
	update_option( 'hallel_en_copy_rev', 3 );
} );

/**
 * The display font has no curly apostrophe, and WordPress turns ' into one
 * automatically, which leaves a gap in headings ("WHAT’ S"). Use a straight
 * apostrophe in titles and in headings inside post content.
 */
function hallel_straight_apostrophes( $html ) {
	return str_replace( array( '&#8217;', "\u{2019}" ), "'", (string) $html );
}
add_filter( 'the_title', 'hallel_straight_apostrophes', 20 );
add_filter( 'the_content', function ( $html ) {
	return preg_replace_callback( '#<h[1-6][^>]*>.*?</h[1-6]>#is', function ( $m ) { return hallel_straight_apostrophes( $m[0] ); }, $html );
}, 20 );

/**
 * Copy fixes on both home pages (Hebrew and English): the four initiative
 * cards get titles and texts that match each other and their icons, the
 * trustees intro gets its own sentence, and partner 5 gets its name.
 * Each value is changed only while it still has the old wording.
 */
function hallel_copy_rev3( $home_he, $home_en ) {
	$sets = array(
		'he' => array( 'titles' => array( 'פיתוח והפקת סרטים', 'יוזמות ועשיה חברתיות', 'קהילה והשפעה תרבותית', 'טיפוח וליווי יוצרים' ), 'texts' => array( 'יצירת חיבורים בין יוצרים, קהילות וקבוצות שונות בחברה, ועידוד שיח שמאפשר להכיר קולות וסיפורים שלא תמיד מקבלים מקום.', 'ליווי מקצועי ליוצרים צעירים, מתן כלים מעשיים ותמיכה בתהליך היצירה — מהרעיון הראשון ועד לסרט המוגמר.', 'עידוד יצירה מגוונת, עצמאית ולא מתנצלת, שנותנת ליוצרים את החופש לספר את הסיפור שלהם בדרך שלהם.', 'תמיכה בפיתוח ובהפקה של סרטים עם תוכן משמעותי, שמביאים סיפורים ונקודות מבט שונות לקדמת הבמה.' ), 'sub' => array( 'המיזמים שנועדו לתת מקום לקולות חדשים ולעזור ליוצרים להפוך את הסיפור שלהם ליצירה.', 'האנשים שמלווים את קרן הלל ושומרים על הדרך שלה.' ), 'p5' => array( 'שותף', 'כפר עזה' ) ),
		'en' => array( 'titles' => array( 'Film development and production', 'Social initiatives and action', 'Community and cultural impact', 'Nurturing and mentoring creators' ), 'texts' => array( 'Building connections between creators, communities and different groups in society, and encouraging dialogue that brings forward voices and stories that don\'t always find a place.', 'Professional mentoring for young creators, practical tools and support throughout the creative process — from the first idea to the finished film.', 'Encouraging diverse, independent and unapologetic work that gives creators the freedom to tell their story their own way.', 'Supporting the development and production of films with meaningful content that bring different stories and perspectives to the forefront.' ), 'sub' => array( 'Initiatives that make room for new voices and help creators turn their story into a work of art.', 'The people who guide the Hallel Foundation and keep it on its path.' ), 'p5' => array( 'Partner', 'Kfar Aza' ) ),
	);
	foreach ( array( 'he' => $home_he, 'en' => $home_en ) as $lang => $id ) {
		if ( ! $id ) { continue; }
		$set = $sets[ $lang ];
		$get = function ( $key, $fallback ) use ( $id ) { $v = get_post_meta( $id, '_hallel_' . $key, true ); return '' === $v ? $fallback : $v; };
		$t = array(); $x = array(); $same = true;
		for ( $i = 1; $i <= 4; $i++ ) {
			$t[ $i ] = $get( "init_{$i}_title", $set['titles'][ $i - 1 ] );
			$x[ $i ] = $get( "init_{$i}_text", $set['texts'][ $i - 1 ] );
			if ( hallel_en_norm( $t[ $i ] ) !== hallel_en_norm( $set['titles'][ $i - 1 ] ) ) { $same = false; }
		}
		if ( $same ) {
			$order = array( 1 => array( 4, 2 ), 2 => array( 3, 1 ), 3 => array( 2, 3 ), 4 => array( 1, 4 ) );
			foreach ( $order as $i => $from ) {
				update_post_meta( $id, "_hallel_init_{$i}_title", $t[ $from[0] ] );
				update_post_meta( $id, "_hallel_init_{$i}_text", $x[ $from[1] ] );
			}
		}
		foreach ( array( 'trustees_sub' => $set['sub'], 'partner_5_alt' => $set['p5'] ) as $key => $pair ) {
			$v = get_post_meta( $id, '_hallel_' . $key, true );
			if ( '' !== $v && hallel_en_norm( $v ) === hallel_en_norm( $pair[0] ) ) { update_post_meta( $id, '_hallel_' . $key, $pair[1] ); }
		}
	}
}

/**
 * Client review (Dec 2026): English copy changes for saved values.
 * Works on plain-text and HTML values alike and keeps paragraph breaks.
 */
function hallel_copy_rev4_changes() {
	return array(
		array( 'content', 'hero_text', 'Cinema is how we tell who we are, where we come from and where we want to go.', 'Through film, we tell the stories of who we are, where we come from, and where we hope to go.', false ),
		array( 'content', 'story_lead', 'The Hallel Foundation was founded with one goal: to encourage and advance meaningful, value-driven cinema that tells the Israeli story in all its shades.', 'The Hallel Foundation was founded with one goal: to encourage and advance meaningful, value-driven films that tell Israel\'s story from a wide range of perspectives.', false ),
		array( 'about', 'hero_4', 'Some creators carry a story that is truly theirs, but at the start of the road it\'s hard to find a place for it.', 'Some filmmakers carry a story that is truly theirs, but early in their careers it\'s hard to find a place for it.', true ),
		array( 'about', 'story_text', 'That is why it matters to us to be there in the very first steps, when a new voice is still searching for its place.', 'That is why it matters to us to support filmmakers from the start, when a new voice is still searching for its place.', true ),
		array( 'about', 'timeline_1', 'After October 7', 'After October 7, 2023', false ),
		array( 'about', 'timeline_3', 'we need to listen to another voice too.', 'we need to hear different voices.', false ),
		array( 'project:kamim-mehadash', 'hero_title_accent', 'again.', 'Again.', false ),
		array( 'project:kamim-mehadash', 'story1_text', 'Behind every injury there is a person, a family and a path of coping and rehabilitation — a path worth listening to and giving room.', 'Behind every injury there is a person, a family and the challenges of recovery and rehabilitation — a story worth listening to and giving room.', true ),
		array( 'project:kamim-mehadash', 'story1_text', 'Alongside the documentation, the project seeks to explore, together with participants and professional mentors, how far the camera and editing tools can support a process of emotional processing and rehabilitation.', 'The project explores how filmmaking can help participants process their experiences and support their recovery.', true ),
		array( 'project:kamim-mehadash', 'teaser_link_text', 'To the project', 'Explore the project', false ),
		array( 'project:livuy-prachei-yetzira', 'hero_lead', 'The program pairs young creators who are required to make a final film project with film students from film schools across the country, who mentor them professionally.', 'The program pairs high school students in film programs with film school students who mentor them as they develop and produce their final films.', true ),
		array( 'project:livuy-prachei-yetzira', 'teaser_link_text', 'To the project', 'Explore the project', false ),
	);
}
function hallel_rev4_apply( $value, $old, $new, $partial ) {
	if ( ! is_string( $value ) || '' === $value ) { return $value; }
	$fix = str_replace( array( "\u{2019}", '&#8217;', '&#039;' ), "'", $value );
	if ( $partial ) { return false !== strpos( $fix, $old ) ? str_replace( $old, $new, $fix ) : $value; }
	$bare = trim( wp_strip_all_tags( $fix ) );
	if ( $bare === $old ) { return false !== strpos( $fix, '<p>' ) ? '<p>' . $new . '</p>' : $new; }
	return $value;
}
add_action( 'admin_init', function () {
	if ( (int) get_option( 'hallel_copy_rev4', 0 ) >= 1 || ! function_exists( 'pll_get_post' ) ) { return; }
	$home = (int) get_option( 'page_on_front' );
	$home_en = $home ? (int) pll_get_post( $home, 'en' ) : 0;
	$about = get_page_by_path( 'about' );
	$about_en = $about ? (int) pll_get_post( $about->ID, 'en' ) : 0;
	$about_vals = $about_en ? get_post_meta( $about_en, '_hallel_about_content', true ) : null;
	$project_vals = array();
	foreach ( hallel_copy_rev4_changes() as $c ) {
		list( $group, $key, $old, $new, $partial ) = $c;
		if ( 'content' === $group && $home_en ) {
			$v = get_post_meta( $home_en, '_hallel_' . $key, true );
			$n = hallel_rev4_apply( $v, $old, $new, $partial );
			if ( $n !== $v ) { update_post_meta( $home_en, '_hallel_' . $key, $n ); }
		} elseif ( 'about' === $group && is_array( $about_vals ) && isset( $about_vals[ $key ] ) ) {
			$about_vals[ $key ] = hallel_rev4_apply( $about_vals[ $key ], $old, $new, $partial );
		} elseif ( 0 === strpos( $group, 'project:' ) ) {
			$src = get_page_by_path( substr( $group, 8 ), OBJECT, 'hallel_project' );
			$en = $src ? (int) pll_get_post( $src->ID, 'en' ) : 0;
			if ( ! $en ) { continue; }
			if ( ! isset( $project_vals[ $en ] ) ) { $project_vals[ $en ] = get_post_meta( $en, '_hallel_project_content', true ); }
			if ( is_array( $project_vals[ $en ] ) && isset( $project_vals[ $en ][ $key ] ) ) {
				$project_vals[ $en ][ $key ] = hallel_rev4_apply( $project_vals[ $en ][ $key ], $old, $new, $partial );
			}
		}
	}
	if ( is_array( $about_vals ) ) { update_post_meta( $about_en, '_hallel_about_content', $about_vals ); }
	foreach ( $project_vals as $id => $vals ) { if ( is_array( $vals ) ) { update_post_meta( $id, '_hallel_project_content', $vals ); } }
	update_option( 'hallel_copy_rev4', 1 );
} );

/** The board of trustees shows only once real names replace the placeholders. */
function hallel_trustees_ready() {
	for ( $i = 1; $i <= 5; $i++ ) {
		$name = trim( (string) hallel_content_value( 'trustee_' . $i . '_name' ) );
		if ( '' !== $name && ! preg_match( '/lorem\s*ipsum|לורם\s*איפסום/iu', $name ) ) { return true; }
	}
	return false;
}

/**
 * Footer legal links: a link entered in the editor wins; otherwise the
 * accessibility statement / privacy policy page in the current language.
 */
function hallel_legal_url( $key ) {
	$value = trim( (string) hallel_content_value( $key . '_url' ) );
	if ( '' !== $value && '#' !== $value ) { return hallel_content_url( $key . '_url' ); }
	$slugs = array( 'footer_accessibility' => 'accessibility', 'footer_privacy' => 'privacy' );
	if ( empty( $slugs[ $key ] ) ) { return ''; }
	$page = get_page_by_path( $slugs[ $key ] );
	if ( ! $page || 'publish' !== $page->post_status ) { return ''; }
	$id = (int) $page->ID;
	if ( function_exists( 'pll_get_post' ) && function_exists( 'pll_current_language' ) && hallel_is_en() ) {
		$id = (int) pll_get_post( $id, pll_current_language() );
		if ( ! $id || 'publish' !== get_post_status( $id ) ) { return ''; }
	}
	return get_permalink( $id );
}

/** One time: mark the English legal pages as English and link them to the Hebrew ones. */
add_action( 'admin_init', function () {
	if ( (int) get_option( 'hallel_legal_pages_rev', 0 ) >= 1 || ! function_exists( 'pll_set_post_language' ) || ! function_exists( 'pll_save_post_translations' ) ) { return; }
	foreach ( array( 'accessibility' => 'accessibility-statement', 'privacy' => 'our-privacy-policy' ) as $he_slug => $en_slug ) {
		$he = get_page_by_path( $he_slug );
		$en = get_page_by_path( $en_slug );
		if ( ! $he || ! $en ) { return; }
		$default = function_exists( 'pll_default_language' ) ? pll_default_language() : 'he';
		pll_set_post_language( $he->ID, $default );
		pll_set_post_language( $en->ID, 'en' );
		pll_save_post_translations( array( $default => (int) $he->ID, 'en' => (int) $en->ID ) );
	}
	update_option( 'hallel_legal_pages_rev', 1 );
} );

/** One time: page names as in the client's English review (About Us, Our Projects, Contact Us). */
add_action( 'admin_init', function () {
	if ( (int) get_option( 'hallel_copy_rev5', 0 ) >= 1 ) { return; }
	$options = get_option( 'hallel_content', array() );
	if ( is_array( $options ) ) {
		$changed = false;
		foreach ( array( 'nav_about_en' => array( 'About', 'About Us' ), 'nav_projects_en' => array( 'Projects', 'Our Projects' ), 'nav_contact_en' => array( 'Contact', 'Contact Us' ) ) as $key => $pair ) {
			if ( isset( $options[ $key ] ) && $pair[0] === trim( $options[ $key ] ) ) { $options[ $key ] = $pair[1]; $changed = true; }
		}
		if ( $changed ) { update_option( 'hallel_content', $options ); }
	}
	if ( function_exists( 'pll_get_post' ) ) {
		$about = get_page_by_path( 'about' );
		$about_en = $about ? (int) pll_get_post( $about->ID, 'en' ) : 0;
		$vals = $about_en ? get_post_meta( $about_en, '_hallel_about_content', true ) : null;
		if ( is_array( $vals ) && isset( $vals['hero_1'] ) && 'About us' === trim( $vals['hero_1'] ) ) {
			$vals['hero_1'] = 'About Us';
			update_post_meta( $about_en, '_hallel_about_content', $vals );
		}
	}
	update_option( 'hallel_copy_rev5', 1 );
} );

/** One time: the client's slogan, "Creativity. Zionism. Meaning.", in saved English home copy. */
add_action( 'admin_init', function () {
	if ( (int) get_option( 'hallel_copy_rev6', 0 ) >= 1 ) { return; }
	$home = (int) get_option( 'page_on_front' );
	$home_en = ( $home && function_exists( 'pll_get_post' ) ) ? (int) pll_get_post( $home, 'en' ) : 0;
	if ( $home_en && 'Creation. Zionism.' === trim( (string) get_post_meta( $home_en, '_hallel_hero_title_1', true ) ) ) {
		update_post_meta( $home_en, '_hallel_hero_title_1', 'Creativity. Zionism.' );
	}
	update_option( 'hallel_copy_rev6', 1 );
} );


/**
 * Donate button: a link entered under "הדר ופוטר" wins. Otherwise, once the
 * bank details are filled in, the donation page in the current language;
 * until then the old default (#contact).
 */
function hallel_donate_url() {
	$value = trim( (string) hallel_content_value( 'header_cta_url' ) );
	if ( '' !== $value && '#' !== $value && '#contact' !== $value ) { return hallel_content_url( 'header_cta_url' ); }
	$fallback = hallel_content_url( 'header_cta_url' );
	if ( '' === trim( (string) hallel_content_value( 'donate_bank_account' ) ) && '' === trim( (string) hallel_content_value( 'donate_iban' ) ) ) { return $fallback; }
	$page = get_page_by_path( 'donate' );
	if ( ! $page || 'publish' !== $page->post_status ) { return $fallback; }
	$id = (int) $page->ID;
	if ( function_exists( 'pll_get_post' ) && function_exists( 'pll_current_language' ) && hallel_is_en() ) {
		$id = (int) pll_get_post( $id, pll_current_language() );
		if ( ! $id || 'publish' !== get_post_status( $id ) ) { return $fallback; }
	}
	return get_permalink( $id );
}

/** One time: mark the English donation page as English and link it to the Hebrew one. */
add_action( 'admin_init', function () {
	if ( (int) get_option( 'hallel_donate_pages_rev', 0 ) >= 1 || ! function_exists( 'pll_set_post_language' ) || ! function_exists( 'pll_save_post_translations' ) ) { return; }
	$he = get_page_by_path( 'donate' );
	$en = get_page_by_path( 'make-a-donation' );
	if ( ! $he || ! $en ) { return; }
	$default = function_exists( 'pll_default_language' ) ? pll_default_language() : 'he';
	pll_set_post_language( $he->ID, $default );
	pll_set_post_language( $en->ID, 'en' );
	pll_save_post_translations( array( $default => (int) $he->ID, 'en' => (int) $en->ID ) );
	update_option( 'hallel_donate_pages_rev', 1 );
} );

/** One time: new wording for the projects intro and the application form (both languages). */
add_action( 'admin_init', function () {
	if ( (int) get_option( 'hallel_copy_rev7', 0 ) >= 1 ) { return; }
	$home = (int) get_option( 'page_on_front' );
	$pages = array( 'he' => $home, 'en' => ( $home && function_exists( 'pll_get_post' ) ) ? (int) pll_get_post( $home, 'en' ) : 0 );
	$changes = array(
		'he' => array(
			'projects_sub' => array( 'המיזמים שנועדו לתת מקום לקולות חדשים ולעזור ליוצרים להפוך את הסיפור שלהם ליצירה.', 'כך זה נראה בשטח: מיזמים שנותנים לקולות חדשים מקום, ועוזרים לסיפורים להפוך לסרטים.' ),
			'form_title' => array( 'הגשת', 'יש לכם סיפור?' ),
			'form_title_accent' => array( 'מועמדות', 'ספרו לנו' ),
			'form_submit' => array( 'שלח', 'שליחה' ),
		),
		'en' => array(
			'projects_sub' => array( 'Initiatives that make room for new voices and help creators turn their story into a work of art.', 'This is what it looks like on the ground: projects that give new voices a place and help stories become films.' ),
			'form_title' => array( 'Submit your', 'Have a story?' ),
			'form_title_accent' => array( 'application', 'Tell us.' ),
		),
	);
	foreach ( $pages as $lang => $id ) {
		if ( ! $id ) { continue; }
		foreach ( $changes[ $lang ] as $key => $pair ) {
			$v = get_post_meta( $id, '_hallel_' . $key, true );
			if ( '' !== $v && trim( wp_strip_all_tags( $v ) ) === $pair[0] ) { update_post_meta( $id, '_hallel_' . $key, $pair[1] ); }
		}
	}
	update_option( 'hallel_copy_rev7', 1 );
} );

