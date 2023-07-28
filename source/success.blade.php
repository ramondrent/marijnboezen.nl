@extends('_layouts.main')

@section('body')
<section class="mx-auto max-w-6xl">
    <div class="w-full bg-black mb-24" style="height: 1px;" data-aos="fade-up"></div>
    
    <div class="text-center mx-4">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8 mx-auto mb-4" data-aos="fade-up">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          
        <h3 class="text-2xl mb-4 font-cormorant uppercase" data-aos="fade-up" data-aos-delay="50">Thank you!</h3>
        <p class="mb-3" data-aos="fade-up" data-aos-delay="100">Je bericht is succesvol verzonden. Ik neem binnen 48 uur contact met je op.</p>
    </div>
    
    <div class="w-full bg-black my-24" style="height: 1px;" data-aos="fade-up" data-aos-delay="100"></div>
</section>
@endsection