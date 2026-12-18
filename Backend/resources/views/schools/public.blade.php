<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Official website of {{ $school->name }}.">
    <title>{{ $school->name }}</title>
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
<script>
    const school = @json([
        'id' => $school->id,
        'name' => $school->name,
        'phone' => $school->admin_phone,
        'email' => $school->admin_email,
        'config' => $school->website_config,
    ]);

    let cfg = school.config;
    if (!cfg) {
        cfg = SITE.makeDefault('modern_campus', 'ocean', school.name);
        cfg.school.name = school.name;
        cfg.school.phone = school.phone || cfg.school.phone;
        cfg.school.email = school.email || cfg.school.email;
    } else {
        cfg.school = cfg.school || {};
        cfg.school.name = cfg.school.name || school.name;
        cfg.school.phone = cfg.school.phone || school.phone || '';
        cfg.school.email = cfg.school.email || school.email || '';
        cfg.sections = (cfg.sections && cfg.sections.length) ? cfg.sections : SITE.defaultSections(cfg.school.name);
    }

    SITE.render(cfg);
    SITE.wireSite();
</script>
</body>
</html>
