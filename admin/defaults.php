<?php
// Padrões desta LP (versionado). O que for salvo no painel fica em admin/data/config.php.
$json = <<<'JSON'
{
  "site": {
    "name": "ON Solutions Brasil",
    "url": "https://onsolutionsbrasil.com.br/lp/sistema-web-sob-medida/",
    "lang": "pt-BR",
    "locale": "pt_BR"
  },
  "seo": {
    "title": "Sistema Web Sob Medida para Empresas | ON Solutions Brasil",
    "description": "Sistema web sob medida feito a partir do seu processo real, com controle de acesso, relatórios e integrações. Peça orçamento direto no WhatsApp.",
    "keywords": "sistema web sob medida, desenvolvimento de sistema web, software sob medida, sistema personalizado para empresa, desenvolvimento de software, sistema web personalizado, empresa de desenvolvimento de sistemas",
    "author": "ON Solutions Brasil",
    "robots_index": true,
    "robots_follow": true,
    "max_snippet": true,
    "hreflang": true,
    "legal_robots": "noindex,follow",
    "og_title": "Sistema Web Sob Medida para Empresas | ON Solutions Brasil",
    "og_description": "Sistema web sob medida feito a partir do seu processo real, com controle de acesso, relatórios e integrações. Peça orçamento direto no WhatsApp.",
    "og_image": "og-image.png",
    "og_image_alt": "Sistema web sob medida | ON Solutions Brasil",
    "og_image_wide": true
  },
  "schema": {
    "enabled": true,
    "org_name": "ON Solutions Brasil",
    "org_url": "https://onsolutionsbrasil.com.br/",
    "org_logo": "assets/img/on-logo.png",
    "phone": "+55 11 97224-3329",
    "contact_phone": "+55 11 97224-3329",
    "email": "contato@onsolutionsbrasil.com.br",
    "country": "BR",
    "service_name": "Sistema web sob medida",
    "service_type": "Desenvolvimento de sistemas web",
    "area_served": "Brasil",
    "faq": true
  },
  "contact": {
    "wa_number": "5511972243329",
    "wa_display": "(11) 97224-3329",
    "email": "contato@onsolutionsbrasil.com.br",
    "append_origin": true,
    "display_orig": "(11) 97224-3329",
    "email_orig": "contato@onsolutionsbrasil.com.br"
  },
  "smtp": {
    "port": "587",
    "secure": "tls",
    "from_name": "ON Solutions Brasil",
    "from_email": "contato@onsolutionsbrasil.com.br",
    "reply_to": "contato@onsolutionsbrasil.com.br",
    "notify_to": "contato@onsolutionsbrasil.com.br"
  },
  "sitemap": {
    "enabled": true
  },
  "admin": {
    "user": "admin",
    "hash": "$2y$12$lbEOZfQXKP7woljpjV0JDeDaLkkRtzEBi7G5APvnqpMYKgNEiJATy"
  }
}
JSON;
return json_decode($json, true);
