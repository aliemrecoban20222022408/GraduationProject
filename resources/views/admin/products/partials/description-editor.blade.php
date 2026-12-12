<textarea name="{{ $name }}" id="{{ $name }}" class="d-none">{{ $value }}</textarea>
<div id="{{ $name }}-editor" class="rich-text-editor"></div>

@pushOnce('styles')
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
    <style>
        .rich-text-editor {
            min-height: 180px;
            background: #fff;
        }
    </style>
@endpushOnce

@pushOnce('scripts')
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
@endpushOnce

@push('scripts')
    <script>
        (() => {
            const input = document.getElementById(@json($name));
            const editor = new Quill(@json('#'.$name.'-editor'), {
                theme: 'snow',
                modules: {
                    toolbar: [
                        [{ header: [1, 2, 3, false] }],
                        ['bold', 'italic', 'underline'],
                        [{ list: 'ordered' }, { list: 'bullet' }],
                        ['link'],
                        ['clean'],
                    ],
                },
            });

            if (input.value.trim() !== '') {
                editor.clipboard.dangerouslyPasteHTML(input.value);
            }

            input.form.addEventListener('submit', () => {
                const html = editor.getSemanticHTML().trim();
                input.value = html === '<p></p>' || html === '<p><br></p>' ? '' : html;
            });
        })();
    </script>
@endpush
