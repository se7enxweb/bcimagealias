<?php
/**
 * File containing the bcimagealiasInfo class.
 *
 * @copyright Copyright (C) 1999 - 2012 Brookins Consulting. All rights reserved.
 * @license http://www.gnu.org/licenses/gpl-2.0.txt GNU General Public License v2 (or any later version)
 * @version //autogentag//
 * @package bcimagealias
 */
class bcimagealiasInfo
{
    function info()
    {
        return array(
            'Name' => "<a href='http://projects.ez.no/bcimagealias'>BC Image Alias</a>",
            'Version' => "0.0.27",
            'Official status' => "Approved",
            'Description' => "Deprecated in Exponential 6.0.15: the kernel makes image aliases on demand (Setup &gt; Image aliases, ./console exp:image:alias). This is the final release, for Exponential 6.0.14 and earlier.",
            'Copyright' => "Copyright (C) 1999 - 2012 <a href='http://brookinsconsulting.com'>Brookins Consulting</a> and <a href='http://ez.no'>eZ Systems AS</a>",
            'Author' => "Brookins Consulting",
            'License' => "GNU General Public License"
        );
    }
}
?>
