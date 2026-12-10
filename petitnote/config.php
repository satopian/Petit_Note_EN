<?php
/*Setting items*/

/*------Required setting items-----*/

// Be sure to change the admin password.
$admin_pass = "adminpass";

// Please change the second password.
// Password to double check that you are an admin when posting or deleting with admin privileges.
// There is no need to remember it as it is for internal system use only.
// The second password cannot be the same as the admin password.
$second_pass = "mGeL5dhpQ8e9ugd";

// name of this board
$boardname = "Petit Note";

// The name of the website to return to from the bulletin board
// If left blank, "Home" will be displayed.
$sitename = "";

// home page (return destination from the bulletin board)
$home = "./"; //relative path, absolute path, URL any

// maximum number of threads that can be stored
// 500 threads minimum.
$max_log = 1000;

// Up to the installation destination URL `/`.
$root_url = "http://example.com/oekaki/";

// require name
// None: Posting an empty name when false makes it "anonymous".
// Enable: true / Disable: false

$name_input_required = true;
// $name_input_required = false;

// require thread subject
// Enable: true / Disable: false

// $subject_input_required = true;
$subject_input_required = false;

// require comment
// Enable: true / Disable: false

// $comment_input_required = true;
$comment_input_required = false;

// Limit the number of characters in the body. (unit byte)
$max_com=1000;

// Use dark mode
// Enable: true / Disable: false

$use_darkmode = true;
// $use_darkmode = false;

// Set default display to dark mode.
// Enable: true / Disable: false

// $darkmode_by_default = true;
$darkmode_by_default = false;

/*-----This is the end of the required setting items. -----*/

/* SNS linkage */

// Use SNS share button
// Create a link to share the thread URL and content.
// use: true not use: false

$use_sns_button = true;
// $use_sns_button = false;

/* Switch template */
// up to the template directory `/` initial value "basic/"
$skindir="basic/";

/* message board description */

// You can enter it directly in the template, but you can also enter it here.
// If the description is one line ["Description 1"]
// If the description is 3 lines ["Description 1", "Description 1", "Description 3"]
// Enclose the characters in double quotes and separate them with commas.
// Use [] if no description is needed.

// $descriptions = ["This is a drawing board that allows you to draw on your iPad or smartphone. "];
$descriptions = ["You can draw from PC, iPad or smartphone.","Enjoy drawing."];

/* email notification */

// Notify posts by email
// Enable: true / Disable: false

// $send_email = true;
$send_email = false;

// Email address to notify that there was a post
$to_mail = "example@example.com";

/* anti spam */
//Reject if text does not contain Japanese
//Reject: true Do not reject: false

// $use_japanesefilter = true;
$use_japanesefilter=false;

//Reject if this string exists
// If not set, use [].
$badstring = ["example.example.com","Unsolicited ads"];

//URLs to deny
$badurl = ["example.com","www.example.com"];

//unusable name
$badname = ["brand","mail order","sale","review"];

// Reject if both A and B exist
$badstr_A = ["Cheap","Low Price","Copy","Quality Focus","Large Inventory"];
$badstr_B = ["Chanel","Supreme","Balenciaga","Brand"];

// hostname to reject
$badhost =["example.com","example.org"];

// Reject posts from IP addresses that cannot be reverse-resolved to a hostname
// Enable: true / Disable: false

// $reject_if_no_reverse_dns = true;
$reject_if_no_reverse_dns = false;

// Note: Many users may have IP addresses that cannot be reverse-resolved.
// Setting this to true may prevent some legitimate users from posting.

// Reject administrator logins from IP addresses that cannot be reverse-resolved to a hostname
// Enable: true / Disable: false

// $reject_if_no_reverse_dns_admin_login = true;
$reject_if_no_reverse_dns_admin_login = false;

// Note: Setting this to true may prevent legitimate administrators from logging in.
// Login should generally work over major ISP connections, but on connections where
// the IP may change—such as public Wi-Fi—legitimate administrators may be unable to log in.

// Cache access from banned hosts in the SESSION
// Enable: true / Disable: false

// $use_badhost_session_cache = true;
$use_badhost_session_cache = false;

// Note: Caches bad host detection result in the session.
// Once flagged, it won't be cleared until the browser is restarted.

/*Settings by Purpose of Use*/

// Display a link back to the home page in the top menu
// Enable: true / Disable: false
$display_link_back_to_home = true;
// $display_link_back_to_home = false;

