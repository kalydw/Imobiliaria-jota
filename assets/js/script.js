// ==================== DATA ====================
const defaultProperties = [
  {id:1,title:'Apartamento próximo à UCP',type:'Apartamento',faculty:'UCP',price:285000,city:'Plaza City / UCP',neighborhood:'Plaza City / UCP',address:'Região Plaza City',area:320,rooms:4,baths:3,garage:2,lat:-25.2865,lng:-57.6443,featured:true,status:'Ativo',badge:'Destaque',
   img:'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=600&q=80',
   imgs:['https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=800&q=80','https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=800&q=80','https://images.unsplash.com/photo-1560185893-a55cbc8c57e8?w=800&q=80'],
   description:'Apartamento amplo em região estratégica de Ciudad del Este, indicado para estudantes que buscam fácil acesso à UCP, serviços, transporte e rotina prática.',
   features:['Piscina aquecida','Área gourmet completa','Sistema de segurança 24h','Automação residencial','Jardim paisagístico','Churrasqueira','Sala de home theater','Escritório privativo']},
  {id:2,title:'Apartamento moderno perto de faculdades',type:'Apartamento',faculty:'Outras faculdades',price:175000,city:'Próximo às faculdades',neighborhood:'Centro',address:'Centro de Ciudad del Este',area:145,rooms:3,baths:2,garage:2,lat:-25.2920,lng:-57.6190,featured:true,status:'Ativo',badge:'Novo',
   img:'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?w=600&q=80',
   imgs:['https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?w=800&q=80','https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&q=80'],
   description:'Apartamento confortável para estudantes, com boa localização em Ciudad del Este e acesso facilitado a faculdades, serviços e transporte.',
   features:['Vista panorâmica 180°','Varanda gourmet','Academia no condomínio','Piscina no rooftop','Portaria 24h','Gerador de emergência','Ar-condicionado central','Armários planejados']},
  {id:3,title:'Apartamento na Região do Lago',type:'Apartamento',faculty:'Universidad del Este',price:98000,city:'Região do Lago',neighborhood:'Região do Lago',address:'Região do Lago',area:600,rooms:1,baths:1,garage:0,lat:-25.3100,lng:-57.6320,featured:false,status:'Ativo',badge:'',
   img:'https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=600&q=80',
   imgs:['https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=800&q=80'],
   description:'Apartamento em localização procurada por estudantes, com acesso rápido a serviços, mercados, transporte e regiões importantes de Ciudad del Este.',
   features:['Boa localização','Acesso asfaltado','Água e luz disponíveis','Perto de serviços']},
  {id:4,title:'Apartamento amplo para dividir',type:'Apartamento',faculty:'Outras faculdades',price:520000,city:'Região do Lago',neighborhood:'Região do Lago',address:'Região do Lago',area:280,rooms:4,baths:4,garage:3,lat:-25.2750,lng:-57.6380,featured:true,status:'Ativo',badge:'Exclusivo',
   img:'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=600&q=80',
   imgs:['https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=800&q=80','https://images.unsplash.com/photo-1582268611958-ebfd161ef9cf?w=800&q=80'],
   description:'Apartamento amplo em Ciudad del Este, indicado para estudantes que desejam dividir aluguel e morar perto de regiões estratégicas.',
   features:['Terraço privativo 80m²','Vista total da cidade','Cozinha italiana','Master suite com spa','Closet planejado','Piscina privativa','Elevador privativo','Smart home completo']},
  {id:5,title:'Apartamento na Avenida São José',type:'Apartamento',faculty:'UCP',price:95000,city:'Avenida São José',neighborhood:'Avenida São José',address:'Avenida São José',area:85,rooms:1,baths:2,garage:2,lat:-25.2864,lng:-57.6458,featured:false,status:'Ativo',badge:'',
   img:'https://images.unsplash.com/photo-1497366216548-37526070297c?w=600&q=80',
   imgs:['https://images.unsplash.com/photo-1497366216548-37526070297c?w=800&q=80'],
   description:'Apartamento bem localizado para quem precisa morar perto de rotas estratégicas, hospitais, faculdades e serviços essenciais.',
   features:['Edifício AA+','Ar-condicionado central','Internet fibra óptica','Recepção 24h','Estacionamento rotativo','Sala de reunião compartilhada']},
  {id:6,title:'Apartamento para estudantes — Ciudad del Este',type:'Apartamento',faculty:'Outras faculdades',price:198000,city:'Centro',neighborhood:'Centro',address:'Centro de Ciudad del Este',area:240,rooms:3,baths:2,garage:2,lat:-25.2658,lng:-57.4944,featured:false,status:'Ativo',badge:'',
   img:'https://images.unsplash.com/photo-1568605114967-8130f3a36994?w=600&q=80',
   imgs:['https://images.unsplash.com/photo-1568605114967-8130f3a36994?w=800&q=80'],
   description:'Apartamento indicado para estudantes que buscam segurança, boa localização e acesso rápido às principais faculdades de Ciudad del Este.',
   features:['Portaria 24h','Área de lazer','Perto de transporte','Boa localização','Área verde preservada']},
  {id:7,title:'Apartamento compacto para estudante',type:'Apartamento',faculty:'Universidad del Este',price:62000,city:'Próximo às faculdades',neighborhood:'Próximo à Universidad del Este',address:'Região universitária',area:55,rooms:1,baths:1,garage:1,lat:-25.3390,lng:-57.5049,featured:false,status:'Ativo',badge:'',
   img:'https://images.unsplash.com/photo-1484154218962-a197022b5858?w=600&q=80',
   imgs:['https://images.unsplash.com/photo-1484154218962-a197022b5858?w=800&q=80'],
   description:'Apartamento compacto e funcional, ideal para estudantes que buscam aluguel prático próximo à Universidad del Este.',
   features:['Próximo à faculdade','Mobiliado opcional','Condomínio baixo','Ótima localização','Segurança 24h']},
  {id:8,title:'Apartamento próximo à UNINTER',type:'Apartamento',faculty:'UNINTER',price:320000,city:'Próximo às faculdades',neighborhood:'Próximo à UNINTER',address:'Região universitária',area:1200,rooms:2,baths:4,garage:10,lat:-25.3391,lng:-57.5950,featured:false,status:'Ativo',badge:'',
   img:'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?w=600&q=80',
   imgs:['https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?w=800&q=80'],
   description:'Apartamento em região universitária de Ciudad del Este, indicado para quem procura morar perto da UNINTER e de serviços essenciais.',
   features:['Perto da UNINTER','Boa ventilação','Espaço de estudo','Perto de transporte','Internet disponível','Segurança','Boa localização']},
];

const APARTMENTS_STORAGE_KEY='jota_apartments_v1';

