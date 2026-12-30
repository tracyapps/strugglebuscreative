<?php
/** Show the configured Formidable form when available, with a direct email fallback. */

defined( 'ABSPATH' ) || exit;

$eyebrow  = sbc2_field( 'contact_eyebrow', 'Last stop · Say hi' );
$h1       = sbc2_field( 'contact_heading_line1', 'What’s stuck?' );
$h2       = sbc2_field( 'contact_heading_line2', 'Let’s talk.' );
$lede     = sbc2_field( 'contact_lede', 'Tell us what you’re working on, who it’s for and what you’d like to change. A rough idea is plenty. We’ll reply with a place to start.' );
$email    = sbc2_field( 'contact_email', 'hello@strugglebuscreative.com' );
$shortcode = sbc2_field( 'contact_form_shortcode', '' );
?>

<section class="contact section-pad" id="contact">
	<div class="wrap contact__grid">
		<div>
			<p class="eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
			<h2 class="display-md"><?php echo esc_html( $h1 ); ?><br><?php echo esc_html( $h2 ); ?></h2>
			<p class="lede" style="font-size:19px;"><?php echo esc_html( $lede ); ?></p>
			<ul style="list-style:none;padding:0;margin:var(--space-8) 0 0;display:grid;gap:14px;">
				<li style="display:flex;gap:12px;align-items:center;">
					<span class="seat" style="background:var(--color-surface);border-color:var(--color-border);padding:10px;">
						<span class="ico" style="background:var(--route-accent);"><?php sbc2_icon( 'envelope' ); ?></span>
					</span>
					<span>
						<b style="display:block;"><?php esc_html_e( 'Project inquiries', 'sbc2' ); ?></b>
						<a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a>
					</span>
				</li>
			</ul>
		</div>

		<div class="form-card">
			<?php if ( ! empty( $shortcode ) && shortcode_exists( 'formidable' ) && has_shortcode( $shortcode, 'formidable' ) ) : ?>
				<?php echo do_shortcode( $shortcode ); ?>
			<?php else : ?>
				<h3>Need a starting point?</h3>
				<p>“We need a new website before our fall fundraiser. Our staff needs to update it, and donors should be able to give by phone.”</p>
				<a class="btn btn--primary" href="<?php echo esc_url( 'mailto:' . $email . '?subject=Project%20inquiry' ); ?>">Email us about a project</a>
			<?php endif; ?>
		</div>
	</div>
</section>
