 <nav class="glass-nav fixed top-0 w-full z-50 transition-all duration-300 ease-in-out">
        <div class="flex justify-between items-center px-margin-mobile md:px-margin-desktop py-4 max-w-full relative">
            <div class="font-headline-md text-headline-md font-bold text-primary flex items-center gap-2">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('images/rtb-logo.png') }}" alt="RTB Logo" class="h-20 w-auto object-contain">
                </a>
            </div>
            <!-- Desktop Navigation -->
            <div class="hidden md:flex gap-8 items-center">
                <a class="text-primary font-bold border-b-2 border-primary pb-1 font-label-md text-label-md"
                    href="{{ route('home') }}">Home</a>
                <a class="text-secondary hover:text-primary transition-colors duration-200 hover:text-primary-container font-label-md text-label-md"
                    href="{{ route('home', '#servicos') }}">Serviços</a>
                <a class="text-secondary hover:text-primary transition-colors duration-200 hover:text-primary-container font-label-md text-label-md"
                    href="{{ route('sobre') }}">Sobre Nós</a>
                <a class="text-secondary hover:text-primary transition-colors duration-200 hover:text-primary-container font-label-md text-label-md"
                    href="{{ route('contato') }}">Contato</a>
            </div>
            <div class="hidden md:block">
                <a class="bg-primary-container text-on-primary-fixed px-6 py-3 rounded uppercase font-label-md text-label-md hover:bg-primary hover:text-on-primary transition-colors shadow-lg hover:shadow-primary-container/50"
                    href="{{ route('contato') }}">
                    Fale Conosco
                </a>
            </div>
            <!-- Mobile Menu Toggle -->
            <button aria-controls="mobile-menu" aria-expanded="false" aria-label="Abrir menu de navegação"
                class="md:hidden text-on-surface" id="mobile-menu-button" type="button">
                <span aria-hidden="true" class="material-symbols-outlined text-2xl" data-icon="menu">menu</span>
            </button>
            <!-- Mobile Navigation Container -->
            <div class="hidden absolute top-full left-0 w-full bg-surface dark:bg-inverse-surface border-b border-outline/20 shadow-lg py-4 px-margin-mobile flex-col gap-4 z-50"
                id="mobile-menu">
                <a class="text-primary font-bold border-b-2 border-primary pb-1 font-label-md text-label-md w-fit"
                    href="{{ route('home') }}">Home</a>
                <a class="text-secondary hover:text-primary transition-colors duration-200 hover:text-primary-container font-label-md text-label-md block"
                    href="{{ route('home', '#servicos') }}">Serviços</a>
                <a class="text-secondary hover:text-primary transition-colors duration-200 hover:text-primary-container font-label-md text-label-md block"
                    href="{{ route('sobre') }}">Sobre Nós</a>
                <a class="text-secondary hover:text-primary transition-colors duration-200 hover:text-primary-container font-label-md text-label-md block"
                    href="{{ route('contato') }}">Contato</a>
                <a class="bg-primary-container text-on-primary-fixed px-6 py-3 rounded uppercase font-label-md text-label-md hover:bg-primary hover:text-on-primary transition-colors shadow-lg hover:shadow-primary-container/50 text-center mt-2 block"
                    href="{{ route('contato') }}">
                    Fale Conosco
                </a>
            </div>
        </div>
    </nav>
