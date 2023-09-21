---
page: 'Services'
---

@extends('_layouts.services')

@section('body')
<section class="bg-lightCreme py-24 mx-auto">
    <h2 class="text-center text-2xl mb-12 font-cormorant uppercase" data-aos="fade-up">Services</h2>
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-3 lg:gap-16 md:flex-row items-top space-y-12 lg:space-y-0">
        <div class="mx-20" data-aos="fade-up" data-aos-delay="100">
            <h6 class="font-thin text-lg text-center font-roxborough">Pakket 1</h6>
            <span class="text-center block text-[#939293]">Maandelijks €295</span>
            <ul class="list-disc mt-8">
                <li>Restyling Instagram (eenmalig als we van start gaan)</li>
                <li>Content creatie & editing</li>
                <li><strong><i>4 posts per maand</i></strong></li>
                <li><strong><i>4 stories per maand</i></strong></li>
                <li><strong><i>1 reels per maand</i></strong></li>
                <li>Uitgewerkte contentplanning</li>
                <li>Schrijven passende captions</li>
                <li>Implementeren hashtags</li>
                <li>Inplannen van posts</li>
                <li>Mail contact wanneer nodig</li>
            </ul>
        </div>
        <div class="mx-20" data-aos="fade-up" data-aos-delay="150">
            <h6 class="font-thin text-lg text-center font-roxborough">Pakket 2</h6>
            <span class="text-center block text-[#939293]">Maandelijks €495</span>
            <ul class="list-disc mt-8">
                <li>Restyling Instagram (eenmalig als we van start gaan)</li>
                <li>Content creatie & editing</li>
                <li><strong><i>8 posts per maand</i></strong></li>
                <li><strong><i>8 stories per maand</i></strong></li>
                <li><strong><i>2 reels per maand</i></strong></li>
                <li>Uitgewerkte contentplanning</li>
                <li>Schrijven passende captions</li>
                <li>Implementeren hashtags</li>
                <li>Inplannen van posts</li>
                <li>Mail of Whatsapp contact wanneer nodig</li>
            </ul>
        </div>
        <div class="mx-20" data-aos="fade-up" data-aos-delay="200">
            <h6 class="font-thin text-lg text-center font-roxborough">Pakket 3</h6>
            <span class="text-center block text-[#939293]">Maandelijks €695</span>
            <ul class="list-disc mt-8">
                <li>Restyling Instagram (eenmalig als we van start gaan)</li>
                <li>Content creatie & editing</li>
                <li><strong><i>12 posts per maand</i></strong></li>
                <li><strong><i>12 stories per maand</i></strong></li>
                <li><strong><i>3 reels per maand</i></strong></li>
                <li>Uitgewerkte contentplanning</li>
                <li>Schrijven passende captions</li>
                <li>Implementeren hashtags</li>
                <li>Inplannen van posts</li>
                <li>Telefonisch, mail of Whatsapp contact wanneer nodig</li>
            </ul>
        </div>
    </div>
    <div class="mx-auto w-full text-center mt-16" data-aos="fade-up">
        <p class="text-sm text-[#939293] mb-6">*Alle prijzen zijn exclusief de opstartkosten en 21% BTW</p>
        <a href="/contact" class="bg-gray-800 hover:bg-gray-900 text-white py-1 px-4 font-cormorant">
            Let's connect
        </a>
    </div>
</section>
<section class="mx-auto py-24">
    <div class="text-center max-w-4xl mx-auto pb-8">
        <h3 class="text-2xl mb-12 font-cormorant uppercase" data-aos="fade-up">Werkwijze</h3>
        <p class="mb-3 mx-8" data-aos="fade-up" data-aos-delay="100">Via de website stuur je mij een bericht waarin je kort vertelt waarmee ik je kan helpen. Hierna plannen we een kennismakingsgesprek in, waarin we dieper ingaan op hoe ik je online kan helpen groeien. Na ons gesprek start ik met het opstellen van het strategieplan. Bij akkoord plannen we een online afspraak in om de strategie te bespreken. Vervolgens ga ik aan de slag met het opstellen van een contentplanning, waarna er shoots ingepland kunnen worden. Je hebt de mogelijkheid om de contentplanning online te bekijken en eventuele opmerkingen toe te voegen.</p>
        <p class="mb-3 mx-8 mb-8" data-aos="fade-up" data-aos-delay="150">Wat jij aanlevert, is een brandbook/huisstijl (indien die aanwezig is). Gedurende de samenwerking zorg jij voor de nodige informatie die ik nodig heb om de content te creëren. De opstart die bestaat uit onder andere het kennismakingsgesprek, het ontwikkelen van de social media strategie, de strategie meeting, het maken van de contentplanning en een social profile check kost eenmaling €100.</p>
        <a href="/contact" class="bg-gray-800 hover:bg-gray-900 text-white py-1 px-4 font-cormorant" data-aos="fade-up" data-aos-delay="200">
            Neem contact op
        </a>
    </div>
    
    <div class="mt-20 max-w-7xl mx-auto">
        <div class="col-span-1"></div>
        <div class="col-span-4 border-t border-gray-900 mx-8"></div>
    </div>
</section>
@endsection