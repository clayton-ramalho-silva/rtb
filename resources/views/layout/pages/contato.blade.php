@extends('layout.app')

@section('title', 'Solicite um Orçamento | Contato RTB Waste Management - Salvador, BA')

@section('content')
 <main class="flex-grow">
        <!-- Hero Section -->
        <section class="w-full relative pt-[200px] px-margin-mobile md:px-margin-desktop py-section-padding bg-surface-container-low overflow-hidden">
            <div class="absolute inset-0 z-0 opacity-20"
                 style="background-image: url('{{ asset('images/banner3.jpg') }}');
                 background-size: cover;
                 background-position: center center;"
                 role="img"
                 aria-label="Abstract macro photography of crushed industrial metal scrap, desaturated with high contrast, conveying a sense of engineered efficiency and raw material processing, sharp focus, corporate modern aesthetic.">
            </div>
            <div class="max-w-[1440px] mx-auto relative z-10 text-center">
                <h1 class="font-display-lg text-display-lg md:text-[64px] text-on-background mb-stack-md">Fale com nossos <span class="text-primary-container">especialistas</span></h1>
                <p class="font-body-lg text-body-lg text-secondary max-w-2xl mx-auto">Soluções eficientes e sustentáveis para gestão de resíduos industriais. Entre em contato para discutirmos as necessidades da sua operação.</p>
            </div>
        </section>

        <!-- Main Content (Bento Grid) -->
        <section class="w-full px-margin-mobile md:px-margin-desktop py-section-padding bg-background">
            <div class="max-w-[1440px] mx-auto bento-grid">

                <!-- Contact Info Column -->
                <div class="col-span-12 lg:col-span-5 flex flex-col gap-gutter">
                    <div class="bg-surface border border-surface-container-highest p-8 rounded-lg flex flex-col gap-stack-lg h-full">
                        <h2 class="font-headline-md text-headline-md text-on-surface">Informações de Contato</h2>

                        <div class="flex flex-col gap-stack-md mt-4">
                            <!-- Telefone -->
                            <div class="flex items-center gap-4 group cursor-pointer p-4 rounded hover:bg-surface-container-low transition-colors">
                                <div class="w-12 h-12 rounded-full bg-primary-container/20 flex items-center justify-center text-primary-container" aria-hidden="true">
                                    <span class="material-symbols-outlined" data-weight="fill">phone_in_talk</span>
                                </div>
                                <div>
                                    <p class="font-label-md text-label-md text-secondary uppercase tracking-wider mb-1">Telefone</p>
                                    <a href="tel:+5571996095332" class="font-body-lg text-body-lg text-on-surface font-semibold group-hover:text-primary transition-colors focus-visible:outline-2 focus-visible:outline-primary">
                                        +55 71 99609-5332
                                    </a>
                                </div>
                            </div>

                            <!-- E-mail -->
                            <div class="flex items-center gap-4 group cursor-pointer p-4 rounded hover:bg-surface-container-low transition-colors">
                                <div class="w-12 h-12 rounded-full bg-primary-container/20 flex items-center justify-center text-primary-container" aria-hidden="true">
                                    <span class="material-symbols-outlined" data-weight="fill">mail</span>
                                </div>
                                <div>
                                    <p class="font-label-md text-label-md text-secondary uppercase tracking-wider mb-1">E-mail</p>
                                    <a href="mailto:contato@rtbsustentavel.com.br" class="font-body-lg text-body-lg text-on-surface font-semibold group-hover:text-primary transition-colors focus-visible:outline-2 focus-visible:outline-primary">
                                        contato@rtbsustentavel.com.br
                                    </a>
                                </div>
                            </div>

                            <!-- Localização -->
                            <div class="flex items-center gap-4 p-4 rounded">
                                <div class="w-12 h-12 rounded-full bg-primary-container/20 flex items-center justify-center text-primary-container" aria-hidden="true">
                                    <span class="material-symbols-outlined" data-weight="fill">location_on</span>
                                </div>
                                <div>
                                    <p class="font-label-md text-label-md text-secondary uppercase tracking-wider mb-1">Localização</p>
                                    <p class="font-body-md text-body-md text-on-surface">Rua Vila dos Rodoviarios, SN<br>Bairro: Santo Antônio<br>Camaçari, BA - Brasil</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Column -->
                <div class="col-span-12 lg:col-span-7">
                    <div class="bg-inverse-surface rounded-xl p-8 md:p-12 h-full flex flex-col relative overflow-hidden shadow-lg transition-opacity" id="form-container">
                        <div class="absolute top-0 right-0 w-64 h-64 bg-primary-container rounded-full blur-[120px] opacity-10 -mr-20 -mt-20 pointer-events-none" aria-hidden="true"></div>

                        <h2 class="font-headline-lg text-headline-lg text-on-primary mb-stack-md relative z-10">Solicitar Orçamento</h2>
                        <p class="font-body-md text-body-md text-secondary-fixed-dim mb-stack-lg relative z-10">Preencha os dados abaixo e nossa equipe comercial entrará em contato rapidamente.</p>

                        <form action="{{ route('contato.store') }}" method="POST" class="space-y-8" id="contact-form" novalidate>
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="flex flex-col">
                                    <label class="font-label-md text-label-md text-secondary-fixed-dim mb-2 uppercase tracking-wider" for="nome">Nome Completo</label>
                                    <input class="input-premium py-3 font-body-md text-body-md focus-visible:outline-2 focus-visible:outline-primary"
                                           placeholder="Seu nome"
                                           type="text"
                                           id="nome"
                                           name="nome"
                                           required
                                           aria-required="true">
                                </div>
                                <div class="flex flex-col">
                                    <label class="font-label-md text-label-md text-secondary-fixed-dim mb-2 uppercase tracking-wider" for="cnpj">CNPJ</label>
                                    <input class="input-premium py-3 font-body-md text-body-md focus-visible:outline-2 focus-visible:outline-primary"
                                           placeholder="00.000.000/0000-00"
                                           type="text"
                                           id="cnpj"
                                           name="cnpj">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="flex flex-col">
                                    <label class="font-label-md text-label-md text-secondary-fixed-dim mb-2 uppercase tracking-wider" for="whatsapp">WhatsApp</label>
                                    <input class="input-premium py-3 font-body-md text-body-md focus-visible:outline-2 focus-visible:outline-primary"
                                           placeholder="(00) 00000-0000"
                                           type="tel"
                                           id="whatsapp"
                                           name="whatsapp"
                                           required
                                           aria-required="true">
                                </div>
                                <div class="flex flex-col">
                                    <label class="font-label-md text-label-md text-secondary-fixed-dim mb-2 uppercase tracking-wider" for="email">E-mail Corporativo</label>
                                    <input class="input-premium py-3 font-body-md text-body-md focus-visible:outline-2 focus-visible:outline-primary"
                                           placeholder="email@empresa.com.br"
                                           type="email"
                                           id="email"
                                           name="email"
                                           required
                                           aria-required="true">
                                </div>
                            </div>

                            <div class="flex flex-col flex-grow">
                                <label class="font-label-md text-label-md text-secondary-fixed-dim mb-2 uppercase tracking-wider" for="mensagem">Mensagem / Demanda</label>
                                <textarea class="input-premium py-3 font-body-md text-body-md resize-none h-32 focus-visible:outline-2 focus-visible:outline-primary"
                                          placeholder="Descreva o volume e tipo de resíduo..."
                                          id="mensagem"
                                          name="message"
                                          required
                                          aria-required="true"></textarea>
                            </div>

                            <button type="submit"
                                    class="mt-auto self-start bg-primary-container text-on-surface font-label-md text-label-md uppercase tracking-wider px-8 py-4 rounded hover:bg-primary-fixed-dim transition-all hover:-translate-y-1 hover:shadow-lg focus-visible:outline-2 focus-visible:outline-primary-fixed"
                                    id="enviar-btn">
                                ENVIAR SOLICITAÇÃO
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Map Span -->
                <div class="col-span-12 mt-section-padding">
                    <div class="w-full h-[400px] rounded-xl overflow-hidden border border-surface-container-highest bg-surface-container-low relative">
                        <!-- IMPORTANTE: Substitua YOUR_API_KEY por sua chave com restrição de domínio -->
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d248902.312693357!2d-38.58500687498104!3d-12.901378709021058!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x716112050422ebd%3A0xf71c84369573db9d!2sSalvador%2C%20BA!5e0!3m2!1spt-BR!2sbr!4v1786124490617!5m2!1spt-BR!2sbr" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                        <div class="absolute inset-0 bg-gradient-to-t from-background/40 to-transparent pointer-events-none" aria-hidden="true"></div>
                        <div class="absolute bottom-8 left-8 bg-surface p-4 rounded shadow-sm border border-outline-variant flex items-center gap-4">
                            <div class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center text-on-surface" aria-hidden="true">
                                <span class="material-symbols-outlined" data-weight="fill">business</span>
                            </div>
                            <div>
                                <p class="font-label-md text-label-md text-on-surface uppercase tracking-wider">Base Central</p>
                                <p class="font-body-md text-body-md text-secondary">Acesso restrito a logística</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