function normalizeApartment(p){
  const statusMap={Ativo:'disponível',Vendido:'alugado',Pendente:'reservado'};
  return {
    ...p,
    status:statusMap[p.status]||p.status||'disponível',
    featured:!!p.featured,
    furnished:!!p.furnished,
    imgs:Array.isArray(p.imgs)&&p.imgs.length?p.imgs:(p.img?[p.img]:[]),
    features:Array.isArray(p.features)?p.features:[],
    faculty:p.faculty||'Outras faculdades',
    city:p.city||p.neighborhood||'Centro',
    neighborhood:p.neighborhood||p.city||'Centro',
    rooms:Number(p.rooms)||0,
    baths:Number(p.baths)||0,
    garage:Number(p.garage)||0,
    area:Number(p.area)||0,
    price:Number(p.price)||0,
    lat:Number(p.lat)||-25.5167,
    lng:Number(p.lng)||-54.6167
  };
}

function getApartments(){
  const saved=localStorage.getItem(APARTMENTS_STORAGE_KEY);
  if(saved){
    try{return JSON.parse(saved).map(normalizeApartment)}
    catch(e){localStorage.removeItem(APARTMENTS_STORAGE_KEY)}
  }
  return defaultProperties.map(normalizeApartment);
}

function saveApartments(apartments){
  localStorage.setItem(APARTMENTS_STORAGE_KEY,JSON.stringify(apartments.map(normalizeApartment)));
  properties=getApartments();
}

function createApartment(data){
  const apartments=getApartments();
  const id=apartments.reduce((max,p)=>Math.max(max,Number(p.id)||0),0)+1;
  apartments.push(normalizeApartment({...data,id}));
  saveApartments(apartments);
}

function updateApartment(id,data){
  saveApartments(getApartments().map(p=>Number(p.id)===Number(id)?normalizeApartment({...p,...data,id:Number(id)}):p));
}

function deleteApartment(id){
  saveApartments(getApartments().filter(p=>Number(p.id)!==Number(id)));
}

let properties=getApartments();

const team = [
  {name:'João Carlos Mendes',role:'Diretor Proprietário',img:'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=300&q=80'},
  {name:'Ana Paula Ríos',role:'Consultora de Aluguel',img:'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=300&q=80'},
  {name:'Carlos Ortega',role:'Corretor Sênior',img:'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=300&q=80'},
  {name:'Fernanda Lima',role:'Corretora Especialista',img:'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=300&q=80'},
  {name:'Rafael Benítez',role:'Consultor de Investimentos',img:'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=300&q=80'},
  {name:'Mariana Gomez',role:'Atendimento ao Cliente',img:'https://images.unsplash.com/photo-1580489944761-15a19d654956?w=300&q=80'},
];

const testimonials = [
  {name:'Roberto Silveira',role:'Estudante, Plaza City / UCP',text:'A Jota Imóveis superou todas as minhas expectativas. A equipe foi profissional e me ajudou a encontrar apartamento perto da faculdade em tempo recorde.',stars:5,initials:'RS'},
  {name:'Carla Duarte',role:'Estudante, Região do Lago',text:'Depois de meses procurando o apartamento ideal, a Ana Paula me apresentou exatamente o que eu queria. Atendimento impecável do início ao fim.',stars:5,initials:'CD'},
  {name:'Marcos Pereira',role:'Médico, Avenida São José',text:'O Rafael me orientou muito bem sobre regiões próximas a hospitais e faculdades. Profissionalismo total.',stars:5,initials:'MP'},
  {name:'Lucia Fernández',role:'Professora, Centro',text:'Encontrei um apartamento bem localizado em Ciudad del Este com apoio da Jota Imóveis. Uma experiência incrível do começo ao fim.',stars:5,initials:'LF'},
  {name:'Diego Martínez',role:'Estudante, Próximo às faculdades',text:'A transparência e honestidade da equipe são diferenciais únicos. Me senti seguro em cada etapa do atendimento.',stars:4,initials:'DM'},
  {name:'Patricia Costa',role:'Estudante, Ciudad del Este',text:'Excelente assessoria para encontrar apartamento perto da faculdade. A equipe conhece bem as regiões e ajudou muito na escolha.',stars:5,initials:'PC'},
];

const timeline = [
  {year:'2004',title:'Início da Carreira',desc:'João Carlos começa como corretor autônomo, aprendendo os fundamentos do mercado imobiliário paraguaio.'},
  {year:'2007',title:'Especialização Internacional',desc:'Obtém especialização em Real Estate pela ESADE Business School em Barcelona, ampliando sua visão do mercado global.'},
  {year:'2009',title:'Fundação da Jota Imóveis',desc:'Com 5 anos de experiência e carteira consolidada, funda a Jota Imóveis com 2 colaboradores e 30 imóveis em carteira.'},
  {year:'2013',title:'Foco em Ciudad del Este',desc:'A empresa passa a atender com foco em apartamentos para aluguel em Ciudad del Este, especialmente para estudantes.'},
  {year:'2018',title:'Plataforma Digital',desc:'Lança a versão digital da Jota Imóveis, aproximando estudantes das opções de aluguel em Ciudad del Este.'},
  {year:'2023',title:'Atendimento Especializado',desc:'A equipe consolida o foco em apartamentos para alugar perto de faculdades e regiões estratégicas de Ciudad del Este.'},
  {year:'2024',title:'Presença Nacional Consolidada',desc:'Com mais de 500 imóveis em carteira, 1.200 clientes atendidos e 350 negócios fechados, a Jota Imóveis consolida sua liderança.'},
];

// ==================== STATE ====================
let currentPage='home';
let activeTypeFilter='Todos';
let activeRoomsFilter=0;
let currentPage_catalog=1;
const itemsPerPage=6;
let filteredProps=[];
let map_instance=null;
let contact_map_instance=null;

// ==================== INIT ====================
document.addEventListener('DOMContentLoaded',()=>{
  initPageTransitions();
  initThemeToggle();
  initCatalogFiltersToggle();
  initScrollReveals();
  if(document.getElementById('featured-grid')) renderFeatured();
  if(document.getElementById('team-grid')) renderTeam();
  if(document.getElementById('testimonials-grid')) renderTestimonials();
  if(document.getElementById('timeline-wrap')) renderTimeline();
  if(document.querySelector('.stat-num')) animateStats();
  if(document.getElementById('catalog-grid')){
    applyUrlFilters();
    applyFilters();
    setTimeout(initMap,500);
  }
  if(document.getElementById('catalog-grid-db')) setTimeout(initMap,300);
  if(document.getElementById('detail-map-public')) setTimeout(initPublicDetailMap,300);
  initDetailCarousel();
  if(document.getElementById('contact-map')) setTimeout(initContactMap,500);
  if(document.getElementById('admin-view')){
    document.getElementById('admin-view').style.display='flex';
    renderAdmin(document.body.dataset.adminInitialTab||'dashboard');
  }
  window.addEventListener('scroll',handleScroll);
  setTimeout(()=>{window.scrollY>0&&handleScroll()},100);
});

