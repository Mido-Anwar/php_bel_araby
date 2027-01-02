import './bootstrap';
import docViewer from './doc-viewer';
import Alpine from 'alpinejs';

// استيراد Prism.js واللغات والثيم الموحد
import Prism from 'prismjs';
import 'prismjs/themes/prism-tomorrow.css';
import 'prismjs/components/prism-markup-templating'; // ضرورية لـ PHP
import 'prismjs/components/prism-php';
import 'prismjs/components/prism-javascript';
import 'prismjs/components/prism-css';
import 'prismjs/components/prism-markup'; // لـ HTML و XML
import 'prismjs/components/prism-sql';
import 'prismjs/components/prism-rust';

window.Prism = Prism;
window.Alpine = Alpine;

Alpine.data('docViewer', docViewer);
Alpine.start();

// تلوين جميع الأكواد تلقائياً في كل صفحات الموقع (مقالات + صفحات عادية)
document.addEventListener('DOMContentLoaded', () => {
    // 1. اتأكد إن أي pre code عليه كلاس لغة (افتراضياً php لو مش محدد)
    document.querySelectorAll('.doc-content pre code, pre code').forEach((el) => {
        if (!el.className || !el.className.includes('language-')) {
            el.classList.add('language-php');
        }
    });

    // 2. شغّل التلوين
    if (window.Prism) {
        window.Prism.highlightAll();
    }
});