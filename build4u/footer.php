<?php
/**
 * Shared site footer, mobile bar and the closing body and html tags.
 *
 * Footer links come from the menus (Appearance > Menus): footer-services, footer-company,
 * footer-resources and footer-legal. Footer styles: css/footer.css.
 *
 * @package Build4U
 */

defined( 'ABSPATH' ) || exit;

if ( build4u_current_page() ) :
// Printed compact (no line breaks between tags), as the header is. See header.php.
ob_start();
?>
<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo footer-logo" aria-label="Build4U home"><span class="logo-mark"><svg viewBox="0 0 48 48" aria-hidden="true" focusable="false"><rect width="48" height="48" rx="13" fill="#0b1322"></rect><rect x="10" y="27" width="6" height="11" rx="3" fill="#00d2ff" opacity="0.4"></rect><rect x="18" y="21" width="6" height="17" rx="3" fill="#00d2ff" opacity="0.65"></rect><rect x="26" y="15" width="6" height="23" rx="3" fill="#00d2ff" opacity="0.85"></rect><rect x="34" y="8" width="6" height="30" rx="3" fill="#00d2ff"></rect></svg></span>Build4U</a>
        <p class="footer-about">
          We provide the CRM solution and connect it to your website, then build the website, search visibility, WhatsApp, social presence and follow-up that feed it.
        </p>
        <ul class="footer-contact">
          <li>
            <a href="mailto:support@build4u.in">support@build4u.in</a>
          </li>
          <li>
            <a href="tel:+917007607191">+91 700 760 7191</a>
          </li>
          <li>
            MIG-49, Barra-6, Kanpur (UP) 208027, India
          </li>
        </ul>
      </div>
      <nav aria-label="Services (footer)">
        <h2 class="footer-h">
          Services
        </h2>
        <?php build4u_render_footer_menu( 'footer-services' ); ?></nav>
      <nav aria-label="Company (footer)">
        <h2 class="footer-h">
          Company
        </h2>
        <?php build4u_render_footer_menu( 'footer-company' ); ?></nav>
      <nav aria-label="Resources (footer)">
        <h2 class="footer-h">
          Resources
        </h2>
        <?php build4u_render_footer_menu( 'footer-resources' ); ?></nav>
      <div class="footer-news">
        <h2 class="footer-h">
          Newsletter
        </h2>
        <p class="footer-about">
          Practical notes on CRM, websites, search behaviour and automation.
        </p>
        <form class="news-form">
          <label for="news-email" class="sr-only">Email address</label><input id="news-email" name="news-email" type="email" required="" placeholder="Your email" autoComplete="email"/><button type="submit" class="btn btn-primary btn-sm">Join</button>
        </form>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© <!-- --><?php echo esc_html( date( 'Y' ) ); ?><!-- --> Build4U.in. All rights reserved. Build4U.in is owned by ASRSBot Technology.</span>
      <div>
        <?php build4u_render_footer_menu( 'footer-legal', false ); ?></div>
    </div>
  </div>
</footer>
<nav class="mobile-bar" aria-label="Quick actions" aria-hidden="true" inert>
  <a class="bar-item" href="<?php echo esc_url( home_url( '/services/' ) ); ?>" aria-label="Services" title="Services">
    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg><span class="sr-only">Services</span>
  </a>
  <a class="bar-item" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" aria-label="Enquiry" title="Enquiry">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 3.75h8l4 4V20a1.25 1.25 0 0 1-1.25 1.25h-10.5A1.25 1.25 0 0 1 5 20V5a1.25 1.25 0 0 1 1-1.25Z"/><path d="M14 4v4h4M8 12h7M8 16h7"/></svg><span class="sr-only">Enquiry</span>
  </a>
  <a class="bar-item" href="tel:+917007607191" aria-label="Phone" title="Phone">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 3.5 10 3l2 5-2.25 1.5a15 15 0 0 0 4.75 4.75L16 12l5 2-.5 3c-.25 1.5-1.5 2.5-3 2.5C10.6 19.5 4.5 13.4 4.5 6.5c0-1.5 1-2.75 2.5-3Z"/></svg><span class="sr-only">Phone</span>
  </a>
  <a class="bar-item bar-whatsapp" aria-label="WhatsApp" title="WhatsApp" href="https://wa.me/917007607191?text=Hello%2C%20I%27d%20like%20to%20discuss%20digital%20services%20for%20my%20business." target="_blank" rel="noopener noreferrer">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.5 11.5a8.5 8.5 0 0 1-12.3 7.6L3 21l1.9-5.7a8.5 8.5 0 1 1 15.6-3.8Z"/><path d="M8.5 9.25c.55 2.55 2.25 4.2 4.85 4.85l1.2-1.15 2.1 1.05c-.2 1.25-1.1 2.1-2.3 2.1-3.2 0-7.4-4.2-7.4-7.4 0-1.2.85-2.1 2.1-2.3l1.05 2.1-1.6.75Z"/></svg><span class="sr-only">WhatsApp</span>
  </a>
</nav>
<button class="bar-top" type="button" aria-label="Back to top" title="Back to top" aria-hidden="true" inert>
  <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V5M6 11l6-6 6 6"/></svg>
</button>
<div class="scroll-progress" aria-hidden="true">
</div>

<div class="modal-bg" role="dialog" aria-modal="true" aria-labelledby="contact-title" aria-hidden="true">
  <div class="modal">
    <button class="modal-x" aria-label="Close"><svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6 6 18"></path></svg></button>
    <h3 id="contact-title">
      Connect with Build4U
    </h3>
    <p class="ctx">
      Inquiring regarding: <!-- -->. We connect via WhatsApp within minutes.
    </p>
    <form>
      <div class="field">
        <label for="cname">Your name</label><input id="cname" required="" placeholder="e.g. Rahul Sharma" value=""/>
      </div>
      <div class="field">
        <label for="cphone">WhatsApp phone number</label><input id="cphone" type="tel" required="" placeholder="+91 98765 43210" value=""/>
      </div>
      <div class="field">
        <label for="cservice">Primary objective</label><select id="cservice"><option selected="">Not sure yet</option><option>CRM4U – CRM Solution &amp; Integration</option><option>Website4U – Website Development</option><option>SEO4U – Search Engine Optimisation</option><option>WhatsApp4U – WhatsApp Business API</option><option>SMO4U – Social Media Optimisation</option><option>Marketing4U – Email Marketing</option></select>
      </div>
      <button type="submit" class="btn btn-primary btn-block">Start live WhatsApp chat <svg class="icon " width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></button>
    </form>
  </div>
</div>
</div>

  
<?php
echo build4u_compact( ob_get_clean() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
endif;

wp_footer();
?>
</body>
</html>
