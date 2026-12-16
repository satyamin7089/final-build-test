<?php
/**
 * Shared industry gallery for the homepage, services and solutions.
 *
 * @package Build4U
 */
defined( 'ABSPATH' ) || exit;

/**
 * The industries shown across the site. Local WebP/PNG photographs live in assets/industries/.
 *
 * @return array
 */
function build4u_industries() {
	return array(
		array( 'manufacturing', 'Manufacturing', 'business', 'Turn product enquiries into a clearer sales pipeline.', 'A worker operating machinery in a textile factory' ),
		array( 'trading-distribution', 'Trading & Distribution', 'business', 'Connect dealers, orders and follow-up in one place.', 'Cardboard boxes stacked on warehouse shelves' ),
		array( 'export-import', 'Export & Import', 'business', 'Make global enquiries easier to find and manage.', 'Shipping containers and cranes at a cargo port' ),
		array( 'professional-services', 'Professional Services', 'services', 'Build trust and turn consultations into clients.', 'Colleagues having a business consultation in an office' ),
		array( 'retail', 'Retail', 'consumer', 'Bring more customers from discovery to checkout.', 'Clothing and accessories displayed in a boutique' ),
		array( 'e-commerce', 'E-commerce', 'consumer', 'Make shopping, enquiries and repeat orders simpler.', 'A person using a phone and laptop for online shopping' ),
		array( 'real-estate', 'Real Estate', 'business', 'Capture property enquiries and keep buyers moving.', 'A modern house with a landscaped front yard' ),
		array( 'education', 'Education', 'services', 'Help students and parents find the right next step.', 'Students attending a lecture in a classroom' ),
		array( 'healthcare', 'Healthcare', 'services', 'Make appointments and patient enquiries easier.', 'Medical staff caring for a patient in a hospital' ),
		array( 'local-businesses', 'Local Businesses', 'consumer', 'Help nearby customers find, call and choose you.', 'The storefront of a neighbourhood bakery' ),
		array( 'hospitality-hotels', 'Hospitality & Hotels', 'consumer', 'Turn travel inspiration into direct bookings.', 'An elegant hotel lobby with floral arrangements' ),
		array( 'restaurants-cafes', 'Restaurants & Cafés', 'consumer', 'Connect local discovery, reservations and repeat visits.', 'Tables and chairs inside a welcoming café' ),
		array( 'travel-tourism', 'Travel & Tourism', 'consumer', 'Make trip enquiries and bookings feel effortless.', 'A turquoise lake surrounded by mountains' ),
		array( 'automotive', 'Automotive', 'business', 'Connect vehicle enquiries, service and aftercare.', 'A mechanic working in an automotive repair shop' ),
		array( 'logistics-transportation', 'Logistics & Transportation', 'business', 'Make quotes, tracking and customer contact clearer.', 'A delivery truck travelling along a road' ),
		array( 'construction-architecture', 'Construction & Architecture', 'business', 'Showcase projects and manage quality enquiries.', 'Construction workers building a structure' ),
		array( 'finance-insurance', 'Finance & Insurance', 'services', 'Build confidence and simplify new-client enquiries.', 'Hands counting money beside a calculator and laptop' ),
		array( 'legal-services', 'Legal Services', 'services', 'Help the right clients find and contact your firm.', 'A bronze Lady Justice statue holding scales' ),
		array( 'beauty-wellness', 'Beauty & Wellness', 'consumer', 'Bring appointments, enquiries and rebookings together.', 'A person receiving a relaxing spa massage' ),
		array( 'fitness-gyms', 'Fitness & Gyms', 'consumer', 'Turn interest into trials, memberships and retention.', 'Dumbbells neatly arranged on a gym rack' ),
		array( 'agriculture-agritech', 'Agriculture & Agritech', 'business', 'Connect growers, distributors and new opportunities.', 'A farmer working in a green rice field' ),
		array( 'it-saas', 'IT & SaaS', 'services', 'Turn product interest into demos and qualified leads.', 'A developer working on a laptop in an office' ),
		array( 'ngos-nonprofits', 'NGOs & Nonprofits', 'services', 'Make volunteering, donations and outreach easier.', 'Volunteers carrying food donation boxes' ),
		array( 'media-entertainment', 'Media & Entertainment', 'services', 'Connect audiences, bookings and creative projects.', 'A professional video camera in a studio' ),
	);
}

/**
 * Get an industry name from its slug.
 *
 * @param string $slug Industry slug.
 * @return string
 */
function build4u_industry_name( $slug ) {
	foreach ( build4u_industries() as $industry ) {
		if ( $industry[0] === $slug ) {
			return $industry[1];
		}
	}
	return '';
}

/**
 * Print the same interactive industry gallery everywhere it is used.
 *
 * @param string $context Page key (home, services, solutions or a service slug).
 */
function build4u_render_industries( $context = 'home' ) {
	$services = array(
		'crm4u'       => 'CRM4U',
		'website4u'   => 'Website4U',
		'seo4u'       => 'SEO4U',
		'whatsapp4u'  => 'WhatsApp4U',
		'smo4u'       => 'SMO4U',
		'marketing4u' => 'Marketing4U',
	);
	$service = 0 === strpos( $context, 'services-' ) ? substr( $context, 9 ) : '';
	$service = isset( $services[ $service ] ) ? $service : '';
	$intro = $service ? sprintf( 'See how %s can fit the way your industry works. Choose your sector to tell us what you need.', $services[ $service ] ) : 'Different industries. Different challenges. The same commitment to making your digital experience work better for your business.';
	$filters = array(
		'all'      => 'All industries',
		'business' => 'Business & industry',
		'consumer' => 'Consumer & lifestyle',
		'services' => 'Services & technology',
	);
	?>
	<section id="industries" class="section b4u-industries" aria-labelledby="industries-title" data-industries>
		<div class="container">
			<div class="industry-heading">
				<div class="industry-heading-copy">
					<span class="eyebrow"><span class="industry-eyebrow-dot" aria-hidden="true"></span> Built around your business</span>
					<h2 class="h2" id="industries-title">Industries we <em>serve.</em></h2>
					<p><?php echo esc_html( $intro ); ?></p>
				</div>
			</div>
			<div class="industry-toolbar">
				<div class="industry-filters" role="group" aria-label="Filter industries">
					<?php foreach ( $filters as $value => $label ) : ?>
						<button type="button" class="industry-filter" data-industry-filter="<?php echo esc_attr( $value ); ?>" aria-controls="industry-grid" aria-pressed="<?php echo 'all' === $value ? 'true' : 'false'; ?>"><?php echo esc_html( $label ); ?></button>
					<?php endforeach; ?>
				</div>
				<span class="sr-only" data-industry-results aria-live="polite" aria-atomic="true">All industries shown.</span>
			</div>
			<div class="industry-grid" id="industry-grid">
				<?php foreach ( build4u_industries() as $index => $industry ) : ?>
					<?php
					list( $slug, $name, $category, $description, $alt ) = $industry;
					$args = array( 'industry' => $slug );
					if ( $service ) {
						$args['service'] = $service;
					}
					$url = add_query_arg( $args, home_url( '/contact/' ) ) . '#enquiry';
					?>
					<a class="industry-card" href="<?php echo esc_url( $url ); ?>" data-industry-card="<?php echo esc_attr( $slug ); ?>" data-category="<?php echo esc_attr( $category ); ?>" aria-label="<?php echo esc_attr( 'Discuss ' . $name . ' with Build4U' ); ?>" aria-describedby="industry-description-<?php echo esc_attr( $slug ); ?>">
						<span class="industry-art">
							<picture>
								<source type="image/webp" srcset="<?php echo esc_url( build4u_theme_asset_url( 'assets/industries/' . $slug . '.webp' ) ); ?>">
								<img src="<?php echo esc_url( build4u_theme_asset_url( 'assets/industries/' . $slug . '.png' ) ); ?>" alt="<?php echo esc_attr( $alt ); ?>" width="640" height="400" loading="<?php echo $index < 4 ? 'eager' : 'lazy'; ?>" decoding="async">
							</picture>
							<span class="industry-art-arrow" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M7 7h10v10"/></svg></span>
						</span>
						<span class="industry-card-copy"><strong><?php echo esc_html( $name ); ?></strong><span id="industry-description-<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $description ); ?></span></span>
					</a>
				<?php endforeach; ?>
			</div>
			<p class="industry-note"><span aria-hidden="true"></span> Don’t see your industry? <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Let’s talk about it. <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></a></p>
		</div>
	</section>
	<?php
}
