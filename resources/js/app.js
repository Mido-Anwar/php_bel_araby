import './bootstrap';
import docViewer from './doc-viewer';

import Alpine from 'alpinejs';

// استيراد Prism.js واللغات والثيم (أشبه بـ VS Code / Tomorrow Night)
import Prism from 'prismjs';
import 'prismjs/themes/prism-tomorrow.css';
import 'prismjs/components/prism-markup-templating'; // مهمة جداً عشان PHP يشتغل
import 'prismjs/components/prism-php';
import 'prismjs/components/prism-javascript';
import 'prismjs/components/prism-sql';
import 'prismjs/components/prism-rust';

window.Prism = Prism;
window.Alpine = Alpine;

Alpine.data('docViewer', docViewer);
Alpine.start();