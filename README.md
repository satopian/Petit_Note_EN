# Petit Note EN

Petit Note English ver.
PHP script for PaintBBS,ChickenPaint,tegaki.js and Klecks.
PHP7.4-PHP8.6
https://paintbbs.sakura.ne.jp/

## This is English version of Petit Note

Petit Note originally supported English display, but the configuration file config.php was in Japanese.  
I translated the config.php from Japanese to English.  
Other than that, it is exactly the same as [Petit Note](https://github.com/satopian/Petit_Note/).  
This electronic bulletin board is displayed in Japanese when the language of the browser is set to Japanese.  
If the set language is not Japanese, it will be displayed in English.  

## Required PHP Version.
PHP7.4 or higher environment is required.  
Operation has been confirmed with PHP7.4,PHP8.6.  
I recommend using PHP8.2 to PHP8.6.  

## Support for Content Security Policy (CSP) nonce
Version 5 supports the nonce of the Content Security Policy (hereinafter CSP).  
### What is CSP nonce?

MDN describes the `nonce` attribute as follows:

> The `nonce` global attribute is a content attribute defining a cryptographic nonce ("number used once") which can be used by Content Security Policy to determine whether or not a given fetch will be allowed to proceed for a given element.

Source: [nonce - HTML | MDN](https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Global_attributes/nonce)  

The server generates a single-use value on every request, and inline scripts run only if their nonce matches that value.  
Even if an attacker manages to inject a script through XSS (cross-site scripting), they cannot know the nonce value, so the injected script is blocked.  

CSP nonce is disabled by default. To enable it, set `$use_csp_nonce = true;` in `config.php`.  
When CSP nonce is enabled, injected scripts are stopped even if an attacker succeeds with XSS, but your templates also need to be written for nonce.  
Safety and convenience are a trade-off.  
For that reason, I have written a page that explains how to write templates.  
If you use the default template of the latest version as it is, you do not need to rewrite anything.  
Everything is already supported.  
The manual below is for those who customize the template.  
If you add a tag such as a CDN or Google Analytics, follow the instructions below and also register the source in the allow list in `config.php` in the form `https://domain-name`.

```php
// Allow list
// Separate multiple entries with commas.
$csp_allow_hosts = [
	'https://www.googletagmanager.com', // Google Analytics
	'https://cdn.jsdelivr.net', // Example of a CDN
];
```

- [How to write templates when CSP nonce is enabled](./README_CSP_nonce_en.md)

## support
If you have any questions, you can open an [issue](https://github.com/satopian/Petit_Note_EN/issues) and ask a question.