@endsection


@push('css-personalizado')
    <style>

    </style>

@push('js-personalizado')
 <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Mobile Menu
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');

            if (mobileMenuButton && mobileMenu) {
                mobileMenuButton.addEventListener('click', () => {
                    const isExpanded = mobileMenuButton.getAttribute('aria-expanded') === 'true';
                    mobileMenuButton.setAttribute('aria-expanded', !isExpanded);
                    mobileMenu.classList.toggle('hidden');
                    mobileMenu.classList.toggle('flex');
                });
            }

            // Form Submission
            const form = document.getElementById('contact-form');
            const container = document.getElementById('form-container');
            const submitBtn = document.getElementById('enviar-btn');

            if (form && container) {
                form.addEventListener('submit', (e) => {
                    e.preventDefault();

                    // Desabilitar botão para evitar múltiplos envios
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'ENVIANDO...';
                    submitBtn.style.opacity = '0.7';

                    // Simular envio
                    setTimeout(() => {
                        container.style.opacity = '0';
                        setTimeout(() => {
                            container.innerHTML = `
                                <div class='flex flex-col items-center justify-center h-full text-center py-12 animate-in fade-in duration-700'>
                                    <div class='w-20 h-20 rounded-full bg-primary-container flex items-center justify-center text-on-surface mb-6' aria-hidden="true">
                                        <span class='material-symbols-outlined text-4xl' data-weight='fill'>check_circle</span>
                                    </div>
                                    <h2 class='font-headline-lg text-headline-lg text-on-primary mb-4'>Solicitação enviada com sucesso!</h2>
                                    <p class='font-body-lg text-body-lg text-secondary-fixed-dim'>Em breve um especialista entrará em contato.</p>
                                </div>
                            `;
                            container.style.opacity = '1';
                        }, 300);
                    }, 1500);
                });
            }
        });
    </script>
@endpush