//Use PaintBBS NEO 
// Enable: true / Disable: false
$use_paintbbs_neo= true;
// $use_paintbbs_neo= false;

// Use Tegaki
// Enable: true / Disable: false

$use_tegaki= true;
// $use_tegaki= false;

// Use Axnos Paint
// Enable: true / Disable: false

$use_axnos = true;
// $use_axnos = false;

// Use litaChit
// Enable: true / Disable: false
$use_chickenpaint= true;
// $use_chickenpaint= false;

//Use Klecks
// Enable: true / Disable: false
$use_klecs= true;
// $use_klecs= false;


// allow writing URLs in the body
// to filter spam that writes a URL: false
// Admins can write URLs in the body regardless of the setting.
// Enable: true / Disable: false

// $allow_comments_url = true;
$allow_comments_url = false;

// Use URL input field
// Enable: true / Disable: false

$use_url_input_field = true;
// $use_url_input_field = false;

// Autolink the URL
// Markdown notation can also be used. [link text](https://example.com/)
// Enable: true / Disable: false

$use_autolink = true;
// $use_autolink = false;

// use image upload function
//If you are logged in with administrator post mode (diary), you can upload files even if you set it to not use.
// use: true not use: false

$use_upload = true;
// $use_upload = false;

// use image upload in reply form
//If you are logged in in admin posting mode (diary mode), you can draw pictures and upload photo files even if you set it to not use.

// use: true not use: false

$use_res_upload = true;
// $use_res_upload = false;

// Whether to allow comment-only posts on new posts.
// None: false, an image is required when creating a new thread.
// Enable: true / Disable: false

// $allow_comments_only = true;
$allow_comments_only = false;

// use diary mode
// Enable: if true, new thread creation is restricted to admins only.
// Enable: true / Disable: false

// $use_diary = true;
$use_diary = false;

// Only admins can reply
// Enable: true if only admins can reply.
//When used with diary mode, all entries are admin-only posts.

// $only_admin_can_reply = true;
$only_admin_can_reply = false;

// set this entire board as NSFW content
// Enable: If set to true, the image will be blurred until the confirm button is pressed.
// Enable: true / Disable: false

// $set_nsfw = true;
$set_nsfw = false;

// Make age verification mandatory
// Enable: true / Disable: false
// When true, age verification will be required to view all content on the board.
//Only the age verification page will be indexed by search engines; all other pages will be excluded.

// $age_check_required_to_view = true;
$age_check_required_to_view = false;

// Link destination when "No, under 18" is pressed
$underage_submit_url="https://www.google.com/";

// Sensitive content settings

// Set sensitive content for each article
// Enable: Set to true to set sensitive content warnings. Blur images of sensitive content.
// Enable: true / Disable: false

// $mark_sensitive_image = true;
$mark_sensitive_image = false;

// Checked "Sensitive Content" in default settings.
// Enable: true / Disable: false

$nsfw_checked = true;
// $nsfw_checked = false;

// Set all images to sensitive content
// When set to true, all posts' images will be marked as sensitive content instead of individual settings.
// The "Sensitive content" checkbox will not be displayed during posting.
// Enable: true / Disable: false

// $set_all_images_to_nsfw = true;
$set_all_images_to_nsfw = false;

// Use option to hide paint time
// Enabling this option will allow toggling the display of paint time when posting: show / hide.
// Enable: true / Disable: false

// $use_hide_painttime = true;
$use_hide_painttime = false;

// Hide all paint times
// Enable: Set to true to hide the paint time for all posts.
// Enable: true / Disable: false

// $all_hide_painttime = true;
$all_hide_painttime = false;

// Hide user ID for all posts
// Enable: Set to true to hide the user ID for all posts.
// Enable: true / Disable: false

// $hide_userid = true;
$hide_userid = false;

// Keep original post date when editing
// Useful for diary-like posts where you don't want the date to update.
// When enabled, editing a post will not change its timestamp. Default: false
// Enable: true / Disable: false

// $do_not_change_posts_time = true;
$do_not_change_posts_time = false;

// all sage
// Enable: set to true to prevent thread position from changing on replies. All will be treated as sage.
// initial value false

// $sage_all = true;
$sage_all = false;

// Add admin mark to posts by admin.
// Enable: yes, add admin mark to admin posts.
//If you log in admin mode or if the passwords match, you are considered an admin.
// Enable: true / Disable: false

$verified_adminpost = true;
// $verified_adminpost = false;

// Display images of the previous and next threads on the screen below the thread Enable: true / Disable: false
// Enable: true / Disable: false

