# Validated image processing (PHP)

## First image: start here

Use the extracted demo download, which includes the editor assets. Start with an ordinary
JPEG or PNG **under 1 MB**. You do not need a gallery, database, or API key for this local test.

Install PHP 8 with GD, EXIF and DOM. Check that `php -m` lists `gd`, `exif` and `dom`
(DOM is required for document sanitization). From this demo folder run:

```sh
php -d upload_max_filesize=8M -d post_max_size=9M -S 127.0.0.1:8000
```

Open **http://127.0.0.1:8000/form.php?uploads=server**. The query parameter selects JPEG/PNG validation and resizing. Without it, the page uses the older upload endpoint. PHP's request limits above allow multipart overhead; the application still limits each image to 4,000,000 bytes.

For the complete upload → save → reload walkthrough, open
**http://127.0.0.1:8000/ajax.php?uploads=server** instead.
The form page demonstrates submission; the Ajax page demonstrates persistence
and includes the upload-aware Save/Reload controls.

### Upload and check the result

1. Drop the JPEG/PNG into the editor, or use its image-upload control. Choosing an existing image URL does not test file upload.
2. Wait for the upload to finish. A successful request returns `READY:...` and inserts a URL pointing to `processedimages`.
3. Check **`processedimages`** for the generated PNG. The directory is created automatically; the server process needs permission to create/write it. Do not grant everyone write access.
4. Open the inserted image URL in a new browser tab. It should still work after refreshing that tab while the server is running.
5. Save the editor document separately if you need the image to remain in the document after a page reload. Uploading the file alone does not save the HTML.

If the editor is blank, check its JS/CSS asset requests first. If uploading fails, inspect the
upload request in browser Developer Tools → Network. A `404` means wrong route/server;
a login page or HTML response is not a valid upload result. A full/busy store may have reached
the 100 MB shared quota or have a stale lock—see the storage section before deleting anything.

## Editor image settings

### Save the document after uploading

The form example reads `editor1.getHTMLCode()` again in its `submit` handler, so
the last native keystroke is included even before the deferred change event fires.
It refuses submission while `rte_upload_state.pending > 0` and announces a message.
Wait for the image URL to appear, then submit again; the demo never submits automatically.

`rte_upload_state` belongs to this single-page demo, not the editor API. If you replace
the upload handler, keep equivalent pending-request tracking and take the HTML snapshot
only after uploads settle. Use `requestSubmit()` for native form submission; calling
`form.submit()` directly bypasses validation and submit handlers, including this guard.
After an upload fails or is cancelled, check for a missing image and retry or remove it
before saving. Zero pending requests does not mean every upload succeeded. Uploading
does not persist the document HTML; add your own authenticated save/load endpoint.


This demo sets these in `rte-upload.js`:

| Setting | Value | Why |
|---|---|---|
| `maxUploadFileSize` | `4000000` | Same limit as the upload endpoint, so an oversized image is refused in the browser before it is sent. Change both together. |
| `allowBase64Images` | `false` | Images always go to the server. They are never embedded in the saved HTML as base64, even if an upload fails. |

The refusal message shows the limit in binary units, so 4,000,000 bytes reads as "3.8 MB".

## Integration details

### Save the document after uploading

Open ajax.php?uploads=server, upload an image, wait for the upload dialog to close,
then choose Save to server. Reload the page and verify the image remains.
document.php stores one shared document using document-store.php; it is not a
per-user document service. It sanitizes on save/load and caps HTML at 1,000,000 bytes.
The helper requires image-store.php, storage-policy.php and sanitize-html.php.

Writes use a same-directory temporary file and replacement under a nonblocking
file lock. Failed saves return an error, never OK. A busy store returns HTTP 503;
retain the current editor content and retry. No automatic retry or revision
conflict detection is provided. Cooperating writers on a service-owned local
filesystem are required; shared/network filesystems are not covered.
The lock file remains intentionally. A process crash can leave a temporary file;
inspect abandoned files with writers stopped. This is not a power-loss durability guarantee.

Configure PHP post_max_size and web-server request limits as well: PHP parses
form bodies before the endpoint runs. Raw document files now live outside the Web
document root by default, in a sibling `rte-php-demo-private-<project-hash>` directory.
Set `RTE_DOCUMENT_ROOT` to another absolute, service-owned local directory outside
the Web root if needed; locations under `DOCUMENT_ROOT`, links and noncanonical paths
are rejected. PHP needs write permission there and a correct `DOCUMENT_ROOT` server
setting. Unavailable storage fails closed with HTTP 503. Add authentication/ownership
and CSRF protection to the endpoint: a private disk directory is not access control.
Older `saved/document.html` files are not moved or deleted automatically. Stop writers,
back up and migrate that file to the configured private directory, then deny HTTP access
to the old folder; see README.md. Customer data remains excluded from download ZIPs.
GET returns X-RTE-Document-Exists:
0 for no saved document and 1 for a saved document, including an intentionally empty
document. Empty documents reload empty rather than restoring the starter text.

