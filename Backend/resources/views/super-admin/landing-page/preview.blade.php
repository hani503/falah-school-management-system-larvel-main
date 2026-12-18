<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $school?->name ? $school->name . ' Website' : 'School Website Preview' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/site-templates.css') }}" rel="stylesheet">
</head>
<body class="site">
<div id="nav"></div>
<main id="main"></main>
<div id="foot"></div>

<script src="{{ asset('js/site-sections.js') }}"></script>
@php
    $payload = [
        'school' => $school ? [
            'id' => $school->id,
            'name' => $school->name,
            'phone' => $school->admin_phone,
            'email' => $school->admin_email,
        ] : null,
        'config' => $config,
        'template' => $template,
        'palette' => $palette,
        'builder' => $builder,
        'preview' => $preview,
    ];
@endphp
<script>
    const payload = @json($payload);

    const q = new URLSearchParams(location.search);
    const builder = payload.builder || q.get('builder') === '1';
    const schoolName = payload.school?.name || q.get('name') || 'Sunrise International School';
    const template = q.get('template') || payload.template || 'modern_campus';
    const palette = q.get('palette') || payload.palette || 'ocean';

    let cfg = (payload.preview || !payload.config)
        ? SITE.makeDefault(template, palette, schoolName)
        : payload.config;

    if (!payload.preview && payload.config) {
        cfg.school = cfg.school || {};
        cfg.school.name = cfg.school.name || schoolName;
        cfg.school.phone = cfg.school.phone || payload.school?.phone || '';
        cfg.school.email = cfg.school.email || payload.school?.email || '';
        cfg.sections = (cfg.sections && cfg.sections.length) ? cfg.sections : SITE.defaultSections(cfg.school.name);
    } else {
        cfg.school.name = schoolName;
        cfg.school.phone = payload.school?.phone || cfg.school.phone;
        cfg.school.email = payload.school?.email || cfg.school.email;
    }

    if (builder) {
        document.body.classList.add('builder-on');
    }

    SITE.render(cfg);
    SITE.wireSite();

    if (builder) {
        const mark = (sid) => {
            document.querySelectorAll('.builder-sel').forEach((e) => e.classList.remove('builder-sel'));
            const el = document.getElementById('sec-' + sid);
            if (el) {
                el.classList.add('builder-sel');
            }
        };

        window.addEventListener('message', (e) => {
            const m = e.data || {};
            if (m.type === 'site-config') {
                const y = scrollY;
                cfg = m.config;
                SITE.render(cfg);
                scrollTo(0, y);
                if (m.select) {
                    mark(m.select);
                }
            }
            if (m.type === 'scroll') {
                const el = document.getElementById('sec-' + m.id);
                if (el) {
                    el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    mark(m.id);
                }
            }
        });

        document.addEventListener('click', (e) => {
            const s = e.target.closest('[data-sec]');
            if (s) {
                parent.postMessage({ type: 'pick', id: s.dataset.sec }, '*');
            }
        }, true);
    }
</script>
</body>
</html>
