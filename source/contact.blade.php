---
page: 'Contact'
---

@extends('_layouts.main')

@section('body')
<section class="mx-auto max-w-6xl">
    <div class="w-full bg-black mb-24" style="height: 1px;" data-aos="fade-up"></div>
    
    <div class="text-center mx-4">
        <h3 class="text-2xl mb-4 font-cormorant uppercase" data-aos="fade-up" data-aos-delay="50">Let's work together</h3>
        <p class="mb-3" data-aos="fade-up" data-aos-delay="100">Neem contact met mij op om een online afspraak in te plannen of voor verdere vragen.</p>
        
        <form name="contact" method="post" action="/success" data-netlify="true" data-netlify-honeypot="bot-field" class="space-y-4 max-w-xl mx-auto mt-16" data-aos="fade-up" data-aos-delay="200">
            <input type="hidden" name="form-name" value="contact" />
            <p hidden>
                <label>Don’t fill this out: <input name="bot-field" /></label>
            </p>
            <div>
                <input type="text" name="name" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm focus:ring-gray-900 focus:border-gray-900 block w-full p-2.5 font-roxborough" placeholder="Naam" required>
            </div>
            <div>
                <input type="email" name="email" class="block p-3 w-full text-sm text-gray-900 bg-gray-50 border border-gray-300 focus:ring-gray-900 focus:border-gray-900 font-roxborough" placeholder="E-mail" required>
            </div>
            <div class="sm:col-span-2">
                <textarea name="message" rows="6" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 border border-gray-300 focus:ring-gray-900 focus:border-gray-900 font-roxborough" placeholder="Waar kan ik je mee helpen?" required></textarea>
            </div>
            <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white py-1 px-4 font-cormorant">Send message</button>
        </form>
    </div>
    
    <div class="w-full bg-black my-24" style="height: 1px;"></div>
</section>
@endsection