<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>RichTextEditor for PHP</title>
    <link rel="stylesheet" href="demo.css" />
</head>
<body>
    <main class="page">
        <h1>RichTextEditor for PHP</h1>
        <p class="lede">
            Two ways to get the editor's HTML to your PHP code. Both pages also upload images through
            <code>rte-upload.php</code>: insert an image from your computer to try it.
        </p>

        <div class="cards">
            <a class="card" href="form.php?uploads=server">
                <h2>Image validation and resizing</h2>
                <p>PHP/GD JPEG/PNG upload policy: fit within 1920 × 1080. See IMAGE-UPLOAD.md for requirements.</p>
            </a>
            <a class="card" href="form.php">
                <h2>Form Mode</h2>
                <p>A classic HTML form. Submit posts the editor's HTML, and <code>form.php</code> shows what the server received.</p>
            </a>
            <a class="card" href="ajax.php">
                <h2>Ajax Mode</h2>
                <p>Save to the server without a page reload, then reload the page to see the document load back from <code>document.php</code>.</p>
            </a>
        </div>

        <p class="note">
            Docs: <a href="https://richtexteditor.com/docs/quick-start">Quick start</a> &middot;
            Help: <a href="https://richtexteditor.com/support">Support</a>
        </p>
    </main>
</body>
</html>
