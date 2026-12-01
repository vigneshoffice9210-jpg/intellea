<?php
/**
 * Pages: each Intellea page has its own v2 template (templates/v2/);
 * legal pages and any other WordPress page use the text-page template.
 *
 * @package Intellea
 */

get_header();
require iv2_template_for( intellea_route() );
get_footer();
