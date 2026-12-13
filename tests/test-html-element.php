<?php

use MZoo\MzMindbody\Libraries\HtmlElement;

class HtmlElementTest extends WP_UnitTestCase {

    public function test_output_preserves_booking_anchor_and_grid_icon() {
        $url  = 'https://clients.mindbodyonline.com/ASP/res_a.asp?classId=123&amp;studioid=456';
        $icon = '<svg class="icon sign-up"><use xlink:href="#si-bootstrap-log-in"/></use></svg>';
        $link = new HtmlElement( 'a' );
        $link->set( 'href', $url );
        $link->set( 'target', '_blank' );
        $link->set( 'text', 'Sign-Up' );

        $anchor = '<a href="' . $url . '" target="_blank">';
        $this->expectOutputRegex( '~^' . preg_quote( $anchor . 'Sign-Up</a>' . $anchor, '~' )
            . '<svg class="icon sign-up"><use xlink:href="#si-bootstrap-log-in"\s*/></use></svg></a>$~' );
        $link->output();
        $link->set( 'text', $icon );
        $link->output();
    }

    public function test_output_keeps_popup_attributes_but_removes_unapproved_attributes() {
        $link = new HtmlElement( 'a' );
        $link->set( 'href', '/modal.php' );
        $link->set( 'data-target', 'mzStaffScheduleModal' );
        $link->set( 'data-staffID', '123' );
        $link->set( 'data-nonce', 'example-nonce' );
        $link->set( 'text', 'Instructor' );
        $link->set( 'onclick', 'return false' );

        $this->expectOutputRegex( '~^<a href="/modal\.php" data-target="mzStaffScheduleModal" data-staff[Ii][Dd]="123" data-nonce="example-nonce">Instructor</a>$~' );
        $link->output();
    }
}