Save and Reload buttons are disabled during a document request. Edits made during
saving remain in the editor and are reported as newer unsaved edits. Reload asks
before replacing content and skips replacement if you edit while it is loading.

### First successful save: checklist

1. Open ajax.php?uploads=server using the PHP server command above.
2. Insert a small JPEG/PNG and wait for successful upload completion.
3. Click Save to server. Wait for the success message, not just the upload result.
4. Refresh the page: saved text and image URLs should return.
5. Clear the editor, save, and refresh: the document should remain empty.
6. If saving fails, keep this tab open; your current edits remain available.

HTTP 400 means a missing/non-string htmlcode field; 405 means the wrong HTTP method;
413 means the request or document is too large; 503 means storage is busy or unavailable.
Check directory permissions and server logs privately; never expose filesystem errors
or credentials in responses. After an uncertain network failure, the server may already
have saved: do not promise that cancellation or a lost response rolled back the write.

### Competitor comparison and remaining work

[Froala's PHP integration](https://froala.com/wysiwyg-editor/docs/server/php/image-upload/)
documents upload validation and a JSON response containing the image link.
Our PHP adapter instead posts multipart field fileforphp and expects plain text
READY:&lt;url&gt;. These protocols are not interchangeable: copying a Froala endpoint
without adapting the response will fail. Never accept an HTML login/error page as success.

| Operation | Request | Successful result |
|---|---|---|
| Process image | POST rte-image-upload.php, multipart fileforphp | READY: followed by an HTTP(S) or endpoint-relative URL |
| Save document | POST document.php, form htmlcode | HTTP 200 and exactly OK |
| Load document | GET document.php | HTML as text/plain; X-RTE-Document-Exists distinguishes missing from empty |

### Acceptance checks before adapting the demo

- Upload a small PNG; save, refresh, and verify both text and image.
- Try Save during a slow upload: no document request should start.
- Cancel an upload: saving stays blocked until the failure is reviewed.
- Stop the server during saving: retain the tab and its edits; do not show success.
- Edit while saving: report newer unsaved edits after the earlier snapshot saves.
- Edit while reloading: keep those edits instead of replacing them.
- Save an empty document and reload: do not restore the starter content.
- Try leaving with unsaved edits: a browser warning is requested, not guaranteed.

These are manual integration checks. Automated HTTP and mocked UI tests do not
replace a real-browser run against the editor bundle you ship.

[TinyMCE's upload guide](https://www.tiny.cloud/docs/tinymce/latest/upload-images/)
explicitly waits for uploadImages() before saving. Our PHP Ajax example now blocks
Save and Reload while its upload handler has pending work or an unreviewed failure.
Unlike TinyMCE's uploadImages(), it does not scan existing document content for
embedded image data or automatically start missing uploads.

[CKEditor 5 autosave](https://ckeditor.com/docs/ckeditor5/latest/features/autosave.html)
tracks pending saves/uploads and warns about leaving before work finishes.
This example prevents overlapping document requests and stale load replacement,
tracks pending uploads, and requests a browser exit warning for unsaved edits,
pending document requests, pending uploads or unreviewed upload failures.
It does not implement CKEditor's autosave/debounce/retry workflow. Browser warnings
are best-effort and may not appear without prior interaction or on mobile termination.

### Upload failure and recovery

**Before retrying or reloading after an uncertain save**, choose Download current
draft. This requests a local richtexteditor-draft.html download without changing
the editor, its unsaved state, or the server. The button remains available during
a pending document request. Confirm the browser actually saved the file.

This file contains raw editor HTML, not the server-sanitized result. Treat it as
untrusted: inspect/import it as data and sanitize before rendering or sharing.
External image URLs are not bundled, so this is not a self-contained offline backup.
Do not assume pending uploads are present in the draft. There is no automatic
recovery on page load and no guarantee against browser crashes or device failure.

Document Save/Reload requests have a 30-second client timeout, including response
body reading. A timeout releases the buttons and leaves editor content unchanged.
It does not roll back a server write. Preserve your draft before reloading to check
the server version, and never assume automatic retry is safe in a multi-user system.
This demo has neither idempotency keys nor revision checks.

Reload requires X-RTE-Document-Exists to be exactly 0 or 1. A login page, wrong
endpoint or mismatched older endpoint is rejected rather than treated as an empty
document. Save requires HTTP success and the exact OK response; it does not display
arbitrary server response bodies as error messages.

The adapter resolves relative response URLs against the upload endpoint and accepts
only HTTP(S) image URLs. Empty READY responses are errors. Both PHP upload endpoints
are selected relative to the page, so the upload adapter works under an application
subdirectory; other demo asset paths may still need adjustment for subdirectory hosting.
Initialization/send failures release the pending state, and repeated terminal events
cannot invoke the editor callback twice. Progress is capped at 100%; this is transfer
progress, not confirmation that server processing or document saving has finished.

[CKEditor's custom adapter guide](https://ckeditor.com/docs/ckeditor5/latest/framework/deep-dive/upload-adapter.html)
also separates load, error, abort and progress handling. Our adapter now has tested
terminal-event handling, but editor-driven abort when an image is removed or an
editor is destroyed is not integrated here. Do not assume complete feature parity.

Uploads time out after 60 seconds. Save and Reload remain blocked after a failed,
cancelled or timed-out upload. Select the image again to retry, inspect the document
for missing images, then choose Review failed upload and confirm before saving.
A successful retry does not silently clear an earlier failure. Cancelling a browser
request does not delete a file already stored by the server.

The single-page rte_upload_state object belongs to this demo, not the RichTextEditor
API. Other PHP form pages do not automatically acquire the Ajax page's save guard.
If you supply a different upload handler, connect it to equivalent pending/error
tracking. No image-reference validation or automatic orphan deletion is implied.

This is a single-document local teaching example: there is no user ownership,
revision conflict protection, media reference tracking or automatic orphan cleanup.

In the download, open [Complete setup for your own application](image-handling.html#own-application)
for a full HTML example, the required server-file checklist, and a settings table.
Do not copy only the endpoint: its image policy, storage policy and image store are required.
The `?uploads=server` URL switch belongs to these demos, not to the editor API.
In your application, configure `file_upload_handler` before constructing the editor.

Run PHP 8 with GD enabled. Open form.php?uploads=server (also linked from index.php)
to select the processing endpoint with the existing progress UI. The default pages
retain their original general-upload endpoint.
Packaged downloads include image-handling.html with the full workflow and troubleshooting.

Use PHP 8 with GD and EXIF enabled and a currently supported PHP release. `rte-image-upload.php`
is an opt-in JPEG/PNG endpoint; the existing `rte-upload.php` retains its existing formats.

The policy accepts at most 4,000,000 input/output bytes and 16 million source pixels.
`rte_process_image(bytes, mode, maxWidth, maxHeight)` supports `allow`, `deny`, and
`resize` (default 1920 x 1080, preserving aspect ratio, no upscaling). These values
belong on the server, not in request parameters. Output is re-encoded PNG, metadata
is discarded after EXIF orientation is applied to the pixels (including mirrored photos).
Limits use the oriented dimensions. Animation is not preserved. JPEG processing requires
the EXIF extension; PNG processing does not. Enable it in the PHP runtime used by the web
server as well as the CLI, restart that server, and check `php -m` before testing.

Configure the editor with this callback (adjust the endpoint relative to your page):

```js
config.file_upload_handler = function (file, callback) {
  const body = new FormData();
  body.append('fileforphp', file, file.name || 'edited-image.png');
  fetch('rte-image-upload.php', { method: 'POST', body })
    .then(async response => {
      const text = await response.text();
      if (!response.ok || !text.startsWith('READY:')) throw new Error(text);
      callback(text.slice(6));
    }).catch(error => callback(null, error.message));
};
window.rte_file_upload_handler = config.file_upload_handler;
```

Pass `config` into `new RichTextEditor(selector, config)`. The same handler also
receives images saved from the image editor. Add authentication, authorization,
CSRF protection, rate limiting, storage quotas and non-executable upload storage
before exposing this demo publicly. Set PHP request/upload limits to accommodate
multipart overhead; the handler enforces the actual file-byte limit separately.
# Processed-image storage update

New processed images use a dedicated `processedimages` directory (under `wwwroot`
for ASP.NET Core, or `image-server` for Node). Old upload URLs remain available.
The store enforces a shared 100,000,000-byte quota, including nested files, with an
exclusive lock across the quota check and write. A busy store rejects the request;
retry after the active write finishes. All writers must use the same store.
Only a service/admin may modify the root or its ancestors. This is not a distributed
or per-user quota and does not cover general documents or the original PHP upload path.
After a crash, stop all writers and inspect any leftover .rte-upload.lock/partial file
before removing it. See the packaged image-handling.html guide for limitations.
