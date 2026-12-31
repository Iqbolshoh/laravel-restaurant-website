@extends('layouts.app')

@section('title', 'Aloqa | Restoran Website')

@section('content')
<div class="bg-white py-16 md:py-24">
    <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
        <!-- Contact form -->
        <div>
            <h1 class="text-4xl md:text-5xl font-serif font-bold text-dark mb-6">Biz bilan <span class="text-gold">boğlaning</span></h1>
            <p class="text-gray-600 mb-10">Stol band qiliş, tadbirlar yoki savollar uçun xabar qoldiring.</p>

            <div id="contact-success" role="status" aria-live="polite" class="hidden mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-green-800">
                <i class="fas fa-check-circle mr-2"></i>
                <span>Xabaringiz qabul qilindi! Tez orada boğlanamiz.</span>
            </div>

            <form id="contact-form" class="space-y-6" novalidate>
                <div>
                    <label for="contact-name" class="block text-sm font-medium text-gray-700 mb-2">Ismingiz</label>
                    <input id="contact-name" name="name" type="text" autocomplete="name" required minlength="2" maxlength="100" placeholder="Ism va familiya" aria-describedby="contact-name-error" class="w-full px-5 py-3 border border-gray-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-gold focus:border-transparent transition aria-[invalid=true]:border-red-500">
                    <p id="contact-name-error" class="field-error hidden mt-2 text-sm text-red-600">Ismingizni kiriting (kamida 2 ta harf).</p>
                </div>
                <div>
                    <label for="contact-phone" class="block text-sm font-medium text-gray-700 mb-2">Telefon raqam</label>
                    <input id="contact-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" required pattern="\+?[0-9 \(\)\-]{9,20}" placeholder="+998 XX XXX XX XX" aria-describedby="contact-phone-error" class="w-full px-5 py-3 border border-gray-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-gold focus:border-transparent transition aria-[invalid=true]:border-red-500">
                    <p id="contact-phone-error" class="field-error hidden mt-2 text-sm text-red-600">Telefon raqamni töğri kiriting, masalan +998 90 123 45 67.</p>
                </div>
                <div>
                    <label for="contact-message" class="block text-sm font-medium text-gray-700 mb-2">Xabar matni</label>
                    <textarea id="contact-message" name="message" rows="4" required minlength="5" maxlength="2000" placeholder="Xabaringizni yozing..." aria-describedby="contact-message-error" class="w-full px-5 py-3 border border-gray-200 rounded-xl focus:outline-hidden focus:ring-2 focus:ring-gold focus:border-transparent transition aria-[invalid=true]:border-red-500"></textarea>
                    <p id="contact-message-error" class="field-error hidden mt-2 text-sm text-red-600">Xabar matnini yozing (kamida 5 ta belgi).</p>
                </div>
                <button type="submit" class="w-full bg-gold text-white font-semibold py-4 rounded-xl hover:bg-amber-700 transition shadow-lg text-lg">
                    Jönatiş <i class="fas fa-paper-plane ml-2"></i>
                </button>
            </form>

            <script>
                document.getElementById('contact-form').addEventListener('submit', function (event) {
                    event.preventDefault();
                    const form = event.target;
                    const success = document.getElementById('contact-success');
                    let firstInvalid = null;

                    form.querySelectorAll('input, textarea').forEach(function (field) {
                        if (field.value.trim() === '') field.value = '';
                        const valid = field.checkValidity();
                        field.setAttribute('aria-invalid', valid ? 'false' : 'true');
                        document.getElementById(field.id + '-error').classList.toggle('hidden', valid);
                        if (!valid && !firstInvalid) firstInvalid = field;
                    });

                    if (firstInvalid) {
                        success.classList.add('hidden');
                        firstInvalid.focus();
                        return;
                    }

                    form.reset();
                    success.classList.remove('hidden');
                });
            </script>
        </div>

        <!-- Address and contact details -->
        <div class="bg-softgray p-8 rounded-2xl shadow-xs">
            <h2 class="text-2xl font-serif font-bold mb-6">Manzil va aloqa</h2>
            <div class="space-y-6 text-gray-700">
                <div class="flex items-start gap-4">
                    <i class="fas fa-map-marker-alt text-gold text-xl mt-1"></i>
                    <div>
                        <p class="font-semibold">Manzil</p>
                        <p>Toşkent ş., Amir Temur köçasi, 55-uy</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <i class="fas fa-phone-alt text-gold text-xl mt-1"></i>
                    <div>
                        <p class="font-semibold">Telefon</p>
                        <p><a href="tel:+998712001010" class="hover:text-gold transition">+998 71 200 10 10</a></p>
                        <p><a href="tel:+998901234567" class="hover:text-gold transition">+998 90 123 45 67</a></p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <i class="fas fa-clock text-gold text-xl mt-1"></i>
                    <div>
                        <p class="font-semibold">Iş vaqti</p>
                        <p>Duşanba - Yakşanba: 10:00 – 23:00</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <i class="fas fa-envelope text-gold text-xl mt-1"></i>
                    <div>
                        <p class="font-semibold">Email</p>
                        <p><a href="mailto:info@restoranwebsite.uz" class="hover:text-gold transition">info@restoranwebsite.uz</a></p>
                    </div>
                </div>
            </div>

            <!-- Google Maps -->
            <div class="mt-8 rounded-xl overflow-hidden h-64 shadow-md">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2996.559982064123!2d69.2797373154254!3d41.311156979271!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x38ae8b0cc3c3e3e3%3A0x9b0b0b0b0b0b0b0b!2sAmir%20Temur%20Square!5e0!3m2!1sen!2s!4v1620000000000!5m2!1sen!2s"
                    width="100%"
                    height="100%"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="Restoran joylaşuvi">
                </iframe>
            </div>

            <!-- Social networks -->
            <div class="flex gap-4 mt-6 text-2xl">
                <a href="#" class="text-gold hover:text-amber-700 transition" aria-label="Instagram">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="#" class="text-gold hover:text-amber-700 transition" aria-label="Facebook">
                    <i class="fab fa-facebook"></i>
                </a>
                <a href="#" class="text-gold hover:text-amber-700 transition" aria-label="Telegram">
                    <i class="fab fa-telegram"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection