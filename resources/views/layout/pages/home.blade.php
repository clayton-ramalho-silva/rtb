@extends('layout.app')


@section('title', 'RTB - Recicla Tudo Brasil | Gestão de Resíduos e Reciclagem Industrial')

@section('content')
<!-- Hero Section Carousel -->
    <header class="relative pt-32 min-h-[90vh] flex items-center overflow-hidden group">
        <!-- Carousel Slides Container -->
        <div class="absolute inset-0 flex transition-transform duration-700 ease-in-out w-full" id="carousel-slides"
            style="transform: translateX(-100%);">
            <!-- Slide 1 -->
            <div class="w-full flex-shrink-0 relative h-full flex items-center pt-32 min-h-[90vh]">
                <div
                    class="absolute inset-0 bg-gradient-to-br from-inverse-surface via-tertiary to-inverse-surface animate-slow-pan opacity-90 z-0">
                </div>
                <div class="absolute inset-0 z-0"
                    style="background-image: url('{{ asset('images/banner1.jpg') }}'); background-size: cover; background-position: center center; mix-blend-mode: overlay; opacity: 0.6;">
                </div>
                <div
                    class="absolute top-1/4 right-10 w-64 h-64 bg-primary-container rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-floating z-0">
                </div>
                <div class="absolute bottom-1/4 left-10 w-96 h-96 bg-primary rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-floating"
                    style="animation-delay: 1.5s;"></div>
                <div
                    class="relative z-10 px-margin-mobile md:px-margin-desktop w-full max-w-7xl mx-auto py-section-padding animate-fade-in-up">
                    <div class="max-w-3xl">
                        <h1
                            class="font-display-lg text-display-lg text-transparent bg-clip-text bg-gradient-to-r from-white to-primary-container mb-stack-lg leading-tight text-5xl md:text-7xl drop-shadow-lg">
                            Comprometidos com a sustentabilidade há mais de 20 anos.
                        </h1>
                        <p
                            class="font-body-lg text-body-lg text-surface-container-lowest/90 mb-stack-lg max-w-xl text-xl">
                            Contamos com uma infraestrutura completa para ajudar sua empresa na gestão de diversos tipos
                            de resíduos.
                        </p>
                        <a class="inline-flex items-center gap-2 bg-primary-fixed text-on-primary-fixed-variant px-8 py-4 rounded uppercase font-label-md text-label-md hover:bg-primary-container hover:text-on-primary-fixed transition-all shadow-[0_0_20px_rgba(215,239,70,0.3)] hover:shadow-[0_0_30px_rgba(215,239,70,0.6)] transform hover:-translate-y-1"
                            href="#sobre">
                            Saiba Mais
                            <span class="material-symbols-outlined" data-icon="arrow_forward">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>
            <!-- Slide 2 -->
            <div class="w-full flex-shrink-0 relative h-full flex items-center pt-32 min-h-[90vh]">
                <div
                    class="absolute inset-0 bg-gradient-to-br from-inverse-surface via-secondary to-inverse-surface animate-slow-pan opacity-90 z-0">
                </div>
                <div class="absolute inset-0 z-0"
                    style="background-image: url('{{ asset('images/banner2.jpg') }}'); background-size: cover; background-position: center center; mix-blend-mode: overlay; opacity: 0.6;">
                </div>
                <div class="absolute top-1/4 left-10 w-64 h-64 bg-tertiary-container rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-floating z-0"
                    style="animation-delay: 0.5s;"></div>
                <div class="absolute bottom-1/4 right-10 w-96 h-96 bg-primary rounded-full mix-blend-multiply filter blur-3xl opacity-40 animate-floating"
                    style="animation-delay: 2s;"></div>
                <div
                    class="relative z-10 px-margin-mobile md:px-margin-desktop w-full max-w-7xl mx-auto py-section-padding">
                    <div class="max-w-3xl">
                        <h2
                            class="font-display-lg text-display-lg text-transparent bg-clip-text bg-gradient-to-r from-white to-primary-container mb-stack-lg leading-tight text-5xl md:text-7xl drop-shadow-lg">
                            Referência nacional em gerenciamento de resíduos.
                        </h2>
                        <p
                            class="font-body-lg text-body-lg text-surface-container-lowest/90 mb-stack-lg max-w-xl text-xl">
                            Atuamos com soluções integradas para garantir a melhor destinação e aproveitamento de
                            recursos industriais.
                        </p>
                        <a class="inline-flex items-center gap-2 bg-primary-fixed text-on-primary-fixed-variant px-8 py-4 rounded uppercase font-label-md text-label-md hover:bg-primary-container hover:text-on-primary-fixed transition-all shadow-[0_0_20px_rgba(215,239,70,0.3)] hover:shadow-[0_0_30px_rgba(215,239,70,0.6)] transform hover:-translate-y-1"
                            href="#sobre">
                            Nossa Estrutura
                            <span class="material-symbols-outlined" data-icon="factory">factory</span>
                        </a>
                    </div>
                </div>
            </div>
            <!-- Slide 3 -->
            <div class="w-full flex-shrink-0 relative h-full flex items-center pt-32 min-h-[90vh]">
                <div
                    class="absolute inset-0 bg-gradient-to-br from-primary via-inverse-surface to-tertiary animate-slow-pan opacity-90 z-0">
                </div>
                <div class="absolute inset-0 z-0"
                    style="background-image: url('{{ asset('images/banner3.jpg') }}'); background-size: cover; background-position: center center; mix-blend-mode: overlay; opacity: 0.6;">
                </div>
                <div class="absolute top-1/3 right-1/4 w-80 h-80 bg-primary-fixed rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-floating z-0"
                    style="animation-delay: 1s;"></div>
                <div class="absolute bottom-1/3 left-1/4 w-72 h-72 bg-tertiary rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-floating"
                    style="animation-delay: 0.8s;"></div>
                <div
                    class="relative z-10 px-margin-mobile md:px-margin-desktop w-full max-w-7xl mx-auto py-section-padding">
                    <div class="max-w-3xl">
                        <h2
                            class="font-display-lg text-display-lg text-transparent bg-clip-text bg-gradient-to-r from-white to-primary-container mb-stack-lg leading-tight text-5xl md:text-7xl drop-shadow-lg">
                            Inovação e Tecnologia para a Economia Circular.
                        </h2>
                        <p
                            class="font-body-lg text-body-lg text-surface-container-lowest/90 mb-stack-lg max-w-xl text-xl">
                            Transformamos passivos ambientais em novos ativos, promovendo uma cadeia produtiva mais
                            inteligente e sustentável.
                        </p>
                        <a class="inline-flex items-center gap-2 bg-primary-fixed text-on-primary-fixed-variant px-8 py-4 rounded uppercase font-label-md text-label-md hover:bg-primary-container hover:text-on-primary-fixed transition-all shadow-[0_0_20px_rgba(215,239,70,0.3)] hover:shadow-[0_0_30px_rgba(215,239,70,0.6)] transform hover:-translate-y-1"
                            href="#contato">
                            Fale Conosco
                            <span class="material-symbols-outlined" data-icon="forum">forum</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Navigation Arrows -->
        <button aria-label="Slide anterior"
            class="absolute left-4 md:left-8 top-1/2 -translate-y-1/2 z-20 bg-inverse-surface/40 hover:bg-inverse-surface/80 text-white p-3 rounded-full backdrop-blur-sm transition-all opacity-0 group-hover:opacity-100"
            id="carousel-prev" type="button">
            <span aria-hidden="true" class="material-symbols-outlined" data-icon="chevron_left">chevron_left</span>
        </button>
        <button aria-label="Próximo slide"
            class="absolute right-4 md:right-8 top-1/2 -translate-y-1/2 z-20 bg-inverse-surface/40 hover:bg-inverse-surface/80 text-white p-3 rounded-full backdrop-blur-sm transition-all opacity-0 group-hover:opacity-100"
            id="carousel-next" type="button">
            <span aria-hidden="true" class="material-symbols-outlined" data-icon="chevron_right">chevron_right</span>
        </button>
        <!-- Pagination Dots -->
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-20 flex gap-3" role="tablist"
            aria-label="Selecionar slide">
            <button aria-label="Ir para o slide 1" aria-current="true"
                class="carousel-dot w-3 h-3 rounded-full transition-all bg-white/50" type="button"></button>
            <button aria-label="Ir para o slide 2" aria-current="false"
                class="carousel-dot w-3 h-3 rounded-full hover:bg-white/80 transition-all bg-primary-fixed"
                type="button"></button>
            <button aria-label="Ir para o slide 3" aria-current="false"
                class="carousel-dot w-3 h-3 rounded-full hover:bg-white/80 transition-all bg-white/50"
                type="button"></button>
        </div>
    </header>
    <!-- Services Grid Section -->
    <section
        class="py-section-padding px-margin-mobile md:px-margin-desktop bg-surface-container-lowest relative overflow-hidden"
        id="servicos">
        <!-- Background element -->
        <div class="absolute -right-64 top-0 w-[800px] h-[800px] bg-surface-variant/30 rounded-full blur-3xl -z-10">
        </div>
        <div class="max-w-7xl mx-auto reveal active">
            <div class="text-center mb-section-padding/2 relative">
                <h2
                    class="font-headline-lg text-headline-lg text-transparent bg-clip-text bg-gradient-to-r from-on-surface to-primary mb-stack-md">
                    Soluções em Reciclagem</h2>
                <p class="font-body-md text-body-md text-secondary max-w-2xl mx-auto text-lg">Gestão especializada para
                    os principais materiais industriais, garantindo retorno ambiental e econômico.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter mt-16">
                <!-- Papéis -->
                <div
                    class="group relative rounded-2xl overflow-hidden hover:shadow-2xl transition-all duration-500 bg-surface h-[400px] flex flex-col transform hover:-translate-y-2 lg:translate-y-0">
                    <div class="absolute inset-0 z-0">
                        <img alt="Reciclagem de Papéis" loading="lazy" decoding="async" width="400"
                            height="400"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                            src="{{ asset('images/papeis.jpeg') }}" />
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-primary/90 to-transparent opacity-80 group-hover:opacity-90 transition-opacity duration-300">
                        </div>
                    </div>
                    <div
                        class="relative z-10 p-stack-lg flex-grow flex flex-col justify-end items-center text-center text-on-primary">
                        <div
                            class="bg-primary-container p-4 rounded-full mb-stack-md transform group-hover:-translate-y-2 transition-transform duration-300 shadow-lg">
                            <span class="material-symbols-outlined text-4xl text-on-primary-fixed"
                                data-icon="description">description</span>
                        </div>
                        <p
                            class="font-body-md text-body-md font-semibold translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                            Papéis estão entre os materiais mais possíveis de reciclagem.</p>
                    </div>
                </div>
                <!-- Plásticos -->
                <div
                    class="group relative rounded-2xl overflow-hidden hover:shadow-2xl transition-all duration-500 bg-inverse-surface h-[400px] flex flex-col transform hover:-translate-y-2 lg:translate-y-8">
                    <div class="absolute inset-0 z-0">
                        <img alt="Reciclagem de Plásticos" loading="lazy" decoding="async" width="400"
                            height="400"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                            src="{{ asset('images/plastico.jpeg') }}" />
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-inverse-surface/90 to-transparent opacity-90 group-hover:opacity-100 transition-opacity duration-300">
                        </div>
                    </div>
                    <div
                        class="relative z-10 p-stack-lg flex-grow flex flex-col justify-end items-center text-center text-inverse-on-surface">
                        <div
                            class="bg-surface p-4 rounded-full mb-stack-md transform group-hover:-translate-y-2 transition-transform duration-300 shadow-lg">
                            <span class="material-symbols-outlined text-4xl text-primary"
                                data-icon="local_drink">local_drink</span>
                        </div>
                        <p
                            class="font-body-md text-body-md translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                            Plásticos também pode ser reaproveitado como combustíveis.</p>
                    </div>
                </div>
                <!-- Vidro -->
                <div
                    class="group relative rounded-2xl overflow-hidden hover:shadow-2xl transition-all duration-500 bg-primary-container h-[400px] flex flex-col transform hover:-translate-y-2 lg:-translate-y-4">
                    <div class="absolute inset-0 z-0">
                        <img alt="Reciclagem de Vidro" loading="lazy" decoding="async" width="400"
                            height="400"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                            src="{{ asset('images/vidro.jpeg') }}" />
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-primary-container/90 to-transparent opacity-90 group-hover:opacity-100 transition-opacity duration-300">
                        </div>
                    </div>
                    <div
                        class="relative z-10 p-stack-lg flex-grow flex flex-col justify-end items-center text-center text-on-primary-fixed">
                        <div
                            class="bg-on-primary-fixed p-4 rounded-full mb-stack-md transform group-hover:-translate-y-2 transition-transform duration-300 shadow-lg">
                            <span class="material-symbols-outlined text-4xl text-primary-fixed"
                                data-icon="wine_bar">wine_bar</span>
                        </div>
                        <p
                            class="font-body-md text-body-md font-semibold translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                            A cada tonelada de vidro reciclado economiza-se 1,2 ton de matéria-prima.</p>
                    </div>
                </div>
                <!-- Metal -->
                <div
                    class="group relative rounded-2xl overflow-hidden hover:shadow-2xl transition-all duration-500 bg-inverse-surface h-[400px] flex flex-col transform hover:-translate-y-2 lg:translate-y-12">
                    <div class="absolute inset-0 z-0">
                        <img alt="Reciclagem de Metal" loading="lazy" decoding="async" width="400"
                            height="400"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                            src="{{ asset('images/metal.jpeg') }}" />
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-surface/90 to-transparent opacity-90 group-hover:opacity-100 transition-opacity duration-300">
                        </div>
                    </div>
                    <div
                        class="relative z-10 p-stack-lg flex-grow flex flex-col justify-end items-center text-center text-on-surface">
                        <div
                            class="bg-primary p-4 rounded-full mb-stack-md transform group-hover:-translate-y-2 transition-transform duration-300 shadow-lg">
                            <span class="material-symbols-outlined text-4xl text-on-primary"
                                data-icon="directions_car">directions_car</span>
                        </div>
                        <p
                            class="font-body-md text-body-md translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                            O metal pode ser derretido e transformado em novos produtos.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Quem Somos Section -->
    <section class="py-section-padding px-margin-mobile md:px-margin-desktop bg-surface relative" id="sobre">
        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-16 items-center reveal active">
            <div class="order-2 lg:order-1 lg:col-span-5 relative overflow-hidden">
                <div
                    class="absolute -inset-4 bg-gradient-to-tr from-primary-container to-transparent opacity-30 rounded-3xl blur-2xl z-0">
                </div>
                <img alt="Logo RTB" loading="lazy" decoding="async" width="448" height="448"
                    class="relative z-10 w-full max-w-md mx-auto drop-shadow-2xl animate-floating rounded-3xl"
                    src="{{ asset('images/rtb-logo.png') }}" />
            </div>
            <div class="order-1 lg:order-2 lg:col-span-7 space-y-stack-lg">
                <div>
                    <h2
                        class="font-headline-lg text-headline-lg text-transparent bg-clip-text bg-gradient-to-r from-on-surface to-primary mb-stack-md">
                        Quem Somos</h2>
                    <div class="w-24 h-1.5 bg-gradient-to-r from-primary-fixed to-primary mb-stack-lg rounded-full">
                    </div>
                </div>
                <div class="space-y-stack-md font-body-lg text-body-lg text-secondary leading-relaxed">
                    <p class="">A Recicla Tudo Brasil Ltda é referência nacional em gerenciamento de resíduos,
                        oferecendo soluções completas para coleta, transporte, triagem e destinação adequada de
                        materiais recicláveis e rejeitos. Nosso compromisso é transformar resíduos em oportunidades,
                        promovendo a sustentabilidade industrial e a economia circular. Atuamos na compra e venda de
                        sucata, simbiose industrial e reaproveitamento de matéria-prima não conforme, garantindo que
                        cada resíduo receba a melhor destinação possível.</p>
                    <p class="">Com uma equipe altamente capacitada e infraestrutura moderna, ajudamos empresas a
                        reduzir seu impacto ambiental, cumprir legislações ambientais e agregar valor à sua cadeia
                        produtiva. Junte-se a nós nessa missão de construir um futuro mais sustentável!</p>
                </div>
                <div
                    class="bg-surface-container-low p-stack-lg border-l-4 border-primary rounded-r-2xl shadow-md hover:shadow-lg transition-shadow duration-300 relative overflow-hidden group">
                    <div
                        class="absolute right-0 top-0 w-32 h-32 bg-primary-container opacity-10 rounded-full -translate-y-1/2 translate-x-1/2 group-hover:scale-150 transition-transform duration-500">
                    </div>
                    <h3
                        class="font-headline-md text-headline-md text-on-surface mb-stack-sm flex items-center gap-3 relative z-10">
                        <span class="material-symbols-outlined text-primary bg-primary/10 p-2 rounded-lg"
                            data-icon="factory">factory</span>
                        Estrutura
                    </h3>
                    <p class="font-body-md text-body-md text-secondary relative z-10">
                        Nossa estrutura é completa e preparada para atender demandas de alta complexidade no
                        gerenciamento de resíduos. Contamos com uma unidade operacional estrategicamente localizada,
                        equipada com tecnologia de ponta para triagem, processamento e destinação adequada de materiais
                        recicláveis.
                    </p>
                </div>
            </div>
        </div>
    </section>
    <!-- Contact Form Section -->
    <section
        class="py-section-padding px-margin-mobile md:px-margin-desktop relative bg-inverse-surface text-inverse-on-surface overflow-hidden"
        id="contato">
        <!-- Modern dark background with texture -->
        <div class="absolute inset-0 bg-[#121212] z-0"></div>
        <div class="absolute inset-0 opacity-20 z-0 mix-blend-overlay"
            style="background-image: url(&quot;data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E&quot;);">
        </div>
        <div
            class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-primary/10 rounded-full blur-[100px] z-0 pointer-events-none">
        </div>
        <div class="relative z-10 max-w-4xl mx-auto reveal active">
            <div class="text-center mb-stack-lg">
                <h2 class="font-display-lg text-display-lg text-primary-fixed mb-stack-sm drop-shadow-md">Preencha o
                    formulário!</h2>
                <p class="font-body-lg text-body-lg text-surface-variant/80">Queremos saber como ajudar a sua empresa a
                    ser mais sustentável.</p>
            </div>
            <div
                class="bg-surface-container-highest/10 backdrop-blur-xl p-8 md:p-12 rounded-3xl border border-white/10 shadow-2xl relative overflow-hidden">
                <!-- Glowing accent line -->
                <div
                    class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-primary-fixed to-transparent">
                </div>
                {{-- <form action="/contato" class="space-y-8" id="contact-form" method="POST" novalidate> --}}

                <form action="{{ route('contato.store') }}" method="POST" class="space-y-8" id="contact-form" novalidate>
                     @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="relative floating-input">
                            <input autocomplete="name"
                                class="block w-full px-0 py-3 text-white bg-transparent border-0 border-b-2 border-white/30 appearance-none focus:outline-none focus:ring-0 focus:border-primary-fixed transition-colors peer"
                                id="name" name="name" placeholder=" " required type="text" />
                            <label
                                class="absolute text-white/60 duration-300 transform -translate-y-1.5 scale-85 top-3 z-10 origin-[0] left-0 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-85 peer-focus:-translate-y-1.5 peer-focus:text-primary-fixed font-label-md"
                                for="name">Nome</label>
                        </div>
                        <div class="relative floating-input">
                            <input autocomplete="off"
                                class="block w-full px-0 py-3 text-white bg-transparent border-0 border-b-2 border-white/30 appearance-none focus:outline-none focus:ring-0 focus:border-primary-fixed transition-colors peer"
                                id="cnpj" inputmode="numeric" maxlength="18" name="cnpj"
                                pattern="\d{2}\.?\d{3}\.?\d{3}/?\d{4}-?\d{2}" placeholder=" " type="text" />
                            <label
                                class="absolute text-white/60 duration-300 transform -translate-y-1.5 scale-85 top-3 z-10 origin-[0] left-0 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-85 peer-focus:-translate-y-1.5 peer-focus:text-primary-fixed font-label-md"
                                for="cnpj">CNPJ</label>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="relative floating-input">
                            <input autocomplete="tel"
                                class="block w-full px-0 py-3 text-white bg-transparent border-0 border-b-2 border-white/30 appearance-none focus:outline-none focus:ring-0 focus:border-primary-fixed transition-colors peer"
                                id="whatsapp" name="whatsapp" placeholder=" " required type="tel" />
                            <label
                                class="absolute text-white/60 duration-300 transform -translate-y-1.5 scale-85 top-3 z-10 origin-[0] left-0 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-85 peer-focus:-translate-y-1.5 peer-focus:text-primary-fixed font-label-md"
                                for="whatsapp">Whatsapp</label>
                        </div>
                        <div class="relative floating-input">
                            <input autocomplete="tel"
                                class="block w-full px-0 py-3 text-white bg-transparent border-0 border-b-2 border-white/30 appearance-none focus:outline-none focus:ring-0 focus:border-primary-fixed transition-colors peer"
                                id="telefone" name="telefone" placeholder=" " type="tel" />
                            <label
                                class="absolute text-white/60 duration-300 transform -translate-y-1.5 scale-85 top-3 z-10 origin-[0] left-0 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-85 peer-focus:-translate-y-1.5 peer-focus:text-primary-fixed font-label-md"
                                for="telefone">Telefone</label>
                        </div>
                    </div>
                    <div class="relative floating-input">
                        <input autocomplete="email"
                            class="block w-full px-0 py-3 text-white bg-transparent border-0 border-b-2 border-white/30 appearance-none focus:outline-none focus:ring-0 focus:border-primary-fixed transition-colors peer"
                            id="email" name="email" placeholder=" " required type="email" />
                        <label
                            class="absolute text-white/60 duration-300 transform -translate-y-1.5 scale-85 top-3 z-10 origin-[0] left-0 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-85 peer-focus:-translate-y-1.5 peer-focus:text-primary-fixed font-label-md"
                            for="email">Email</label>
                    </div>
                    <div class="relative floating-input">
                        <textarea
                            class="block w-full px-0 py-3 text-white bg-transparent border-0 border-b-2 border-white/30 appearance-none focus:outline-none focus:ring-0 focus:border-primary-fixed transition-colors peer resize-none"
                            id="message" maxlength="2000" name="message" placeholder=" " required rows="4"></textarea>
                        <label
                            class="absolute text-white/60 duration-300 transform -translate-y-1.5 scale-85 top-3 z-10 origin-[0] left-0 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-85 peer-focus:-translate-y-1.5 peer-focus:text-primary-fixed font-label-md"
                            for="message">Mensagem</label>
                    </div>
                    <button
                        class="w-full bg-primary-fixed text-on-primary-fixed-variant font-headline-md text-lg uppercase py-5 rounded-xl hover:bg-white transition-all duration-300 mt-stack-lg shadow-[0_0_20px_rgba(215,239,70,0.2)] hover:shadow-[0_0_40px_rgba(215,239,70,0.5)] transform hover:-translate-y-1 font-bold group relative overflow-hidden"
                        type="submit">
                        <span class="relative z-10 flex items-center justify-center gap-2">
                            Enviar Mensagem
                            <span class="material-symbols-outlined group-hover:translate-x-2 transition-transform"
                                data-icon="send">send</span>
                        </span>
                        <div class="absolute inset-0 bg-white opacity-0 group-active:opacity-20 transition-opacity">
                        </div>
                    </button>
                </form>
                <div aria-live="polite"
                    class="hidden opacity-0 transition-opacity duration-500 flex flex-col items-center justify-center text-center py-12"
                    id="success-message" role="status"><span aria-hidden="true"
                        class="material-symbols-outlined text-primary-fixed text-7xl mb-4 motion-safe:animate-bounce">check_circle</span>
                    <h3 class="font-headline-md text-3xl text-white mb-2">Mensagem enviada com sucesso!</h3>
                    <p class="font-body-lg text-surface-variant/80">Nossa equipe entrará em contato em breve.</p>
                </div>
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
        // Carousel logic
        document.addEventListener('DOMContentLoaded', () => {
            const slidesContainer = document.getElementById('carousel-slides');
            const dots = document.querySelectorAll('.carousel-dot');
            const prevBtn = document.getElementById('carousel-prev');
            const nextBtn = document.getElementById('carousel-next');
            let currentSlide = 0;
            const totalSlides = 3;
            let slideInterval;

            function updateCarousel() {
                slidesContainer.style.transform = `translateX(-${currentSlide * 100}%)`;
                dots.forEach((dot, index) => {
                    if (index === currentSlide) {
                        dot.classList.remove('bg-white/50');
                        dot.classList.add('bg-primary-fixed');
                        dot.setAttribute('aria-current', 'true');
                    } else {
                        dot.classList.remove('bg-primary-fixed');
                        dot.classList.add('bg-white/50');
                        dot.setAttribute('aria-current', 'false');
                    }
                });
            }

            function nextSlide() {
                currentSlide = (currentSlide + 1) % totalSlides;
                updateCarousel();
            }

            function prevSlide() {
                currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
                updateCarousel();
            }

            function startAutoplay() {
                slideInterval = setInterval(nextSlide, 5000);
            }

            function resetAutoplay() {
                clearInterval(slideInterval);
                startAutoplay();
            }

            nextBtn.addEventListener('click', () => {
                nextSlide();
                resetAutoplay();
            });

            prevBtn.addEventListener('click', () => {
                prevSlide();
                resetAutoplay();
            });

            dots.forEach((dot, index) => {
                dot.addEventListener('click', () => {
                    currentSlide = index;
                    updateCarousel();
                    resetAutoplay();
                });
            });

            startAutoplay();

            // Scroll reveal logic
            const reveals = document.querySelectorAll('.reveal');

            const revealOnScroll = () => {
                const windowHeight = window.innerHeight;
                const elementVisible = 150;

                reveals.forEach((reveal) => {
                    const elementTop = reveal.getBoundingClientRect().top;
                    if (elementTop < windowHeight - elementVisible) {
                        reveal.classList.add('active');
                    }
                });
            };

            window.addEventListener('scroll', revealOnScroll);
            revealOnScroll(); // Trigger on load

            // Navbar glass effect logic
            const nav = document.querySelector('nav');
            window.addEventListener('scroll', () => {
                if (window.scrollY > 50) {
                    nav.classList.add('glass-nav');
                    nav.classList.remove('bg-surface/90', 'dark:bg-inverse-surface/90');
                } else {
                    nav.classList.remove('glass-nav');
                    nav.classList.add('bg-surface/90', 'dark:bg-inverse-surface/90');
                }
            });
            // Initial check
            if (window.scrollY > 50) {
                nav.classList.add('glass-nav');
                nav.classList.remove('bg-surface/90', 'dark:bg-inverse-surface/90');
            }
        });
    </script>
    <script>
        // IMPORTANTE: como está, este form faz um submit HTTP normal para action="/contato".
        // O bloco abaixo é só um exemplo de como mostrar a mensagem de sucesso via AJAX/fetch
        // depois que o Laravel confirmar o recebimento -- troque a URL/lógica pela sua rota real
        // e mantenha validação e proteção CSRF no lado do servidor (Form Request do Laravel).
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('contact-form');
            const successMsg = document.getElementById('success-message');
            if (!form || !successMsg) return;

            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) submitBtn.disabled = true;

                const token = document.querySelector('input[name="_token"]').value;
                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': token
                        },
                        body: new FormData(form)
                    });

                    if (!response.ok) throw new Error('Falha no envio');

                    form.classList.add('hidden');
                    successMsg.classList.remove('hidden');
                    setTimeout(() => {
                        successMsg.classList.add('opacity-100');
                        successMsg.classList.remove('opacity-0');
                    }, 10);
                } catch (err) {
                    if (submitBtn) submitBtn.disabled = false;
                    alert('Não foi possível enviar sua mensagem agora. Tente novamente em instantes.');
                }
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');

            if (mobileMenuButton && mobileMenu) {
                mobileMenuButton.addEventListener('click', () => {
                    mobileMenu.classList.toggle('hidden');
                    mobileMenu.classList.toggle('flex');
                    const isOpen = !mobileMenu.classList.contains('hidden');
                    mobileMenuButton.setAttribute('aria-expanded', String(isOpen));
                });
            }
        });
    </script>
@endpush


