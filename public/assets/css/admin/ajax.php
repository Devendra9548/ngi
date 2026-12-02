<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Ajax Mode - RichTextEditor for PHP</title>
    <link rel="stylesheet" href="demo.css" />
    <link rel="stylesheet" href="richtexteditor/rte_theme_default.css" />
    <script type="text/javascript" src="richtexteditor/rte.js"></script>
    <script type="text/javascript" src="richtexteditor/plugins/all_plugins.js"></script>
    <script type="text/javascript" src="rte-upload.js"></script>
</head>
<body>
    <main class="page">
        <p class="back"><a href="index.php">&larr; All examples</a></p>
        <h1>Ajax Mode</h1>
        <p class="lede">
            The editor saves to <code>document.php</code> without reloading the page. Reload the page afterwards:
            the saved document comes back from the server.
        </p>

        <div id="div_editor1"></div>

        <div class="actions">
            <button type="button" class="button" onclick="saveDocument()">Save to server</button>
            <button type="button" class="button secondary" onclick="loadDocument()">Reload from server</button>
            <span id="status" class="status" role="status" aria-live="polite"></span>
            <button type="button" onclick="reviewUploadFailure()">Review failed upload</button>
        </div>
        <p><button type="button" onclick="downloadDraft()">Download current draft</button>
        Save a local HTML copy before reloading after an uncertain save. This is an
        unsanitized draft; uploaded images remain links, not bundled files.</p>
    </main>

    <script>
        var editor1 = new RichTextEditor("#div_editor1");
        var statusEl = document.getElementById("status");
        var busy = false;
        var cleanSnapshot = editor1.getHTMLCode();
        function uploadsReady() {
            if (rte_upload_state.pending) { setStatus("Images are still uploading. Wait before saving or reloading."); return false; }
            if (rte_upload_state.error) { setStatus("Upload failed: " + rte_upload_state.error + ". Retry the image, then review the document and use Review failed upload."); return false; }
            return true;
        }
        function reviewUploadFailure() {
            if (busy || rte_upload_state.pending) return;
            if (rte_upload_state.error && window.confirm("Have you checked for missing images? Clear the upload error and allow saving?")) {
                rte_upload_state.error = '';
                setStatus("Upload error reviewed. Save when ready.");
            }
        }
        window.addEventListener('beforeunload', function (event) {
            if (busy || rte_upload_state.pending || rte_upload_state.error || editor1.getHTMLCode() !== cleanSnapshot) {
                event.preventDefault();
                event.returnValue = '';
            }
        });
        function setBusy(value) {
            busy = value;
            document.querySelectorAll('.actions button').forEach(function (button) { button.disabled = value; });
        }

        function setStatus(text) {
            statusEl.textContent = text;
        }

        function downloadDraft() {
            var link = document.createElement('a');
            var url;
            try {
                url = URL.createObjectURL(new Blob([editor1.getHTMLCode()], { type: 'text/plain;charset=utf-8' }));
                link.href = url;
                link.download = 'richtexteditor-draft.html';
                document.body.appendChild(link);
                link.click();
                setStatus("Draft download requested. This does not confirm a server save or clear unsaved changes. Images are not bundled.");
            } catch (error) {
                setStatus("Could not download the draft. Keep this tab open and copy your content before reloading.");
            } finally {
                if (link.parentNode) link.parentNode.removeChild(link);
                if (url) setTimeout(function () { URL.revokeObjectURL(url); }, 1000);
            }
        }

        async function documentRequest(options, consume) {
            var controller = new AbortController();
            var timer = setTimeout(function () { controller.abort(); }, 30000);
            try {
                var response = await fetch("document.php", Object.assign({}, options, { signal: controller.signal }));
                return await consume(response); // Timeout covers reading the body too.
            } catch (error) {
                if (controller.signal.aborted) throw new Error("Request timed out after 30 seconds. A save may already have completed on the server; keep your edits and verify before retrying.");
                throw error;
            } finally { clearTimeout(timer); }
        }

        function saveDocument() {
            if (busy) return;
            if (!uploadsReady()) return;
            var snapshot = editor1.getHTMLCode();
            var body = new FormData();
            body.append("htmlcode", snapshot);
            setBusy(true);
            setStatus("Saving...");
            documentRequest({ method: "POST", body: body },
                function (r) { return r.text().then(function (t) { if (!r.ok || t !== "OK") throw new Error("Server did not confirm saving (HTTP " + r.status + ")."); }); })
                .then(function () { cleanSnapshot = snapshot; setStatus(editor1.getHTMLCode() === snapshot
                    ? "Saved at " + new Date().toLocaleTimeString() + "."
                    : "Earlier version saved. You have newer edits; save again."); })
                .catch(function (e) { setStatus("Save failed. Your edits remain here. " + e.message); })
                .finally(function () { setBusy(false); });
        }

        function loadDocument() {
            if (busy) return;
            if (!uploadsReady()) return;
            if (arguments.length === 0 && !window.confirm("Replace the current editor content with the server version?")) return;
            var snapshot = editor1.getHTMLCode();
            setBusy(true);
            setStatus("Loading...");
            documentRequest({ cache: "no-store" }, function (r) {
                    if (!r.ok) throw new Error(r.status);
                    var marker = r.headers.get('X-RTE-Document-Exists');
                    if (marker !== '0' && marker !== '1') throw new Error("Unexpected document response. Check the endpoint and server version.");
                    var exists = marker === '1';
                    return r.text().then(function (html) { return { html: html, exists: exists }; });
                })
                .then(function (document) {
                    if (editor1.getHTMLCode() !== snapshot) {
                        setStatus("Load skipped because you edited the document while loading.");
                        return;
                    }
                    if (document.exists) {
                        editor1.setHTMLCode(document.html);
                        setStatus("Loaded the saved document.");
                    } else {
                        editor1.setHTMLCode("<h2>Meeting notes</h2><p>Nothing is saved yet. Edit this text and click <b>Save to server</b>.</p>");
                        setStatus("Nothing saved yet.");
                    }
                    cleanSnapshot = editor1.getHTMLCode();
                })
                .catch(function (e) { setStatus("Load failed; current content was kept: " + e.message); })
                .finally(function () { setBusy(false); });
        }

        loadDocument(true);
    </script>
</body>
</html>
