<?php
/**
 * Homepage partner, certification and team placeholders.
 * Replace the names, logo files and LinkedIn URLs below with approved details.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

$build4u_partners = array( 'Technology', 'Cloud', 'CRM', 'Digital', 'Growth', 'Solutions' );
$build4u_certifications = array( 'Quality', 'Security', 'Web', 'CRM', 'Marketing', 'Innovation' );
$build4u_team = array(
	array( 'name' => 'Aarav Sharma', 'role' => 'Founder & Strategy', 'image' => 'member-01.webp', 'linkedin' => 'https://www.linkedin.com/' ),
	array( 'name' => 'Priya Verma', 'role' => 'CRM & Integrations Lead', 'image' => 'member-02.webp', 'linkedin' => 'https://www.linkedin.com/' ),
	array( 'name' => 'Rohan Mehta', 'role' => 'Web Development Lead', 'image' => 'member-03.webp', 'linkedin' => 'https://www.linkedin.com/' ),
	array( 'name' => 'Ananya Singh', 'role' => 'SEO & Growth Lead', 'image' => 'member-04.webp', 'linkedin' => 'https://www.linkedin.com/' ),
	array( 'name' => 'Kabir Patel', 'role' => 'Design & Experience Lead', 'image' => 'member-05.webp', 'linkedin' => 'https://www.linkedin.com/' ),
	array( 'name' => 'Ishita Rao', 'role' => 'Client Success Lead', 'image' => 'member-06.webp', 'linkedin' => 'https://www.linkedin.com/' ),
);
$build4u_logo = build4u_theme_asset_url( 'assets/brand/logo.png' );
?>
<section id="partners" class="section b4u-trust-section b4u-partners" aria-labelledby="partners-title" data-home-section="partners">
  <div class="container">
    <div class="b4u-trust-heading">
      <div class="b4u-trust-heading-copy"><span class="b4u-trust-kicker"><i aria-hidden="true"></i> Better, together</span><h2 class="h2" id="partners-title">Trusted <em>Partners</em></h2><p>Good work grows through the right connections.</p></div>
      <span class="b4u-trust-count" aria-hidden="true"><b>06</b><span>PARTNER<br>LOGOS</span></span>
    </div>
    <ul class="b4u-logo-grid" aria-label="Partner logo placeholders">
      <?php foreach ( $build4u_partners as $build4u_index => $build4u_label ) : ?>
        <li class="b4u-logo-card" data-placeholder="partner"><span class="b4u-logo-frame"><img src="<?php echo esc_url( $build4u_logo ); ?>" width="253" height="60" alt="Build4U logo placeholder" loading="lazy" decoding="async"></span><h3><?php echo esc_html( $build4u_label ); ?></h3><span class="b4u-logo-index" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $build4u_index + 1 ) ); ?></span></li>
      <?php endforeach; ?>
    </ul>
    <p class="b4u-trust-note">Illustrative partner logos and categories. Replace with approved partner names and marks.</p>
  </div>
</section>

<section id="certifications" class="section b4u-trust-section b4u-certifications" aria-labelledby="certifications-title" data-home-section="certifications">
  <div class="container">
    <div class="b4u-trust-heading">
      <div class="b4u-trust-heading-copy"><span class="b4u-trust-kicker"><i aria-hidden="true"></i> Standards that matter</span><h2 class="h2" id="certifications-title">Certified</h2><p>A place for verified credentials and recognized standards.</p></div>
      <span class="b4u-trust-count" aria-hidden="true"><b>06</b><span>CERTIFICATION<br>LOGOS</span></span>
    </div>
    <ul class="b4u-logo-grid" aria-label="Certification logo placeholders">
      <?php foreach ( $build4u_certifications as $build4u_index => $build4u_label ) : ?>
        <li class="b4u-logo-card" data-placeholder="certification"><span class="b4u-logo-frame"><img src="<?php echo esc_url( $build4u_logo ); ?>" width="253" height="60" alt="Build4U logo placeholder" loading="lazy" decoding="async"></span><h3><?php echo esc_html( $build4u_label ); ?></h3><span class="b4u-logo-index" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $build4u_index + 1 ) ); ?></span></li>
      <?php endforeach; ?>
    </ul>
    <p class="b4u-trust-note">Illustrative certification logos and categories. Replace with verified credentials.</p>
  </div>
</section>

<section id="team" class="section b4u-trust-section b4u-team" aria-labelledby="team-title" data-home-section="team">
  <div class="container">
    <div class="b4u-trust-heading">
      <div class="b4u-trust-heading-copy"><span class="b4u-trust-kicker"><i aria-hidden="true"></i> The people behind the work</span><h2 class="h2" id="team-title">Our <em>Team</em></h2><p>Clear thinkers, careful builders and people who care about the details.</p></div>
      <span class="b4u-trust-count" aria-hidden="true"><b>06</b><span>TEAM<br>MEMBERS</span></span>
    </div>
    <ul class="b4u-team-grid" aria-label="Team member placeholders">
      <?php foreach ( $build4u_team as $build4u_index => $build4u_member ) : ?>
        <li>
          <article class="b4u-team-card" data-placeholder="team">
            <div class="b4u-team-photo"><img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/team/' . $build4u_member['image'] ) ); ?>" width="360" height="360" alt="<?php echo esc_attr( 'Illustrative portrait for sample profile: ' . $build4u_member['name'] ); ?>" loading="lazy" decoding="async"><span class="b4u-team-number" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $build4u_index + 1 ) ); ?></span></div>
            <div class="b4u-team-copy"><h3><?php echo esc_html( $build4u_member['name'] ); ?></h3><p><?php echo esc_html( $build4u_member['role'] ); ?></p><div class="b4u-team-socials"><a href="<?php echo esc_url( $build4u_member['linkedin'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( 'LinkedIn profile placeholder for ' . $build4u_member['name'] ); ?>" title="LinkedIn profile placeholder"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5.3 8.2H2.4V22h2.9V8.2ZM3.9 2a1.7 1.7 0 1 0 0 3.4 1.7 1.7 0 0 0 0-3.4ZM22 13.9c0-3.8-2-5.6-4.7-5.6-2.1 0-3 1.1-3.5 1.9V8.2H11V22h2.8v-7.7c0-2 1-3.1 2.6-3.1 1.5 0 2.3 1 2.3 3.1V22H22v-8.1Z" fill="currentColor"/></svg><span>LinkedIn</span></a><a href="<?php echo esc_url( 'mailto:support@build4u.in?subject=' . rawurlencode( 'Build4U team enquiry: ' . $build4u_member['role'] ) ); ?>" aria-label="<?php echo esc_attr( 'Email support@build4u.in about ' . $build4u_member['role'] ); ?>" title="Email support@build4u.in"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg><span>Email</span></a></div><span class="b4u-team-email">support@build4u.in</span></div>
          </article>
        </li>
      <?php endforeach; ?>
    </ul>
    <p class="b4u-trust-note">Sample names, portraits and LinkedIn links are placeholders. Email links reach the Build4U support inbox.</p>
  </div>
</section>
