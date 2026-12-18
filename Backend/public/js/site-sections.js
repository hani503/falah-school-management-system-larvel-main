/* ======================================================================
   site-sections.js — shared engine for the school website templates
   Used by:  school-site.html      (the public school website)
             school-templates.html (admin: template gallery)
             site-builder.html     (admin: per-school builder)
   Every section below is an independent module: its own schema (what the
   admin can edit), its own default content and its own render function.
   ====================================================================== */
const SITE = (() => {
  /* ---------- tiny helpers ---------- */
  const esc = s => String(s ?? "").replace(/[&<>"']/g, c => ({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));
  const hl = s => esc(s).replace(/\*(.+?)\*/g, '<span class="hl">$1</span>');      // *word* → highlighted word
  const br = s => esc(s).replace(/\n/g, "<br>");
  const lines = s => String(s ?? "").split("\n").map(x => x.trim()).filter(Boolean);
  const store = {
    get: (k, d) => { try { const v = localStorage.getItem(k); return v === null ? d : JSON.parse(v); } catch { return d; } },
    set: (k, v) => { try { localStorage.setItem(k, JSON.stringify(v)); return true; } catch { return false; } }
  };
  const hex = h => { h = h.replace("#", ""); if (h.length === 3) h = h.split("").map(c => c + c).join(""); return [0, 2, 4].map(i => parseInt(h.slice(i, i + 2), 16)); };
  const mix = (a, b, t) => { const x = hex(a), y = hex(b); return "#" + x.map((v, i) => Math.round(v + (y[i] - v) * t).toString(16).padStart(2, "0")).join(""); };
  const clone = o => JSON.parse(JSON.stringify(o));

  /* ---------- colour palettes (admin can also pick fully custom colours) ---------- */
  const PALETTES = {
    ocean:   {name:"Ocean Blue",     primary:"#2563eb", dark:"#1e3a8a", accent:"#f59e0b", soft:"#eff6ff"},
    emerald: {name:"Emerald Green",  primary:"#059669", dark:"#064e3b", accent:"#f59e0b", soft:"#ecfdf5"},
    royal:   {name:"Royal Purple",   primary:"#7c3aed", dark:"#4c1d95", accent:"#f472b6", soft:"#f5f3ff"},
    sunset:  {name:"Sunset Orange",  primary:"#ea580c", dark:"#9a3412", accent:"#0ea5e9", soft:"#fff7ed"},
    crimson: {name:"Crimson & Gold", primary:"#b91c1c", dark:"#7f1d1d", accent:"#d4a017", soft:"#fef2f2"},
    slate:   {name:"Slate & Gold",   primary:"#46566b", dark:"#2f3b4d", accent:"#edc47c", soft:"#f1f4f8"}
  };

  /* ---------- templates: slug + base layout + default palette ---------- */
  const BASES = {modern:"Modern", classic:"Classic", bold:"Bold (dark)", minimal:"Minimal"};
  const BUILTIN = [
    {slug:"modern_campus",    name:"Modern Campus",    base:"modern",  palette:"ocean",   desc:"Fresh gradient hero, rounded cards and floating stat chips. A great all-rounder for K-12 schools."},
    {slug:"classic_scholar",  name:"Classic Scholar",  base:"classic", palette:"crimson", desc:"Traditional serif typography with a full-width hero image. Formal and trusted — ideal for heritage schools."},
    {slug:"bold_academy",     name:"Bold Academy",     base:"bold",    palette:"emerald", desc:"Dark, high-contrast layout with glowing accents and big type. Stands out for sports and STEM-focused schools."},
    {slug:"minimal_learning", name:"Minimal Learning", base:"minimal", palette:"slate",   desc:"Calm, spacious and light. Lets your photos and content do the talking."}
  ].map(t => ({...t, builtin:true}));
  function templates() {
    const state = store.get("site_templates_state", {}), custom = store.get("site_templates_custom", []);
    return [...BUILTIN, ...custom.map(c => ({...c, custom:true}))].map(t => ({...t, active: state[t.slug] !== false}));
  }
  const tplBy = slug => templates().find(t => t.slug === slug) || BUILTIN[0];
  const setActive = (slug, on) => { const s = store.get("site_templates_state", {}); s[slug] = on; store.set("site_templates_state", s); };
  const addTemplate = t => { const c = store.get("site_templates_custom", []); c.push(t); return store.set("site_templates_custom", c); };
  const removeTemplate = slug => store.set("site_templates_custom", store.get("site_templates_custom", []).filter(t => t.slug !== slug));

  const SCHOOLS = [[1,"YUG INTERNATIONAL SCHOOL"],[618,"SRI VANI HIGH SCHOOL"],[346,"MONTESSORI SCHOOL & Jr. COLLEGE"],[172,"SUDHAKAR"],[469,"DPS Ismailabad"],[470,"UV International School"],[429,"General Raj School"]];
  const schoolName = id => (SCHOOLS.find(s => String(s[0]) === String(id)) || [0, "Sunrise International School"])[1];

  /* ---------- section catalogue ---------- */
  const META = {
    hero:         {label:"Hero",           icon:"stars"},
    about:        {label:"About",          icon:"info-circle",    nav:"About"},
    stats:        {label:"Stats band",     icon:"bar-chart"},
    programs:     {label:"Programs",       icon:"mortarboard",    nav:"Programs"},
    facilities:   {label:"Facilities",     icon:"building",       nav:"Facilities"},
    events:       {label:"Events",         icon:"calendar-event", nav:"Events"},
    gallery:      {label:"Gallery",        icon:"images",         nav:"Gallery"},
    testimonials: {label:"Testimonials",   icon:"chat-quote",     nav:"Reviews"},
    admissions:   {label:"Admissions CTA", icon:"megaphone",      nav:"Admissions"},
    contact:      {label:"Contact",        icon:"geo-alt",        nav:"Contact"}
  };
  const ICONS = ["book","beaker","laptop","palette","trophy","cpu","music-note-beamed","globe2","calculator","heart-pulse","people","tree","journal-bookmark","camera","lightbulb","bus-front"];

  /* field builders for the admin editor */
  const T = (k, l, h) => ({k, t:"text", l, h}), A = (k, l, h, rows) => ({k, t:"textarea", l, h, rows}), I = (k, l, h) => ({k, t:"image", l, h});
  const L = (k, l, item, fields, blank) => ({k, t:"list", l, item, fields, blank});
  const SCHEMA = {
    hero:  [T("eyebrow","Small label"), T("title","Headline","Wrap a word in *stars* to highlight it"), A("subtitle","Sub-headline"), T("btn1","Primary button"), T("btn2","Secondary button"), T("chip1","Floating badge 1"), T("chip2","Floating badge 2"), I("image","Hero image","Best at 1600×1200 or larger")],
    about: [T("tag","Small label"), T("title","Heading"), A("text","Text",null,5), A("points","Highlights","One per line",4), I("image","Image")],
    stats: [L("items","Numbers","Stat",[T("value","Value"), T("label","Label")], {value:"100", label:"New stat"})],
    programs:   [T("tag","Small label"), T("title","Heading"), A("subtitle","Intro"), L("items","Programs","Program",[{k:"icon",t:"icon",l:"Icon"}, T("title","Title"), A("text","Description")], {icon:"book", title:"New program", text:"Describe this program."})],
    facilities: [T("tag","Small label"), T("title","Heading"), A("subtitle","Intro"), L("items","Facilities","Facility",[T("title","Title"), A("text","Description"), I("image","Photo")], {title:"New facility", text:"", image:""})],
    events:     [T("tag","Small label"), T("title","Heading"), A("subtitle","Intro"), L("items","Events","Event",[T("date","Date","e.g. 15 Jan"), T("title","Title"), A("text","Details")], {date:"01 Jan", title:"New event", text:""})],
    gallery:    [T("tag","Small label"), T("title","Heading"), A("subtitle","Intro"), L("images","Photos","Photo",[I("image","Photo"), T("caption","Caption")], {image:"", caption:""})],
    testimonials: [T("tag","Small label"), T("title","Heading"), L("items","Reviews","Review",[T("name","Name"), T("role","Role"), A("text","Quote"), I("photo","Photo")], {name:"Parent name", role:"Parent", text:"", photo:""})],
    admissions: [T("title","Heading"), A("text","Text"), T("btn","Button text"), I("image","Background image")],
    contact:    [T("tag","Small label"), T("title","Heading"), A("text","Text"), T("hours","Office hours")]
  };

  function defaultSections(name) {
    const D = {
      hero: {eyebrow:"Admissions open 2026–27", title:"Where *curious minds* grow into confident leaders", subtitle:`${name} blends academic excellence with creativity, character and care — so every child can thrive.`, btn1:"Apply for admission", btn2:"Book a campus tour", chip1:"1,200+ happy students", chip2:"35 years of excellence", image:""},
      about: {tag:"About us", title:"A school that feels like a second home", text:"We believe every child is unique. Our experienced teachers, small classes and activity-rich campus help students discover their strengths and grow with confidence.", points:"Experienced, caring teachers\nSmall class sizes\nModern labs, library and sports facilities\nStrong focus on values and life skills", image:""},
      stats: {items:[{value:"1,200+",label:"Students"},{value:"85",label:"Expert teachers"},{value:"35",label:"Years of excellence"},{value:"98%",label:"Board results"}]},
      programs: {tag:"Academics", title:"Programs designed for every stage", subtitle:"From the first day of school to the final board exam, we support every learner.", items:[
        {icon:"book", title:"Primary School", text:"Grades 1–5. Joyful, activity-based learning that builds strong foundations."},
        {icon:"beaker", title:"Middle School", text:"Grades 6–8. Hands-on science, maths and languages with project work."},
        {icon:"laptop", title:"Senior Secondary", text:"Grades 9–12. Focused guidance for board exams and competitive tests."},
        {icon:"palette", title:"Arts & Culture", text:"Music, dance, drama and visual arts to nurture creativity."},
        {icon:"trophy", title:"Sports", text:"Coaching in cricket, football, athletics, swimming and more."},
        {icon:"cpu", title:"Robotics & Coding", text:"Future-ready skills through our innovation lab and coding club."}]},
      facilities: {tag:"Campus", title:"Facilities that inspire learning", subtitle:"A safe, modern campus designed around students.", items:[
        {title:"Science & Computer Labs", text:"Well-equipped labs for practical learning.", image:""},
        {title:"Library & Reading Hub", text:"Thousands of books in a calm, bright space.", image:""},
        {title:"Sports Complex", text:"Playgrounds, courts and a swimming pool.", image:""}]},
      events: {tag:"What's happening", title:"Upcoming events", subtitle:"", items:[
        {date:"15 Jan", title:"Annual Sports Day", text:"A day of races, team games and prizes."},
        {date:"26 Jan", title:"Republic Day Celebration", text:"Flag hoisting and cultural programme."},
        {date:"10 Feb", title:"Science Exhibition", text:"Student projects and live demos."},
        {date:"05 Mar", title:"Parent–Teacher Meeting", text:"Review progress with class teachers."}]},
      gallery: {tag:"Gallery", title:"Life at our school", subtitle:"A glimpse of classrooms, events and everyday moments.", images:[
        {image:"",caption:"Morning assembly"},{image:"",caption:"Science fair"},{image:"",caption:"Annual day"},{image:"",caption:"Sports meet"},{image:"",caption:"Art class"},{image:"",caption:"Library time"}]},
      testimonials: {tag:"Reviews", title:"What parents say", items:[
        {name:"Anita Sharma", role:"Parent, Class 6", text:"The teachers genuinely care. My daughter looks forward to school every single day.", photo:""},
        {name:"Rajesh Kumar", role:"Parent, Class 9", text:"Excellent academics along with sports and arts. We are very happy with the progress.", photo:""},
        {name:"Priya Nair", role:"Alumna, Batch 2020", text:"This school gave me the confidence and foundation to pursue my dreams.", photo:""}]},
      admissions: {title:"Admissions are open for 2026–27", text:"Limited seats available. Apply online in minutes or visit our campus for a guided tour.", btn:"Start your application", image:""},
      contact: {tag:"Contact", title:"Visit us or get in touch", text:"Have a question? Send us a message and our admissions team will reply within one working day.", hours:"Mon–Sat, 8:00 AM – 4:00 PM"}
    };
    return Object.keys(META).map(type => ({id:type, type, visible:true, data:clone(D[type])}));
  }
  function makeDefault(slug, palette, name) {
    const t = tplBy(slug);
    return {v:1, template:t.slug, palette: palette || t.palette, colors:null, published:false,
      school:{name:name || "Sunrise International School", tagline:"Inspiring minds. Building futures.", logo:"", phone:"+91 98765 43210", email:"info@school.edu", address:"12 Education Road, Your City, State 000000", footer:""},
      sections: defaultSections(name || "Our school")};
  }
  const key = id => "site_config_" + id;
  const load = id => store.get(key(id), null);
  const save = (id, cfg) => store.set(key(id), cfg);

  /* ---------- section renderers (return inner HTML; each is fully independent) ---------- */
  const img = (src, cls, alt) => src ? `<img class="${cls}" src="${esc(src)}" alt="${esc(alt || "")}">` : `<div class="img-ph ${cls}"><i class="bi bi-image"></i></div>`;
  const has = (c, id) => c.sections.some(s => s.id === id && s.visible);
  const A_ = (c, id) => has(c, id) ? "#sec-" + id : "#";
  const head = d => `<div class="sec-head">${d.tag ? `<span class="tag">${esc(d.tag)}</span>` : ""}<h2>${hl(d.title)}</h2>${d.subtitle ? `<p>${br(d.subtitle)}</p>` : ""}</div>`;
  const R = {
    hero: (d, c) => `<div class="wrap hero-grid"><div class="hero-copy">${d.eyebrow ? `<span class="eyebrow">${esc(d.eyebrow)}</span>` : ""}<h1>${hl(d.title)}</h1><p>${br(d.subtitle)}</p>
      <div class="btns">${d.btn1 ? `<a class="btn-p" href="${A_(c, "admissions")}">${esc(d.btn1)} <i class="bi bi-arrow-right"></i></a>` : ""}${d.btn2 ? `<a class="btn-s" href="${A_(c, "contact")}">${esc(d.btn2)}</a>` : ""}</div></div>
      <div class="hero-media">${img(d.image, "hero-img", "Campus")}${d.chip1 ? `<div class="chip chip-a"><i class="bi bi-people-fill"></i><span>${esc(d.chip1)}</span></div>` : ""}${d.chip2 ? `<div class="chip chip-b"><i class="bi bi-award-fill"></i><span>${esc(d.chip2)}</span></div>` : ""}</div></div>`,
    about: d => `<div class="wrap two-col"><div>${img(d.image, "about-img", "About")}</div><div class="col-text">${d.tag ? `<span class="tag">${esc(d.tag)}</span>` : ""}<h2>${hl(d.title)}</h2><p>${br(d.text)}</p>
      <ul class="points">${lines(d.points).map(p => `<li><i class="bi bi-check-circle-fill"></i><span>${esc(p)}</span></li>`).join("")}</ul></div></div>`,
    stats: d => `<div class="wrap stats-grid">${(d.items || []).map(i => `<div class="stat"><b>${esc(i.value)}</b><span>${esc(i.label)}</span></div>`).join("")}</div>`,
    programs: d => `<div class="wrap">${head(d)}<div class="cards3">${(d.items || []).map(i => `<article class="card"><div class="ic"><i class="bi bi-${esc(i.icon)}"></i></div><h3>${esc(i.title)}</h3><p>${br(i.text)}</p></article>`).join("")}</div></div>`,
    facilities: d => `<div class="wrap">${head(d)}<div class="cards3">${(d.items || []).map(i => `<article class="card fac">${img(i.image, "fac-img", i.title)}<div class="body"><h3>${esc(i.title)}</h3><p>${br(i.text)}</p></div></article>`).join("")}</div></div>`,
    events: d => `<div class="wrap">${head(d)}<div class="events">${(d.items || []).map(i => { const p = String(i.date).trim().split(/\s+/);
      return `<article class="ev"><div class="date"><b>${esc(p[0])}</b><small>${esc(p.slice(1).join(" "))}</small></div><div><h3>${esc(i.title)}</h3><p>${br(i.text)}</p></div></article>`; }).join("")}</div></div>`,
    gallery: d => `<div class="wrap">${head(d)}<div class="gal">${(d.images || []).map(i => `<figure>${img(i.image, "gal-img", i.caption)}${i.caption ? `<figcaption>${esc(i.caption)}</figcaption>` : ""}</figure>`).join("")}</div></div>`,
    testimonials: d => `<div class="wrap">${head(d)}<div class="cards3">${(d.items || []).map(i => `<article class="card quote"><i class="bi bi-quote q"></i><p>${br(i.text)}</p>
      <div class="person">${i.photo ? `<img src="${esc(i.photo)}" alt="${esc(i.name)}">` : `<span class="av">${esc((i.name || "?").trim().charAt(0).toUpperCase())}</span>`}<div><b>${esc(i.name)}</b><small>${esc(i.role)}</small></div></div></article>`).join("")}</div></div>`,
    admissions: (d, c) => `<div class="wrap"><div class="adm">${d.image ? `<div class="adm-bg" style="background-image:url('${esc(d.image)}')"></div>` : ""}<h2>${hl(d.title)}</h2><p>${br(d.text)}</p><a class="btn-p" href="${A_(c, "contact")}">${esc(d.btn)} <i class="bi bi-arrow-right"></i></a></div></div>`,
    contact: (d, c) => `<div class="wrap contact"><div class="col-text">${d.tag ? `<span class="tag">${esc(d.tag)}</span>` : ""}<h2>${hl(d.title)}</h2><p>${br(d.text)}</p>
      <ul class="contact-list"><li><i class="bi bi-geo-alt-fill"></i><span>${br(c.school.address)}</span></li><li><i class="bi bi-telephone-fill"></i><span>${esc(c.school.phone)}</span></li><li><i class="bi bi-envelope-fill"></i><span>${esc(c.school.email)}</span></li>${d.hours ? `<li><i class="bi bi-clock-fill"></i><span>${esc(d.hours)}</span></li>` : ""}</ul></div>
      <form class="contact-form" data-form><input name="n" placeholder="Your name" required><input name="e" type="email" placeholder="Email address" required><textarea name="m" rows="4" placeholder="How can we help?" required></textarea><button class="btn-p" type="submit">Send message</button><div class="form-ok" hidden><i class="bi bi-check-circle-fill"></i> Thanks! We'll get back to you shortly.</div></form></div>`
  };
  const navItems = c => c.sections.filter(s => s.visible && META[s.type].nav).map(s => ({id:s.id, label:META[s.type].nav}));
  const navHtml = c => `<header class="site-nav"><div class="wrap nav-in"><a class="brand" href="#">${c.school.logo ? `<img src="${esc(c.school.logo)}" alt="">` : `<span class="brand-mark"><i class="bi bi-mortarboard-fill"></i></span>`}<span>${esc(c.school.name)}</span></a>
    <nav class="nav-links">${navItems(c).map(n => `<a href="#sec-${n.id}">${n.label}</a>`).join("")}</nav><a class="btn-p nav-cta" href="${A_(c, "admissions")}">Apply Now</a><button class="nav-toggle" aria-label="Menu"><i class="bi bi-list"></i></button></div></header>`;
  const footHtml = c => `<footer class="site-foot"><div class="wrap foot-grid"><div><div class="brand">${c.school.logo ? `<img src="${esc(c.school.logo)}" alt="">` : `<span class="brand-mark"><i class="bi bi-mortarboard-fill"></i></span>`}<span>${esc(c.school.name)}</span></div><p>${esc(c.school.tagline)}</p></div>
    <div><h4>Explore</h4>${navItems(c).map(n => `<a href="#sec-${n.id}">${n.label}</a>`).join("")}</div>
    <div><h4>Contact</h4><span>${br(c.school.address)}</span><span>${esc(c.school.phone)}</span><span>${esc(c.school.email)}</span></div></div>
    <div class="wrap foot-bottom">${esc(c.school.footer || `© ${new Date().getFullYear()} ${c.school.name}. All rights reserved.`)}</div></footer>`;

  /* ---------- theme + render ---------- */
  function applyTheme(c) {
    const b = document.body, base = tplBy(c.template).base, p = PALETTES[c.palette] || PALETTES.ocean;
    Object.keys(BASES).forEach(k => b.classList.remove("tpl-" + k)); b.classList.add("site", "tpl-" + base);
    let primary = p.primary, dark = p.dark, accent = p.accent, soft = p.soft;
    if (c.colors && c.colors.primary) { primary = c.colors.primary; dark = mix(primary, "#000000", .4); soft = mix(primary, "#ffffff", .92); accent = c.colors.accent || accent; }
    [["--p-primary", primary], ["--p-dark", dark], ["--p-accent", accent], ["--p-soft", soft]].forEach(([k, v]) => b.style.setProperty(k, v));
    document.title = c.school.name;
  }
  function render(c) {
    applyTheme(c);
    const nav = document.getElementById("nav"), main = document.getElementById("main"), foot = document.getElementById("foot");
    const nh = navHtml(c), fh = footHtml(c);
    if (nav._h !== nh) { nav.innerHTML = nh; nav._h = nh; }
    if (foot._h !== fh) { foot.innerHTML = fh; foot._h = fh; }
    const cache = main._c || (main._c = {}), els = [];
    c.sections.filter(s => s.visible).forEach(s => {                       // only changed sections are re-drawn
      const html = R[s.type](s.data, c);
      let el = cache[s.id];
      if (!el) { el = cache[s.id] = document.createElement("section"); el.id = "sec-" + s.id; el.className = "sec sec-" + s.type; el.dataset.sec = s.id; }
      if (el._h !== html) { el.innerHTML = html; el._h = html; }
      els.push(el);
    });
    main.replaceChildren(...els);
  }
  function wireSite() {                                                     // one-time listeners for the public page
    document.addEventListener("click", e => {
      const t = e.target.closest(".nav-toggle"); if (t) document.querySelector(".nav-links").classList.toggle("open");
      if (e.target.closest(".nav-links a")) document.querySelector(".nav-links").classList.remove("open");
    });
    document.addEventListener("submit", e => {
      const f = e.target.closest("[data-form]"); if (!f) return; e.preventDefault();
      f.querySelector(".form-ok").hidden = false; f.reset();                // TODO: POST the enquiry to your backend / CRM
    });
  }
  const sectionHtml = (c, s) => R[s.type](s.data, c);                       // exposed for tests

  return {PALETTES, BASES, BUILTIN, META, SCHEMA, ICONS, SCHOOLS, esc, store, templates, tplBy, setActive, addTemplate, removeTemplate, schoolName,
          defaultSections, makeDefault, load, save, render, wireSite, mix, clone, sectionHtml, navHtml, footHtml};
})();
