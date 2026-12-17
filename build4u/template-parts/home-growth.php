<?php
/**
 * Homepage growth sections adapted from 3.html (ecosystem and workflow)
 * and 1.html (WhatsApp demo).
 *
 * @package Build4U
 */
defined( 'ABSPATH' ) || exit;
?>
<div class="home-growth">
  <svg width="0" height="0" class="hg-sprite" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
<symbol id="hg-i-globe" viewBox="0 0 24 24">
          <g
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <circle cx="12" cy="12" r="9" />
            <ellipse cx="12" cy="12" rx="4.5" ry="9" />
            <path d="M3 12h18" />
          </g>
        </symbol>
<symbol id="hg-i-chart" viewBox="0 0 24 24">
          <g
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <path d="M3 17.5 8 11l4 3 9-9" />
            <path d="M15 5h6v6" />
          </g>
        </symbol>
<symbol id="hg-i-mega" viewBox="0 0 24 24">
          <g
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <path d="M3 10v4h3l6 4V6l-6 4H3z" />
            <path d="M15.5 9.5a4 4 0 010 5" />
            <path d="M7 14.5V18a1.5 1.5 0 003 0v-2" />
          </g>
        </symbol>
<symbol id="hg-i-chat" viewBox="0 0 24 24">
          <g
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <path
              d="M21 11.5a8.5 8.5 0 01-8.5 8.5c-1.5 0-3-.4-4.2-1.1L3 20l1.1-5.3A8.5 8.5 0 1121 11.5z"
            />
          </g>
        </symbol>
<symbol id="hg-i-orbit" viewBox="0 0 24 24">
          <g
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <circle cx="12" cy="12" r="3.2" />
            <ellipse
              cx="12"
              cy="12"
              rx="10"
              ry="4"
              transform="rotate(-25 12 12)"
            />
            <circle
              cx="20.6"
              cy="8.2"
              r="1.5"
              fill="currentColor"
              stroke="none"
            />
          </g>
        </symbol>
<symbol id="hg-i-arrow-r" viewBox="0 0 24 24">
          <g
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <path d="M4 12h16" />
            <path d="M14 6l6 6-6 6" />
          </g>
        </symbol>
<symbol id="hg-i-arrow-d" viewBox="0 0 24 24">
          <g
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <path d="M12 4v16" />
            <path d="M6 14l6 6 6-6" />
          </g>
        </symbol>
<symbol id="hg-i-star" viewBox="0 0 24 24">
          <g
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <path
              d="M12 3l2.7 5.6 6.1.8-4.5 4.2 1.1 6L12 16.7 6.6 19.6l1.1-6L3.2 9.4l6.1-.8z"
              fill="currentColor"
              stroke="none"
            />
          </g>
        </symbol>
<symbol id="hg-i-zap" viewBox="0 0 24 24">
          <g
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <path
              d="M13 2 4.5 13.5H11L9.5 22 19 10h-6.5z"
              fill="currentColor"
              stroke="none"
            />
          </g>
        </symbol>
<symbol id="hg-i-user-check" viewBox="0 0 24 24">
          <g
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <circle cx="10" cy="8" r="3.5" />
            <path d="M4 20a6 6 0 0112 0" />
            <path d="M15 11.5l2 2 4-4" />
          </g>
        </symbol>
<symbol id="hg-i-home" viewBox="0 0 24 24">
          <g
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <path d="M3 11l9-8 9 8" />
            <path d="M5.5 9.5V20h13V9.5" />
          </g>
        </symbol>
<symbol id="hg-i-inbox" viewBox="0 0 24 24">
          <g
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <path d="M3 9l3-5h12l3 5v10H3z" />
            <path d="M3 13h5l2 2.5h4L16 13h5" />
          </g>
        </symbol>
<symbol id="hg-i-route" viewBox="0 0 24 24">
          <g
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <circle cx="6" cy="18" r="2.5" />
            <circle cx="18" cy="6" r="2.5" />
            <path d="M8.5 18H14a4 4 0 004-4V8.5" />
          </g>
        </symbol>
<symbol id="hg-i-refresh" viewBox="0 0 24 24">
          <g
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <path d="M21 4v5h-5" />
            <path d="M3 15v5h5" />
            <path d="M4.5 9.5a8 8 0 0113.4-3L21 9.5" />
            <path d="M3 14.5l3.1 3a8 8 0 0013.4-3" />
          </g>
        </symbol>
