export default function docViewer(config = {}) {
    return {
        activeView: 'tech',
        sections: config.sections || {},
        conceptUrlTemplate: config.conceptUrlTemplate || '',
        conceptsCache: {},
        activeSection: null,
        activeConcept: null,
        activeConceptId: null,
        openSections: {},
        isLoading: false,
        errorMessage: null,

        init() {
            const firstSection = Object.keys(this.sections)[0];
            if (firstSection) {
                this.openSections[firstSection] = true;
            }
            this.enhanceContent();
        },

        async copyText(text, btnEl) {
            try {
                await navigator.clipboard.writeText(text);
                if (btnEl) {
                    const original = btnEl.innerHTML;
                    btnEl.innerHTML = '<span>تم النسخ ✓</span>';
                    btnEl.classList.add('copied');
                    setTimeout(() => {
                        btnEl.innerHTML = original;
                        btnEl.classList.remove('copied');
                    }, 2000);
                }
            } catch (err) {
                console.error('Copy failed:', err);
            }
        },

        enhanceContent() {
            this.$nextTick(() => {
                setTimeout(() => {
                    // 1. تلوين كل بلوك كود بـ Highlight.js المحلي
                    if (typeof window.hljs !== 'undefined') {
                        this.$el.querySelectorAll('pre code').forEach((el) => {
                            el.removeAttribute('data-highlighted');
                            if (el.className && el.className.includes('language-')) {
                                window.hljs.highlightElement(el);
                            } else {
                                const result = window.hljs.highlightAuto(el.textContent, [
                                    'php', 'javascript', 'sql', 'rust', 'html'
                                ]);
                                el.innerHTML = result.value;
                                el.classList.add('hljs');
                            }
                        });
                    }

                    // 2. إضافة هيدر + زر نسخ لكل <pre> داخل .doc-content
                    this.$el.querySelectorAll('.doc-content pre').forEach((pre) => {
                        if (pre.parentElement && pre.parentElement.classList.contains('code-block-wrapper')) {
                            return;
                        }

                        const codeEl = pre.querySelector('code');
                        let langLabel = 'CODE';
                        if (codeEl && codeEl.className) {
                            const match = codeEl.className.match(/language-([a-zA-Z0-9]+)/);
                            if (match) {
                                langLabel = match[1].toUpperCase();
                            }
                        }

                        const wrapper = document.createElement('div');
                        wrapper.className = 'code-block-wrapper';

                        const header = document.createElement('div');
                        header.className = 'code-block-header';

                        const langSpan = document.createElement('span');
                        langSpan.textContent = langLabel;

                        const copyBtn = document.createElement('button');
                        copyBtn.type = 'button';
                        copyBtn.className = 'copy-code-btn';
                        copyBtn.innerHTML = '<span>نسخ الكود</span>';
                        copyBtn.addEventListener('click', () => {
                            const rawCode = codeEl ? codeEl.textContent : pre.textContent;
                            this.copyText(rawCode, copyBtn);
                        });

                        header.appendChild(langSpan);
                        header.appendChild(copyBtn);

                        pre.parentNode.insertBefore(wrapper, pre);
                        wrapper.appendChild(header);
                        wrapper.appendChild(pre);
                    });
                }, 0);
            });
        },

        showSection(sectionId) {
            if (!this.sections[sectionId]) return;

            const isSameSection = this.activeSection && this.activeSection.id === sectionId;
            const isCurrentlyOpen = !!this.openSections[sectionId];

            this.openSections = {};

            if (!(isSameSection && isCurrentlyOpen && this.activeView === 'section')) {
                this.openSections[sectionId] = true;
            }

            this.activeSection = this.sections[sectionId];
            this.activeView = 'section';
            this.activeConceptId = null;
            this.errorMessage = null;
            this.enhanceContent();
        },

        async showConcept(conceptId, sectionId = null) {
            this.activeView = 'concept';
            this.activeConceptId = conceptId;
            this.errorMessage = null;

            if (sectionId) {
                this.openSections[sectionId] = true;
                if (this.sections[sectionId]) {
                    this.activeSection = this.sections[sectionId];
                }
            }

            if (this.conceptsCache[conceptId]) {
                this.activeConcept = this.conceptsCache[conceptId];
                this.isLoading = false;
                this.enhanceContent();
                return;
            }

            this.isLoading = true;
            this.activeConcept = null;

            try {
                const url = this.conceptUrlTemplate.replace('__ID__', conceptId);
                const response = await fetch(url, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    }
                });

                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }

                const data = await response.json();

                this.conceptsCache[conceptId] = data;
                this.activeConcept = data;
                this.enhanceContent();
            } catch (err) {
                this.errorMessage = 'تعذّر تحميل محتوى الدالة حالياً. حاول مرة أخرى.';
                console.error('Fetch concept failed:', err);
            } finally {
                this.isLoading = false;
            }
        },

        showFunctionsIntro() {
            this.activeView = 'functions';
            this.activeSection = null;
            this.activeConcept = null;
            this.activeConceptId = null;
            this.errorMessage = null;
            this.enhanceContent();
        },

        resetToTech() {
            this.activeView = 'tech';
            this.activeSection = null;
            this.activeConcept = null;
            this.activeConceptId = null;
            this.errorMessage = null;
            this.enhanceContent();
        },
    };
}