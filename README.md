# Meadowcrest Open Enrollment Landing Page

Medicare Advantage open enrollment page with a live countdown.

## How it was built

Hand-coded HTML, CSS and UIkit, then converted to a custom WordPress theme where the page is assembled from ACF Pro flexible-content sections that can be added, swapped and reordered in the editor. The enrollment countdown is vanilla JavaScript.

**Tech:** WordPress, PHP, ACF Pro, HTML, CSS, UIkit, JavaScript

## What's here

| Path | What it is |
|---|---|
| `wp-theme/meadowoec` | WordPress theme (ACF Pro sections) |
| `Meadow-OEC-LP/index.html` | landing page |

## Run it

**Static version:** open the HTML page listed above in a browser. There is no build step.

**WordPress theme:** Copy `wp-theme/meadowoec` into `wp-content/themes/` of a WordPress install, install and activate **Advanced Custom Fields PRO** (paid, not included), activate the theme, then run **Tools > Import Site Content**. That adds the pages, sections, images, header and footer. Edit pages under Pages, and the header, footer and form email under Site Settings.

## Notes

- Lorem ipsum text and images marked "Placeholder" stand in for client content that is not included here.
- Form entries are saved in WordPress under Form Entries and emailed. Sending email needs a working mail setup on the server.
- Left out of this repository: commercial fonts are not included, so text falls back to similar system fonts.
