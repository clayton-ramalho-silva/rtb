<!DOCTYPE html>

<html lang="pt-BR" style="">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>@yield('title')</title>
    <meta name="description"
        content="A Recicla Tudo Brasil oferece coleta, transporte, triagem e destinação adequada de resíduos industriais recicláveis há mais de 20 anos. Solicite um orçamento." />
    <meta name="robots" content="index, follow" />
    <meta name="theme-color" content="#586400" />
    <link rel="canonical" href="https://rtbsustentavel.com.br/" />
    <!-- TODO: ajustar para o domínio final da RTB -->
    <link rel="icon" href="/favicon.ico" sizes="any" />
    <link rel="icon" href="/favicon.svg" type="image/svg+xml" />
    <link rel="apple-touch-icon" href="/apple-touch-icon.png" />

    <!-- Open Graph -->
    <meta property="og:type" content="website" />
    <meta property="og:locale" content="pt_BR" />
    <meta property="og:site_name" content="Recicla Tudo Brasil" />
    <meta property="og:title" content="RTB - Recicla Tudo Brasil | Gestão de Resíduos e Reciclagem Industrial" />
    <meta property="og:description"
        content="Soluções completas para coleta, transporte, triagem e destinação de resíduos industriais recicláveis, promovendo sustentabilidade e economia circular." />
    <meta property="og:url" content="https://rtbsustentavel.com.br/" />
    <meta property="og:image" content="https://rtbsustentavel.com.br/images/og-cover.jpg" />
    <!-- TODO: gerar uma imagem própria 1200x630 e hospedar no domínio da RTB -->

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="RTB - Recicla Tudo Brasil" />
    <meta name="twitter:description"
        content="Gestão especializada de resíduos industriais e reciclagem, com mais de 20 anos de atuação." />
    <meta name="twitter:image" content="https://rtbsustentavel.com.br/images/og-cover.jpg" />

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <!-- ATENÇÃO: o Tailwind via CDN NÃO é recomendado para produção (compila em runtime,
     sem purge de classes não usadas, sem integridade de subrecurso). Ver observações
     no final da auditoria sobre migrar para um build (Vite + tailwindcss no Laravel). -->
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&amp;family=Montserrat:wght@600;700;900&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-error": "#ffffff",
                        "surface-container-highest": "#e2e2e2",
                        "primary-fixed": "#d7ef46",
                        "surface-container-lowest": "#ffffff",
                        "on-primary-fixed-variant": "#424b00",
                        "on-primary-container": "#505c00",
                        "on-secondary-fixed-variant": "#474746",
                        "error": "#ba1a1a",
                        "outline": "#777963",
                        "on-secondary": "#ffffff",
                        "on-tertiary-fixed-variant": "#394951",
                        "surface-container-low": "#f3f3f3",
                        "inverse-primary": "#bbd228",
                        "secondary-fixed": "#e5e2e1",
                        "on-surface-variant": "#464835",
                        "secondary-container": "#e2dfde",
                        "surface-tint": "#586400",
                        "on-background": "#1a1c1c",
                        "on-error-container": "#93000a",
                        "surface-dim": "#dadada",
                        "surface-container-high": "#e8e8e8",
                        "primary-container": "#c1d82f",
                        "on-secondary-fixed": "#1b1c1c",
                        "tertiary": "#506169",
                        "secondary": "#5f5e5e",
                        "on-primary-fixed": "#191e00",
                        "surface": "#f9f9f9",
                        "primary-fixed-dim": "#bbd228",
                        "on-surface": "#1a1c1c",
                        "outline-variant": "#c7c8af",
                        "on-tertiary": "#ffffff",
                        "on-tertiary-container": "#495961",
                        "on-secondary-container": "#636262",
                        "surface-container": "#eeeeee",
                        "error-container": "#ffdad6",
                        "surface-bright": "#f9f9f9",
                        "tertiary-fixed-dim": "#b8c9d3",
                        "tertiary-container": "#becfd9",
                        "inverse-surface": "#2f3131",
                        "tertiary-fixed": "#d4e5ef",
                        "on-primary": "#ffffff",
                        "inverse-on-surface": "#f1f1f1",
                        "primary": "#586400",
                        "secondary-fixed-dim": "#c8c6c5",
                        "background": "#f9f9f9",
                        "surface-variant": "#e2e2e2",
                        "on-tertiary-fixed": "#0d1e25"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "margin-desktop": "80px",
                        "stack-lg": "32px",
                        "grid-columns": "12",
                        "margin-mobile": "20px",
                        "stack-md": "16px",
                        "gutter": "24px",
                        "section-padding": "120px",
                        "stack-sm": "8px"
                    },
                    "fontFamily": {
                        "display-lg": ["Montserrat"],
                        "body-md": ["Inter"],
                        "headline-lg-mobile": ["Montserrat"],
                        "headline-lg": ["Montserrat"],
                        "body-lg": ["Inter"],
                        "headline-md": ["Montserrat"],
                        "label-md": ["Inter"]
                    },
                    "fontSize": {
                        "display-lg": ["48px", {
                            "lineHeight": "1.1",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }],
                        "body-md": ["16px", {
                            "lineHeight": "1.5",
                            "fontWeight": "400"
                        }],
                        "headline-lg-mobile": ["28px", {
                            "lineHeight": "1.2",
                            "fontWeight": "700"
                        }],
                        "headline-lg": ["40px", {
                            "lineHeight": "1.2",
                            "fontWeight": "800"
                        }],
                        "body-lg": ["18px", {
                            "lineHeight": "1.6",
                            "fontWeight": "400"
                        }],
                        "headline-md": ["24px", {
                            "lineHeight": "1.3",
                            "fontWeight": "600"
                        }],
                        "label-md": ["14px", {
                            "lineHeight": "1.2",
                            "letterSpacing": "0.05em",
                            "fontWeight": "600"
                        }]
                    },
                    "animation": {
                        "fade-in-up": "fadeInUp 0.8s ease-out forwards",
                        "floating": "floating 3s ease-in-out infinite",
                        "slow-pan": "slowPan 20s linear infinite alternate",
                    },
                    "keyframes": {
                        "fadeInUp": {
                            "0%": {
                                opacity: "0",
                                transform: "translateY(20px)"
                            },
                            "100%": {
                                opacity: "1",
                                transform: "translateY(0)"
                            }
                        },
                        "floating": {
                            "0%, 100%": {
                                transform: "translateY(0)"
                            },
                            "50%": {
                                transform: "translateY(-10px)"
                            }
                        },
                        "slowPan": {
                            "0%": {
                                backgroundPosition: "0% 0%"
                            },
                            "100%": {
                                backgroundPosition: "100% 100%"
                            }
                        }
                    }
                }
            }
        }
    </script>

    @stack('css-personalizado')

    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "LocalBusiness",
  "name": "Recicla Tudo Brasil",
  "alternateName": "RTB",
  "description": "Empresa de gestão de resíduos industriais: coleta, transporte, triagem e destinação de materiais recicláveis.",
  "url": "https://rtbsustentavel.com.br/",
  "image": "https://rtbsustentavel.com.br/images/og-cover.jpg",
  "telephone": "",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "",
    "addressLocality": "",
    "addressRegion": "",
    "postalCode": "",
    "addressCountry": "BR"
  }
}
</script>
    <!-- TODO: preencher telephone/address reais da RTB para habilitar rich snippets locais -->
</head>

<body class="bg-background text-on-background font-body-md antialiased overflow-x-hidden">
    <!-- TopNavBar -->
   @include('layout.partials.nav')


    <!-- Main Content -->
    @yield('content')

    <!-- Footer Component -->
    @include('layout.partials.footer')
    <!-- FAB for WhatsApp -->
    <a aria-label="Falar com a RTB pelo WhatsApp"
        class="fixed bottom-8 right-8 bg-[#25D366] text-white p-4 rounded-full shadow-2xl hover:scale-110 transition-transform duration-300 z-50 flex items-center justify-center motion-safe:animate-bounce"
        href="https://wa.me/5571996065332" rel="noopener noreferrer" style="animation-duration: 3s;"
        target="_blank">
        <!-- TODO: substituir 5500000000000 pelo número real da RTB no formato 55DDDNUMERO -->
        <span aria-hidden="true" class="material-symbols-outlined filled text-3xl" data-icon="chat">chat</span>
    </a>


    @stack('js-personalizado')
</body>

</html>
