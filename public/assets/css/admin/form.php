<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Form Mode - RichTextEditor for PHP</title>
    <link rel="stylesheet" href="demo.css" />
</head>
<body>
    <main class="page">
        <p class="back"><a href="index.php">&larr; All examples</a></p>
<?php if ($_SERVER["REQUEST_METHOD"] === "POST") { ?>
        <link rel="stylesheet" href="richtexteditor/runtime/richtexteditor_preview.css" />
        <h1>What the server received</h1>
        <p class="lede">
            <code>$_POST["htmlcode"]</code> is shown below as HTML, after <code>rte_sanitize_html()</code> in
            <code>sanitize-html.php</code> has removed anything that could run script.
        </p>
        <div class="preview">
<?php
require __DIR__ . DIRECTORY_SEPARATOR . "sanitize-html.php";
echo rte_sanitize_html(isset($_POST["htmlcode"]) ? $_POST["htmlcode"] : "");
?>
        </div>
        <p class="actions"><a class="button" href="form.php<?php echo isset($_GET['uploads']) && $_GET['uploads'] === 'server' ? '?uploads=server' : ''; ?>">Edit again</a></p>
<?php } else { ?>
        <link rel="stylesheet" href="richtexteditor/rte_theme_default.css" />
        <script type="text/javascript" src="richtexteditor/rte.js"></script>
        <script type="text/javascript" src="richtexteditor/plugins/all_plugins.js"></script>
        <script type="text/javascript" src="rte-upload.js"></script>

        <h1>Form Mode</h1>
        <p class="lede">Type something, select a word and click <b>Bold</b>, then <b>Submit</b>.</p>

        <form action="form.php<?php echo isset($_GET['uploads']) && $_GET['uploads'] === 'server' ? '?uploads=server' : ''; ?>" method="post">
            <input name="htmlcode" id="inp_htmlcode" type="hidden" />

            <div id="div_editor1">
                <h2>Meeting notes</h2>
                <p>Edit this text, then submit the form.</p>
            </div>

            <script>
                var editor1 = new RichTextEditor(document.getElementById("div_editor1"));
                // Copy the HTML into the hidden field on submit, so nothing typed is lost.
                document.querySelector("form").addEventListener("submit", function (event) {
                	var status = document.getElementById("rte_save_status");
                	if (rte_upload_state.pending > 0) {
                		event.preventDefault();
                		status.textContent = "Images are still uploading. Wait for completion, then submit again.";
                		return;
                	}
                	status.textContent = "";
                    document.getElementById("inp_htmlcode").value = editor1.getHTMLCode();
                });
            </script>

            <p id="rte_save_status" role="status" aria-live="polite"></p>
            <p class="actions"><button class="button">Submit</button></p>
        </form>
<?php } ?>
    </main>
</body>
</html>