function initCatalogFiltersToggle(){
  const button=document.querySelector('.catalog-filters-toggle');
  const panel=document.getElementById('catalog-filters-panel');
  if(!button||!panel) return;

  const label=button.querySelector('[data-filters-toggle-label]');
  const media=window.matchMedia('(max-width: 768px)');
  const setOpen=open=>{
    const mobileOpen=media.matches&&open;
    panel.classList.toggle('is-open',mobileOpen);
    button.classList.toggle('is-open',mobileOpen);
    button.setAttribute('aria-expanded',String(mobileOpen));
    if(label) label.textContent=mobileOpen?button.dataset.openLabel:button.dataset.closedLabel;
  };

  button.addEventListener('click',()=>setOpen(!panel.classList.contains('is-open')));
  const handleBreakpoint=()=>setOpen(false);
  if(media.addEventListener) media.addEventListener('change',handleBreakpoint);
  else media.addListener(handleBreakpoint);
  setOpen(false);
}

function initPageTransitions(){
  const publicPages=['home','catalog','regions','contact','detail','about','links'];
  if(!publicPages.includes(document.body.dataset.page)) return;

  const reducedMotion=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const overlay=document.createElement('div');
  overlay.className='page-transition-overlay';
  overlay.setAttribute('aria-hidden','true');
  overlay.innerHTML='<div class="page-transition-loader"><div class="page-transition-monogram"><span>J</span><span>I</span></div><div class="page-transition-progress"></div></div>';
  document.body.appendChild(overlay);

  const resetTransition=()=>{
    document.body.classList.remove('page-is-leaving');
    overlay.classList.remove('is-active');
  };

  if(!reducedMotion){
    document.body.classList.add('page-is-entering');
    requestAnimationFrame(()=>requestAnimationFrame(()=>document.body.classList.remove('page-is-entering')));
  }
  window.addEventListener('pageshow',resetTransition);

  document.addEventListener('click',event=>{
    if(event.defaultPrevented||event.button!==0||event.metaKey||event.ctrlKey||event.shiftKey||event.altKey) return;
    const link=event.target.closest('a[href]');
    if(!link||link.hasAttribute('download')||link.target.toLowerCase()==='_blank') return;

    const rawHref=(link.getAttribute('href')||'').trim();
    if(!rawHref||rawHref.startsWith('#')||/^(mailto:|tel:|javascript:)/i.test(rawHref)) return;

    let destination;
    try{destination=new URL(link.href,window.location.href)}catch(error){return}
    if(destination.origin!==window.location.origin) return;

    const fileName=destination.pathname.split('/').pop().toLowerCase();
    if(['admin.php','login.php','logout.php'].includes(fileName)) return;
    if(destination.pathname===window.location.pathname&&destination.search===window.location.search&&destination.hash) return;
    if(reducedMotion) return;

    event.preventDefault();
    document.body.classList.add('page-is-leaving');
    overlay.classList.add('is-active');
    window.setTimeout(()=>{window.location.href=destination.href},450);
  });
}

function initThemeToggle(){
  const buttons=document.querySelectorAll('[data-theme-toggle]');
  if(!buttons.length) return;
  const storageKey='jota-theme';
  const spanish=document.documentElement.lang.toLowerCase().startsWith('es');
  const systemTheme=window.matchMedia('(prefers-color-scheme: dark)');

  const updateControls=theme=>{
    const dark=theme==='dark';
    buttons.forEach(button=>{
      button.setAttribute('aria-pressed',String(dark));
      button.setAttribute('aria-label',dark?(spanish?'Activar tema claro':'Ativar tema claro'):(spanish?'Activar tema oscuro':'Ativar tema escuro'));
      const icon=button.querySelector('i');
      const label=button.querySelector('span');
      if(icon) icon.className=dark?'fa-solid fa-sun':'fa-solid fa-moon';
      if(label) label.textContent=dark?'Claro':(spanish?'Oscuro':'Escuro');
    });
  };

  const applyTheme=(theme,persist=false)=>{
    document.documentElement.dataset.theme=theme;
    updateControls(theme);
    if(persist){
      try{localStorage.setItem(storageKey,theme)}catch(e){}
    }
  };

  applyTheme(document.documentElement.dataset.theme==='dark'?'dark':'light');
  buttons.forEach(button=>button.addEventListener('click',()=>{
    applyTheme(document.documentElement.dataset.theme==='dark'?'light':'dark',true);
  }));

  const followSystem=event=>{
    try{if(localStorage.getItem(storageKey)) return}catch(e){}
    applyTheme(event.matches?'dark':'light');
  };
  if(systemTheme.addEventListener) systemTheme.addEventListener('change',followSystem);
}

