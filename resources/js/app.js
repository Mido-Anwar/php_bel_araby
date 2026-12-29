import './bootstrap';
import docViewer from './doc-viewer';

import Alpine from 'alpinejs';
import hljs from 'highlight.js/lib/core';
import php from 'highlight.js/lib/languages/php';
import javascript from 'highlight.js/lib/languages/javascript';
import sql from 'highlight.js/lib/languages/sql';
import rust from 'highlight.js/lib/languages/rust';
import xml from 'highlight.js/lib/languages/xml'; // لتلوين HTML

// استيراد ثيم الألوان محلياً من node_modules
import 'highlight.js/styles/atom-one-dark.css';

// تسجيل اللغات المطلوبة فقط لتقليل حجم ملف الـ build
hljs.registerLanguage('php', php);
hljs.registerLanguage('javascript', javascript);
hljs.registerLanguage('js', javascript);
hljs.registerLanguage('sql', sql);
hljs.registerLanguage('rust', rust);
hljs.registerLanguage('html', xml);
hljs.registerLanguage('xml', xml);

// إتاحة Highlight.js و Alpine على window لاستخدامهم في Blade
window.hljs = hljs;
window.Alpine = Alpine;
Alpine.data('docViewer', docViewer);
Alpine.start();


