@php
    use App\Support\SiteBranding;

    $isDutch = app()->getLocale() === 'nl';
    $name = SiteBranding::get('full_name');
    $home = route($isDutch ? 'nl' : 'home');
    $usesBugsnag = config('services.bugsnag.browser_key') || config('bugsnag.api_key');
@endphp

<x-layouts.portfolio
    :profile="$profile"
    :colors="$colors"
    :navbarLinks="$isDutch ? [
        ['label' => 'Home', 'url' => $home],
        ['label' => 'Contact', 'url' => $home . '#contact'],
        ['label' => 'English', 'url' => route('privacy')],
    ] : [
        ['label' => 'Home', 'url' => $home],
        ['label' => 'Contact', 'url' => $home . '#contact'],
        ['label' => 'Nederlands', 'url' => route('nl.privacy')],
    ]"
    :seoTitle="($isDutch ? 'Privacyverklaring' : 'Privacy') . ' | ' . $name"
    :seoDescription="$isDutch
        ? 'Welke gegevens deze website bewaart, waarom, hoe lang, en hoe je ze laat verwijderen.'
        : 'What this website stores, why, for how long, and how to have it removed.'"
>
    <header class="case__header">
        <div class="pf-container pf-container--narrow-mobile">
            <h1 class="case__title">{{ $isDutch ? 'Privacyverklaring' : 'Privacy' }}</h1>
        </div>
    </header>

    <div class="pf-container pf-container--narrow-mobile">
        <div class="case__body">
            @if($isDutch)
                <p>
                    Deze website is van {{ $name }}. Ik ben verantwoordelijk voor de gegevens die hier binnenkomen.
                    @if($profile?->email) Vragen? Mail naar <a href="mailto:{{ $profile->email }}">{{ $profile->email }}</a>. @endif
                </p>

                <h2>Wat ik bewaar</h2>
                <h3>Als je het contactformulier invult</h3>
                <p>Je naam, e-mailadres en bericht. Ik gebruik die alleen om je te antwoorden en, als we gaan samenwerken, voor de voorbereiding daarvan. Ik bewaar ze zolang dat daarvoor nodig is. Je kunt altijd vragen om ze te verwijderen.</p>
                <h3>Als je de website bezoekt</h3>
                <p>Ik tel welke pagina's worden bekeken en via welke website bezoekers binnenkomen, om de site te verbeteren. Je IP-adres komt niet in die telling: ik bewaar alleen een code die elke dag verandert en niet naar jou te herleiden is. Na twaalf maanden worden deze tellingen verwijderd.</p>
                <h3>Technische gegevens</h3>
                <p>Voor de werking en beveiliging verwerkt de server tijdelijk je IP-adres en browsertype, in sessiegegevens en serverlogboeken.</p>

                <h2>Cookies</h2>
                <p>Alleen twee noodzakelijke cookies: een voor je sessie en een die het contactformulier beveiligt. Geen advertentie- of volgcookies.</p>

                <h2>Wie de gegevens nog meer ziet</h2>
                <p>
                    Ik verkoop je gegevens niet. Ze staan bij de partijen die de hosting en e-mail van deze website verzorgen.
                    @if($usesBugsnag) Gaat er iets mis op de site, dan stuurt die een foutmelding naar Bugsnag, met technische gegevens zoals je IP-adres, je browser en de pagina. Bugsnag meet ook hoe snel pagina's laden. @endif
                </p>

                <h2>Je rechten</h2>
                <p>Je mag je gegevens inzien, laten aanpassen of laten verwijderen, en bezwaar maken tegen het gebruik ervan. Stuur me daarvoor een bericht. Kom je er met mij niet uit, dan kun je een klacht indienen bij de <a href="https://autoriteitpersoonsgegevens.nl">Autoriteit Persoonsgegevens</a>.</p>
            @else
                <p>
                    This website belongs to {{ $name }}. I am responsible for the data that comes in here.
                    @if($profile?->email) Questions? Email <a href="mailto:{{ $profile->email }}">{{ $profile->email }}</a>. @endif
                </p>

                <h2>What I store</h2>
                <h3>When you use the contact form</h3>
                <p>Your name, email address and message. I only use them to reply and, if we are going to work together, to prepare for that. I keep them for as long as that takes. You can always ask me to delete them.</p>
                <h3>When you visit the website</h3>
                <p>I count which pages are viewed and which website visitors came from, to improve the site. Your IP address is not part of that count: I only keep a code that changes every day and cannot be traced back to you. These counts are deleted after twelve months.</p>
                <h3>Technical data</h3>
                <p>To work and stay secure, the server temporarily processes your IP address and browser type, in session data and server logs.</p>

                <h2>Cookies</h2>
                <p>Only two necessary cookies: one for your session and one that protects the contact form. No advertising or tracking cookies.</p>

                <h2>Who else sees the data</h2>
                <p>
                    I do not sell your data. It is stored with the companies that provide the hosting and email for this website.
                    @if($usesBugsnag) If something breaks on the site, it sends an error report to Bugsnag with technical data such as your IP address, browser and the page. Bugsnag also measures how fast pages load. @endif
                </p>

                <h2>Your rights</h2>
                <p>You may see, correct or delete your data, and object to its use. Send me a message to do so. If we cannot work it out, you can file a complaint with the <a href="https://autoriteitpersoonsgegevens.nl">Dutch Data Protection Authority</a>.</p>
            @endif
        </div>
    </div>
</x-layouts.portfolio>
