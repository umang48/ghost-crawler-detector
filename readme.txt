=== Ghost Crawler Detector ===
Contributors: umangapps48
Tags: ai, crawler, security, analytics, bot-detection
Requires at least: 5.8
Tested up to: 6.4
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Detect and analyze AI crawler visits with real-time analytics and content risk scoring.

== Description ==

Ghost Crawler Detector helps you monitor and analyze AI crawler activity on your WordPress site. With the rise of AI in 2026, many site owners are concerned about their content being scraped by unknown AI models without permission.

= Features =

* Detects major AI crawlers (GPTBot, CCBot, Claude-Web, Google-Extended, etc.)
* Real-time logging of crawler visits
* React-based analytics dashboard
* Content Risk Score for each post/page
* Configurable crawler detection rules
* Export logs for analysis
* Privacy-focused (no external data sharing)

= Security =

* All data sanitized and validated
* Nonce verification for all actions
* Capability checks for admin functions
* SQL injection prevention
* XSS protection

== Installation ==

1. Upload the plugin files to `/wp-content/plugins/ghost-crawler-detector`
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Navigate to 'Ghost Crawler' in the admin menu to view the dashboard

== Frequently Asked Questions ==

= Does this plugin block AI crawlers? =

No, it focuses on detection and analytics. You can use robots.txt or other methods for blocking.

= What crawlers are detected? =

GPTBot, CCBot, Claude-Web, Google-Extended, Anthropic-AI, Cohere-AI, and more.

= Is my data shared externally? =

No, all data stays on your server.

== Changelog ==

= 1.0.0 =
* Initial release
* AI crawler detection
* React dashboard
* Content risk scoring
