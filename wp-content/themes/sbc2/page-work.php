<?php
// A preexisting /work/ Page may win until WordPress refreshes the case study archive rules.
defined( 'ABSPATH' ) || exit;
get_header();
get_template_part( 'template-parts/work/hero' );
?>
<div class="wrap section-pad"><?php get_template_part( 'template-parts/work/featured' ); get_template_part( 'template-parts/work/portfolio' ); ?></div>
<?php
get_template_part( 'template-parts/cta-band', null, array(
	'heading'      => 'What could we build together?',
	'button_label' => 'Start a project',
	'button_url'   => home_url( '/#contact' ),
) );
get_footer();