<symbol id="hg-i-trophy" viewBox="0 0 24 24">
          <g
            fill="none"
            stroke="currentColor"
            stroke-width="1.8"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <path d="M7 4h10v5a5 5 0 01-10 0z" />
            <path d="M7 5H4.5a2.5 2.5 0 002.5 4M17 5h2.5a2.5 2.5 0 01-2.5 4" />
            <path d="M12 14v3" />
            <path d="M8.5 20.5h7M10 17h4v3.5h-4z" />
          </g>
        </symbol>
  </svg>
      <section class="hg-hero" id="hg-ecosystem" aria-labelledby="hg-ecosystem-title">
        <div class="hg-hero-glow hg-hero-glow--tl" aria-hidden="true"></div>
        <div class="hg-hero-glow hg-hero-glow--br" aria-hidden="true"></div>
        <div class="container">
          <div class="hg-hero-head">
            <span class="hg-chip">Websites • SEO • Marketing • WhatsApp • CRM</span
            >
            <h2 id="hg-ecosystem-title">
              A website alone doesn’t grow a business. A
              <span class="hg-grad-word">connected ecosystem</span> does.
            </h2>
            <p class="hg-lead">
              Build4U builds your website, ranks it, markets it, automates your
              WhatsApp, and captures every lead in one CRM — so nothing slips
              through the cracks.
            </p>
            <div class="hg-hero-ctas">
              <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-primary hg-magnetic"
                >Get Your Free Growth Audit
                <svg aria-hidden="true"><use href="#hg-i-arrow-r" /></svg
              ></a>
              <a href="#crm-connection" class="btn btn-ghost"
                >See How It Connects
                <svg aria-hidden="true"><use href="#hg-i-arrow-d" /></svg
              ></a>
            </div>
          </div>

          <div class="hg-command-zone" id="hg-commandZone">
            <!-- LEFT RAIL (mirror of right rail) -->
            <div class="hg-rail rail--left">
              <div class="hg-card hg-stat-card">
                <div class="hg-stat-inner">
                  <div class="hg-stat-num">
                    <span data-count="500" data-suffix="+">500+</span>
                  </div>
                  <div class="hg-stat-label">
                    leads captured daily across client systems
                  </div>
                </div>
              </div>
              <div class="hg-card hg-stat-card">
                <div class="hg-stat-inner">
                  <div class="hg-stat-num">
                    <span data-count="60" data-prefix="&lt;" data-suffix="s"
                      >&lt;60s</span
                    >
                  </div>
                  <div class="hg-stat-label">
                    average auto follow-up response time
                  </div>
                </div>
              </div>
            </div>

            <!-- CENTER: living system diagram + ticker -->
            <div class="hg-diagram-col">
              <div class="hg-diagram-wrap" id="hg-diagramWrap">
                <div class="hg-diagram" id="hg-diagram">
                  <svg
                    viewBox="0 0 720 520"
                    role="group"
                    aria-label="Build4U CRM at the center, connected to Website4U, SEO4U, Marketing4U and WhatsApp4U"
                  >
                    <defs>
                      <linearGradient id="hg-gLine" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0" stop-color="#0096C7" />
                        <stop offset="1" stop-color="#00D2FF" />
                      </linearGradient>
                      <radialGradient id="hg-gGlow" cx=".5" cy=".5" r=".5">
                        <stop
                          offset="0"
                          stop-color="#00D2FF"
                          stop-opacity=".35"
                        />
                        <stop
                          offset="1"
                          stop-color="#00D2FF"
                          stop-opacity="0"
                        />
                      </radialGradient>
                      <filter
                        id="hg-fGlow"
                        x="-60%"
                        y="-60%"
                        width="220%"
                        height="220%"
                      >
                        <feGaussianBlur stdDeviation="6" result="b" />
                        <feMerge>
                          <feMergeNode in="b" />
                          <feMergeNode in="SourceGraphic" />
                        </feMerge>
                      </filter>
                    </defs>

                    <!-- BACK LAYER: connection paths (node → hub) -->
                    <g class="hg-layer-back">
                      <path
                        id="hg-conn-web"
                        class="hg-conn"
                        d="M360 56 Q390 158 360 260"
                      />
                      <path
                        id="hg-conn-seo"
                        class="hg-conn"
                        d="M94 260 Q196 230 360 260"
                      />
                      <path
                        id="hg-conn-mkt"
                        class="hg-conn"
                        d="M626 260 Q524 230 360 260"
                      />
                      <path
                        id="hg-conn-wa"
                        class="hg-conn"
                        d="M360 464 Q390 362 360 260"
                      />
                      <circle class="hg-pulse-dot" r="4" data-path="hg-conn-web" />
                      <circle class="hg-pulse-dot" r="4" data-path="hg-conn-seo" />
                      <circle class="hg-pulse-dot" r="4" data-path="hg-conn-mkt" />
                      <circle class="hg-pulse-dot" r="4" data-path="hg-conn-wa" />
                    </g>

                    <!-- PARTICLES -->
                    <g class="hg-layer-particles" id="hg-particleLayer"></g>

                    <!-- MID LAYER: hub + service nodes -->
                    <g class="hg-layer-mid">
                      <circle
                        class="hg-hub-glow"
                        cx="360"
                        cy="260"
                        r="110"
                        fill="url(#hg-gGlow)"
                      />
                      <g class="hg-layer-hub">
                        <rect
                          class="hg-hub-rect"
                          x="252"
                          y="196"
                          width="216"
                          height="128"
                          rx="20"
                        />
                        <g id="hg-hubIcon">
                          <use
                            href="#hg-i-orbit"
                            x="348"
                            y="220"
                            width="24"
                            height="24"
                            class="hg-hub-icon"
                          />
                        </g>
                        <text class="hg-hub-title" x="360" y="270">
                          BUILD4U CRM
                        </text>
                        <text class="hg-hub-sub" x="360" y="292">
                          every lead, one brain
                        </text>
                      </g>
                      <g class="hg-layer-nodes">
                        <g
                          class="hg-node"
                          data-node="web"
                          tabindex="0"
                          role="button"
                          aria-label="Website4U"
                          data-tip="Custom-coded sites. No templates, no market plugins."
                        >
                          <rect
                            x="286"
                            y="24"
                            width="148"
                            height="64"
                            rx="16"
                          />
                          <use
                            href="#hg-i-globe"
                            x="302"
                            y="46"
                            width="20"
                            height="20"
                            class="hg-node-icon"
                          />
                          <text class="hg-node-label" x="330" y="56">
                            Website4U
                          </text>
                        </g>
                        <g
                          class="hg-node"
                          data-node="seo"
                          tabindex="0"
                          role="button"
                          aria-label="SEO4U"
                          data-tip="Rank on Google where buyers are already searching."
                        >
                          <rect
                            x="20"
                            y="228"
                            width="148"
                            height="64"
                            rx="16"
                          />
                          <use
                            href="#hg-i-chart"
                            x="36"
                            y="250"
                            width="20"
                            height="20"
                            class="hg-node-icon"
                          />
                          <text class="hg-node-label" x="64" y="260">SEO4U</text>
                        </g>
                        <g
                          class="hg-node"
                          data-node="mkt"
                          tabindex="0"
                          role="button"
                          aria-label="Marketing4U"
                          data-tip="Social + email that keeps your brand unforgettable."
                        >
                          <rect
                            x="552"
                            y="228"
                            width="148"
                            height="64"
                            rx="16"
                          />
                          <use
                            href="#hg-i-mega"
                            x="568"
                            y="250"
                            width="20"
                            height="20"
                            class="hg-node-icon"
                          />
                          <text class="hg-node-label" x="596" y="260">
                            Marketing4U
                          </text>
                        </g>
                        <g
                          class="hg-node"
                          data-node="wa"
                          tabindex="0"
                          role="button"
                          aria-label="WhatsApp4U"
                          data-tip="Auto-replies, campaigns &amp; catalogs on WhatsApp."
                        >
                          <rect
                            x="286"
                            y="432"
                            width="148"
                            height="64"
                            rx="16"
                          />
                          <use
                            href="#hg-i-chat"
                            x="302"
                            y="454"
                            width="20"
                            height="20"
                            class="hg-node-icon"
                          />
                          <text class="hg-node-label" x="330" y="464">
                            WhatsApp4U
                          </text>
                        </g>
                      </g>
                    </g>
                  </svg>
                </div>
                <div class="hg-diagram-tip" id="hg-diagramTip" role="tooltip"></div>
              </div>

              <div class="hg-card hg-ticker">
                <span class="hg-ticker-dot" aria-hidden="true"></span>
                <span class="hg-ticker-msg" id="hg-tickerMsg">
                  <svg aria-hidden="true">
                    <use href="#hg-i-zap" id="hg-tickerIconUse" />
                  </svg>
                  <span class="hg-ticker-text" id="hg-tickerText"
                    >New lead from Website4U → CRM</span
                  >
                </span>
              </div>
            </div>

            <!-- RIGHT RAIL (exact mirror of left rail) -->
            <div class="hg-rail rail--right">
              <div class="hg-card hg-stat-card">
                <div class="hg-stat-inner">
                  <div class="hg-stat-num"><span data-count="0">0</span></div>
                  <div class="hg-stat-label">
                    missed leads. Ever. That’s the promise.
                  </div>
                </div>
              </div>
              <div class="hg-card hg-stat-card">
                <div class="hg-stat-inner">
                  <div class="hg-stat-num">
                    <span data-count="5" data-final="5→1">5→1</span>
                  </div>
                  <div class="hg-stat-label">
                    five services, one partner, one invoice
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
<section class="growth-chat" aria-labelledby="hg-growth-chat-title">
        <div class="container">
          <div class="hg-service-row is-reversed">
            <div class="hg-service-copy">
              <span class="hg-service-chip">04 — WhatsApp4U</span>
              <h2 class="hg-service-title" id="hg-growth-chat-title">
                Instant WhatsApp automation, campaigns &amp; chatbots.
              </h2>
              <p class="hg-service-desc">
                Powered by our dedicated automation engine
                (<strong>whatsapp.asrsbot.in</strong>), your business replies to
                inquiries in under 2 seconds—sharing interactive catalogs,
                qualifying budget, and pushing verified leads straight into your
                CRM.
              </p>
              <div class="hg-glossary-list">
                <div class="hg-glossary-item">
                  <span class="hg-glossary-term">24/7 Smart Chatbots</span>
                  <span class="hg-glossary-def"
                    >— Qualifies leads, answers FAQs, and books demos while your
                    team sleeps.</span
                  >
                </div>
                <div class="hg-glossary-item">
                  <span class="hg-glossary-term">Broadcast Campaigns</span>
                  <span class="hg-glossary-def"
                    >— High-open-rate promotional drops with one-tap interactive
                    reply buttons.</span
                  >
                </div>
                <div class="hg-glossary-item">
                  <span class="hg-glossary-term">Direct CRM Sync</span>
                  <span class="hg-glossary-def"
                    >— Every WhatsApp conversation logs automatically under the
                    contact’s CRM timeline.</span
                  >
                </div>
              </div>
              <a href="<?php echo esc_url( home_url( '/services/whatsapp4u/' ) ); ?>" class="hg-explore-link">
                <span>Explore WhatsApp4U Automation</span>
                <svg
                  width="18"
                  height="18"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2.2"
                >
                  <path d="M5 12h14" />
                  <path d="m12 5 7 7-7 7" />
                </svg>
              </a>
            </div>

            <div class="hg-service-visual">
              <div class="hg-visual-card" id="hg-whatsappDiagram">
                <div class="hg-wa-phone">
                  <div class="hg-wa-screen">
                    <div class="hg-wa-header">
                      <div class="hg-wa-bot-info">
                        <div class="hg-wa-avatar">4U</div>
                        <div>
                          <div
                            style="
                              font-family: var(--font-head);
                              font-size: 0.82rem;
                              font-weight: 700;
                            "
                          >
                            Build4U Assistant
                          </div>
                          <div style="font-size: 0.68rem; opacity: 0.85">
                            whatsapp.asrsbot.in • Online
                          </div>
                        </div>
                      </div>
                      <span
                        style="
                          font-size: 0.68rem;
                          background: rgba(255, 255, 255, 0.18);
                          padding: 3px 8px;
                          border-radius: 99px;
                        "
                        >Auto-Bot</span
                      >
                    </div>

                    <div
                      class="hg-wa-chat-body"
                      id="hg-waChatBody"
                      aria-label="Example automated conversation"
                    >
                      <div class="hg-wa-msg hg-wa-msg-user" id="hg-waMsg1">
                        Hi! Need a custom website + automated lead tracking for
                        our sales team.
                      </div>
                      <div class="hg-wa-msg hg-wa-msg-bot" id="hg-waMsg2">
                        Hey Vikram! 👋 Instant reply from Build4U. Would you
                        like to view our interactive ecosystem package?
                      </div>
                      <div
                        class="hg-wa-msg hg-wa-msg-bot"
                        id="hg-waMsg3"
                        style="background: #fff"
                      >
                        <strong
                          style="
                            color: var(--navy);
                            display: block;
                            margin-bottom: 2px;
                          "
                          >📦 Full Growth Ecosystem</strong
                        >
                        <span style="font-size: 0.72rem; color: var(--muted)"
                          >Website + SEO + WhatsApp Bot + Built-in CRM</span
                        >
                      </div>
                      <div class="hg-wa-msg hg-wa-msg-crm" id="hg-waMsg4">
                        ⚡ Lead captured to CRM &amp; assigned to Riya
                      </div>
                      <div class="hg-wa-typing is-hidden" aria-hidden="true" id="hg-waTyping">
                        <span class="hg-wa-dot"></span><span class="hg-wa-dot"></span
                        ><span class="hg-wa-dot"></span>
                        <span style="margin-left: 4px">Bot typing…</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <section class="growth-workflow" aria-labelledby="hg-growth-workflow-title">
        <div class="container">
          <div class="hg-sec-head hg-center">
            <span class="hg-chip">How It Works</span>
            <h2 id="hg-growth-workflow-title">From stranger to customer — on autopilot.</h2>
            <p class="hg-lead">
              A visitor lands on your website and becomes a customer while you
              focus on running your business.
            </p>
          </div>

          <div class="hg-flow" id="hg-flow">
            <svg
              class="flow-track hg-flow-track--h"
              viewBox="0 0 100 2"
              preserveAspectRatio="none"
              aria-hidden="true"
            >
              <defs>
                <linearGradient id="hg-gFlow" x1="0" y1="0" x2="1" y2="0">
                  <stop offset="0" stop-color="#0096C7" />
                  <stop offset="1" stop-color="#00D2FF" />
                </linearGradient>
              </defs>
              <path
                id="hg-flowPathH"
                d="M0 1 H100"
                fill="none"
                stroke="url(#hg-gFlow)"
                stroke-width="2"
                pathLength="100"
                vector-effect="non-scaling-stroke"
              />
            </svg>
            <svg
              class="flow-track hg-flow-track--v"
              viewBox="0 0 2 100"
              preserveAspectRatio="none"
              aria-hidden="true"
            >
              <defs>
                <linearGradient id="hg-gFlowV" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="0" stop-color="#0096C7" />
                  <stop offset="1" stop-color="#00D2FF" />
                </linearGradient>
              </defs>
              <path
                id="hg-flowPathV"
                d="M1 0 V100"
                fill="none"
                stroke="url(#hg-gFlowV)"
                stroke-width="2"
                pathLength="100"
                vector-effect="non-scaling-stroke"
              />
            </svg>
            <div class="hg-flow-dot" id="hg-flowDot" aria-hidden="true"></div>

            <div class="hg-flow-node" style="--x: 8.33%">
              <span class="hg-flow-circle"
                ><svg aria-hidden="true"><use href="#hg-i-home" /></svg
              ></span>
              <span class="hg-flow-label">Visitor lands</span>
              <span class="hg-flow-caption">on your Build4U website</span>
            </div>
            <div class="hg-flow-node" style="--x: 25%">
              <span class="hg-flow-circle"
                ><svg aria-hidden="true"><use href="#hg-i-chat" /></svg
              ></span>
              <span class="hg-flow-label">Reaches out</span>
              <span class="hg-flow-caption">form fill or WhatsApp message</span>
            </div>
            <div class="hg-flow-node" style="--x: 41.66%">
              <span class="hg-flow-circle"
                ><svg aria-hidden="true"><use href="#hg-i-inbox" /></svg
              ></span>
              <span class="hg-flow-label">Lead enters CRM</span>
              <span class="hg-flow-caption"
                >captured automatically, instantly</span
              >
            </div>
            <div class="hg-flow-node" style="--x: 58.33%">
              <span class="hg-flow-circle"
                ><svg aria-hidden="true"><use href="#hg-i-route" /></svg
              ></span>
              <span class="hg-flow-label">Right person assigned</span>
              <span class="hg-flow-caption">auto-routed by rules you set</span>
            </div>
            <div class="hg-flow-node" style="--x: 75%">
              <span class="hg-flow-circle"
                ><svg aria-hidden="true"><use href="#hg-i-refresh" /></svg
              ></span>
              <span class="hg-flow-label">Auto follow-ups</span>
              <span class="hg-flow-caption"
                >WhatsApp + email until they reply</span
              >
            </div>
            <div class="hg-flow-node" style="--x: 91.66%">
              <span class="hg-flow-circle"
                ><svg aria-hidden="true"><use href="#hg-i-trophy" /></svg
              ></span>
              <span class="hg-flow-label">Deal won</span>
              <span class="hg-flow-caption">revenue, on repeat</span>
            </div>
          </div>
        </div>
      </section>
</div>
