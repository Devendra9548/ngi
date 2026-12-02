<script src="/assets/js/admin/all_plugins.js"></script>
<script src="/assets/js/admin/rte.js"></script>
<script>
    var editor1 = new RichTextEditor("#div_editor1", { toolbar: "default" });

    // editor ka HTML submit se pehle textarea me daalo
    document.getElementById('blogForm').addEventListener('submit', function () {
        try { document.getElementById('div_editor1').value = editor1.getHTMLCode(); } catch (e) {}
    });

    // short description counter
    (function () {
        var t = document.getElementById('shortdesc'), c = document.getElementById('sdcount');
        if (!t || !c) return;
        var u = function () { c.textContent = t.value.length; };
        t.addEventListener('input', u); u();
    })();
</script>
