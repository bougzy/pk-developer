<?php
/**
 * Template Name: Contact
 * @package PK_Developer
 */

get_header();

$email    = get_theme_mod( 'pk_contact_email', 'patrickubongkingsley@gmail.com' );
$phone    = get_theme_mod( 'pk_contact_phone', '' );
$location = get_theme_mod( 'pk_contact_location', 'Port Harcourt, Nigeria' );
$github   = get_theme_mod( 'pk_social_github', '' );
$linkedin = get_theme_mod( 'pk_social_linkedin', '' );
?>

<section class="page-hero">
    <div class="container">
        <h1 class="page-hero__title"><?php esc_html_e( 'Get In Touch', 'pk-developer' ); ?></h1>
        <p class="page-hero__subtitle"><?php esc_html_e( 'Have a project in mind? Let\'s discuss how I can help bring your vision to life.', 'pk-developer' ); ?></p>
    </div>
</section>

<section class="section contact-section">
    <div class="container">
        <div class="contact-grid">
            <!-- Contact Form -->
            <div class="contact-form-wrapper" data-animate="fade-right">
                <h2><?php esc_html_e( 'Send a Message', 'pk-developer' ); ?></h2>
                <div class="divider"></div>

                <div class="contact-form__status" id="form-status" role="alert" aria-live="polite" hidden></div>

                <form class="contact-form" id="pk-contact-form" novalidate>
                    <?php wp_nonce_field( 'pk_contact_nonce', 'pk_contact_nonce_field' ); ?>
                    <input type="hidden" name="action" value="pk_contact_form">

                    <div class="contact-form__field">
                        <label for="contact-name"><?php esc_html_e( 'Full Name', 'pk-developer' ); ?> <span aria-hidden="true">*</span></label>
                        <input type="text" id="contact-name" name="name" required autocomplete="name" aria-required="true">
                        <span class="contact-form__error" id="name-error" aria-live="polite"></span>
                    </div>

                    <div class="contact-form__field">
                        <label for="contact-email"><?php esc_html_e( 'Email Address', 'pk-developer' ); ?> <span aria-hidden="true">*</span></label>
                        <input type="email" id="contact-email" name="email" required autocomplete="email" aria-required="true">
                        <span class="contact-form__error" id="email-error" aria-live="polite"></span>
                    </div>

                    <div class="contact-form__field">
                        <label for="contact-subject"><?php esc_html_e( 'Subject', 'pk-developer' ); ?> <span aria-hidden="true">*</span></label>
                        <input type="text" id="contact-subject" name="subject" required aria-required="true">
                        <span class="contact-form__error" id="subject-error" aria-live="polite"></span>
                    </div>

                    <div class="contact-form__field">
                        <label for="contact-phone"><?php esc_html_e( 'Phone (Optional)', 'pk-developer' ); ?></label>
                        <input type="tel" id="contact-phone" name="phone" autocomplete="tel">
                    </div>

                    <div class="contact-form__field">
                        <label for="contact-message"><?php esc_html_e( 'Message', 'pk-developer' ); ?> <span aria-hidden="true">*</span></label>
                        <textarea id="contact-message" name="message" rows="6" required aria-required="true"></textarea>
                        <span class="contact-form__error" id="message-error" aria-live="polite"></span>
                    </div>

                    <!-- Honeypot -->
                    <div class="contact-form__hp" aria-hidden="true" tabindex="-1">
                        <label for="contact-website">Website</label>
                        <input type="text" id="contact-website" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <button type="submit" class="btn btn--primary btn--lg contact-form__submit">
                        <span class="contact-form__submit-text"><?php esc_html_e( 'Send Message', 'pk-developer' ); ?></span>
                        <span class="contact-form__submit-loading" hidden>
                            <span class="spinner"></span>
                            <?php esc_html_e( 'Sending...', 'pk-developer' ); ?>
                        </span>
                    </button>
                </form>
            </div>

            <!-- Contact Info -->
            <div class="contact-info" data-animate="fade-left">
                <h2><?php esc_html_e( 'Contact Information', 'pk-developer' ); ?></h2>
                <div class="divider"></div>
                <p class="contact-info__intro"><?php esc_html_e( 'Feel free to reach out through any of the channels below. I typically respond within 24 hours.', 'pk-developer' ); ?></p>

                <div class="contact-info__items">
                    <?php if ( $email ) : ?>
                        <div class="contact-info__item">
                            <div class="icon-box">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            </div>
                            <div>
                                <strong><?php esc_html_e( 'Email', 'pk-developer' ); ?></strong>
                                <a href="mailto:<?php echo esc_attr( $email ); ?>"><?php echo esc_html( $email ); ?></a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ( $phone ) : ?>
                        <div class="contact-info__item">
                            <div class="icon-box">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            </div>
                            <div>
                                <strong><?php esc_html_e( 'Phone', 'pk-developer' ); ?></strong>
                                <a href="tel:<?php echo esc_attr( $phone ); ?>"><?php echo esc_html( $phone ); ?></a>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ( $location ) : ?>
                        <div class="contact-info__item">
                            <div class="icon-box">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            </div>
                            <div>
                                <strong><?php esc_html_e( 'Location', 'pk-developer' ); ?></strong>
                                <span><?php echo esc_html( $location ); ?></span>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if ( $github || $linkedin ) : ?>
                    <div class="contact-info__social">
                        <h3><?php esc_html_e( 'Connect Online', 'pk-developer' ); ?></h3>
                        <div class="footer-social">
                            <?php if ( $github ) : ?>
                                <a href="<?php echo esc_url( $github ); ?>" class="footer-social__link" target="_blank" rel="noopener noreferrer" aria-label="GitHub">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                                </a>
                            <?php endif; ?>
                            <?php if ( $linkedin ) : ?>
                                <a href="<?php echo esc_url( $linkedin ); ?>" class="footer-social__link" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="contact-info__response">
                    <p><strong><?php esc_html_e( 'Response Time:', 'pk-developer' ); ?></strong> <?php esc_html_e( 'Usually within 24 hours', 'pk-developer' ); ?></p>
                    <p><strong><?php esc_html_e( 'Timezone:', 'pk-developer' ); ?></strong> <?php esc_html_e( 'WAT (GMT+1)', 'pk-developer' ); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
