document.documentElement.classList.add("js");
const $ = s => document.querySelector(s);
const assetBase = window.homeAssetBase || '';

const features = [
  ["people-fill","#2fb8e6","Student Management","Admissions, profiles, ID cards and records in one place."],
  ["person-check-fill","#3aa876","Attendance","Mark in seconds and alert parents automatically."],
  ["cash-stack","#edc47c","Fees & Payments","Online collection, receipts and due reminders."],
  ["journal-text","#e5566a","Exams & Results","Marks entry, grade sheets and report cards."],
  ["calendar3","#7c5cf0","Timetable & Classes","Plan periods, rooms and substitutions easily."],
  ["phone-fill","#1fa99a","Parent & Teacher App","Everyone stays connected from their phone."],
  ["chat-dots-fill","#f0956b","SMS & Notifications","Instant notices, alerts and announcements."],
  ["bar-chart-fill","#46566b","Reports & Analytics","Know what's working with live school insights."]
];
const plans = [
  {name:"Only Website", m:999,  y:9990,  pts:["School website & blog","Admission enquiry form","Custom domain","Email support"]},
  {name:"Growth",       m:2999, y:29990, pts:["Up to 1,000 students","Attendance, fees & exams","Parent & teacher app","SMS notifications","Priority support"], pop:true},
  {name:"Enterprise",   m:5999, y:59990, pts:["Unlimited students","Multi-branch management","Advanced analytics & API","Dedicated account manager","On-site training"]}
];
const quotes = [
  ["Rajesh Kumar","Principal","Sunrise Public School","Fee collection that took days now takes minutes, and parents love the app."],
  ["Priya Sharma","Administrator","Green Valley Academy","Attendance, results and notices finally live in one place. Setup was painless."],
  ["Amit Verma","Director","Bright Future School","The reports give us a clear picture every morning. Support is responsive too."]
];
const faqs = [
  ["How long does setup take?","Most schools are live within 24–48 hours. We import your student and staff data and train your team for free."],
  ["Can parents pay fees online?","Yes. Parents can pay from the app or website, and receipts are generated automatically."],
  ["Is our data secure?","Data is encrypted in transit and at rest, with role-based access and daily backups."],
  ["Can I manage multiple branches?","Yes. The Enterprise plan supports multiple branches under one admin console."],
  ["Is there a free trial?","You can book a free demo with a sample school, and we'll help you decide on a plan."]
];

const schoolPartners = [
  {name:"Sunrise", subtitle:"Public School"},
  {name:"Green Valley", subtitle:"Academy"},
  {name:"Bright Future", subtitle:"School"},
  {name:"Crestwood", subtitle:"International"},
  {name:"Lakeview", subtitle:"High School"},
  {name:"Horizon", subtitle:"Academy"}
];
$("#trustLogos").innerHTML = schoolPartners.map((school, i) => `
  <div class="col-6 col-md-4 col-lg-2">
    <div class="trust-card">
      <img class="trust-logo" src="${assetBase}/school-${i + 1}.svg" width="48" height="48" alt="${school.name} ${school.subtitle} logo" data-ph="${school.name} ${school.subtitle}">
      <div class="trust-name">${school.name}</div>
      <div class="trust-subtitle">${school.subtitle}</div>
    </div>
  </div>`).join("");

$("#featureGrid").innerHTML = features.map(f => `
  <div class="col-sm-6 col-lg-3 reveal"><div class="feature-card">
    <div class="f-icon" style="background:${f[1]}"><i class="bi bi-${f[0]}"></i></div><h3>${f[2]}</h3><p>${f[3]}</p></div></div>`).join("");

const rupee = n => "₹" + n.toLocaleString("en-IN");
function renderPricing() {
  const yearly = $("#billing").checked;
  $("#pricingGrid").innerHTML = plans.map(p => `
    <div class="col-md-6 col-lg-4"><div class="price-card ${p.pop ? "featured" : ""}">
      ${p.pop ? '<span class="badge-pop">Most popular</span>' : ""}
      <h3 class="h5">${p.name}</h3>
      <div class="price">${rupee(yearly ? p.y : p.m)}<small> / ${yearly ? "year" : "month"}</small></div>
      <ul>${p.pts.map(t => `<li><i class="bi bi-check-circle-fill"></i>${t}</li>`).join("")}</ul>
      <a href="#demo" class="btn ${p.pop ? "btn-accent" : "btn-primary"}">Get started</a></div></div>`).join("");
}
$("#billing").addEventListener("change", renderPricing);
renderPricing();

