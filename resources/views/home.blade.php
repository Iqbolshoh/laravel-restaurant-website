@extends('layouts.app')

@section('title', 'Boş sahifa | Restoran Website')

@section('content')
<!-- Hero section with a banner photo -->
<section class="relative h-[85vh] flex items-center justify-center text-white">
    <!-- Banner photo background -->
    <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=1920&h=1080&fit=crop&auto=format"
        alt="Restoran içki körinişi"
        class="absolute inset-0 w-full h-full object-cover"
        loading="eager"
        width="1920"
        height="1080">
    <!-- Darkening overlay -->
    <div class="absolute inset-0 bg-black/60 backdrop-brightness-50"></div>

    <!-- Text content -->
    <div class="relative z-10 text-center px-4 max-w-4xl mx-auto">
        <h1 class="text-5xl md:text-7xl font-serif font-bold mb-6 leading-tight">Haqiqiy ta'm sari <br> <span class="text-gold">sayohat</span></h1>
        <p class="text-lg md:text-xl text-gray-200 mb-10 max-w-2xl mx-auto">Restoran Website restorani — 2010 yildan beri milliy taomlar va zamonaviy Yevropa oşxonasining uyğunligi.</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="/menu" class="bg-gold hover:bg-amber-600 text-white font-semibold px-8 py-4 rounded-full text-lg transition shadow-xl">
                Menyuni köriş
            </a>
            <a href="/contact" class="bg-transparent border-2 border-white hover:bg-white hover:text-dark text-white font-semibold px-8 py-4 rounded-full text-lg transition">
                Boğlaniş
            </a>
        </div>
    </div>
</section>

<!-- Why us -->
<section class="py-20 md:py-28 bg-white">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-5xl font-serif font-bold text-dark mb-16">Nega aynan <span class="text-gold">Restoran Website?</span></h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            <div class="p-8 rounded-2xl bg-softgray hover-lift">
                <div class="text-gold text-4xl mb-5"><i class="fas fa-leaf"></i></div>
                <h3 class="text-2xl font-serif font-semibold mb-3">Faqat tabiiy mahsulotlar</h3>
                <p class="text-gray-600">Barça taomlar mahalliy fermerlardan keltirilgan eng yangi sabzavot va göştlardan tayyorlanadi.</p>
            </div>
            <div class="p-8 rounded-2xl bg-softgray hover-lift">
                <div class="text-gold text-4xl mb-5"><i class="fas fa-star"></i></div>
                <h3 class="text-2xl font-serif font-semibold mb-3">Mohir oşpazlar</h3>
                <p class="text-gray-600">Yevropa va Osiyo oşxonalarida tajribaga ega jamoamiz har bir taomga jon beradi.</p>
            </div>
            <div class="p-8 rounded-2xl bg-softgray hover-lift">
                <div class="text-gold text-4xl mb-5"><i class="fas fa-wine-glass-alt"></i></div>
                <h3 class="text-2xl font-serif font-semibold mb-3">Şinam muhit</h3>
                <p class="text-gray-600">Oilaviy keçki ovqat yoki iş uçraşuvlari uçun maxsus dizayn qilingan zonalar.</p>
            </div>
        </div>
    </div>
</section>

<!-- Popular dishes -->
<section class="py-20 bg-cream">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-5xl font-serif font-bold mb-6">Sevimli taomlar</h2>
        <p class="text-gray-600 max-w-2xl mx-auto mb-16">Mijozlarimiz eng köp buyurtma beradigan durdonalar</p>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="bg-white rounded-2xl overflow-hidden shadow-md hover-lift">
                <img src="https://images.unsplash.com/photo-1563379926898-05f4575a45d8?w=500&h=350&fit=crop&auto=format"
                    alt="Oş"
                    class="h-56 w-full object-cover"
                    loading="lazy"
                    width="500"
                    height="350">
                <div class="p-5">
                    <h4 class="font-serif font-bold text-xl">Töy Oşi</h4>
                    <p class="text-sm text-gray-500 mt-1">An'anaviy retsept</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl overflow-hidden shadow-md hover-lift">
                <img src="https://images.unsplash.com/photo-1594212699903-ec8a3eca50f5?w=500&h=350&fit=crop&auto=format"
                    alt="Manti"
                    class="h-56 w-full object-cover"
                    loading="lazy"
                    width="500"
                    height="350">
                <div class="p-5">
                    <h4 class="font-serif font-bold text-xl">Manti</h4>
                    <p class="text-sm text-gray-500 mt-1">Qözi göşti bilan</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl overflow-hidden shadow-md hover-lift">
                <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?w=500&h=350&fit=crop&auto=format"
                    alt="Şaşlik"
                    class="h-56 w-full object-cover"
                    loading="lazy"
                    width="500"
                    height="350">
                <div class="p-5">
                    <h4 class="font-serif font-bold text-xl">Şaşlik</h4>
                    <p class="text-sm text-gray-500 mt-1">Mol göşti, maxsus marinad</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl overflow-hidden shadow-md hover-lift">
                <img src="https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500&h=350&fit=crop&auto=format"
                    alt="Restoran Website salati"
                    class="h-56 w-full object-cover"
                    loading="lazy"
                    width="500"
                    height="350">
                <div class="p-5">
                    <h4 class="font-serif font-bold text-xl">Restoran Website salati</h4>
                    <p class="text-sm text-gray-500 mt-1">Yangi kökatlar bilan</p>
                </div>
            </div>
        </div>
        <div class="mt-12">
            <a href="/menu" class="inline-block border-2 border-gold text-gold hover:bg-gold hover:text-white font-semibold px-8 py-3 rounded-full transition">
                Töliq menyu <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</section>
@endsection