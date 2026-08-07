@extends('layout.app')

@section('title', 'Nossa História e Compromisso com a Sustentabilidade | Sobre a RTB')

@section('content')
    <!-- Hero Section -->
    <header class="relative pt-[80px] min-h-[70vh] flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 w-full h-full bg-inverse-surface z-0">
            <div class="absolute inset-0 bg-cover bg-center opacity-40 mix-blend-overlay"
                 style="background-image: url('{{  asset('images/baner2.jpg') }}');"
                 role="img"
                 aria-label="Modern industrial facility interior showing high-tech sorting equipment and clean lines, emphasizing efficiency and environmental stewardship.">
            </div>
        </div>
        <div class="relative z-10 w-full max-w-[1440px] px-margin-mobile md:px-margin-desktop text-center">
            <h1 class="font-display-lg text-display-lg md:text-[64px] text-on-primary mb-stack-md text-white">
                Transformando Resíduos<br/>em Oportunidades.
            </h1>
            <p class="font-body-lg text-body-lg text-secondary-fixed max-w-3xl mx-auto">
                Liderança em gestão de resíduos industriais e economia circular.
            </p>
        </div>
    </header>

    <!-- Nossa História Section -->
    <section class="py-section-padding px-margin-mobile md:px-margin-desktop bg-surface-container-low max-w-[1440px] mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-margin-desktop items-center">
            <div class="animate-on-scroll">
                <h2 class="font-headline-lg text-headline-lg text-on-surface mb-stack-lg border-l-4 border-primary-container pl-4">Nossa História</h2>
                <div class="space-y-stack-md font-body-lg text-body-lg text-on-surface-variant">
                    <p>Com mais de 20 anos de experiência acumulada de seus sócios-diretores, a RTB Ambiental se destaca no segmento de engenharia ambiental, focada em entregar soluções completas e eficientes para o gerenciamento global de resíduos.</p>
                    <p>Nossa missão principal é transformar resíduos em oportunidades de novos negócios, alinhando eficiência operacional com rigorosos padrões de proteção ao meio ambiente e compliance.</p>
                    <p>Acreditamos que a economia circular é o caminho para um futuro mais sustentável e produtivo.</p>
                </div>
            </div>
            <div class="relative h-[500px] w-full rounded-xl overflow-hidden border border-outline-variant animate-on-scroll delay-100">
                <img class="w-full h-full object-cover"
                     src="{{ asset('images/muro.jpeg') }}"
                     alt="A modern industrial facility interior, showing high-tech sorting equipment and clean lines. The lighting is bright and industrial, with metallic surfaces gleaming. The aesthetic is corporate and modern, emphasizing efficiency and environmental stewardship. The color palette features cool grays and steel tones with subtle vibrant green highlights indicating sustainable processes.">
            </div>
        </div>
    </section>

    <!-- Diferenciais / Estrutura -->
    <section class="py-section-padding px-margin-mobile md:px-margin-desktop bg-surface max-w-[1440px] mx-auto">
        <div class="text-center mb-section-padding animate-on-scroll">
            <h2 class="font-headline-lg text-headline-lg text-on-surface mb-stack-sm">Infraestrutura &amp; Tecnologia</h2>
            <p class="font-body-lg text-body-lg text-secondary">Capacidade operacional em escala industrial.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
            <!-- Card 1 -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-lg p-stack-lg hover:shadow-lg transition-shadow animate-on-scroll">
                <div class="text-primary-container mb-stack-md" aria-hidden="true">
                    <span class="material-symbols-outlined text-4xl" style="font-variation-settings: 'FILL' 1;">factory</span>
                </div>
                <h3 class="font-headline-md text-headline-md text-on-surface mb-stack-sm">Unidade Estratégica</h3>
                <p class="font-body-md text-body-md text-on-surface-variant">Nossa unidade operacional está localizada para otimizar a logística de coleta e destinação em todo o polo industrial.</p>
            </div>

            <!-- Card 2 -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-lg p-stack-lg hover:shadow-lg transition-shadow animate-on-scroll delay-100">
                <div class="text-primary-container mb-stack-md" aria-hidden="true">
                    <span class="material-symbols-outlined text-4xl" style="font-variation-settings: 'FILL' 1;">recycling</span>
                </div>
                <h3 class="font-headline-md text-headline-md text-on-surface mb-stack-sm">Tecnologia de Ponta</h3>
                <p class="font-body-md text-body-md text-on-surface-variant">Equipamentos modernos para separação, trituração e processamento eficiente de múltiplas correntes de resíduos.</p>
            </div>

            <!-- Card 3 -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-lg p-stack-lg hover:shadow-lg transition-shadow animate-on-scroll delay-200">
                <div class="text-primary-container mb-stack-md" aria-hidden="true">
                    <span class="material-symbols-outlined text-4xl" style="font-variation-settings: 'FILL' 1;">local_shipping</span>
                </div>
                <h3 class="font-headline-md text-headline-md text-on-surface mb-stack-sm">Frota Especializada</h3>
                <p class="font-body-md text-body-md text-on-surface-variant">Veículos adaptados e licenciados para o transporte seguro de resíduos perigosos e não-perigosos.</p>
            </div>
        </div>
    </section>

    <!-- Sustentabilidade e Valores -->
    <section class="py-section-padding px-margin-mobile md:px-margin-desktop bg-inverse-surface text-on-primary max-w-[1440px] mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-margin-desktop">
            <div class="animate-on-scroll">
                <h2 class="font-headline-lg text-headline-lg text-primary-fixed-dim mb-stack-lg">Compromisso Ambiental</h2>

                <div class="space-y-stack-lg">
                    <div class="flex items-start gap-stack-md">
                        <span class="material-symbols-outlined text-primary-fixed-dim text-3xl mt-1" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">eco</span>
                        <div>
                            <h3 class="font-headline-md text-[20px] mb-2 text-white">Economia Circular</h3>
                            <p class="font-body-md text-body-md text-tertiary-fixed-dim">Priorizamos a reinserção de materiais na cadeia produtiva, minimizando o envio para aterros sanitários.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-stack-md">
                        <span class="material-symbols-outlined text-primary-fixed-dim text-3xl mt-1" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">gavel</span>
                        <div>
                            <h3 class="font-headline-md text-[20px] mb-2 text-white">Conformidade e Rastreabilidade</h3>
                            <p class="font-body-md text-body-md text-tertiary-fixed-dim">Garantimos total aderência à legislação ambiental vigente, com emissão de relatórios e CADRIs para segurança jurídica de nossos clientes.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-stack-md">
                        <span class="material-symbols-outlined text-primary-fixed-dim text-3xl mt-1" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">verified</span>
                        <div>
                            <h3 class="font-headline-md text-[20px] mb-2 text-white">Transparência</h3>
                            <p class="font-body-md text-body-md text-tertiary-fixed-dim">Fornecemos dados claros e precisos sobre o volume processado e a destinação final de cada tipo de resíduo.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative h-full min-h-[400px] rounded-xl overflow-hidden animate-on-scroll delay-100">
                <img class="absolute inset-0 w-full h-full object-cover"
                     src="{{ asset('images/compromisso-ambiental.jpg') }}"
                     alt="A macro shot of crushed green and clear glass ready for recycling, glowing softly under bright, clean light. The texture is sharp and detailed, emphasizing the physical reality of the materials. The color palette is composed of varying shades of industrial greens and whites. The overall aesthetic is highly technical, precise, and professional, reflecting high-quality environmental management.">
            </div>
        </div>
    </section>
@endsection


@push('css-personalizado')
    <style>

    </style>
@endpush


@push('js-personalizado')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Mobile Menu
            const mobileMenuBtn = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');

            if (mobileMenuBtn && mobileMenu) {
                mobileMenuBtn.addEventListener('click', () => {
                    const isExpanded = mobileMenuBtn.getAttribute('aria-expanded') === 'true';
                    mobileMenuBtn.setAttribute('aria-expanded', !isExpanded);
                    mobileMenu.classList.toggle('hidden');
                    mobileMenu.classList.toggle('flex');
                });
            }

            // Animações on-scroll
            const observerOptions = {
                root: null,
                rootMargin: '0px',
                threshold: 0.1
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.animate-on-scroll').forEach(el => {
                observer.observe(el);
            });
        });
    </script>

@endpush
