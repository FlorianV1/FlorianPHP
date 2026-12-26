<x-layouts.portfolio
    :profile="$profile"
    :colors="$colors"
    :overlay="$overlay"
    :overlayIntensity="$overlayIntensity"
    :sectionsOrder="$sectionsOrder"
    :navbarLinks="$navbarLinks"
    :nowItems="$nowItems"
    :projects="$projects"
    :experiences="$experiences"
    :education="$education"
    :skills="$skills"
    :services="$services"
    :testimonials="$testimonials"
    :stats="$stats"
    :seoPerson="$profile"
    :seoSchema="[
        '@type' => 'WebSite',
        'name' => App\Support\SiteBranding::get('full_name'),
        'url' => route('home'),
    ]"
/>
