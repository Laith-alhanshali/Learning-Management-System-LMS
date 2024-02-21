@props(['name', 'content' => ''])

<textarea id="{{ $name }}" name="{{ $name }}" class="form-control @error($name) is-invalid @enderror">{!! $content !!}</textarea>
<script src="https://cdn.tiny.cloud/1/x279vwxc4onreg9yjnmsaw821m95446pnyin8fwqz27qi5ky/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    tinymce.init({
        selector: '#{{ $name }}',
        plugins: 'advlist autolink lists link image charmap print preview anchor searchreplace visualblocks code fullscreen insertdatetime media table paste code help wordcount',
        toolbar: 'undo redo | formatselect | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | outdent indent | numlist bullist | forecolor backcolor | link image | removeformat | code | subscript superscript | mathsymbol formula | media table | searchreplace | visualblocks code fullscreen insertdatetime | wordcount',
        height: 400,
        content_css: '//www.tiny.cloud/css/codepen.min.css',
    });
</script>
