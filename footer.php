<?php
/**
 * The footer template for PK Developer theme.
 *
 * Displays the site footer, social links, cookie consent, and closes the page.
 *
 * @package PK_Developer
 */
?>
</main><!-- #main-content -->

<footer class="site-footer" role="contentinfo">
	<div class="site-footer__main">
		<div class="container">
			<div class="site-footer__grid">

				<!-- Column 1: About -->
				<div class="site-footer__col">
					<h3 class="site-footer__heading">Patrick Ubong Kingsley</h3>
					<p class="site-footer__bio">
						<?php echo esc_html( get_theme_mod( 'pk_about_short_bio', 'WordPress Developer &amp; Full-Stack Engineer building fast, accessible, and scalable web solutions.' ) ); ?>
					</p>
				</div>

				<!-- Column 2: Quick Links -->
				<div class="site-footer__col">
					<h3 class="site-footer__heading"><?php esc_html_e( 'Quick Links', 'pk-developer' ); ?></h3>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => 'site-footer__links',
							'depth'          => 1,
							'fallback_cb'    => false,
						)
					);
					?>
				</div>

				<!-- Column 3: Contact Info -->
				<div class="site-footer__col">
					<h3 class="site-footer__heading"><?php esc_html_e( 'Contact Info', 'pk-developer' ); ?></h3>
					<ul class="site-footer__contact">
						<?php
						$pk_email    = get_theme_mod( 'pk_contact_email' );
						$pk_phone    = get_theme_mod( 'pk_contact_phone' );
						$pk_location = get_theme_mod( 'pk_contact_location', 'Port Harcourt, Nigeria' );
						?>
						<?php if ( $pk_email ) : ?>
							<li class="site-footer__contact-item">
								<span class="site-footer__contact-label"><?php esc_html_e( 'Email:', 'pk-developer' ); ?></span>
								<a href="mailto:<?php echo esc_attr( $pk_email ); ?>"><?php echo esc_html( $pk_email ); ?></a>
							</li>
						<?php endif; ?>
						<?php if ( $pk_phone ) : ?>
							<li class="site-footer__contact-item">
								<span class="site-footer__contact-label"><?php esc_html_e( 'Phone:', 'pk-developer' ); ?></span>
								<a href="tel:<?php echo esc_attr( $pk_phone ); ?>"><?php echo esc_html( $pk_phone ); ?></a>
							</li>
						<?php endif; ?>
						<?php if ( $pk_location ) : ?>
							<li class="site-footer__contact-item">
								<span class="site-footer__contact-label"><?php esc_html_e( 'Location:', 'pk-developer' ); ?></span>
								<?php echo esc_html( $pk_location ); ?>
							</li>
						<?php endif; ?>
					</ul>
				</div>

				<!-- Column 4: Social Links -->
				<div class="site-footer__col">
					<h3 class="site-footer__heading"><?php esc_html_e( 'Follow Me', 'pk-developer' ); ?></h3>
					<ul class="site-footer__social">
						<?php
						$pk_social_github   = get_theme_mod( 'pk_social_github' );
						$pk_social_linkedin = get_theme_mod( 'pk_social_linkedin' );
						$pk_social_twitter  = get_theme_mod( 'pk_social_twitter' );
						?>
						<?php if ( $pk_social_github ) : ?>
							<li>
								<a href="<?php echo esc_url( $pk_social_github ); ?>" class="site-footer__social-link" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'GitHub', 'pk-developer' ); ?>">
									<svg class="icon icon--github" aria-hidden="true" width="24" height="24" viewBox="0 0 24 24"><path d="M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12"/></svg>
									<span><?php esc_html_e( 'GitHub', 'pk-developer' ); ?></span>
								</a>
							</li>
						<?php endif; ?>
						<?php if ( $pk_social_linkedin ) : ?>
							<li>
								<a href="<?php echo esc_url( $pk_social_linkedin ); ?>" class="site-footer__social-link" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'LinkedIn', 'pk-developer' ); ?>">
									<svg class="icon icon--linkedin" aria-hidden="true" width="24" height="24" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
									<span><?php esc_html_e( 'LinkedIn', 'pk-developer' ); ?></span>
								</a>
							</li>
						<?php endif; ?>
						<?php if ( $pk_social_twitter ) : ?>
							<li>
								<a href="<?php echo esc_url( $pk_social_twitter ); ?>" class="site-footer__social-link" target="_blank" rel="noopener noreferrer" aria-label="<?php esc_attr_e( 'Twitter', 'pk-developer' ); ?>">
									<svg class="icon icon--twitter" aria-hidden="true" width="24" height="24" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 0 1-2.825.775 4.958 4.958 0 0 0 2.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 0 0-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 0 0-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 0 1-2.228-.616v.06a4.923 4.923 0 0 0 3.946 4.827 4.996 4.996 0 0 1-2.212.085 4.936 4.936 0 0 0 4.604 3.417 9.867 9.867 0 0 1-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 0 0 7.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0 0 24 4.59z"/></svg>
									<span><?php esc_html_e( 'Twitter', 'pk-developer' ); ?></span>
								</a>
							</li>
						<?php endif; ?>
					</ul>
				</div>

			</div><!-- .site-footer__grid -->
		</div><!-- .container -->
	</div><!-- .site-footer__main -->

	<div class="site-footer__copyright">
		<div class="container">
			<p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'pk-developer' ); ?></p>
		</div>
	</div><!-- .site-footer__copyright -->
</footer><!-- .site-footer -->

<button class="back-to-top" aria-label="<?php esc_attr_e( 'Back to top', 'pk-developer' ); ?>">&#8593;</button>

<div class="cookie-consent" id="cookie-consent" role="dialog" aria-label="<?php esc_attr_e( 'Cookie consent', 'pk-developer' ); ?>" hidden>
	<div class="cookie-consent__inner">
		<p class="cookie-consent__message">
			<?php
			echo esc_html(
				get_theme_mod(
					'pk_cookie_message',
					'This website uses cookies to ensure you get the best experience. By continuing to browse, you agree to our use of cookies.'
				)
			);
			?>
		</p>
		<div class="cookie-consent__actions">
			<button class="cookie-consent__btn cookie-consent__btn--accept" type="button">
				<?php esc_html_e( 'Accept', 'pk-developer' ); ?>
			</button>
			<button class="cookie-consent__btn cookie-consent__btn--decline" type="button">
				<?php esc_html_e( 'Decline', 'pk-developer' ); ?>
			</button>
		</div>
		<?php if ( get_privacy_policy_url() ) : ?>
			<a href="<?php echo esc_url( get_privacy_policy_url() ); ?>" class="cookie-consent__link">
				<?php esc_html_e( 'Privacy Policy', 'pk-developer' ); ?>
			</a>
		<?php endif; ?>
	</div>
</div><!-- .cookie-consent -->

<?php wp_footer(); ?>
</body>
</html>
