export default function docViewer(config = {}) {
    return {
        activeView: config.initialConcept ? "concept" : "tech",
        sections: config.sections || {},
        conceptUrlTemplate: config.conceptUrlTemplate || "",
        techUrl: config.techUrl || "",
        techName: config.techName || "",
        conceptsCache: {},
        activeSection: null,
        activeConcept: config.initialConcept || null,
        activeConceptId: config.initialConcept ? config.initialConcept.id : null,
        openSections: {},
        searchQuery: "",
        isLoading: false,
        errorMessage: null,

        init() {
            if (this.activeConcept) {
                this.conceptsCache[this.activeConcept.id] = this.activeConcept;
                const secId = this.activeConcept.section_id;
                if (secId) {
                    this.openSections[secId] = true;
                    if (this.sections[secId]) {
                        this.activeSection = this.sections[secId];
                    }
                }
                if (this.techName) {
                    document.title = `${this.activeConcept.title} | ${this.techName}`;
                }
            } else {
                const firstSection = Object.keys(this.sections)[0];
                if (firstSection) {
                    this.openSections[firstSection] = true;
                }
            }

            this.enhanceContent();
        },

        // --- دوال البحث الفوري ---
        matchesSearch(title) {
            const q = this.searchQuery.trim().toLowerCase();
            if (!q) return true;
            return String(title || "").toLowerCase().includes(q);
        },

        sectionHasMatches(titles = []) {
            const q = this.searchQuery.trim().toLowerCase();
            if (!q) return true;
            return titles.some((t) => String(t || "").toLowerCase().includes(q));
        },

        clearSearch() {
            this.searchQuery = "";
        },

        async copyText(text, btnEl) {
            try {
                await navigator.clipboard.writeText(text);
                if (btnEl) {
                    const original = btnEl.innerHTML;
                    btnEl.innerHTML = "<span>تم النسخ ✓</span>";
                    btnEl.classList.add("copied");
                    setTimeout(() => {
                        btnEl.innerHTML = original;
                        btnEl.classList.remove("copied");
                    }, 2000);
                }
            } catch (err) {
                console.error("Copy failed:", err);
            }
        },

        enhanceContent() {
            this.$nextTick(() => {
                setTimeout(() => {
                    const codeBlocks = document.querySelectorAll('.doc-content pre code, pre code');

                    codeBlocks.forEach((el) => {
                        if (!el.className || !el.className.includes('language-')) {
                            el.classList.add('language-php');
                        }
                        if (typeof window.Prism !== 'undefined') {
                            window.Prism.highlightElement(el);
                        }
                    });

                    document.querySelectorAll('.doc-content pre').forEach((pre) => {
                        if (pre.parentElement && pre.parentElement.classList.contains('code-block-wrapper')) {
                            return;
                        }

                        const codeEl = pre.querySelector('code');
                        let langLabel = 'PHP';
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
                }, 100);
            });
        },

        showSection(sectionId) {
            if (!this.sections[sectionId]) return;

            const isSameSection = this.activeSection && this.activeSection.id === sectionId;
            const isCurrentlyOpen = !!this.openSections[sectionId];

            this.openSections = {};

            if (!(isSameSection && isCurrentlyOpen && this.activeView === "section")) {
                this.openSections[sectionId] = true;
            }

            this.activeSection = this.sections[sectionId];
            this.activeView = "section";
            this.activeConceptId = null;
            this.errorMessage = null;
            this.enhanceContent();
        },

        async showConcept(conceptId, sectionId = null, conceptUrl = null) {
            this.activeView = "concept";
            this.activeConceptId = conceptId;
            this.errorMessage = null;

            if (sectionId) {
                this.openSections[sectionId] = true;
                if (this.sections[sectionId]) {
                    this.activeSection = this.sections[sectionId];
                }
            }

            if (conceptUrl && window.location.href !== conceptUrl) {
                window.history.pushState({ conceptId, sectionId }, "", conceptUrl);
            }

            if (this.conceptsCache[conceptId]) {
                this.activeConcept = this.conceptsCache[conceptId];
                this.isLoading = false;
                if (this.techName) {
                    document.title = `${this.activeConcept.title} | ${this.techName}`;
                }
                this.enhanceContent();
                return;
            }

            this.isLoading = true;
            this.activeConcept = null;

            try {
                const url = this.conceptUrlTemplate.replace("__ID__", conceptId);
                const response = await fetch(url, {
                    headers: {
                        Accept: "application/json",
                        "X-Requested-With": "XMLHttpRequest",
                    },
                });

                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }

                const data = await response.json();

                this.conceptsCache[conceptId] = data;
                this.activeConcept = data;
                this.isLoading = false;
                if (this.techName) {
                    document.title = `${data.title} | ${this.techName}`;
                }
                this.enhanceContent();
            } catch (err) {
                this.errorMessage = "تعذّر تحميل محتوى الدالة حالياً. حاول مرة أخرى.";
                this.isLoading = false;
                console.error("Fetch concept failed:", err);
            }
        },

        showFunctionsIntro() {
            this.activeView = "functions";
            this.activeSection = null;
            this.activeConcept = null;
            this.activeConceptId = null;
            this.errorMessage = null;
            if (this.techUrl && window.location.href !== this.techUrl) {
                window.history.pushState({}, "", this.techUrl);
            }
            if (this.techName) {
                document.title = this.techName;
            }
            this.enhanceContent();
        },

        resetToTech() {
            this.activeView = "tech";
            this.activeSection = null;
            this.activeConcept = null;
            this.activeConceptId = null;
            this.errorMessage = null;
            if (this.techUrl && window.location.href !== this.techUrl) {
                window.history.pushState({}, "", this.techUrl);
            }
            if (this.techName) {
                document.title = this.techName;
            }
            this.enhanceContent();
        },
    };
}