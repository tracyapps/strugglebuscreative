<?php
/**
 * Site header.
 *
 * @package SBC
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="sbc-site-header">
	<div class="sbc-shell sbc-header-inner">
		<a class="sbc-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php esc_attr_e( 'Struggle Bus Creative home', 'sbc' ); ?>">
			<span class="sbc-brand-mark" aria-hidden="true">sbc</span>
			<span class="sbc-brand-text"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
		</a>
		<?php sbc_primary_nav(); ?>
	</div>
</header>
<main id="main" class="sbc-main">
