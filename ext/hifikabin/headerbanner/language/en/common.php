<?php
/**
*
* @package phpBB Extension - Header Banner
*
* @copyright (c) 2015 HiFiKabin
* @license http://opensource.org/licenses/gpl-2.0.php GNU General Public License v2
*
*/

if (!defined('IN_PHPBB'))
{
        exit;
}
if (empty($lang) || !is_array($lang))
{
        $lang = array();
}

$lang = array_merge($lang, array(
        'ACP_HEADERBANNER_CONFIG_EXPLAIN'                               => 'This is the Configuration page for the Header Banner Extension',
        'ACP_HEADERBANNER_CONFIG_SET'                                   => 'Configuration',

        'HEADERBANNER_CONFIG'                                                   => 'Header Banner Settings',
        'HEADERBANNER_SAVED'                                                    => 'Header Banner settings saved',

        'HEADERBANNER'                                                                  => 'Full Width Header Banner URL',
        'HEADERBANNER_EXPLAIN'                                                  => 'This Banner will show on Full Sized Devices.',
        'HEADERBANNER_RESPONSIVE'                                               => 'Mobile Device Header Banner URL',
        'HEADERBANNER_RESPONSIVE_EXPLAIN'                               => 'This Banner will show on Hand Held Devices.',
        'HEADERBANNER_PLACEHOLDER'                                              => 'http://mysite.com/images/banner.jpg',
        'HEADERBANNER_SELECT'                                                   => 'Do you wish to activate the Header Banner Extension?',

        'HEADERBANNER_DESTINATION'                                              => 'Do you wish the Banner to point to an alternative destination',
        'HEADERBANNER_DESTINATION_NAME'                                 => 'Name of the alternative site the banner points to',
        'HEADERBANNER_URL'                                                              => 'Alternative Destination',
        'HEADERBANNER_OPEN'                                                             => 'Do you want the link above to open in a new tab/window?',
        'HEADERBANNER_URL_EXPLAIN'                                              => 'Enter the FULL url of the alternative destination upon clicking the banner',
        'HEADERBANNER_URL_PLACEHOLDER'                                  => 'https://othersite.com',

        'HEADERBANNER_LOGO'                                                             => 'Do you wish to place Site Logo over the banner?',

        'HEADERBANNER_MOBILE'                                                   => 'Do you wish to have alternative banner for small screens?',

        'HEADERBANNER_CORNER'                                                   => 'Corner Radius',
        'HEADERBANNER_CORNER_EXPLAIN'                                   => 'Do you want to radius the corner of the above image?',
        'HEADERBANNER_PX'                                                               => 'px',

        'HEADERBANNER_BACKGROUND'                                               => 'Do you wish to hide the Header Background colour?',

        'HEADERBANNER_SIZE'                                                             => 'Full Size Banner width.',
        'HEADERBANNER_RESPONSIVE_SIZE'                                  => 'Mobile Device Banner width.',
        'HEADERBANNER_SIZE_EXPLAIN'                                             => 'Your banner will be displayed at the width of the forum header or the width of the banner (whichever is smaller) Should you wish to set a maximum width, you can do so here. Default 1500px.',
        'HEADERBANNER_RESPONSIVE_SIZE_EXPLAIN'                  => 'Your banner will be displayed at the width of the forum header or the width of the banner (whichever is smaller) Should you wish to set a maximum width, you can do so here. Default 700px.',
        'HEADERBANNER_REQUIRED'                                                 => 'Required',

        'HEADERBANNER_SEARCH'                                                   => 'Where would you like the search to be shown?',
        'HEADERBANNER_SEARCH_HEADER_TOP_LEFT'                   => 'Header top left',
        'HEADERBANNER_SEARCH_HEADER_TOP_RIGHT'                  => 'Header top right',
        'HEADERBANNER_SEARCH_HEADER_BOTTOM_LEFT'                => 'Header bottom left',
        'HEADERBANNER_SEARCH_HEADER_BOTTOM_RIGHT'               => 'Header bottom right',
        'HEADERBANNER_SEARCH_HEADER_BOTTOM_MIDDLE'              => 'Header bottom centre',
        'HEADERBANNER_SEARCH_NAVBAR'                                    => 'NavBar',
        'HEADERBANNER_SEARCH_REMOVE'                                    => 'Nowhere',

        'HEADERBANNER_DESKTOP_FILE'                                     => 'Select desktop banner file',
        'HEADERBANNER_DESKTOP_FILE_EXPLAIN'                     => 'Choose an image stored on the server or upload a new one for large screens.',
        'HEADERBANNER_MOBILE_FILE'                                      => 'Select mobile banner file',
        'HEADERBANNER_MOBILE_FILE_EXPLAIN'                      => 'Choose an image stored on the server or upload a new one for mobile devices.',
        'HEADERBANNER_FILE_NONE'                                        => 'Use remote URL only',
        'HEADERBANNER_PREVIEW'                                          => 'Preview',
        'HEADERBANNER_UPLOAD_DESKTOP'                           => 'Upload desktop banner',
        'HEADERBANNER_UPLOAD_MOBILE'                            => 'Upload mobile banner',
        'HEADERBANNER_UPLOAD_HELP_DESKTOP'                      => 'Tip: use a wide image (for example 1200×300px). Allowed formats: %1$s. Maximum size: %2$s MB.',
        'HEADERBANNER_UPLOAD_HELP_MOBILE'                       => 'Tip: use an image optimised for mobile (for example 600×300px). Allowed formats: %1$s. Maximum size: %2$s MB.',
        'HEADERBANNER_UPLOAD_NO_FILE'                           => 'Please choose a file to upload.',
        'HEADERBANNER_UPLOAD_INVALID_MIME'                      => 'The uploaded file has an invalid MIME type (%s).',
        'HEADERBANNER_UPLOAD_SUCCESS_DESKTOP'           => 'Desktop banner uploaded successfully: %s',
        'HEADERBANNER_UPLOAD_SUCCESS_MOBILE'            => 'Mobile banner uploaded successfully: %s',
        'HEADERBANNER_DELETE_DESKTOP'                   => 'Delete desktop banner',
        'HEADERBANNER_DELETE_MOBILE'                    => 'Delete mobile banner',
        'HEADERBANNER_DELETE_CONFIRM_DESKTOP'           => 'Are you sure you want to delete the desktop banner “%s”?',
        'HEADERBANNER_DELETE_CONFIRM_MOBILE'            => 'Are you sure you want to delete the mobile banner “%s”?',
        'HEADERBANNER_DELETE_SUCCESS_DESKTOP'           => 'Desktop banner deleted successfully: %s',
        'HEADERBANNER_DELETE_SUCCESS_MOBILE'            => 'Mobile banner deleted successfully: %s',
        'HEADERBANNER_DELETE_NO_SELECTION'              => 'Please select a banner file to delete.',
        'HEADERBANNER_DELETE_FILE_NOT_FOUND'            => 'The selected banner file could not be found: %s',
        'HEADERBANNER_DELETE_ERROR'                     => 'The selected banner could not be deleted.',
        'HEADERBANNER_CANNOT_CREATE_DIRECTORY'          => 'Unable to create the banner directory (%s). Please check file permissions.',
        'HEADERBANNER_UPLOAD_GENERAL_ERROR'             => 'The banner could not be uploaded. Please try again.',

        'HEADERBANNER_UPLOAD_PHP_SIZE_NA'                       => 'The uploaded file exceeds the server configured maximum size.',
        'HEADERBANNER_UPLOAD_PHP_SIZE_OVERRUN'          => 'The uploaded file is too large. Maximum allowed size is %1$s %2$s.',
        'HEADERBANNER_UPLOAD_WRONG_FILESIZE'            => 'The uploaded file is too large. Maximum allowed size is %1$d %2$s.',
        'HEADERBANNER_UPLOAD_PARTIAL_UPLOAD'            => 'The uploaded file was only partially received.',
        'HEADERBANNER_UPLOAD_NOT_UPLOADED'              => 'No file was uploaded.',
        'HEADERBANNER_UPLOAD_NO_TEMP_DIR'               => 'Temporary upload folder missing.',
        'HEADERBANNER_UPLOAD_PHP_UPLOAD_STOPPED'        => 'A PHP extension stopped the file upload.',
        'HEADERBANNER_UPLOAD_GENERAL_UPLOAD_ERROR'      => 'Unable to move the uploaded file to its destination.',
        'HEADERBANNER_UPLOAD_EMPTY_FILEUPLOAD'          => 'The uploaded file is empty.',
        'HEADERBANNER_UPLOAD_INVALID_FILENAME'          => 'The file name “%s” is not allowed.',
        'HEADERBANNER_UPLOAD_DISALLOWED_EXTENSION'      => 'The file extension “%s” is not permitted.',
        'HEADERBANNER_UPLOAD_DISALLOWED_CONTENT'        => 'The uploaded file contains forbidden content.',
));
