<!-- x-forms/tinymce-editor.blade.php -->

@props(['content' => ''])

<textarea id="myeditorinstance" name="editor_description">{!! $content !!}</textarea>

<script>
    tinymce.init({
        selector: '#myeditorinstance',
        plugins: 'advlist autolink lists link image charmap print preview anchor searchreplace visualblocks code fullscreen insertdatetime media table paste code help wordcount',
        toolbar: 'undo redo | formatselect | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | outdent indent | numlist bullist | forecolor backcolor | link image | removeformat | code | subscript superscript | mathsymbol formula | media table | searchreplace | visualblocks code fullscreen insertdatetime | wordcount',
        height: 400,
        content_css: '//www.tiny.cloud/css/codepen.min.css',
    });
</script>
