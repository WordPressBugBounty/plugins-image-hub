=== Image Hub - Free Images from Unsplash, Pixabay, Pexels, Openverse & Giphy ===

Contributors: ExtendThemes
Tags: Unsplash, Openverse, Pixabay, Pexels, giphy, Stock Photos, photos, free photos
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.4.0
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.en.html

Access and manage royalty-free images from Unsplash, Pixabay, Pexels, Openverse & Giphy without leaving your WordPress dashboard.

== Description ==

Whether you’re publishing blog posts, product pages, or marketing content, Image Hub gives you the visual tools to do it faster, safer, and better: no external tabs, downloads, or uploads. Plus, it's compatible with all the major website builders.

= Supported Image Providers =

- [Pexels](http://pexels.com)
- [Unsplash](http://unsplash.com)
- [Pixabay](http://pixabay.com)
- [Openverse](https://wordpress.org/openverse/)
- [Giphy](http://giphy.com)

== Key Features ==
- **Integrated stock search** from 5 royalty-free image sources
- **Direct import** to your WordPress media library
- **Safe for commercial use** – all sources have royalty-free options
- **Centralized asset management** – your own uploads + stock in one place
- **Performance-friendly** – lightweight, fast, and built for daily use


== External Services ==
Image Hub routes all API requests to third-party image providers (like Pexels, Unsplash, Pixabay, Openverse, and Giphy) **through a secure proxy at** [api.wpimagehub.com](api.wpimagehub.com). This architecture:

- **Keeps API keys private**
- **Delivers a standardized image format**
- **Optimizes response data for WordPress display**

The result? A unified, fast, and secure image search experience tailored to the WordPress editor.


== Terms & Policies ==
By using Image Hub, you agree to our Terms of Use and Privacy Policy. We recommend reviewing these before installation.

- [Terms of Use](https://wpimagehub.com/terms-of-use/)
- [Privacy Policy](https://wpimagehub.com/privacy-policy/)

== Source files ==
[github](https://github.com/extendthemes/image-hub-wp)


== Changelog ==

= 1.4.0 =
- Added support for WordPress 7.2 and PHP 8.5
- Fixed a fatal error when opening media-upload.php?type=image_hub_tab directly
- Fixed the max. width / height being empty in the Image Hub page and media modal, and images not being resized, until the Image Sizes settings were saved
- The image list now opens with a "nature" search instead of each provider's latest images

= 1.3.0 =
- Security: API keys are no longer included in admin pages for users who can't manage Image Hub settings
- Security: only administrators can change Image Hub settings
- Security: downloading images now requires permission to upload files, and the download no longer calls arbitrary URLs
- Image searches now go through your site, so your own API keys stay on the server
- The Image Hub tab is only shown to users who can upload files

= 1.2.0 =
- Added support for WordPress 7.1

= 1.1.0 =
- Added support for WordPress 7.0

= 1.0.9 =
- Minor bug fixes

= 1.0.0 =
- Initial release of Image Hub


