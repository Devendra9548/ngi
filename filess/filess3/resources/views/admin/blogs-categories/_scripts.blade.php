<script src="/assets/js/admin/all_plugins.js"></script>
<script src="/assets/js/admin/rte.js"></script>
<script>
    var editor1 = new RichTextEditor("#div_editor1", { toolbar: "default" });
    document.getElementById('catForm').addEventListener('submit', function () {
        try { document.getElementById('div_editor1').value = editor1.getHTMLCode(); } catch (e) {}
    });
</script>
