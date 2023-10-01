---
page: 'About'
---

@extends('_layouts.main')

@section('body')
<section class="mx-auto max-w-6xl">
    <div class="w-full bg-black mb-16" style="height: 1px;"></div>

    <div class="flex flex-col md:flex-row content-center">
        <div class="flex-1 p-8 md:p-16 text-justify">
            <h1 class="text-2xl font-cormorant uppercase" data-aos="fade-up" data-aos-delay="50">Hi, ik ben Marijn</h1>
            <p class="mt-4" data-aos="fade-up" data-aos-delay="100">Met een diepe passie voor social media marketing en een sterke affiniteit voor ondernemers die zich richten op zingeving en wellbeing help ik graag om een diepe en betekenisvolle connectie te creëren met hun doelgroep.</p>

            <p class="mt-4" data-aos="fade-up" data-aos-delay="150">Ik ben toegewijd om hen online te helpen groeien, hun online aanwezigheid te vergroten en een betrokken community op te bouwen.</p>

            <p class="mt-4 mb-6" data-aos="fade-up" data-aos-delay="200">Samen met holistische ondernemers streef ik ernaar om de wereld van wellbeing & mindfulness te laten bloeien en een positieve impact te hebben op het leven van mensen. Ik kijk ernaar uit om samen te werken en te ontdekken hoe we jouw onderneming kunnen laten groeien op sociale media. Neem gerust contact met me op en laten we samen aan de slag gaan!</p>
            
            <a href="/contact" class="bg-gray-800 hover:bg-gray-900 text-white py-1 px-4 font-cormorant" data-aos="fade-up" data-aos-delay="200">
                Let's connect
            </a>
        </div>
        <div class="flex-1 p-8 md:p-16">
            <img src="https://res.cloudinary.com/drentmedia/image/upload/f_auto,q_auto/cvpwsyw4ij0b17ar0j74" alt="Marijn Boezen" sizes="sm:100vw md:50vw lg:400px" format="webp" loading="lazy" class="w-full" data-aos="fade-up" data-aos-delay="250" />
        </div>
    </div>

    <div class="w-full bg-black mb-24 mt-16" style="height: 1px;"></div>
</section>
@endsection
