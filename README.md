# Hera

![](https://static.fatesinger.com/2024/12/2u80bhyxkmru4o9j.png)

Hera is a simple single column wordpress theme with perfect performace and elegance design.

latest version : `0.4.0`

[中文说明](https://github.com/bigfa/hera/blob/develop/README_CN.md)

## Changelog

### 0.4.0

- security: add capability & nonce checks and input sanitization for theme settings, category meta, and theme updater
- security: fix reflected XSS in search results and escape outputs across templates, meta tags, links, and comments
- security: harden REST API endpoints (POST for post views, validate post/term existence, strict host matching for friend icon)
- fix: fix fatal error when Aliyun OSS CDN option is enabled
- fix: fix post views display truncation for >= 1,000 views and add CJK support for post reading time
- fix: rewrite TOC generator for valid nested HTML and attribute preservation
- fix: wire up missing settings (`headcode`, `title_sep`, `rss_tag`, `javascript`, `update_time`) and make block editor / admin bar disabling optional
- fix: fix comment submission error handling, image lightbox interactions, archive view tracking, dark mode styles, and leftover 0.3.0 class names
- perf: cache post image extraction and avoid running `the_content` filters inside post listing loops and archive page
- chore: update translations (zh_CN & ja), improve accessibility, minify `misc.js`, and clean up gulp/CI build setup

### 0.3.2

- add single column mode

### 0.3.1

- add japanese support
- remove default logo
- style enhancement

### 0.3.0

> [!IMPORTANT]
> scss class name has breaking changes

- update translation
- add post reading mode
- style enhancement

### 0.2.6

- add post read time
- update translation

### 0.2.5

- style enhancement
- update translation
- use php time format

### 0.2.4

- add some filters
- show post views
- update translation

### 0.2.3

- update icon
- add threads link setting

### 0.2.2

- add toc

### 0.2.1

- add gravatar proxy domain setting

### 0.2.0

- add status post format archive
- fixed cover error in post nav

### 0.1.11

- fixed category card render error

### 0.1.10

- add link image support

### 0.1.9

- fixed image zoom setting error

### 0.1.8

- fixed post image count error
- add post gallery styles

### 0.1.7

- add tag template
- fixed some style issues

### 0.1.6

- fixed some style issues

### 0.1.5

- fixed some style issues

### 0.1.4

- fixed some style issues

### 0.1.3

- fixed some style issues

### 0.1.2

- ignore sticky post in related posts
- add dark mode support

### 0.1.1

- fixed some style issues

### 0.1.0

- bug fixed
- update translation
- add post like button
- add copy post permalink
- add mobile search icon
- add post view

### 0.0.16

- add mobile menu support

### 0.0.15

- redesign nav style

### 0.0.14

- add image cdn support
- fixed adjcent post cover alt error
- improve responsive support
- add search icon

### 0.0.13

- improve responsive support

### 0.0.12

- add microdata
- improve responsive support
- add auto update module

### 0.0.11

- fixed ajcent post link error

### 0.0.10

- update translation

### 0.0.9

- add sns config

### 0.0.8

- update translation

### 0.0.7

- format scss

### 0.0.6

- change header line-height
- remove useless template
- add menu support

### 0.0.5

- add more css vars
- change some php vars

### 0.0.4

- add status post format
- add search template
- add search form
- add sticky post icon

### 0.0.3

- add comment submit action

### 0.0.2

- add blogroll template
- add related posts

### 0.0.1

- Initial release.
