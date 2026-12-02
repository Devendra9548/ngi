// Optional browser TypeScript starter, not a replacement for this demo's entrypoint.
// Load the included rte.js before this code. Keep this import TYPE-ONLY: a .d.ts
// file describes the browser global; it is not a JavaScript runtime module.
import type { RichTextEditorConfig, RichTextEditorInstance, RichTextEditorUploadHandler } from './richtexteditor';

/** For the demos' raw-file POST / READY:<url> protocol, not multipart endpoints. */
export function createImageUploads(endpoint: string, headers: () => Record<string, string> = () => ({})) {
  const target = new URL(endpoint, window.location.href);
  if (!['http:', 'https:'].includes(target.protocol) || target.origin !== window.location.origin || target.username || target.password) {
    throw new Error('Use a same-origin HTTP(S) image endpoint without embedded credentials.');
  }
  const active = new Set<XMLHttpRequest>();
  const errors = new Map<File, string>();
  const handler: RichTextEditorUploadHandler = (file, done) => {
    const xhr = new XMLHttpRequest();
    let settled = false;
    active.add(xhr);
    function finish(url: string | null, error?: string) {
      if (settled) return;
      settled = true;
      if (error) errors.set(file, error);
      else errors.delete(file); // A successful retry resolves this file, not other failures.
      try { done(url, error); }
      finally { active.delete(xhr); }
    }
    try {
      xhr.open('POST', target.href);
      xhr.timeout = 60000;
      // Read fresh CSRF/session headers per request; do not embed secret API keys.
      for (const [name, value] of Object.entries(headers())) xhr.setRequestHeader(name, value);
      xhr.onload = () => {
        if (xhr.status < 200 || xhr.status >= 300 || !xhr.responseText.startsWith('READY:')) {
          finish(null, 'Image upload failed (HTTP ' + xhr.status + ').');
          return;
        }
        let url: URL;
        try {
          const value = xhr.responseText.slice(6).trim();
          if (!value) throw new Error('Missing URL');
          url = new URL(value, target.href);
          if (!['http:', 'https:'].includes(url.protocol) || url.username || url.password || (target.protocol === 'https:' && url.protocol !== 'https:')) throw new Error('Unsafe URL');
        } catch {
          finish(null, 'The server returned an invalid image URL.');
          return;
        }
        finish(url.href);
      };
      xhr.onerror = () => finish(null, 'Image upload connection failed.');
      xhr.ontimeout = () => finish(null, 'Image upload timed out.');
      xhr.onabort = () => finish(null, 'Image upload cancelled.');
      xhr.send(file);
    } catch { finish(null, 'Could not start the image upload.'); }
    return { abort() { xhr.abort(); finish(null, 'Image upload cancelled.'); } };
  };
  return {
    handler,
    getState() { return { pending: active.size, errors: Array.from(errors.values()) }; },
    /** Call only after the user reviews/removes/retries failed images. */
    acknowledgeErrors() { errors.clear(); },
    assertReady() {
      if (active.size) throw new Error('Wait for image uploads before saving.');
      if (errors.size) throw new Error('Resolve failed or cancelled image uploads before saving.');
    },
  };
}

export type ImageUploads = ReturnType<typeof createImageUploads>;

export function mountEditor(host: HTMLElement, uploads?: ImageUploads): RichTextEditorInstance {
  const config: RichTextEditorConfig = { toolbar: 'basic', height: '400px' };
  if (uploads) config.file_upload_handler = uploads.handler;
  return new window.RichTextEditor(host, config);
}

export function readContentForSave(editor: RichTextEditorInstance, uploads?: ImageUploads): string {
  uploads?.assertReady();
  if (editor.getPendingUploadCount() !== 0) {
    throw new Error('Wait for image uploads before saving.');
  }
  // Pending=0 does NOT mean uploads succeeded. The application's upload adapter
  // must also block saving on failed/cancelled uploads until the user resolves them.
  // Validate/sanitize content and enforce authorization on the server as well.
  return editor.getHTMLCode();
}
