# RichTextEditor - PHP example

**Setting up images?** Start with [First image upload and troubleshooting](IMAGE-UPLOAD.md).
The local guide explains the required server, storage permissions, upload settings and how to verify an inserted image URL.
Uploading an image does not save the document HTML; save and reload the document separately.

Two PHP pages with RichTextEditor: `form.php` posts the editor's HTML with a normal form, and
`ajax.php` saves it to `document.php` with an Ajax request and loads it back when the page opens.
`rte-upload.php` receives images inserted into the editor.
The editor runtime is already included in the `richtexteditor` folder.

Both pages pass the posted HTML through `rte_sanitize_html()` in `sanitize-html.php` before showing or
saving it. It keeps what the editor produces (formatting, tables, images, links, class and style) and
removes script, `on*` event attributes and `javascript:` links. Never echo posted HTML without a step
like this.

The sanitizer processes all repaired document roots, so stray closing tags
in pasted or submitted HTML do not silently discard the following body content.
Document wrappers are not included in the saved fragment, and active content
is still removed from every repaired root. Malformed markup may be normalized;
this is not a byte-for-byte HTML round trip or a complete security audit.

Links targeting `_blank` (case-insensitive) or a named window receive
`noopener noreferrer`. A submitted `opener` relation is removed, while
`nofollow`, `ugc` and other relations are retained. This prevents access to
the original window and suppresses the Referer header for these links;
account for that when measuring referrals. Links without a target and
existing-window targets (`_self`, `_parent`, `_top`) are unchanged.

HTTPS iframe embeds receive a server-enforced sandbox. The default permits
scripts and presentation, but not same-origin access, popups, forms or top-level
navigation. A supplied stricter sandbox (including an empty one) stays stricter.
Some video providers may not work without origin/storage access; do not add
`allow-same-origin` to arbitrary submitted frames. Use an application-controlled
provider allowlist and a separate trusted embed policy if that capability is needed.

Inline CSS image-reference functions (`url`, `image-set`, vendor-prefixed
`image-set`, `image` and `src`) are removed by this example's conservative
style filter. `image-set` can load an address written as a string without
`url()`; blocking only `url()` is insufficient. Ordinary typography, colors,
alignment and generated gradients remain available. Explicit HTML images and
HTTPS embeds are still supported, so this is not a general no-network/privacy
boundary. For production, choose a maintained HTML/CSS sanitizer and an
application-specific resource policy rather than treating this demo as a
complete CSS parser. See the [CSS Images draft](https://drafts.csswg.org/css-images-4/#image-set-notation).

## Requirements

- Use PHP 8 or later; this example is tested with PHP 8.3. Enable DOM for HTML
  sanitization and document saving, OpenSSL for the default upload handler, and
  GD and EXIF for processed-image uploads (see `IMAGE-UPLOAD.md`). Check `php -v` and
  `php -m` before starting. PHP 5.x is not supported by these server handlers.
  Use a currently supported PHP release for public deployment. Apache, nginx
  with PHP-FPM, and IIS can run the example too.

## Run it

Open a terminal in this folder (the one containing `index.php`) and run:

```
php -S localhost:8000
```

Then open **http://localhost:8000/index.php** in a browser. Stop the server with Ctrl+C.

For a subdirectory deployment (for example `/examples/editor/`), keep the
included `richtexteditor/` directory beside `form.php` and `ajax.php`.
The editor, plugin, theme and submitted-preview stylesheet URLs are relative
to the demo page, not the site root. Serve the directory URL with its trailing
slash or open `index.php`; if using rewrites, preserve this base URL and
verify those JavaScript/CSS requests return 200 in the browser Network tab.

## Check that it works

1. **Form Mode** - type a sentence, select a word, click **Bold**, then **Submit**. The page posts
   the HTML back and shows it.
2. **Ajax Mode** - click **Save to server**, then reload the page: the document loads back from
   `document.php`, which stores it outside the Web document root, in a sibling directory named
   `rte-php-demo-private-<project-hash>`. The PHP service needs write permission there. Alternatively,
   set `RTE_DOCUMENT_ROOT` to an absolute, service-owned local directory outside the Web root.
   If the location is unavailable, the endpoint returns 503 and keeps the editor's unsaved content.
   `DOCUMENT_ROOT` must be supplied correctly by your Web server.
3. **Image upload** - insert an image from your computer. `rte-upload.php` checks that it is a real
   JPEG, PNG or GIF (up to 4 MB) and saves it into an `imageuploads` folder next to the script,
   creating the folder if it does not exist. **The web
   server needs write permission to this folder**, otherwise the upload fails.

## If you get stuck

- **Upgrading an older demo:** older versions wrote `saved/document.html` inside the demo.
  No file is automatically moved or deleted. With writers stopped, back up that file, select a private
  directory outside the Web root, copy the document there as `document.html`, and set `RTE_DOCUMENT_ROOT`.
  Deny direct HTTP access to the old `saved` directory; remove its old copy only after verifying the backup
  and new endpoint. This remains a shared-document demo: add authentication, ownership checks and CSRF
  protection to `document.php` before exposing it publicly.

- **`php` is not recognized:** install PHP and add it to your PATH, or run it by its full path.
- **Blank editor:** open the browser Console and look at the first error, then the Network tab.
  `/richtexteditor/rte.js` must return JavaScript, not a 404.
- **Image upload fails:** check that the server can create and write `imageuploads/`.

Help: https://richtexteditor.com/support - Docs: https://richtexteditor.com/docs/quick-start
