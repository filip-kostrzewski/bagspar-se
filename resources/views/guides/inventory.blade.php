@extends('layouts.app')

@section('title', 'Fönsterinventering: protokoll per fönster — Bågspår')
@section('meta_description', 'Så gör fönsterverkstaden en fönsterinventering för BRF och fastighetsägare: ID per fönster, bilder, skador, åtgärd och prioritet – och sedan offert.')

@section('content')
<main id="main" class="guide-page page-shell">
    <a class="text-link guide-page__back" href="{{ route('guides.index') }}">← Alla guider</a>
    <p class="eyebrow">INVENTERING</p>
    <h1 class="display-heading">Fönsterinventering: så gör verkstaden ett protokoll per fönster</h1>
    <div class="guide-page__body body-copy">
        <p>En bostadsrättsförening eller fastighetsägare som funderar på att renovera fönstren behöver först veta vad de har. Hur många fönster finns det, vilket skick är de i och vad behöver göras med vart och ett? Svaret är en fönsterinventering. För en fönsterverkstad är den ofta det första steget mot ett uppdrag, och underlaget som offerten bygger på. Den här guiden går igenom vad en inventering är, vem som beställer den, vad protokollet bör innehålla och hur det blir en offert.</p>

        <aside class="guide-download" aria-labelledby="inventory-template-title">
            <h2 id="inventory-template-title">Ladda ner gratis mall för fönsterinventering (Excel/CSV)</h2>
            <p>Mallen har kolumner för ID, placering, typ, skick på karm, båge, glas, kitt och beslag, prioritet, åtgärdsförslag och foto-ID, plus två ifyllda exempelrader. Den öppnas direkt i Excel med å, ä och ö på rätt plats.</p>
            <p>
                <a class="button" href="{{ route('templates.window-inventory') }}" download onclick="if (typeof window.gtag === 'function') { window.gtag('event', 'download_template', { template_name: 'fonsterinventering_csv', page_path: window.location.pathname }); }">Ladda ner mallen (CSV)</a>
            </p>
            <p>Vill du samla inventering, foton och arbetskort i mobilen istället? <a href="{{ route('home') }}#kontakt">Anmäl intresse för pilot →</a></p>
        </aside>

        <h2>Vad är en fönsterinventering?</h2>
        <p>En fönsterinventering är en systematisk genomgång av en byggnads fönster, där varje fönster får ett eget ID och skicket skrivs ner för sig. Resultatet är ett protokoll med skador, förslag på åtgärd och prioritet per fönster.</p>
        <p>Riksantikvarieämbetet beskriver arbetssättet i skriften <a href="https://www.raa.se/publicerat/9789172095892.pdf" rel="noopener">Fönster – historik och råd vid renovering</a>. När det är osäkert om fönstren behöver normalt underhåll eller mer omfattande reparationer bör arbetet enligt skriften börja med en systematisk besiktning av varje fönster för sig. En sådan inventering ger underlag för en mer exakt kostnadsberäkning, och utan besiktning är det lätt att döma ut fönster som skulle gå att bevara. På mindre hus besiktigas alla fönster. På större kan det räcka att först gå igenom ett representativt urval, till exempel fönster i varje väderstreck och av samma ålder och utförande.</p>

        <h2>Vem beställer en inventering?</h2>
        <ul>
            <li><strong>Bostadsrättsföreningar</strong> som ska planera underhållet, ta ställning till renovering eller byte, eller vill kunna jämföra offerter på samma underlag.</li>
            <li><strong>Fastighetsägare och förvaltare</strong> som vill veta vilka fönster som måste åtgärdas först och vilka som kan vänta.</li>
            <li><strong>Ägare av kulturhistoriskt värdefulla byggnader.</strong> Enligt plan- och bygglagen ska ändringar av alla byggnader göras varsamt, och en byggnad som är särskilt värdefull får inte förvanskas. Boverket förklarar <a href="https://www.boverket.se/sv/PBL-kunskapsbanken/teman/kulturvarden/kulturvarden-i-plan---och-bygglagen/krav-pa-byggnadsverk-och-tomter/varsamhetskravet/" rel="noopener">varsamhetskravet</a> och <a href="https://www.boverket.se/sv/PBL-kunskapsbanken/teman/kulturvarden/kulturvarden-i-plan---och-bygglagen/krav-pa-byggnadsverk-och-tomter/forvanskningsforbudet/" rel="noopener">förvanskningsförbudet</a>. För ett byggnadsminne krävs länsstyrelsens tillstånd för ändringar som strider mot skyddsbestämmelserna, till exempel byte av fönster. Länsstyrelsen får då ställa villkor om hur ändringen ska utföras och om den dokumentation som behövs, se Riksantikvarieämbetets <a href="https://www.raa.se/stod/vagledning-byggnadsminnen-3-kap-kml/14-tillstand-till-andring-i-strid-mot-skyddsbestammelserna/" rel="noopener">vägledning om byggnadsminnen</a>.</li>
        </ul>
        <p>Mer om varsamhet och dokumentation i äldre hus finns i guiden om <a href="{{ route('guides.heritage') }}">fönsterrenovering i kulturhistoriskt värdefulla hus</a>. Det här är praktiska råd, inte juridisk rådgivning.</p>

        <h2>Märk fönstren innan ni börjar</h2>
        <p>Inventeringen står och faller med att varje fönster har ett ID som går att hitta igen: i protokollet, på ritningen, i offerten och senare på bågen i verkstaden. Riksantikvarieämbetets skrift beskriver hur fönster traditionellt littreras med romerska siffror, och att besiktningsblanketten ska littreras på samma sätt som bågarna, med rummet angivet och med höger, vänster och överbåge. Skriften betonar också att systemet ska gå att koppla till plan- och fasadritningar.</p>
        <p>Vilket system ni väljer spelar mindre roll än att det är ett och samma hela vägen. Ett sätt är att bygga ID:t av våning, rum, fönster och båge, till exempel 2-KÖK-F1 för fönstret och 2-KÖK-F1-B2 för en av dess bågar. Hur räkningen görs står i guiden om <a href="{{ route('guides.marking') }}">märkning av fönsterbågar</a>. Bestäm räkningen innan det första fönstret och skriv den på protokollets första sida, så att den som renoverar senare räknar likadant.</p>

        <h2>Vad protokollet ska innehålla</h2>
        <p>Skriv en rad eller ett blad per fönster, med samma rubriker varje gång:</p>
        <ul>
            <li><strong>ID och placering:</strong> våning, lägenhet eller rum, fasad eller väderstreck.</li>
            <li><strong>Typ och utförande:</strong> till exempel kopplade bågar, antal lufter, spröjs, överljus och om fönstret öppnas inåt eller utåt.</li>
            <li><strong>Bilder:</strong> en översiktsbild av hela fönstret och närbilder på varje skada. Märk bilderna med fönstrets ID.</li>
            <li><strong>Kitt:</strong> sitter det, har det spruckit eller släppt, saknas det?</li>
            <li><strong>Färg:</strong> flagning, sprickor och slitage, särskilt på nederdelar och droppnäsor.</li>
            <li><strong>Trä och röta:</strong> mjukt trä, sprickor och tidigare lagningar, särskilt i bottenstycken på karm och båge.</li>
            <li><strong>Beslag:</strong> gångjärn, hakar och spanjoletter – hela, glappa, rostiga eller saknade.</li>
            <li><strong>Glas:</strong> spruckna eller lösa rutor, och om det finns äldre glas som ska sparas.</li>
            <li><strong>Funktion:</strong> går fönstret att öppna och stänga, och sluter det tätt?</li>
            <li><strong>Åtgärdsförslag:</strong> vad som behöver göras, till exempel kittning och målning, trälagning eller byte av en del.</li>
            <li><strong>Prioritet:</strong> till exempel akut, inom ett par år eller vid nästa ordinarie underhåll. Skriv i protokollet vad varje nivå betyder.</li>
        </ul>
        <p>Lägg till en sammanställning sist: hur många fönster som hamnar i varje åtgärd och prioritet. Det är den siffran styrelsen eller förvaltaren läser först. I Riksantikvarieämbetets exempel från kvarteret Sparven i Stockholm fördes noteringarna in direkt på planritningarna och sammanfattades i ett protokoll. Det visade att skadorna på bågarna främst satt i droppnäsor och glasningslister av trä, alltså delar som tar mycket fukt, och att de flesta karmar var i gott skick.</p>

        <h2>Från inventering till offert</h2>
        <ol>
            <li><strong>Gruppera fönstren efter typ och åtgärd.</strong> Fönster med samma utförande och samma skador kan prissättas på samma sätt. I skriftens exempel från Klintehus i Ystad delades fönstren in i typer efter inventeringen.</li>
            <li><strong>Skriv en offertrad per fönster eller båge, med samma ID som i protokollet.</strong> Då ser kunden vad varje rad gäller och kan jämföra med bilderna.</li>
            <li><strong>Skriv vad som inte syns förrän bågen är skrapad.</strong> En inventering ser bara det som går att se på plats. Röta under färg kan visa sig först i verkstaden. Skriv hur sådant hanteras, till exempel att det tas upp med kunden innan det åtgärdas.</li>
            <li><strong>Låt prioriteten styra etapperna.</strong> Kunden kan välja att ta de akuta fönstren först och resten senare, med samma protokoll som grund.</li>
            <li><strong>Behåll ID:t när uppdraget startar.</strong> Samma nummer följer med när bågarna hämtas, i <a href="{{ route('guides.intake-protocol') }}">mottagningsprotokollet</a> och i <a href="{{ route('guides.brf-report') }}">rapporten till bostadsrättsföreningen</a> när arbetet är klart.</li>
        </ol>
        <p>Hur själva offerten byggs upp, med pris, giltighetstid och kundens godkännande, står i guiden om <a href="{{ route('guides.quote') }}">offert för fönsterrenovering</a>.</p>

        <h2>Inventeringen och Bågspår</h2>
        <p>Bågspår har ingen särskild funktion för fönsterinventering. Det som finns i dag börjar när uppdraget är bestämt: en offert per båge som kunden godkänner med sitt namn via en länk, ett mottagningsprotokoll när bågarna hämtas, ett arbetskort per båge med plats, anteckningar, tid och material, upp till 20 bilder per båge, en QR-etikett och en projektrapport som PDF. Använder ni samma ID i inventeringen som på arbetskorten, hänger underlaget ihop från första besöket till leveransen.</p>
        <p>Vill ni ha skick, bilder och arbetssteg samlade per båge när uppdraget väl är igång? <a href="{{ route('register') }}">Prova Bågspår gratis</a> eller <a href="{{ route('contact') }}">kontakta oss</a>.</p>

        @include('partials.guide-cta')
    </div>
</main>
@endsection

@include('partials.article-schema', [
    'headline' => 'Fönsterinventering: så gör verkstaden ett protokoll per fönster',
    'description' => 'Så gör fönsterverkstaden en fönsterinventering för BRF och fastighetsägare: ID per fönster, bilder, skador, åtgärd och prioritet – och sedan offert.',
    'pageUrl' => route('guides.inventory'),
    'datePublished' => '2026-12-10',
    'dateModified' => '2026-12-18',
])
