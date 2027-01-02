import Editor from '@toast-ui/editor';
import '@toast-ui/editor/dist/toastui-editor.css';

import Prism from 'prismjs';
import codeSyntaxHighlight from '@toast-ui/editor-plugin-code-syntax-highlight';

document.addEventListener("DOMContentLoaded", function () {
    const el = document.getElementById("markdown-editor");
    if (!el) return;

    const hiddenInput = document.querySelector(
        'form input[type="hidden"][name="content"], form input[type="hidden"][name="description"]'
    );
    const initialContent = hiddenInput ? hiddenInput.value : '';

    const editor = new Editor({
        el: el,
        height: '450px',
        initialEditType: 'markdown',
        previewStyle: 'tab',
        initialValue: initialContent,
        plugins: [[codeSyntaxHighlight, { highlighter: Prism }]],
        events: {
            load: function () {
                const editorEl = document.querySelector('.toastui-editor-defaultUI');
                if (editorEl) {
                    editorEl.setAttribute('dir', 'rtl');
                }
            }
        }
    });

    const form = el.closest('form');
    if (form && hiddenInput) {
        form.addEventListener('submit', function () {
            hiddenInput.value = editor.getMarkdown();
        });
    }
});