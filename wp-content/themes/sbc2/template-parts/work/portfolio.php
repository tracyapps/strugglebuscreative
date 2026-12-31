<?php
defined( 'ABSPATH' ) || exit;

// The websites and product pages are external destinations, separate from the case study archive.
$collections = array(
	'websites' => array(
		'Recent websites',
		array(
			array( 'Four Suitcases and a Dream', 'foursuitcasesandadream.com', 'Plan a family trip, from national parks to a first cruise.' ),
			array( 'Visit Coloma', 'visitcoloma.com', 'Find a local business, a place to eat or the next community event in Coloma, Wisconsin.' ),
			array( 'Off-Menu Gaming', 'offmenugaming.com', 'Find a live game night and get to know the games before you go.' ),
			array( 'Wisconsin Christians for Justice in Palestine', 'christiansforjusticeinpalestine.com', 'Read the group’s petition, follow updates and get involved.' ),
			array( 'Loyalty Untapped', 'loyaltyuntapped.com', 'See how a restaurant loyalty program encourages repeat visits.' ),
			array( 'tapps.live', 'tapps.live', 'Follow Tracy’s build log, browse projects and catch a live stream.' ),
		),
	),
	'software' => array(
		'Software',
		array(
			array( 'EXP[design]', 'expdesign.app', 'Design interfaces on a Mac and carry the details through to development.' ),
			array( 'demo it', 'demoit.app', 'Record your screen, trim a walkthrough and share a tutorial from your Mac.' ),
			array( 'napkin++', 'napkinplusplus.app', 'Keep a project’s notes, links and snippets together on your Mac.' ),
			array( 'SynAmp', 'synamp.app', 'Explore and play your personal music library across devices.' ),
		),
	),
	'games' => array(
		'Games & creative playgrounds',
		array(
			array( 'grad[hue]ly', 'gradhuely.com', 'Swap tiles to put a gradient back in order.' ),
			array( '*doku', 'stardoku.app', 'Solve logic puzzles with numbers, colors or patterns.' ),
			array( 'Pass the Canvas Party', 'passthecanvas.party', 'Take turns adding to a shared work of art.' ),
			array( 'papr.world', 'papr.world', 'Build a little world together out of folded paper.' ),
			array( 'Draw-tionary', 'draw-tionary.app', 'Draw and guess with friends on Discord, even when you’re online at different times.' ),
		),
	),
);
?>
<div class="portfolio">
	<nav aria-label="Browse Tracy’s projects" class="portfolio__jump">
		<?php foreach ( $collections as $slug => $collection ) : ?>
			<a href="#<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $collection[0] ); ?></a>
		<?php endforeach; ?>
	</nav>
	<?php foreach ( $collections as $slug => list( $heading, $projects ) ) : ?>
		<section id="<?php echo esc_attr( $slug ); ?>" aria-labelledby="<?php echo esc_attr( $slug ); ?>-title">
			<h2 class="display-lg" id="<?php echo esc_attr( $slug ); ?>-title"><?php echo esc_html( $heading ); ?></h2>
			<ul class="portfolio__grid">
				<?php foreach ( $projects as list( $name, $domain, $summary ) ) : ?>
					<li>
						<a class="portfolio__link" href="<?php echo esc_url( 'https://' . $domain . '/' ); ?>">
							<img loading="lazy" decoding="async" width="880" height="550" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/work/' . $domain . '.webp' ) ); ?>">
							<h3><?php echo esc_html( $name ); ?> <?php sbc2_icon( 'arrow-right' ); ?></h3>
						</a>
						<p><?php echo esc_html( $summary ); ?></p>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endforeach; ?>
</div>
