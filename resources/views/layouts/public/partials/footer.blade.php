@php($storeSettings = \App\Models\StoreSetting::current())

<footer class="store-panel mt-20 border-t">
    <div class="store-container grid gap-8 py-[clamp(2.5rem,4vw,5rem)] text-[clamp(0.75rem,0.82vw,1rem)] text-stone-600 sm:grid-cols-2 lg:grid-cols-4">
        <div>
            <h3 class="store-brand mb-3 text-[clamp(1.3rem,1.7vw,2.4rem)] text-stone-900">
                MALU <span class="font-semibold text-[var(--store-accent)]">STORE</span>
            </h3>

            <p class="leading-6">
                Moda para acompanhar os seus melhores momentos.
            </p>
        </div>

        <div>
            <h3 class="mb-3 text-[clamp(0.62rem,0.65vw,0.82rem)] font-bold uppercase tracking-wider text-stone-900">
                Institucional
            </h3>

            <ul class="space-y-1">
                <li><a href="{{ route('about') }}" class="hover:text-[#bd5564]">Sobre a Malu Store</a></li>
                <li><a href="{{ route('inspiration.index') }}" class="hover:text-[#bd5564]">Malu Inspira</a></li>
                <li><a href="{{ route('faq') }}" class="hover:text-[#bd5564]">Perguntas frequentes</a></li>
                <li>
                    <a href="{{ route('policy') }}" class="hover:text-[#bd5564]">
                        Política de Troca
                    </a>
                </li>

                <li>
                    <a href="{{ route('terms') }}" class="hover:text-[#bd5564]">
                        Termos de Uso
                    </a>
                </li>

                <li>
                    <a href="{{ route('privacy') }}" class="hover:text-[#bd5564]">
                        Privacidade
                    </a>
                </li>
            </ul>
        </div>

        <div>
            <h3 class="mb-3 text-[clamp(0.62rem,0.65vw,0.82rem)] font-bold uppercase tracking-wider text-stone-900">
                Atendimento
            </h3>

            <p>
                Email: {{ $storeSettings->support_email ?: config('mail.from.address') }}
            </p>

            <p>
                WhatsApp:
                <a
                    href="https://wa.me/{{ preg_replace('/\D+/', '', $storeSettings->whatsapp ?: '5511931494708') }}?text=Olá,%20gostaria%20de%20mais%20informações"
                    class="text-[#bd5564] hover:underline"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    {{ $storeSettings->whatsapp ?: '(11) 93149-4708' }}
                </a>
            </p>

            <ul class="mt-3 space-y-1">
                <li><a href="{{ route('contact') }}" class="hover:text-[#bd5564]">Central de atendimento</a></li>
                <li><a href="{{ route('size-guide') }}" class="hover:text-[#bd5564]">Guia de tamanhos</a></li>
                <li><a href="{{ route('fabric-guide') }}" class="hover:text-[#bd5564]">Guia de tecidos</a></li>
            </ul>
        </div>

        <div>
            <h3 class="mb-3 text-[clamp(0.62rem,0.65vw,0.82rem)] font-bold uppercase tracking-wider text-stone-900">
                Compra segura
            </h3>

            <p class="leading-6">
                Pagamento protegido e envio para todo o Brasil.
            </p>
        </div>
    </div>

    <div class="store-divider border-t py-4 text-center text-[clamp(0.6rem,0.65vw,0.8rem)] text-stone-400">
        © {{ date('Y') }} Malu Store — Todos os direitos reservados
    </div>
</footer>