$view_other_works = true;
// $view_other_works = false;


// show latest release version and link on admin page
// Enable: true / Disable: false

$latest_var = true;
// $latest_var = false;

// When drawing a continuation, require a password even for new posts
// Enable: true / Disable: false// $password_require_to_continue = true;
// $password_require_to_continue = true;
$password_require_to_continue = false;

/* display result */

//Number of threads to display on one page

$pagedef = 10;

// Number of replies that can be posted in one thread

$max_res = 100;

// number of reply to display in one thread
// Display all when reply screen.

$dispres= 5;

// Number of reply images to display in one thread
// Display all when reply screen.

$disp_image_res= 5;

// number of items displayed per page in catalog mode
// Set it in multiples of 20 to fit nicely on the screen.

$catalog_pagedef = 60;

/* image related */

//Maximum size of images that can be posted (kb)

$max_kb = 2048;

// Specify the maximum width and height of the image that can be posted in px.
// Only uploaded images are scaled down. Set the maximum drawing size in another item.
$max_px = 1024;

// Default size of width and height that drawn

$pdef_w = 300;//width
$pdef_h = 300;//height

// Minimum size of width and height that can be drawn

$pmin_w = 300;//width
$pmin_h = 300;//height

// Maximum size of width and height that can be drawn

$pmax_w = 800;//width
$pmax_h = 800;//height

// The increment value for the canvas size in a dropdown menu.

$step_of_canvas_size = 50; 

// Maximum size of width and height of the image displayed when the thread is parent

$max_w = 800;//width
$max_h = 800;//height

// maximum size of width and height  of the image displayed when replying thread
$res_max_w = 300;//width
$res_max_h = 300;//height

// create a thumbnail if it exceeds the maximum width and height to display
// Enable: true / Disable: false

$use_thumb = true;
// $use_thumb = false;

// Maximum file size to save in WebP format when uploading
// Convert to WebP if the file size exceeds this (unit: kb)
$max_file_size_in_png_format_upload = 800;

// Maximum file size to save in WebP format when painting
// Convert to WebP if the file size exceeds this (unit: kb)
$max_file_size_in_png_format_paint = 1024;

/* secret word setting */

// Require a secret word in posts
// Enable: true requires a secret word for posts.
// Enable: true / Disable: false

// $use_aikotoba = true;
$use_aikotoba=false;

// require a secret word to view the message board
// Enable: true / Disable: false
// Enable: true requires a secret word to view all content on the board.
// Only the secret word confirmation page will be indexed by search engines; all other pages will be excluded.

// $aikotoba_required_to_view=true;
$aikotoba_required_to_view=false;

// Secret word
// Secret answer to enter when either or both of the secret word setting above are true.
// Change as needed.
$aikotoba = "secret";

// Maintain the login status of the secret Word
// Enable: true / Disable: false
// Enable: keep password login status for 30 days.

// $keep_aikotoba_login_status=true;
$keep_aikotoba_login_status=false;

/* search function */

// Display a search link in the top menu
// Enable: true / Disable: false

// $display_search_nav = true;
$display_search_nav = false;

// Maximum searchable number
// If this value is increased, the number of searchable items will increase, but the load on the server will increase.
$max_search= 300;

// Number of items displayed per page when searching for images
$search_images_pagedef = 60;

// Number of items displayed per page during normal search
$search_comments_pagedef = 30;

/* safety */

// Reject if admin password is wrong for her 5 times in a row
// Enable: true / Disable: false
// Enable: true for more security, but if the login page is locked it will take more effort to unlock it.

// $check_password_input_error_count = true;
$check_password_input_error_count = false;

// Access via ftp etc.
// Remove the `template/errorlog/error.log`
// and you should be able to login again.
// This file contains the IP addresses of clients who entered an incorrect admin password.


// Setting the minimum required drawing time when posting with a drawing app
// (unit second)
// if you don't want this setting : 0
// If the specified number of seconds is not reached, an alert will be displayed informing you of the number of seconds required to draw.

$security_timer = 0;
// $security_timer = 120;

// Use a CSP nonce to restrict the execution of inline JavaScript.
// Enable: true / Disable: false

// $use_csp_nonce = true;
$use_csp_nonce = false;

// Note: This setting improves security, but setting it to true may cause JavaScript in your templates to stop working.
// If you use JavaScript from external sites, such as a CDN or Google Analytics, you must also allow those domains in the setting below.

// When using scripts from external services (Google Analytics, ads, CDNs, etc.)

