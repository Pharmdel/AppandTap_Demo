/*
 * Manage Website: the page builder's block editor and image fields, shared by
 * Website Pages (edit page) and SEO Management (Content Writing). The blocks
 * live in a JSON hidden input (blocks_json) that the form posts. User text
 * is only ever set as text or input values, never as HTML.
 */
(function () {
    const TYPES = {
        heading: { label: 'Heading', icon: 'heading' },
        text: { label: 'Text', icon: 'align-left' },
        image: { label: 'Image', icon: 'image' },
        list: { label: 'Bullet list', icon: 'list' },
        faq: { label: 'FAQs', icon: 'help-circle' },
        cta: { label: 'Call to action', icon: 'megaphone' },
        services: { label: 'Services grid', icon: 'layout-grid' },
        branches: { label: 'Branch finder', icon: 'map-pin' },
    };
    const DEFAULTS = {
        heading: () => ({ level: 2, text: '' }),
        text: () => ({ body: '' }),
        image: () => ({ src: '', alt: '', caption: '' }),
        list: () => ({ title: '', items: [''] }),
        faq: () => ({ heading: 'Frequently asked questions', items: [{ question: '', answer: '' }] }),
        cta: () => ({ heading: 'Book an appointment online', text: 'Choose a branch and a time that suits you.', button: 'Book Appointment', link: '' }),
        services: () => ({ heading: 'Our services' }),
        branches: () => ({ heading: 'Our branches' }),
    };
    const MAX_UPLOAD = 1024 * 1024;
    const inputClass = 'w-full rounded-md border border-slate-200 px-3 py-2 text-sm text-slate-700 shadow-sm placeholder:text-slate-400 focus:border-[#0070D5] focus:outline-none focus:ring-2 focus:ring-blue-100';
    const smallBtn = 'inline-flex h-8 w-8 items-center justify-center rounded-md border border-slate-200 text-slate-500 hover:border-[#0070D5] hover:text-[#0070D5] disabled:opacity-30';

    function el(tag, attrs = {}, children = []) {
        const node = document.createElement(tag);
        Object.entries(attrs).forEach(([k, v]) => {
            if (k === 'class') { node.className = v; } else if (k === 'text') { node.textContent = v; } else if (k.startsWith('on')) { node.addEventListener(k.slice(2), v); } else { node.setAttribute(k, v); }
        });
        [].concat(children).filter(Boolean).forEach((c) => node.append(c));
        return node;
    }

    function icon(name, cls = 'h-4 w-4') {
        return el('i', { 'data-lucide': name, class: cls });
    }

    function field(label, input, hint) {
        return el('label', { class: 'block' }, [
            el('span', { class: 'mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500', text: label }),
            input,
            hint ? el('span', { class: 'mt-1 block text-xs text-slate-400', text: hint }) : null,
        ]);
    }

    /* ---------- Image field: upload, site path or https:// URL ---------- */
    function readImage(file, done) {
        if (!file) { return; }
        if (!/^image\/(png|jpe?g|gif|webp)$/.test(file.type)) { alert('Please choose a PNG, JPG, GIF or WebP image.'); return; }
        if (file.size > MAX_UPLOAD) { alert('Please choose an image under 1 MB.'); return; }
        const reader = new FileReader();
        reader.onload = () => done(reader.result);
        reader.readAsDataURL(file);
    }

    function imagePicker(value, onChange) {
        const preview = el('img', { class: 'h-16 w-24 shrink-0 rounded-md border border-slate-200 bg-slate-50 object-cover', alt: '' });
        const url = el('input', { type: 'text', class: inputClass, placeholder: 'Upload, or paste /path or https:// URL' });
        const file = el('input', { type: 'file', accept: 'image/png,image/jpeg,image/gif,image/webp', class: 'hidden' });
        const set = (src, fromUpload) => {
            preview.src = src || '';
            preview.classList.toggle('invisible', !src);
            url.value = fromUpload ? 'Uploaded image' : src;
            url.dataset.src = src;
            onChange(src);
        };
        url.addEventListener('input', () => { url.dataset.src = url.value.trim(); preview.src = url.value.trim(); preview.classList.toggle('invisible', !url.value.trim()); onChange(url.value.trim()); });
        url.addEventListener('focus', () => { if (url.value === 'Uploaded image') { url.select(); } });
        file.addEventListener('change', () => readImage(file.files[0], (data) => set(data, true)));
        set(value || '', (value || '').startsWith('data:'));
        return el('div', { class: 'flex items-center gap-3' }, [
            preview,
            el('div', { class: 'flex-1 space-y-2' }, [
                url,
                el('div', { class: 'flex gap-2' }, [
                    el('button', { type: 'button', class: 'rounded-md border border-[#0070D5] px-3 py-1 text-xs font-semibold text-[#0070D5]', text: 'Upload image', onclick: () => file.click() }),
                    el('button', { type: 'button', class: 'rounded-md border border-slate-200 px-3 py-1 text-xs text-slate-500', text: 'Remove', onclick: () => set('', false) }),
                ]),
            ]),
            file,
        ]);
    }

    // Standalone image fields (hero image, Open Graph image) bound to a hidden input.
    window.initImageFields = function (scope = document) {
        scope.querySelectorAll('[data-image-field]').forEach((holder) => {
            const hidden = holder.querySelector('input[type=hidden]');
            holder.appendChild(imagePicker(hidden.value, (src) => {
                hidden.value = src;
                hidden.dispatchEvent(new Event('input', { bubbles: true }));
            }));
        });
    };

    /* ---------- Markdown toolbar for text blocks ---------- */
    function toolbar(area, onChange) {
        const apply = (before, after = '', linePrefix = false) => {
            const { selectionStart: s, selectionEnd: e, value } = area;
            if (linePrefix) {
                const lineStart = value.lastIndexOf('\n', s - 1) + 1;
                area.value = value.slice(0, lineStart) + before + value.slice(lineStart);
                area.selectionStart = area.selectionEnd = e + before.length;
            } else {
                const chosen = value.slice(s, e) || 'text';
                area.value = value.slice(0, s) + before + chosen + after + value.slice(e);
                area.selectionStart = s + before.length;
                area.selectionEnd = s + before.length + chosen.length;
            }
            area.focus();
            onChange(area.value);
        };
        const tools = [
            ['bold', 'Bold', () => apply('**', '**')],
            ['italic', 'Italic', () => apply('_', '_')],
            ['heading-2', 'Heading 2', () => apply('## ', '', true)],
            ['heading-3', 'Heading 3', () => apply('### ', '', true)],
            ['list', 'Bullet list', () => apply('- ', '', true)],
            ['link', 'Link', () => { const href = prompt('Link to (e.g. /website/services or https://…)', '/website/'); if (href) { apply('[', `](${href})`); } }],
        ];
        return el('div', { class: 'flex flex-wrap gap-1 rounded-t-md border border-b-0 border-slate-200 bg-slate-50 p-1' },
            tools.map(([name, title, fn]) => el('button', { type: 'button', class: 'inline-flex h-8 w-8 items-center justify-center rounded text-slate-600 hover:bg-white hover:text-[#0070D5]', title, 'aria-label': title, onclick: fn }, icon(name))));
    }

    /* ---------- Block editor ---------- */
    window.initBlockEditor = function (root) {
        const hidden = root.querySelector('input[name="blocks_json"]');
        const list = root.querySelector('[data-blocks]');
        let blocks = [];
        try { blocks = JSON.parse(hidden.value || '[]'); } catch (e) { blocks = []; }

        const changed = () => {
            hidden.value = JSON.stringify(blocks);
            hidden.dispatchEvent(new Event('input', { bubbles: true }));
        };

        const bind = (block, key, input, eventName = 'input') => {
            input.value = block[key] ?? '';
            input.addEventListener(eventName, () => { block[key] = input.type === 'number' ? Number(input.value) : input.value; changed(); });
            return input;
        };

        function body(block) {
            switch (block.type) {
                case 'heading': {
                    const level = el('select', { class: inputClass + ' w-28' }, [2, 3, 4].map((l) => el('option', { value: l, text: `H${l}` })));
                    level.value = block.level;
                    level.addEventListener('change', () => { block.level = Number(level.value); changed(); });
                    return el('div', { class: 'flex gap-3' }, [level, bind(block, 'text', el('input', { type: 'text', class: inputClass, placeholder: 'Heading text', maxlength: 200 }))]);
                }
                case 'text': {
                    const area = bind(block, 'body', el('textarea', { rows: 6, class: inputClass + ' rounded-t-none font-mono text-[13px]', placeholder: 'Write here. **bold**, _italic_, ## heading, - list, [link](/website/services)', maxlength: 10000 }));
                    return el('div', {}, [toolbar(area, (v) => { block.body = v; changed(); }), area, el('p', { class: 'mt-1 text-xs text-slate-400', text: 'Formatting uses Markdown. Use the toolbar or type it directly.' })]);
                }
                case 'image': {
                    const alt = bind(block, 'alt', el('input', { type: 'text', class: inputClass, placeholder: 'Describe the image for screen readers and search engines', maxlength: 160 }));
                    const altWarning = el('span', { class: 'mt-1 block text-xs font-medium text-amber-600', text: 'Alt text is missing.' });
                    const syncWarning = () => altWarning.classList.toggle('hidden', alt.value.trim() !== '');
                    alt.addEventListener('input', syncWarning);
                    syncWarning();
                    return el('div', { class: 'space-y-3' }, [
                        imagePicker(block.src, (src) => { block.src = src; changed(); }),
                        el('div', {}, [field('Alt text', alt), altWarning]),
                        field('Caption (optional)', bind(block, 'caption', el('input', { type: 'text', class: inputClass, maxlength: 300 }))),
                    ]);
                }
                case 'list': {
                    const items = el('div', { class: 'space-y-2' });
                    const renderItems = () => {
                        items.replaceChildren(...block.items.map((item, i) => {
                            const input = el('input', { type: 'text', class: inputClass, placeholder: `Item ${i + 1}`, maxlength: 200 });
                            input.value = item;
                            input.addEventListener('input', () => { block.items[i] = input.value; changed(); });
                            return el('div', { class: 'flex gap-2' }, [input, el('button', { type: 'button', class: smallBtn, title: 'Remove item', onclick: () => { block.items.splice(i, 1); renderItems(); changed(); } }, icon('x'))]);
                        }));
                        refreshIcons();
                    };
                    renderItems();
                    return el('div', { class: 'space-y-3' }, [
                        field('List title (optional)', bind(block, 'title', el('input', { type: 'text', class: inputClass, maxlength: 200 }))),
                        items,
                        el('button', { type: 'button', class: 'text-sm font-semibold text-[#0070D5]', text: '+ Add item', onclick: () => { block.items.push(''); renderItems(); changed(); } }),
                    ]);
                }
                case 'faq': {
                    const items = el('div', { class: 'space-y-3' });
                    const renderItems = () => {
                        items.replaceChildren(...block.items.map((item, i) => {
                            const q = el('input', { type: 'text', class: inputClass, placeholder: 'Question', maxlength: 300 });
                            const a = el('textarea', { rows: 2, class: inputClass, placeholder: 'Answer', maxlength: 2000 });
                            q.value = item.question; a.value = item.answer;
                            q.addEventListener('input', () => { item.question = q.value; changed(); });
                            a.addEventListener('input', () => { item.answer = a.value; changed(); });
                            return el('div', { class: 'flex gap-2 rounded-md bg-slate-50 p-3' }, [
                                el('div', { class: 'flex-1 space-y-2' }, [q, a]),
                                el('button', { type: 'button', class: smallBtn, title: 'Remove question', onclick: () => { block.items.splice(i, 1); renderItems(); changed(); } }, icon('x')),
                            ]);
                        }));
                        refreshIcons();
                    };
                    renderItems();
                    return el('div', { class: 'space-y-3' }, [
                        field('Section heading (H2)', bind(block, 'heading', el('input', { type: 'text', class: inputClass, maxlength: 200 }))),
                        items,
                        el('button', { type: 'button', class: 'text-sm font-semibold text-[#0070D5]', text: '+ Add question', onclick: () => { block.items.push({ question: '', answer: '' }); renderItems(); changed(); } }),
                    ]);
                }
                case 'cta':
                    return el('div', { class: 'grid gap-3 md:grid-cols-2' }, [
                        field('Heading', bind(block, 'heading', el('input', { type: 'text', class: inputClass, maxlength: 200 }))),
                        field('Button label', bind(block, 'button', el('input', { type: 'text', class: inputClass, maxlength: 60 }))),
                        field('Text', bind(block, 'text', el('input', { type: 'text', class: inputClass, maxlength: 500 }))),
                        field('Button link', bind(block, 'link', el('input', { type: 'text', class: inputClass, placeholder: 'Empty = booking page' })), 'A /website/… page or https:// address.'),
                    ]);
                case 'services':
                case 'branches':
                    return el('div', { class: 'space-y-2' }, [
                        field('Section heading (H2)', bind(block, 'heading', el('input', { type: 'text', class: inputClass, maxlength: 200 }))),
                        el('p', { class: 'text-xs text-slate-400', text: block.type === 'services' ? 'Lists every published service page automatically.' : 'Shows each branch with its address, phone and opening hours.' }),
                    ]);
                default:
                    return el('p', { class: 'text-sm text-red-500', text: 'Unknown block' });
            }
        }

        function render() {
            list.replaceChildren(...blocks.map((block, i) => {
                const meta = TYPES[block.type] || { label: block.type, icon: 'square' };
                const move = (delta) => { const j = i + delta; [blocks[i], blocks[j]] = [blocks[j], blocks[i]]; render(); changed(); };
                const up = el('button', { type: 'button', class: smallBtn, title: 'Move up', onclick: () => move(-1) }, icon('arrow-up'));
                const down = el('button', { type: 'button', class: smallBtn, title: 'Move down', onclick: () => move(1) }, icon('arrow-down'));
                up.disabled = i === 0;
                down.disabled = i === blocks.length - 1;
                return el('div', { class: 'rounded-xl border border-slate-200 bg-white shadow-sm', 'data-block': i }, [
                    el('div', { class: 'flex items-center justify-between gap-3 border-b border-slate-100 px-4 py-2.5' }, [
                        el('span', { class: 'flex items-center gap-2 text-sm font-semibold text-[#023362]' }, [el('span', { class: 'flex h-7 w-7 items-center justify-center rounded-md bg-[#E6F1FB] text-[#0070D5]' }, icon(meta.icon)), `${i + 1}. ${meta.label}`]),
                        el('div', { class: 'flex gap-1.5' }, [up, down, el('button', { type: 'button', class: smallBtn + ' hover:!border-red-400 hover:!text-red-500', title: 'Delete block', onclick: () => { if (confirm('Delete this block?')) { blocks.splice(i, 1); render(); changed(); } } }, icon('trash-2'))]),
                    ]),
                    el('div', { class: 'p-4' }, body(block)),
                ]);
            }));
            if (!blocks.length) {
                list.append(el('p', { class: 'rounded-xl border-2 border-dashed border-slate-200 p-8 text-center text-sm text-slate-400', text: 'No content blocks yet. Add one below.' }));
            }
            refreshIcons();
        }

        root.querySelectorAll('[data-add-block]').forEach((button) => button.addEventListener('click', () => {
            blocks.push({ type: button.dataset.addBlock, ...DEFAULTS[button.dataset.addBlock]() });
            render();
            changed();
            list.lastElementChild?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }));

        render();
        changed();
    };

    function refreshIcons() {
        if (window.lucide) { lucide.createIcons(); }
    }
})();
