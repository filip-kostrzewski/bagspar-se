@extends('layouts.app')

@section('title', 'Guider för fönsterverkstaden — Bågspår')
@section('meta_description', 'Praktiska guider om märkning, arbetskort, bilder före och efter och projektrapport för fönsterverkstäder.')

@section('content')
<main id="main" class="guide-page page-shell">
    <a class="text-link guide-page__back" href="{{ route('home') }}">← Tillbaka till Bågspår</a>
    <p class="eyebrow">GUIDER</p>
    <h1 class="display-heading">Guider för verkstaden</h1>
    <div class="guide-page__body body-copy">
        <p>Guiderna beskriver hur en båge märks, hur arbetskortet följer den genom verkstaden och hur bilder och steg kan samlas i en projektrapport. De är praktiska rutiner. De lovar inte hur ett arbete blir.</p>

        <h2>Dokumentera en fönsterrenovering</h2>
        <p>Märkning, bilder före och efter per båge, arbetsstegen och projektrapporten till kunden eller föreningen, i en och samma genomgång.</p>
        <p><a href="{{ route('guides.document-renovation') }}">Läs guiden om att dokumentera en fönsterrenovering</a></p>

        <h2>Rapport till bostadsrättsföreningen</h2>
        <p>Underlaget till en bostadsrättsförening efter fönsterrenoveringen: en rad per båge, bilder före och efter, steg och anteckningar, samlat i en projektrapport som PDF.</p>
        <p><a href="{{ route('guides.brf-report') }}">Läs guiden om rapport till bostadsrättsföreningen</a></p>

        <h2>Mottagningsprotokoll</h2>
        <p>Skick och bild före per båge när bågarna hämtas, och kundens godkännande via länk eller på plats, samlat i ett protokoll som PDF.</p>
        <p><a href="{{ route('guides.intake-protocol') }}">Läs guiden om mottagningsprotokoll för fönsterbågar</a></p>

        <h2>Rotavdrag</h2>
        <p>Vilken del av en fönsterrenovering som ger rotavdrag enligt Skatteverket, och hur tid på plats, tid i verkstaden och material hålls isär per båge.</p>
        <p><a href="{{ route('guides.rot') }}">Läs guiden om rotavdrag vid fönsterrenovering</a></p>

        <h2>Fönsterinventering</h2>
        <p>Hur verkstaden gör en fönsterinventering för en bostadsrättsförening eller fastighetsägare: ID per fönster, bilder, skador, åtgärd och prioritet, och hur protokollet blir en offert.</p>
        <p><a href="{{ route('guides.inventory') }}">Läs guiden om fönsterinventering</a></p>

        <h2>Offert</h2>
        <p>Hur verkstaden bygger en offert med en rad per båge, tydligt pris före rotavdrag, giltighetstid och kundens godkännande med namn via länk.</p>
        <p><a href="{{ route('guides.quote') }}">Läs guiden om offert för fönsterrenovering</a></p>

        <h2>Kulturvärden</h2>
        <p>Vad varsamhetskravet och förvanskningsförbudet i PBL betyder när bågar renoveras i äldre hus, och hur arbetet dokumenteras per båge.</p>
        <p><a href="{{ route('guides.heritage') }}">Läs guiden om fönsterrenovering i kulturhistoriskt värdefulla hus</a></p>

        <h2>Efterkalkyl</h2>
        <p>Hur verkstaden skriver tid och material på varje båge, jämför med offerten och använder siffrorna när nästa offert ska räknas.</p>
        <p><a href="{{ route('guides.costing') }}">Läs guiden om efterkalkyl för fönsterrenovering</a></p>

        <h2>Reklamation</h2>
        <p>Vad konsumenttjänstlagen säger om reklamation av fönsterrenovering och vad verkstaden bör dokumentera per båge vid mottagning, i arbetet och vid leverans.</p>
        <p><a href="{{ route('guides.complaint') }}">Läs guiden om reklamation efter fönsterrenovering</a></p>

        <h2>Dokumentation vid öppningen</h2>
        <p>Vilka uppgifter som ska skrivas innan bågen lossas: plats, skick, glas, material, bilder och det första steget.</p>
        <p><a href="{{ route('guides.documentation') }}">Läs vad som ska följa med bågen</a></p>

        <h2>Arbetskort</h2>
        <p>Ett kort per båge, med plats, anteckningar, bilder, QR-etikett och stegen från mottagen till klar.</p>
        <p><a href="{{ route('guides.work-card') }}">Läs om arbetskort för fönsterbågar</a></p>

        <h2>Märkning</h2>
        <p>Hur numret skrivs så att samma båge kommer tillbaka till samma öppning, och hur QR-etiketten förhåller sig till lappen.</p>
        <p><a href="{{ route('guides.marking') }}">Läs om märkning av fönsterbågar</a></p>
    </div>
</main>
@endsection

@include('partials.article-schema', [
    'headline' => 'Guider för verkstaden',
    'description' => 'Praktiska guider om märkning, arbetskort, bilder före och efter och projektrapport för fönsterverkstäder.',
    'pageUrl' => route('guides.index'),
])