// If $use_csp_nonce = true; is set,
// scripts from external sites that are not allowed will be blocked for security.
// To use external scripts, such as Google Analytics or a CDN,
// add them to the allow list in the form "https://domain-name".

// Allow list
// Separate multiple entries with commas.

$csp_allow_hosts = [
	'https://www.googletagmanager.com',
	// 'https://www.google-analytics.com',
	// 'https://cdn.jsdelivr.net/',
];

// References
// HTML nonce global attribute - HTML | MDN
// https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Global_attributes/nonce

/*Advanced Setting*/

// days in days before automatically closing old threads
// prevent spamming old threads
// For example, the default setting of 180 prevents users from replying to threads that were created half a year ago.
// 0 for unlimited days.

$elapsed_days=180;

// reject all posts
// Set this if the administrator is away for a long time or wants to display only.
// Enable: true, disallow all posts. Initial value false.
// Enable: true / Disable: false

// $deny_all_posts = true;
$deny_all_posts = false;


// default value of timezone is "asia/tokyo"
// Please change it according to your living area.

date_default_timezone_set("asia/tokyo");

// Deny display in iframe: true Allow: false
// "Deny: true" is highly recommended to avoid security risks.

$x_frame_options_deny=true;
// $x_frame_options_deny=false;


// SNS share function advanced settings

// Include Mastodon and Misskey servers in the share function 
// Include: true Do not include: false

$switch_sns = true;
// $switch_sns = false;

// Servers displayed in the list when sharing on SNS
// Example ["Display name","https://example.com (SNS server URL)"], (comma is required at the end)

$servers =
[

	["X","https://x.com"],
	["Bluesky","https://bsky.app"],
	["Threads","https://www.threads.net"],
	["pawoo.net","https://pawoo.net"],
	["fedibird.com","https://fedibird.com"],
	["misskey.io","https://misskey.io"],
	["misskey.design","https://misskey.design"],
	["nijimiss.moe","https://nijimiss.moe"],
	["sushi.ski","https://sushi.ski"],

];

// Width and height of window to open when SNS sharing

// window width initial value 600
$sns_window_width = 600;

// window height initial value 600 
$sns_window_height = 600;

// Misskey note function settings
 
// Enable posting to Misskey
// Enable: true / Disable: false

$use_misskey_note = true;
// $use_misskey_note = false;

// Misskey servers to display in the list when note to Misskey
$misskey_servers=
[

	["misskey.io","https://misskey.io"],
	["misskey.design","https://misskey.design"],
	["nijimiss.moe","https://nijimiss.moe"],
	["misskey.art","https://misskey.art"],
	["oekakiskey.com","https://oekakiskey.com"],
	["misskey.gamelore.fun","https://misskey.gamelore.fun"],
	["novelskey.tarbin.net","https://novelskey.tarbin.net"],
	["tyazzkey.work","https://tyazzkey.work"],
	["sushi.ski","https://sushi.ski"],
	["misskey.delmulin.com","https://misskey.delmulin.com"],
	["side.misskey.productions","https://side.misskey.productions"],
	["mk.shrimpia.network","https://mk.shrimpia.network"],
	["misskey.id", "https://misskey.id"],

];

// Enable the like (clap) feature
// true: enabled  false: disabled

$use_clap = true;
// $use_clap = false;

/* Message for notification mail */

define('NOTICE_MAIL_NAME', 'Name');
define('NOTICE_MAIL_SUBJECT', 'Subject');
define("NOTICE_MAIL_IMG", "Picture");
define("NOTICE_MAIL_THUMBNAIL", "Thumbnail");
define("NOTICE_MAIL_URL", "Fixed link");
define("NOTICE_MAIL_REPLY", " Notification: There is a new reply to a post.");
define("NOTICE_MAIL_NEWPOST", " Notification: There is a new post");


// Changing the session name to something unique can enhance security.
// There is no need to remember it as it is for internal system use only.

$session_name = "session_petit";

// The session name can't consist of digits only, at least one letter must be present. Otherwise a new session id is generated every time.
// https://www.php.net/manual/en/function.session-name.php

/* usually don't change */

// Also fetch an array of omitted replies
// Enable: true / Disable: false

// Encrypt the $pwd of the paint screen

define("CRYPT_PASS","v25Xc9nZ82a5JPT");//Crypt key initial value
define("CRYPT_METHOD","aes-128-cbc");
define("CRYPT_IV","T3pkYxNyjN7Wz3pu");//16 single-byte alphanumeric characters