$("#quoteGrid").innerHTML = quotes.map((q, i) => `
  <div class="col-md-4 reveal"><div class="quote-card">
    <div class="stars">${'<i class="bi bi-star-fill"></i>'.repeat(5)}</div><p>“${q[3]}”</p>
    <div class="person"><img src="${assetBase}/avatar-${i + 1}.jpg" width="44" height="44" alt="${q[0]}" data-ph="${q[0].split(" ").map(w => w[0]).join("")}">
      <div><b>${q[0]}</b><small>${q[1]}, ${q[2]}</small></div></div></div></div>`).join("");

$("#faqList").innerHTML = faqs.map((f, i) => `
  <div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button ${i ? "collapsed" : ""}" data-bs-toggle="collapse" data-bs-target="#f${i}">${f[0]}</button></h3>
    <div id="f${i}" class="accordion-collapse collapse ${i ? "" : "show"}" data-bs-parent="#faqList"><div class="accordion-body small text-muted">${f[1]}</div></div></div>`).join("");

function placeholder(img) {
  const d = document.createElement("div");
  d.className = "asset-ph " + img.className;
  d.style.aspectRatio = `${img.getAttribute("width") || 4} / ${img.getAttribute("height") || 3}`;
  if (img.closest(".person")) d.style.cssText += ";width:44px;height:44px;border-radius:50%;font-weight:700";
  d.textContent = img.dataset.ph || img.getAttribute("src");
  img.replaceWith(d);
}
document.querySelectorAll("img[data-ph]").forEach(img => {
  img.addEventListener("error", () => placeholder(img), {once: true});
  if (img.complete && img.naturalWidth === 0) placeholder(img);
});

const io = new IntersectionObserver(entries => entries.forEach(e => {
  if (e.isIntersecting) { e.target.classList.add("in"); io.unobserve(e.target); }
}), {threshold: .12});
document.querySelectorAll(".reveal").forEach(el => io.observe(el));

const countIO = new IntersectionObserver(entries => entries.forEach(e => {
  if (!e.isIntersecting) return;
  const el = e.target, end = +el.dataset.count, dec = +el.dataset.dec || 0, t0 = performance.now();
  const step = t => { const p = Math.min((t - t0) / 1400, 1), v = end * (1 - Math.pow(1 - p, 3));
    el.textContent = v.toLocaleString("en-US", {minimumFractionDigits: dec, maximumFractionDigits: dec});
    if (p < 1) requestAnimationFrame(step); };
  requestAnimationFrame(step); countIO.unobserve(el);
}), {threshold: .5});
document.querySelectorAll("[data-count]").forEach(el => countIO.observe(el));

const nav = $("#mainNav");
if (nav) {
  const navBar = nav.closest(".site-nav");
  const navLinks = [...nav.querySelectorAll('a[href^="#"]')];
  const navSections = navLinks.map(link => {
    const target = document.querySelector(link.getAttribute("href"));
    return target ? { link, target } : null;
  }).filter(Boolean);

  const setActiveLink = activeLink => {
    navLinks.forEach(link => {
      const isActive = link === activeLink;
      link.classList.toggle("active", isActive);
      if (isActive) {
        link.setAttribute("aria-current", "page");
      } else {
        link.removeAttribute("aria-current");
      }
    });
  };

  const updateActiveLink = () => {
    const offset = 90;
    let current = navSections[0];
    navSections.forEach(item => {
      if (item.target.getBoundingClientRect().top <= offset) {
        current = item;
      }
    });
    if (current) setActiveLink(current.link);
  };

  const updateStickyState = () => {
    if (navBar) navBar.classList.toggle("is-stuck", scrollY > 8);
  };

  navLinks.forEach(link => link.addEventListener("click", () => setActiveLink(link)));
  addEventListener("scroll", () => {
    updateActiveLink();
    updateStickyState();
  }, {passive: true});
  addEventListener("resize", () => {
    updateActiveLink();
    updateStickyState();
  });
  updateActiveLink();
  updateStickyState();
}

$("#demoForm").addEventListener("submit", e => {
  e.preventDefault();
  const f = e.target;
  if (!f.checkValidity()) { f.classList.add("was-validated"); return; }
  f.classList.remove("was-validated"); f.reset();
  $("#demoOk").classList.remove("d-none");
});
$("#year").textContent = new Date().getFullYear();

const heroForm = $("#heroForm");
if (heroForm) {
  heroForm.addEventListener("submit", e => {
    e.preventDefault();
    const demoEmail = $("#demoForm input[type='email']");
    if (demoEmail) demoEmail.value = $("#heroEmail").value;
    $("#demo").scrollIntoView({behavior: "smooth"});
    setTimeout(() => {
      const first = $("#demoForm input");
      if (first) first.focus({preventScroll: true});
    }, 600);
  });
}
