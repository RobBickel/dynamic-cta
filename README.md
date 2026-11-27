# Dynamic CTA

A WordPress plugin I wrote around 2013–2017 for Bickel Sandhu Consulting's sites. Published here as source, under
the PolyForm Noncommercial license. Commercial use requires a license from me.

## What it does

- **Per-category call to action:** appends a button to the bottom of every post that links to a page you choose for
  that post's category. The wording is "spun" each time, for example *Learn more about / Read more about / Inquire
  about* "Category".
- **Settings page:** a *Dynamic CTA* admin menu where you map each category to its target page.
- **Three sidebar widgets:** a CTA widget, a featured widget and a contact-us widget (title, description and footer
  fields, styled with the bundled Bebas webfont).
- **Social re-sharing:** when a post is published, it schedules it to be re-broadcast four times over the following
  weekdays through the [Social](https://wordpress.org/plugins/social/) plugin's aggregation queue, if that plugin is
  installed alongside it. It cancels the schedule if the post is deleted.

## Status

This is archived code, provided as-is, and isn't maintained. It was written for the WordPress and PHP of its day:
- PHP4-style widget constructors;
- `create_function`, which was removed in PHP 8;
- `attribute_escape`, which is deprecated.

So it needs updating before it will run on current WordPress and PHP 8.

Version 1.2 differs from the last shipped 1.1 only in what was needed to publish it:
- it drops the self-hosted auto-update hook, because that update server no longer exists;
- the CTA button now uses a CSS gradient instead of an image hotlinked from the old site;
- the license header has changed.

## License

[PolyForm Noncommercial 1.0.0](LICENSE.md): you may use, modify and share it for **non-commercial** purposes.
**Any commercial use** needs a separate commercial license. To ask for one, open an issue on this repository.

Copyright Rob Bickel. Third-party parts aren't covered by this license; see [NOTICE.md](NOTICE.md).
