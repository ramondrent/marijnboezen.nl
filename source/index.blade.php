---
page: 'Home'
---

@extends('_layouts.home')

@section('body')
<section class="bg-lightCreme py-24">
    <h2 class="text-center text-2xl mb-12 font-cormorant uppercase" data-aos="fade-up">Services</h2>
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 xl:gap-0 xl:flex-row items-top gap-y-12">
        <div class="mx-12" data-aos="fade-up" data-aos-delay="100">
            <h3 class="font-bold text-lg text-center font-roxborough font-thin">Social media marketing</h3>
            <p class="mt-8 text-justify" style="word-spacing:-1px;">Als social media marketeer met een passie voor yoga en zingeving begrijp ik de unieke behoeften van holistische ondernemers die zich richten op wellbeing. Door middel van consistente branding, community-building en het benutten van relevante trends, help ik ondernemers om hun impact te vergroten en een positieve invloed uit te oefenen op het leven van mensen. Met mijn expertise en strategische benadering kan ik je helpen jouw online aanwezigheid en merk te laten groeien.</p>
        </div>
        <div class="mx-12" data-aos="fade-up" data-aos-delay="150">
            <h3 class="font-bold text-lg text-center font-roxborough font-thin">Content creation</h3>
            <p class="mt-8 text-justify" style="word-spacing:-1px;">Door middel van content creatie kan ik helpen met het creëren van boeiende en waardevolle inhoud die de aandacht van de doelgroep trekt. Content creatie is belangrijk, omdat het je in staat stelt om je boodschap effectief over te brengen, je merkbekendheid te vergroten, verkeer te genereren, je merk zichtbaarder te maken en om waardevolle relaties op te bouwen met je publiek. Het is een essentieel onderdeel van een effectieve digitale marketingstrategie.</p>
        </div>
        <div class="mx-12" data-aos="fade-up" data-aos-delay="200">
            <h3 class="font-bold text-lg text-center font-roxborough font-thin">Authentic branding</h3>
            <p class="mt-8 text-justify" style="word-spacing:-1px;">Ik help holistische ondernemers een sterke en consistente merkidentiteit op te bouwen. Door middel van doelgerichte strategieën en creatieve aanpakken kan ik ondernemers helpen om zich te onderscheiden en een blijvende indruk achter te laten bij hun doelgroep. Een sterke branding vormt de essentie van wat jouw bedrijf vertegenwoordigt en hoe het wordt waargenomen door zowel bestaande klanten als potentiële klanten.</p>
        </div>
    </div>
</section>

<section class="mx-auto py-24">
    <div class="text-center max-w-4xl mx-auto">
        <h4 class="text-2xl mb-8 font-cormorant uppercase" data-aos="fade-up">About</h4>
        <p class="mb-3 mx-8" data-aos="fade-up" data-aos-delay="100">Met een diepe passie voor social media marketing en een sterke affiniteit voor ondernemers die zich richten op zingeving en wellbeing, help ik graag mee om een diepe en betekenisvolle connectie te creëren met hun doelgroep.</p>
        <div style="height: 60px; width:1px; background-color: black; margin: 40px auto;" data-aos="fade-up" data-aos-delay="150"></div>
        <a href="/about" class="underline" data-aos="fade-up" data-aos-delay="200">Read more about me</a>
    </div>
    
    <div class="my-20 max-w-7xl mx-auto">
        <div class="col-span-1"></div>
        <div class="col-span-4 border-t border-gray-900 mx-8"></div>
    </div>

    <div class="text-center max-w-4xl mx-auto">
        <h4 class="text-2xl mb-8 font-cormorant uppercase" data-aos="fade-up">Lovely words from clients</h4>
        <p class="mb-3 mx-8" data-aos="fade-up" data-aos-delay="100">'Dankzij Marijn haar visie heeft onze zen studio Kasshenbinti meer naamsbekendheid gekregen op Curaçao. Marijn heeft de branding van Kasshenbinti een duidelijke richting gegeven. Haar communicatie werd als heel prettig, warm en empathisch ervaren, belangrijk voor een zen studio waar bewustwording en persoonlijke ontwikkeling centraal staan. Marijn heeft een prachtige minimalistische persoonlijke stijl en kan zich daarnaast intuïtief goed afstemmen op de klant.'</p>
        <p class="pt-2" data-aos="fade-up" data-aos-delay="200">- Kasshenbinti</p>
    </div>
</section>

<div class="mb-24 max-w-7xl mx-auto">
    <div class="col-span-1"></div>
    <div class="col-span-4 border-t border-gray-900 mx-8"></div>
</div>
@endsection
