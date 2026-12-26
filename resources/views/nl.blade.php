@php
    use App\Support\SiteBranding;

    $services = [
        ['Website op maat', 'Een snelle website die je zelf beheert. Teksten, foto\'s en pagina\'s pas je aan in een overzichtelijk beheerpaneel.'],
        ['Webshop of boekingssysteem', 'Online verkopen of reserveringen aannemen, met online betalen, automatische bevestigingsmails en een overzicht van alle bestellingen.'],
        ['Bedrijfssoftware', 'Een eigen systeem voor klanten, planning, uren of facturen, in plaats van losse Excel-bestanden en dubbel invoerwerk.'],
        ['Koppelingen en onderhoud', 'Je website laten samenwerken met bijvoorbeeld een betaalprovider, Google-reviews of je nieuwsbrief. En updates als alles eenmaal draait.'],
    ];

    /** Dutch copy per project slug; a project only shows while it is posted in the CMS. */
    $work = [
        'roadtrip-eventsnl' => 'Website met boekingssysteem voor een organisator van autoreizen. Klanten boeken en betalen online, het team beheert reizen, boekingen en deelnemers in één beheerpaneel.',
        'techno-events' => 'Eigen platform dat automatisch evenementen verzamelt van de websites van organisatoren en ze samenbrengt in één doorzoekbare agenda.',
        'bingomc' => 'Minecraft-server met spelersstatistieken, eigen bingokaarten en een openbare API, voor spelers op Java en Bedrock.',
    ];

    $faq = [
        ['Wat kost een website of applicatie op maat?', 'Dat hangt af van wat het systeem moet kunnen. Een informatieve website is veel minder werk dan een boekingssysteem met betalingen. Stuur een korte omschrijving, dan bespreken we wat je nodig hebt.'],
        ['Kan ik de website zelf aanpassen?', 'Ja. Je krijgt een beheerpaneel waarin je teksten, foto\'s en gegevens zelf wijzigt, zonder technische kennis.'],
        ['Ik heb al een WordPress-website. Kan die worden omgezet?', 'Ja. Bestaande teksten, foto\'s en producten kunnen mee naar de nieuwe website. Oude links worden doorgestuurd, zodat bezoekers en Google de juiste pagina blijven vinden.'],
        ['Waarom Laravel?', 'Laravel is een veelgebruikt PHP-framework. Je zit dus niet vast aan een gesloten systeem: ook een andere Laravel-ontwikkelaar kan met de code verder.'],
    ];
@endphp

<x-layouts.portfolio
    :profile="$profile"
    :colors="$colors"
    :navbarLinks="[
        ['label' => 'Diensten', 'url' => '#diensten'],
        ['label' => 'Projecten', 'url' => '#projecten'],
        ['label' => 'Vragen', 'url' => '#vragen'],
        ['label' => 'Contact', 'url' => '#contact'],
        ['label' => 'English', 'url' => route('home')],
    ]"
    seoTitle="Website of webapplicatie op maat laten maken | {{ SiteBranding::get('full_name') }}"
    seoDescription="Website, webshop, boekingssysteem of bedrijfssoftware op maat laten maken? Ik bouw met Laravel en Filament voor ondernemers in Nederland. Neem contact op."
    :seoSchema="[
        '@type' => 'Service',
        'name' => 'Websites en webapplicaties op maat',
        'serviceType' => 'Webontwikkeling',
        'url' => route('nl'),
        'areaServed' => ['@type' => 'Country', 'name' => 'Nederland'],
        'provider' => ['@type' => 'Person', 'name' => SiteBranding::get('full_name'), 'url' => route('home')],
    ]"
>
    <header class="case__header">
        <div class="pf-container pf-container--narrow-mobile">
            <h1 class="case__title">Website of webapplicatie op maat laten maken</h1>
            <p class="case__outcome">
                Ik ben {{ SiteBranding::get('full_name') }}, softwareontwikkelaar in Nederland. Ik bouw websites, webshops,
                boekingssystemen en bedrijfssoftware voor ondernemers. Je hebt direct contact met degene die het bouwt.
            </p>
            <div class="case__links">
                <a href="#contact" class="hero__cta hero__cta--primary">Bespreek je project</a>
                <a href="#projecten" class="hero__cta hero__cta--secondary">Bekijk projecten</a>
            </div>
        </div>
    </header>

    <section id="diensten" class="services">
        <div class="pf-container pf-container--narrow-mobile">
            <div class="section-head services__head">
                <h2 class="section-head__title">Wat ik voor je maak</h2>
            </div>
            <div class="services__grid services__grid--pairs">
                @foreach($services as [$title, $text])
                    <article class="service-card">
                        <h3 class="service-card__title">{{ $title }}</h3>
                        <p class="service-card__desc">{{ $text }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    @if($projects->whereIn('slug', array_keys($work))->isNotEmpty())
        <section id="projecten" class="services">
            <div class="pf-container pf-container--narrow-mobile">
                <div class="section-head services__head">
                    <h2 class="section-head__title">Projecten</h2>
                </div>
                <div class="services__grid">
                    @foreach($work as $slug => $text)
                        @continue(! $project = $projects->firstWhere('slug', $slug))
                        <article class="proj-card">
                            <h3 class="proj-card__title proj-card__title--sm">{{ $project->title }}</h3>
                            <p class="proj-card__desc proj-card__desc--sm">{{ $text }}</p>
                            <div class="proj-card__links">
                                @if($project->hasCaseStudy())
                                    <a href="{{ route('case-study', $project) }}" hreflang="en" class="proj-card__link proj-card__link--primary">Lees meer over {{ $project->title }} (Engels) →</a>
                                @elseif($project->live_url)
                                    <a href="{{ $project->live_url }}" target="_blank" rel="noopener noreferrer" class="proj-card__link">Bekijk {{ $project->title }} →</a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section id="vragen" class="services">
        <div class="pf-container pf-container--narrow-mobile">
            <div class="section-head services__head">
                <h2 class="section-head__title">Veelgestelde vragen</h2>
            </div>
            <div class="case__body">
                @foreach($faq as [$question, $answer])
                    <h3>{{ $question }}</h3>
                    <p>{{ $answer }}</p>
                @endforeach
            </div>
        </div>
    </section>

    <x-portfolio.contact :profile="$profile" />
</x-layouts.portfolio>