function initScrollReveals(){
  const publicPages=['home','catalog','regions','contact','detail','about'];
  if(!publicPages.includes(document.body.dataset.page)||window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  if(!('IntersectionObserver' in window)) return;
  const groups=[
    {selector:'main .section-tag,main .section-title,main .section-sub',motion:'reveal-up'},
    {selector:'.prop-card,.property-support-card,.faculty-card,.home-benefits-grid article,.about-purpose-grid article,.about-audience-grid span',motion:'reveal-scale'},
    {selector:'.home-help-grid article,.catalog-sidebar-support article',motion:'reveal-scale'},
    {selector:'.home-welcome-points article,.home-regions-callout,.contact-form,.detail-property-panel',motion:'reveal-right'},
    {selector:'.home-guidance-panel,.filters-panel,.contact-info,.detail-top-gallery,.catalog-hero-copy,.about-mission-photo',motion:'reveal-left'},
    {selector:'.catalog-hero-help',motion:'reveal-right'},
    {selector:'.catalog-sort-bar,.catalog-empty,.detail-content-card,.cta-banner .container,.catalog-bottom-cta',motion:'reveal-up'}
  ];
  const elements=[];
  const registered=new Set();
  groups.forEach(group=>{
    document.querySelectorAll(group.selector).forEach((element,index)=>{
      if(registered.has(element)) return;
      registered.add(element);
      element.classList.add('reveal',group.motion);
      element.style.setProperty('--reveal-delay',`${(index%4)*50}ms`);
      elements.push(element);
    });
  });

  const observer=new IntersectionObserver(entries=>{
    entries.forEach(entry=>{
      if(entry.isIntersecting&&entry.intersectionRatio>=.08){
        entry.target.classList.add('is-visible');
      }else if(!entry.isIntersecting){
        entry.target.classList.remove('is-visible');
      }
    });
  },{threshold:[0,.08,.18],rootMargin:'-3% 0px -7%'});

  elements.forEach(element=>observer.observe(element));
}

// ==================== HEADER ====================
function handleScroll(){
  const h=document.getElementById('header');
  if(!h) return;
  if(window.scrollY>20) h.classList.add('scrolled');
  else h.classList.remove('scrolled');
}

function toggleMobile(){
  const m=document.getElementById('mobile-menu');
  if(!m) return;
  m.style.display=m.style.display==='flex'?'none':'flex';
}

// ==================== NAVIGATION ====================
function showPage(page, skipScroll=false){
  const lang=document.documentElement.lang.startsWith('es')?'es':'pt';
  const urls={home:'index.php?lang='+lang,catalog:'catalogo.php?lang='+lang,contact:'contato.php?lang='+lang,admin:'admin.php',regions:'regioes.php?lang='+lang};
  if(!document.getElementById('page-'+page) && !(page==='admin'&&document.getElementById('admin-view'))){
    window.location.href=urls[page]||'index.php';
    return;
  }
  const pages=['home','catalog','contact','admin'];
  pages.forEach(p=>{
    const el=document.getElementById('page-'+p);
    if(el) el.style.display=p===page?'block':'none';
  });
  const detail=document.getElementById('detail-view');
  if(detail) detail.style.display='none';
  const admin=document.getElementById('admin-view');
  if(admin) admin.style.display=page==='admin'?'flex':'none';
  const footer=document.getElementById('site-footer');
  if(footer) footer.style.display=page==='admin'?'none':'block';
  currentPage=page;
  if(!skipScroll) window.scroll({top:0,behavior:'smooth'});
  if(page==='catalog'){
    applyFilters();
    setTimeout(initMap,500);
  }
  if(page==='contact') setTimeout(initContactMap,500);
  if(page==='admin') renderAdmin('dashboard');
}

function scrollTo(id){
  const el=document.getElementById(id);
  if(el) window.scroll({top:el.getBoundingClientRect().top+window.pageYOffset-90,behavior:'smooth'});
}

function goToSearch(){
  if(document.getElementById('search-section')) scrollTo('search-section');
  else window.location.href='index.php#search-section';
}

// ==================== SEARCH TABS ====================
function setTab(el,type){
  document.querySelectorAll('.search-tab').forEach(t=>t.classList.remove('active'));
  el.classList.add('active');
}

// ==================== RENDER FEATURED ====================
function renderFeatured(){
  const grid=document.getElementById('featured-grid');
  const featured=properties.filter(p=>p.featured).slice(0,3);
  grid.innerHTML=featured.map(p=>propCard(p)).join('');
}

// ==================== PROP CARD ====================
function propCard(p){
  const fmt=n=>n>=1000000?'G$ '+(n/1000000).toFixed(1)+'M':'USD '+n.toLocaleString('pt-BR');
  const badge=p.badge?`<span class="badge badge-gold">${p.badge}</span>`:'';
  const typeBadge=`<span class="badge badge-navy">${p.type}</span>`;
  const specs=p.type==='Terreno'?`<div class="prop-spec"><i class="fa-solid fa-ruler-combined"></i>${p.area}m²</div>`:
    `<div class="prop-spec"><i class="fa-solid fa-bed"></i>${p.rooms} Qtos</div>
     <div class="prop-spec"><i class="fa-solid fa-shower"></i>${p.baths} Bans</div>
     <div class="prop-spec"><i class="fa-solid fa-car"></i>${p.garage} Vag</div>
     <div class="prop-spec"><i class="fa-solid fa-ruler-combined"></i>${p.area}m²</div>`;
  return `<div class="prop-card">
    <div class="prop-card-img">
      <img src="${p.img}" alt="${p.title}" loading="lazy" onerror="this.src='https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=600&q=80'">
      <div class="prop-card-badges">${typeBadge}${badge}</div>
      <button class="prop-card-wish" onclick="toggleWish(this)" aria-label="Favoritar"><i class="fa-regular fa-heart"></i></button>
    </div>
    <div class="prop-card-body">
      <div class="prop-card-price">USD ${p.price.toLocaleString('pt-BR')}<span> / aluguel</span></div>
      <div class="prop-card-title">${p.title}</div>
      <div class="prop-card-loc"><i class="fa-solid fa-location-dot"></i>${p.neighborhood}, ${p.city}</div>
      <div class="prop-card-loc"><i class="fa-solid fa-graduation-cap"></i>Próximo à ${p.faculty}</div>
      <div class="prop-card-specs">${specs}</div>
      <div class="prop-card-footer">
        <a class="btn-details" href="#" onclick="openDetail(${p.id});return false">Ver Detalhes</a>
        <a class="btn-wa-small" href="https://wa.me/5581981547659?text=Olá,%20tenho%20interesse%20no%20apartamento:%20${encodeURIComponent(p.title)}" target="_blank" title="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
      </div>
    </div>
  </div>`;
}

function toggleWish(btn){
  btn.classList.toggle('active');
  const icon=btn.querySelector('i');
  if(btn.classList.contains('active')){
    icon.className='fa-solid fa-heart';
    showToast('❤ Adicionado aos favoritos');
  } else {
    icon.className='fa-regular fa-heart';
    showToast('Removido dos favoritos');
  }
}

// ==================== CATALOG ====================
function applyFilters(){
  const city=document.getElementById('f-city')?.value||'';
  const faculty=document.getElementById('f-faculty')?.value||'';
  const priceMin=parseFloat(document.getElementById('f-price-min')?.value)||0;
  const priceMax=parseFloat(document.getElementById('f-price-max')?.value)||Infinity;
  const areaMin=parseFloat(document.getElementById('f-area-min')?.value)||0;
  const areaMax=parseFloat(document.getElementById('f-area-max')?.value)||Infinity;
  const sort=document.getElementById('sort-select')?.value||'default';
  filteredProps=properties.filter(p=>{
    if(city&&p.city!==city) return false;
    if(faculty&&p.faculty!==faculty) return false;
    if(activeTypeFilter!=='Todos'&&p.type!==activeTypeFilter) return false;
    if(activeRoomsFilter>0&&p.rooms<activeRoomsFilter) return false;
    if(p.price<priceMin||p.price>priceMax) return false;
    if(p.area<areaMin||p.area>areaMax) return false;
    return true;
  });
  if(sort==='price-asc') filteredProps.sort((a,b)=>a.price-b.price);
  else if(sort==='price-desc') filteredProps.sort((a,b)=>b.price-a.price);
  else if(sort==='area-desc') filteredProps.sort((a,b)=>b.area-a.area);
  currentPage_catalog=1;
  renderCatalog();
  updateMapMarkers();
}

function renderCatalog(){
  const grid=document.getElementById('catalog-grid');
  const count=document.getElementById('results-count');
  const loadMore=document.getElementById('load-more-wrap');
  if(!grid) return;
  const slice=filteredProps.slice(0,currentPage_catalog*itemsPerPage);
  count.textContent=`${filteredProps.length} apartamento(s) encontrado(s)`;
  grid.innerHTML=slice.map(p=>propCard(p)).join('');
  loadMore.style.display=slice.length<filteredProps.length?'block':'none';
  if(filteredProps.length===0) grid.innerHTML='<div style="grid-column:1/-1;text-align:center;padding:60px 0;color:var(--gray-400)"><i class="fa-solid fa-search" style="font-size:40px;margin-bottom:16px;display:block"></i><p>Nenhum apartamento encontrado com os filtros selecionados.</p><button class="btn btn-outline" style="margin-top:16px" onclick="clearFilters()">Limpar Filtros</button></div>';
}

function loadMore(){
  currentPage_catalog++;
  renderCatalog();
}

function clearFilters(){
  document.getElementById('f-city').value='';
  document.getElementById('f-faculty').value='';
  document.getElementById('f-price-min').value='';
  document.getElementById('f-price-max').value='';
  document.getElementById('f-area-min').value='';
  document.getElementById('f-area-max').value='';
  activeTypeFilter='Todos';
  activeRoomsFilter=0;
  document.querySelectorAll('.chip').forEach(c=>{c.classList.remove('active')});
  document.querySelectorAll('[data-type="Todos"]').forEach(c=>c.classList.add('active'));
  document.querySelectorAll('[data-rooms="0"]').forEach(c=>c.classList.add('active'));
  applyFilters();
}

function filterChip(el,filterKey){
  const group=el.parentElement;
  group.querySelectorAll('.chip').forEach(c=>c.classList.remove('active'));
  el.classList.add('active');
  if(filterKey==='type') activeTypeFilter=el.dataset.type;
  if(filterKey==='rooms') activeRoomsFilter=parseInt(el.dataset.rooms);
  applyFilters();
}

function applyUrlFilters(){
  const params=new URLSearchParams(window.location.search);
  const city=params.get('regiao')||'';
  const faculty=params.get('faculdade_proxima')||'';
  const rooms=params.get('quartos')||'';
  if(city&&document.getElementById('f-city')) document.getElementById('f-city').value=city;
  if(faculty&&document.getElementById('f-faculty')) document.getElementById('f-faculty').value=faculty;
  if(rooms){
    activeRoomsFilter=parseInt(rooms);
    document.querySelectorAll('[data-rooms]').forEach(c=>{c.classList.toggle('active',c.dataset.rooms===rooms)});
  }
}

function performSearch(){
  const params=new URLSearchParams();
  const regiao=document.getElementById('s-regiao')?.value||'';
  const faculdade=document.getElementById('s-faculdade')?.value||'';
  const quartos=document.getElementById('s-quartos')?.value||'';
  const faixaPreco=document.getElementById('s-preco')?.value||'';
  if(regiao) params.set('regiao',regiao);
  if(faculdade) params.set('faculdade_proxima',faculdade);
  if(quartos) params.set('quartos',quartos);
  if(faixaPreco) params.set('faixa_preco',faixaPreco);
  window.location.href='catalogo.php'+(params.toString()?'?'+params.toString():'');
}

// ==================== DETAIL ====================
function initDetailCarousel(){
  document.querySelectorAll('[data-detail-carousel]').forEach(carousel=>{
    const slides=[...carousel.querySelectorAll('[data-carousel-slide]')];
    const thumbs=[...carousel.querySelectorAll('[data-carousel-thumb]')];
    const currentLabel=carousel.querySelector('[data-carousel-current]');
    if(!slides.length) return;

    let current=0;
    const show=index=>{
      current=(index+slides.length)%slides.length;
      slides.forEach((slide,i)=>{
        const active=i===current;
        slide.classList.toggle('active',active);
        slide.setAttribute('aria-hidden',active?'false':'true');
      });
      thumbs.forEach((thumb,i)=>thumb.classList.toggle('active',i===current));
      if(currentLabel) currentLabel.textContent=String(current+1);
    };

    carousel.querySelector('[data-carousel-previous]')?.addEventListener('click',()=>show(current-1));
    carousel.querySelector('[data-carousel-next]')?.addEventListener('click',()=>show(current+1));
    thumbs.forEach((thumb,index)=>thumb.addEventListener('click',()=>show(index)));
    carousel.addEventListener('keydown',event=>{
      if(event.key==='ArrowLeft') show(current-1);
      if(event.key==='ArrowRight') show(current+1);
    });
  });
}

async function shareProperty(button){
  const shareUrl=button?.dataset.shareUrl||window.location.href;
  let copied=false;
  try{
    if(navigator.clipboard&&window.isSecureContext){
      await navigator.clipboard.writeText(shareUrl);
      copied=true;
    }
  }catch(error){}

  if(!copied){
    const temporary=document.createElement('textarea');
    temporary.value=shareUrl;
    temporary.setAttribute('readonly','');
    temporary.style.position='fixed';
    temporary.style.opacity='0';
    document.body.appendChild(temporary);
    temporary.select();
    copied=document.execCommand('copy');
    temporary.remove();
  }

  if(copied){
    const original=button.innerHTML;
    button.innerHTML='<i class="fa-solid fa-check"></i> '+(document.documentElement.lang.startsWith('es')?'Enlace copiado':'Link copiado');
    setTimeout(()=>{button.innerHTML=original},2200);
  }else{
    window.prompt(document.documentElement.lang.startsWith('es')?'Copie el enlace del inmueble:':'Copie o link do imóvel:',shareUrl);
  }
}

function openDetail(id){
  const p=properties.find(x=>x.id===id);
  if(!p) return;
  const detailContent=document.getElementById('detail-content');
  if(!detailContent){window.location.href='catalogo.php';return;}
  const spec=(icon,val,label)=>`<div class="detail-spec"><i class="fa-solid fa-${icon}"></i><div class="detail-spec-text"><strong>${val}</strong><span>${label}</span></div></div>`;
  const specs=p.type==='Terreno'?spec('ruler-combined',p.area+'m²','Área Total'):
    `${spec('bed',p.rooms,'Quartos')}${spec('shower',p.baths,'Banheiros')}${spec('car',p.garage,'Vagas')}${spec('ruler-combined',p.area+'m²','Área Total')}`;
  const features=p.features.map(f=>`<div class="feature-item"><i class="fa-solid fa-check-circle"></i>${f}</div>`).join('');
  const similar=properties.filter(x=>x.id!==p.id&&(x.type===p.type||x.city===p.city)).slice(0,3).map(s=>propCard(s)).join('');
  detailContent.innerHTML=`
    <div class="container">
      <div class="detail-gallery">
        <img src="${p.imgs[0]}" alt="${p.title}">
        ${p.imgs.length>1?`<div class="gallery-right"><img src="${p.imgs[1]||p.imgs[0]}" alt="${p.title}"><img src="${p.imgs[2]||p.imgs[0]}" alt="${p.title}"></div>`:''}
      </div>
      <div class="detail-layout">
        <div class="detail-main">
          <div style="margin-bottom:12px">${p.badge?`<span class="badge badge-gold">${p.badge}</span>`:''} <span class="badge badge-navy">${p.type}</span></div>
          <h1>${p.title}</h1>
          <div class="detail-loc"><i class="fa-solid fa-location-dot"></i>${p.address} — ${p.neighborhood}, ${p.city}</div>
          <div class="detail-specs-bar">${specs}</div>
          <h3 class="detail-section-title">Sobre este Apartamento</h3>
          <div class="detail-desc"><p>${p.description}</p></div>
          <h3 class="detail-section-title">Diferenciais</h3>
          <div class="detail-features">${features}</div>
          <h3 class="detail-section-title">Localização</h3>
          <div id="detail-map" style="height:300px;border-radius:var(--radius-lg);overflow:hidden;border:1px solid var(--gray-200)"></div>
        </div>
        <div>
          <div class="detail-sidebar-price">
            <div class="detail-price">USD ${p.price.toLocaleString('pt-BR')}</div>
            <div class="detail-price-tag">Valor de Aluguel · ${p.area}m²</div>
            <a href="https://wa.me/5581981547659?text=Olá,%20tenho%20interesse%20no%20apartamento:%20${encodeURIComponent(p.title)}" class="btn btn-whatsapp" style="width:100%;justify-content:center;margin-bottom:12px" target="_blank"><i class="fa-brands fa-whatsapp"></i> Falar pelo WhatsApp</a>
            <div class="detail-contact-form">
              <h4>Solicitar Visita</h4>
              <input type="text" placeholder="Seu nome completo">
              <input type="tel" placeholder="Telefone / WhatsApp">
              <input type="email" placeholder="Seu e-mail">
              <textarea placeholder="Mensagem (horário preferido, dúvidas...)"></textarea>
              <button class="btn btn-primary" style="width:100%;justify-content:center" onclick="showToast('Solicitação enviada! Entraremos em contato em breve.')"><i class="fa-solid fa-paper-plane"></i> Enviar Interesse</button>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="similar-section" style="background:var(--white);padding:48px 0">
      <div class="container">
        <h3 class="section-title" style="margin-bottom:28px">Apartamentos Similares</h3>
        <div class="properties-grid">${similar}</div>
      </div>
    </div>`;
  document.getElementById('detail-view').style.display='block';
  document.querySelectorAll('[id^=page-]').forEach(el=>el.style.display='none');
  window.scroll({top:0,behavior:'smooth'});
  setTimeout(()=>{
    const dm=document.getElementById('detail-map');
    if(dm&&typeof L!=='undefined'){
      const dm_map=L.map('detail-map').setView([p.lat,p.lng],15);
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OpenStreetMap'}).addTo(dm_map);
      L.marker([p.lat,p.lng]).addTo(dm_map).bindPopup(`<strong>${p.title}</strong><br>${p.address}`).openPopup();
    }
  },400);
}

function closeDetail(){
  document.getElementById('detail-view').style.display='none';
  showPage('catalog');
}

// ==================== MAP ====================
function initMap(){
  if(map_instance) return;
  const mapEl=document.getElementById('map');
  if(!mapEl||typeof L==='undefined') return;
  map_instance=L.map('map').setView([-25.5167,-54.6167],13);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© <a href="https://www.openstreetmap.org">OpenStreetMap</a>'}).addTo(map_instance);
  updateMapMarkers();
}

function updateMapMarkers(){
  if(!map_instance) return;
  map_instance.eachLayer(l=>{if(l instanceof L.Marker) map_instance.removeLayer(l);});
  const bancoProps=Array.isArray(window.catalogMapProperties)?window.catalogMapProperties:null;
  const props=bancoProps||filteredProps.map(p=>({id:p.id,titulo:p.title,regiao:p.city,preco:p.price,moeda:'USD',latitude:p.lat,longitude:p.lng}));
  const limites=[];
  const mapEscape=value=>String(value??'').replace(/[&<>"']/g,char=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[char]));
  props.filter(p=>Number.isFinite(Number(p.latitude))&&Number.isFinite(Number(p.longitude))).forEach(p=>{
    const coordenadas=[Number(p.latitude),Number(p.longitude)];
    limites.push(coordenadas);
    const preco=`${p.moeda||'USD'} ${Number(p.preco).toLocaleString('pt-BR',{minimumFractionDigits:2,maximumFractionDigits:2})}`;
    const m=L.marker(coordenadas).addTo(map_instance);
    m.bindPopup(`<div style="min-width:180px"><strong style="font-size:13px">${mapEscape(p.titulo)}</strong><br><span style="font-size:12px;color:#888">${mapEscape(p.regiao)}</span><br><strong style="color:#0A1628">${mapEscape(preco)}</strong><br><a href="imovel.php?id=${Number(p.id)}&lang=${document.documentElement.lang.startsWith('es')?'es':'pt'}" style="color:#C9963A;font-size:12px;font-weight:600">Ver detalhes →</a></div>`);
  });
  if(limites.length) map_instance.fitBounds(limites,{padding:[35,35],maxZoom:15});
}

function initPublicDetailMap(){
  const el=document.getElementById('detail-map-public');
  if(!el||typeof L==='undefined') return;
  const lat=Number(el.dataset.lat);
  const lng=Number(el.dataset.lng);
  if(!Number.isFinite(lat)||!Number.isFinite(lng)) return;
  const detailMap=L.map(el).setView([lat,lng],15);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© <a href="https://www.openstreetmap.org">OpenStreetMap</a>'}).addTo(detailMap);
  L.marker([lat,lng]).addTo(detailMap).bindPopup(el.dataset.title||'Imóvel').openPopup();
}

function initContactMap(){
  if(contact_map_instance) return;
  const el=document.getElementById('contact-map');
  if(!el||typeof L==='undefined') return;
  contact_map_instance=L.map('contact-map').setView([-25.2865,-57.6250],14);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OpenStreetMap'}).addTo(contact_map_instance);
  L.marker([-25.2865,-57.6250]).addTo(contact_map_instance).bindPopup('<strong>Jota Imóveis</strong><br>Av. España 1234, Sala 801').openPopup();
}

// ==================== STATS ANIMATION ====================
function animateStats(){
  const observer=new IntersectionObserver(entries=>{
    entries.forEach(entry=>{
      if(entry.isIntersecting){
        const el=entry.target;
        const target=parseInt(el.dataset.target);
        let current=0;
        const step=target/60;
        const timer=setInterval(()=>{
          current=Math.min(current+step,target);
          el.textContent=Math.round(current)+(target>=100?'+':'');
          if(current>=target) clearInterval(timer);
        },16);
        observer.unobserve(el);
      }
    });
  },{threshold:0.5});
  document.querySelectorAll('[data-target]').forEach(el=>observer.observe(el));
}

// ==================== TEAM ====================
function renderTeam(){
  const grid=document.getElementById('team-grid');
  if(!grid) return;
  grid.innerHTML=team.map(t=>`<div class="team-card">
    <img src="${t.img}" alt="${t.name}" loading="lazy">
    <div class="team-body">
      <div class="team-name">${t.name}</div>
      <div class="team-role">${t.role}</div>
      <div class="team-contact">
        <a class="team-social" href="https://wa.me/5581981547659" target="_blank"><i class="fa-brands fa-whatsapp"></i></a>
        <a class="team-social" href="#"><i class="fa-brands fa-instagram"></i></a>
        <a class="team-social" href="#"><i class="fa-solid fa-envelope"></i></a>
      </div>
    </div>
  </div>`).join('');
}

// ==================== TESTIMONIALS ====================
function renderTestimonials(){
  const grid=document.getElementById('testimonials-grid');
  if(!grid) return;
  grid.innerHTML=testimonials.map(t=>`<div class="testimonial-card">
    <div class="t-stars">${'<i class="fa-solid fa-star"></i>'.repeat(t.stars)}</div>
    <p class="t-text">"${t.text}"</p>
    <div class="t-author">
      <div class="t-avatar">${t.initials}</div>
      <div><div class="t-name">${t.name}</div><div class="t-info">${t.role}</div></div>
    </div>
  </div>`).join('');
}

// ==================== TIMELINE ====================
function renderTimeline(){
  const wrap=document.getElementById('timeline-wrap');
  if(!wrap) return;
  wrap.innerHTML=timeline.map((t,i)=>`
    <div style="display:flex;gap:20px;margin-bottom:${i<timeline.length-1?'32px':'0'}">
      <div style="display:flex;flex-direction:column;align-items:center;flex-shrink:0">
        <div style="width:44px;height:44px;border-radius:50%;background:${i===timeline.length-1?'var(--gold)':'var(--navy)'};display:flex;align-items:center;justify-content:center;font-family:var(--font-display);font-size:11px;font-weight:700;color:var(--white);flex-shrink:0">${t.year}</div>
        ${i<timeline.length-1?`<div style="width:2px;flex:1;background:var(--gray-200);margin-top:8px;min-height:32px"></div>`:''}
      </div>
      <div style="padding-top:8px;padding-bottom:${i<timeline.length-1?'24px':'0'}">
        <h4 style="font-family:var(--font-display);font-size:17px;color:var(--navy);margin-bottom:6px">${t.title}</h4>
        <p style="font-size:14px;color:var(--gray-600);line-height:1.6">${t.desc}</p>
      </div>
    </div>`).join('');
}

// ==================== CONTACT ====================
function submitContact(){
  const name=document.getElementById('c-name')?.value.trim();
  if(!name){showToast('Por favor, preencha seu nome.','error');return;}
  showToast('Mensagem enviada! Retornaremos em breve.');
  document.getElementById('c-name').value='';
  document.getElementById('c-phone').value='';
  document.getElementById('c-email').value='';
  document.getElementById('c-msg').value='';
}

// ==================== TOAST ====================
function showToast(msg,type){
  const t=document.getElementById('toast');
  document.getElementById('toast-msg').textContent=msg;
  t.classList.add('show');
  setTimeout(()=>t.classList.remove('show'),3200);
}

// ==================== ADMIN ====================
function adminTab(el,tab){
  document.querySelectorAll('.admin-nav a').forEach(a=>a.classList.remove('active'));
  el.classList.add('active');
  renderAdmin(tab);
}

function apartmentStatusClass(status){
  return status==='alugado'?'status-vendido':status==='reservado'?'status-pendente':'status-ativo';
}

function adminApartmentForm(id){
  const p=id?properties.find(item=>Number(item.id)===Number(id)):null;
  const value=(key, fallback='')=>p?.[key]??fallback;
  return `
    <div class="contact-form" style="margin-bottom:20px">
      <h3>${p?'Editar apartamento':'Cadastrar apartamento'}</h3>
      <input type="hidden" id="a-id" value="${value('id')}">
      <div class="form-row">
        <div class="form-group"><label>Título</label><input id="a-title" value="${value('title')}" placeholder="Apartamento próximo à UCP"></div>
        <div class="form-group"><label>Tipo</label><input id="a-type" value="${value('type','Apartamento')}"></div>
      </div>
      <div class="form-group"><label>Descrição</label><textarea id="a-description">${value('description')}</textarea></div>
      <div class="form-row">
        <div class="form-group"><label>Região</label><input id="a-city" value="${value('city')}" placeholder="Região do Lago"></div>
        <div class="form-group"><label>Faculdade próxima</label><select id="a-faculty">
          ${['UCP','Universidad del Este','UNINTER','Outras faculdades'].map(f=>`<option ${value('faculty','Outras faculdades')===f?'selected':''}>${f}</option>`).join('')}
        </select></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label>Valor do aluguel</label><input id="a-price" type="number" value="${value('price',0)}"></div>
        <div class="form-group"><label>Área</label><input id="a-area" type="number" value="${value('area',0)}"></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label>Quartos</label><input id="a-rooms" type="number" value="${value('rooms',1)}"></div>
        <div class="form-group"><label>Banheiros</label><input id="a-baths" type="number" value="${value('baths',1)}"></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label>Vagas/Garagem</label><input id="a-garage" type="number" value="${value('garage',0)}"></div>
        <div class="form-group"><label>Status</label><select id="a-status">
          ${['disponível','reservado','alugado'].map(s=>`<option ${value('status','disponível')===s?'selected':''}>${s}</option>`).join('')}
        </select></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label>Endereço/Referência</label><input id="a-address" value="${value('address')}"></div>
        <div class="form-group"><label>Mobiliado</label><select id="a-furnished"><option value="false">não</option><option value="true" ${value('furnished')?'selected':''}>sim</option></select></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label>Destaque</label><select id="a-featured"><option value="false">não</option><option value="true" ${value('featured')?'selected':''}>sim</option></select></div>
        <div class="form-group"><label>Badge</label><input id="a-badge" value="${value('badge')}"></div>
      </div>
      <div class="form-row">
        <div class="form-group"><label>Latitude</label><input id="a-lat" type="number" step="any" value="${value('lat',-25.5167)}"></div>
        <div class="form-group"><label>Longitude</label><input id="a-lng" type="number" step="any" value="${value('lng',-54.6167)}"></div>
      </div>
      <div class="form-group"><label>URL da imagem principal</label><input id="a-img" value="${value('img')}"></div>
      <div class="form-group"><label>URLs de imagens extras, separadas por vírgula</label><textarea id="a-imgs">${(value('imgs',[])||[]).join(', ')}</textarea></div>
      <div style="display:flex;gap:10px;flex-wrap:wrap">
        <button class="btn btn-primary" onclick="saveApartmentForm()"><i class="fa-solid fa-save"></i> Salvar</button>
        <button class="btn btn-outline" onclick="renderAdmin('imoveis')">Cancelar</button>
      </div>
    </div>`;
}

function readApartmentForm(){
  const img=document.getElementById('a-img').value.trim();
  const extraImgs=document.getElementById('a-imgs').value.split(',').map(v=>v.trim()).filter(Boolean);
  return normalizeApartment({
    id:Number(document.getElementById('a-id').value)||undefined,
    title:document.getElementById('a-title').value.trim(),
    type:document.getElementById('a-type').value.trim()||'Apartamento',
    description:document.getElementById('a-description').value.trim(),
    city:document.getElementById('a-city').value.trim()||'Centro',
    neighborhood:document.getElementById('a-city').value.trim()||'Centro',
    faculty:document.getElementById('a-faculty').value,
    price:Number(document.getElementById('a-price').value)||0,
    area:Number(document.getElementById('a-area').value)||0,
    rooms:Number(document.getElementById('a-rooms').value)||0,
    baths:Number(document.getElementById('a-baths').value)||0,
    garage:Number(document.getElementById('a-garage').value)||0,
    status:document.getElementById('a-status').value,
    address:document.getElementById('a-address').value.trim(),
    furnished:document.getElementById('a-furnished').value==='true',
    featured:document.getElementById('a-featured').value==='true',
    badge:document.getElementById('a-badge').value.trim(),
    lat:Number(document.getElementById('a-lat').value)||-25.5167,
    lng:Number(document.getElementById('a-lng').value)||-54.6167,
    img:img||'https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?w=600&q=80',
    imgs:[img,...extraImgs].filter(Boolean),
    features:[]
  });
}

function saveApartmentForm(){
  const data=readApartmentForm();
  if(!data.title){showToast('Informe o título do apartamento.','error');return;}
  if(data.id) updateApartment(data.id,data);
  else createApartment(data);
  showToast('Apartamento salvo com sucesso.');
  renderAdmin('imoveis');
}

function removeApartment(id){
  if(!confirm('Excluir este apartamento?')) return;
  deleteApartment(id);
  showToast('Apartamento excluído.');
  renderAdmin('imoveis');
}

function renderAdmin(tab){
  const content=document.getElementById('admin-content');
  if(!content) return;
  properties=getApartments();
  if(tab==='dashboard'){
    const dashboardTemplate=document.getElementById('admin-dashboard-template');
    content.innerHTML=dashboardTemplate?dashboardTemplate.innerHTML:'';
  } else if(tab==='imoveis-db'){
    const imoveisTemplate=document.getElementById('admin-imoveis-template');
    content.innerHTML=imoveisTemplate?imoveisTemplate.innerHTML:'';
  } else if(tab==='imoveis'||tab==='imoveis:new'||tab.startsWith('imoveis:edit:')){
    window.location.href='admin.php?aba=imoveis';
    return;
  } else if(tab==='imoveis-local-desativado'){
    const editId=tab.startsWith('imoveis:edit:')?Number(tab.split(':')[2]):null;
    content.innerHTML=`
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
        <h2 style="font-family:var(--font-display);font-size:22px;color:var(--navy)">Gerenciar Imóveis</h2>
        <button class="btn btn-primary" onclick="renderAdmin('imoveis:new')"><i class="fa-solid fa-plus"></i> Cadastrar Imóvel</button>
      </div>
      ${tab==='imoveis:new'||editId?adminApartmentForm(editId):''}
      <div class="admin-table-wrap">
        <table class="admin-table">
          <thead><tr><th>ID</th><th>Título</th><th>Região</th><th>Faculdade</th><th>Área</th><th>Preço</th><th>Status</th><th>Destaque</th><th>Ações</th></tr></thead>
          <tbody>${properties.map(p=>`<tr>
            <td>#${p.id}</td>
            <td style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap" title="${p.title}">${p.title}</td>
            <td>${p.city}</td><td>${p.faculty}</td><td>${p.area}m²</td>
            <td>USD ${p.price.toLocaleString('pt-BR')}</td>
            <td><span class="status-badge ${apartmentStatusClass(p.status)}">${p.status}</span></td>
            <td>${p.featured?'sim':'não'}</td>
            <td style="display:flex;gap:6px">
              <button class="btn btn-ghost" style="padding:5px 10px;font-size:12px" onclick="renderAdmin('imoveis:edit:${p.id}')"><i class="fa-solid fa-pen"></i></button>
              <button class="btn btn-ghost" style="padding:5px 10px;font-size:12px;color:var(--gold)" onclick="openDetail(${p.id})"><i class="fa-solid fa-eye"></i></button>
              <button class="btn btn-ghost" style="padding:5px 10px;font-size:12px;color:#EF4444" onclick="removeApartment(${p.id})"><i class="fa-solid fa-trash"></i></button>
            </td>
          </tr>`).join('')}</tbody>
        </table>
      </div>`;
  } else if(tab==='corretores'){
    content.innerHTML=`
      <h2 style="font-family:var(--font-display);font-size:22px;color:var(--navy);margin-bottom:20px">Equipe de Corretores</h2>
      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:16px">
        ${team.map(t=>`<div style="background:var(--white);border-radius:var(--radius-md);border:1px solid var(--gray-200);overflow:hidden">
          <img src="${t.img}" alt="${t.name}" style="width:100%;height:140px;object-fit:cover;object-position:top">
          <div style="padding:12px">
            <div style="font-weight:700;font-size:14px;color:var(--navy)">${t.name}</div>
            <div style="font-size:12px;color:var(--gold);font-weight:600;margin:3px 0">${t.role}</div>
            <div style="display:flex;gap:6px;margin-top:10px">
              <button class="btn btn-ghost" style="padding:5px 10px;font-size:11px;flex:1" onclick="showToast('Edição disponível na versão com backend.')"><i class="fa-solid fa-pen"></i> Editar</button>
            </div>
          </div>
        </div>`).join('')}
      </div>`;
  } else if(tab==='clientes'){
    const leads=[
      {name:'Roberto Almeida',email:'roberto@email.com',phone:'+595 21 998-1234',interest:'Apartamento perto da UCP',date:'2024-01-15',status:'Quente'},
      {name:'María López',email:'mlopez@email.com',phone:'+595 21 777-5678',interest:'Apartamento Villa Morra',date:'2024-01-14',status:'Morno'},
      {name:'José Rodas',email:'jrodas@email.com',phone:'+595 21 555-9012',interest:'Apartamento na Região do Lago',date:'2024-01-13',status:'Frio'},
      {name:'Ana Benítez',email:'anabenitez@email.com',phone:'+595 21 444-3456',interest:'Apartamento perto da UNINTER',date:'2024-01-12',status:'Quente'},
    ];
    const colors={Quente:'status-ativo',Morno:'status-pendente',Frio:'status-vendido'};
    content.innerHTML=`
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
        <h2 style="font-family:var(--font-display);font-size:22px;color:var(--navy)">Clientes Interessados</h2>
        <span style="font-size:13px;color:var(--gray-400)">${leads.length} leads ativos</span>
      </div>
      <div class="admin-table-wrap">
        <table class="admin-table">
          <thead><tr><th>Nome</th><th>Contato</th><th>Interesse</th><th>Data</th><th>Status</th><th>Ações</th></tr></thead>
          <tbody>${leads.map(l=>`<tr>
            <td><strong style="font-size:13px">${l.name}</strong></td>
            <td style="font-size:12px">${l.email}<br>${l.phone}</td>
            <td style="font-size:12px;max-width:150px">${l.interest}</td>
            <td style="font-size:12px">${new Date(l.date).toLocaleDateString('pt-BR')}</td>
            <td><span class="status-badge ${colors[l.status]}">${l.status}</span></td>
            <td><a href="https://wa.me/5581981547659" target="_blank" class="btn btn-ghost" style="padding:5px 10px;font-size:12px;color:#25D366"><i class="fa-brands fa-whatsapp"></i></a></td>
          </tr>`).join('')}</tbody>
        </table>
      </div>`;
  } else {
    content.innerHTML=`<div style="text-align:center;padding:60px 0;color:var(--gray-400)">
      <i class="fa-solid fa-wrench" style="font-size:40px;margin-bottom:16px;display:block;color:var(--gold)"></i>
      <h3 style="color:var(--navy);margin-bottom:8px">Seção em Desenvolvimento</h3>
      <p>Esta funcionalidade estará disponível na versão com integração de banco de dados.</p>
    </div>`;
  }
}
