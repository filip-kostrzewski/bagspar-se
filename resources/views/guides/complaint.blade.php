@extends('layouts.app')

@section('title', 'Reklamation efter fönsterrenovering — Bågspår')
@section('meta_description', 'Vad konsumenttjänstlagen säger om reklamation av fönsterrenovering och glas, och vad verkstaden bör dokumentera per båge från mottagning till leverans.')

@section('content')
<main id="main" class="guide-page page-shell">
    <a class="text-link guide-page__back" href="{{ route('guides.index') }}">← Alla guider</a>
    <p class="eyebrow">REKLAMATION</p>
    <h1 class="display-heading">Reklamation efter fönsterrenovering</h1>
    <div class="guide-page__body body-copy">
        <p>Förr eller senare hör en kund av sig och säger att något inte blev bra: färgen flagnar på en båge, en ruta sitter löst eller ett fönster går trögt. Då hjälper det inte att minnas hur bågen såg ut. Det som hjälper är att kunna visa det. Den här guiden går igenom vad lagen säger om reklamation när en privatperson har anlitat er, och vad verkstaden bör dokumentera per båge för att kunna svara sakligt. Det här är praktiska råd, inte juridisk rådgivning.</p>

        <h2>Vad lagen säger om reklamation</h2>
        <p>När en privatperson anlitar ett företag för arbete på saker eller byggnader gäller <a href="https://www.riksdagen.se/sv/dokument-och-lagar/dokument/svensk-forfattningssamling/konsumenttjanstlag-1985716_sfs-1985-716/" rel="noopener">konsumenttjänstlagen</a>. Några delar är viktiga för en fönsterverkstad:</p>
        <ul>
            <li><strong>Arbetet ska vara fackmässigt utfört</strong> (4 §). Tjänsten är felaktig om resultatet avviker från det eller från vad som får anses avtalat (9 §).</li>
            <li><strong>Felet bedöms när uppdraget avslutades</strong> (12 §). Har verkstaden haft saken hos sig räknas uppdraget som avslutat först när kunden har fått tillbaka den. Därför är det värt att skriva ner när bågarna lämnades tillbaka.</li>
            <li><strong>Kunden ska reklamera inom skälig tid</strong> efter att ha märkt felet. Reklamation inom två månader räknas alltid som i rätt tid. Senast får det ske tre år efter att uppdraget avslutades, eller tio år när det gäller arbete på byggnader och andra fasta saker, om inte en garanti säger något annat (17 §). Konsumentverket nämner renovering av byggnad och målning som exempel på arbete med tio års reklamationstid, och arbete på lösa saker som exempel på tre år (<a href="https://www.konsumentverket.se/varor-och-tjanster-process/reklamera-hantverkare/" rel="noopener">Konsumentverket</a>). Vilken tid som gäller för ett visst fönsterjobb kan bero på uppdraget.</li>
            <li><strong>Lämnar ni en garanti</strong> gäller den utöver lagen: försämras resultatet under garantitiden räknas tjänsten som felaktig (14 §). Skriv därför tydligt vad en garanti omfattar och hur länge.</li>
            <li><strong>Ni har rätt att rätta felet</strong> om ni erbjuder er att göra det utan dröjsmål efter reklamationen och kunden inte har särskilda skäl att säga nej. Avhjälpandet ska ske utan kostnad för kunden (20 §). Rättas felet inte kan kunden bland annat kräva prisavdrag eller häva avtalet (16 §).</li>
        </ul>
        <p>Konsumentverket skriver också att företaget ofta behöver titta på felet för att avgöra vad som orsakat det, och att kunden kan behöva ersätta företaget för undersökningen om felet inte beror på företagets arbete (<a href="https://www.konsumentverket.se/konsumentratt-process/reklamera-tjanst/" rel="noopener">Konsumentverket</a>). Det är just där er dokumentation gör nytta.</p>

        <h2>Dokumentera vid mottagning</h2>
        <p>Det mesta av underlaget skapas innan ni har rört bågen. Spruckna rutor, rötskador, löst kitt och saknade beslag ska stå på bågens kort, med bilder, innan arbetet börjar. Låt kunden ta del av skicket och spara namn och tidpunkt. Hur ett sådant protokoll läggs upp står i guiden om <a href="{{ route('guides.intake-protocol') }}">mottagningsprotokoll för fönsterbågar</a>.</p>
        <p>Utan protokollet blir frågan "var rutan sprucken redan innan?" ord mot ord.</p>

        <h2>Dokumentera under arbetet</h2>
        <p>Under arbetet handlar det om att kunna visa vad som gjordes på just den bågen:</p>
        <ul>
            <li>en bild efter varje moment som kan bli en fråga senare, till exempel efter skrapning, glasning och målning,</li>
            <li>en anteckning när något avviker från offerten, till exempel att ett nedre bågstycke lagades,</li>
            <li>vilka material som användes på bågen,</li>
            <li>vad kunden har bestämt, till exempel kulör, och när.</li>
        </ul>
        <p>Lägg allt på den båge det gäller, inte i en gemensam mapp för huset. Mer om hur bilder och anteckningar hålls ihop finns i guiden om att <a href="{{ route('guides.document-renovation') }}">dokumentera fönsterrenovering</a>.</p>

        <h2>Dokumentera vid leverans</h2>
        <p>Leveransen är den punkt som reklamationstiden räknas från. Skriv ner:</p>
        <ul>
            <li>datum när bågarna lämnades tillbaka eller monterades,</li>
            <li>en bild på varje färdig båge,</li>
            <li>att kunden har sett resultatet, med namn och tidpunkt,</li>
            <li>vad som eventuellt återstår, till exempel en ommålning när färgen har härdat,</li>
            <li>om ni lämnar en garanti: vad den omfattar och hur länge.</li>
        </ul>

        <h2>Så svarar ni på en reklamation</h2>
        <ol>
            <li><strong>Bekräfta att ni har tagit emot reklamationen</strong> och skriv ner datum. Be kunden ange vilken båge det gäller och skicka bilder.</li>
            <li><strong>Ta fram bågens kort.</strong> Jämför skicket vid mottagning, bilderna under arbetet och bilden vid leverans med det kunden beskriver.</li>
            <li><strong>Titta på felet.</strong> Ofta behöver ni se bågen på plats för att avgöra vad som har hänt.</li>
            <li><strong>Svara sakligt och skriftligt.</strong> Beror felet på ert arbete, erbjud er att rätta det utan dröjsmål. Fanns skadan redan vid mottagningen, visa protokollet och bilden från den dagen.</li>
            <li><strong>Lägg reklamationen och åtgärden på samma kort</strong>, så att historiken för bågen finns på ett ställe.</li>
        </ol>

        <h2>Glasreklamation: sprucket glas, repor och kondens</h2>
        <p>Vid en glasreklamation är första frågan vilket glas det gäller. Har verkstaden själv bytt eller hanterat rutan är det ert arbete som ska bedömas. Originalglas, till exempel gammalt handdraget glas, kan ha varit skört redan när bågen kom in. Det är inte samma sak som ett fel i ert arbete.</p>
        <p>Skriv därför glasets skick per ruta vid mottagning: sprickor, repor och bubblor. Ta en bild på varje ruta när bågen kommer in och en ny när den lämnas tillbaka. Då går det att visa om skadan fanns innan.</p>
        <p>Kondens är en egen fråga. Som allmän vägledning gäller att imma mellan glasen i en isolerruta är ett fel i rutan. Imma mellan inner- och ytterbåge i kopplade bågar beror ofta på ventilationen eller tätningen. Se på fönstret innan ni svarar, så att ni vet vilket fall det är.</p>

        <h2>Reklamationer och dokumentation i Bågspår</h2>
        <p>I Bågspår har varje båge ett arbetskort med plats, anteckningar, tid och material. På kortet kan ni lägga privata foton, upp till 20 per båge, och steget visar var bågen är: Mottagen, Skrapning, Trälagning, Glasning, Målning eller Klar.</p>
        <p>Vid mottagning skrivs skicket och bilderna före på varje båges kort. Mottagningsprotokollet kan visas eller laddas ner som PDF, och kunden godkänner via statuslänken eller på plats hos er, med namn och tidpunkt. När alla bågar är klara kan kunden godkänna leveransen via samma statuslänk, och namn och tid sparas. Offerten skrivs per båge och godkänns av kunden med namn. Projektrapporten samlar korten och kan laddas ner som PDF eller skrivas ut.</p>
        <p>Bågspår avgör inte om något är ett fel och ger inga juridiska råd. Det håller ihop det verkstaden själv har skrivit och fotograferat, båge för båge.</p>

        <h2>Checklista</h2>
        <ul>
            <li>Är skicket vid mottagning skrivet per båge, med bilder, och har kunden tagit del av det?</li>
            <li>Finns bilder efter de moment som kan ifrågasättas?</li>
            <li>Är avvikelser från offerten antecknade på rätt båge?</li>
            <li>Är leveransdatum och kundens godkännande av leveransen sparade?</li>
            <li>Står det skriftligt vad en eventuell garanti omfattar och hur länge?</li>
            <li>Vet ni vem som svarar på en reklamation och hur den noteras?</li>
        </ul>
        <p>Vill ni ha underlaget på plats innan kunden hör av sig? <a href="{{ route('register') }}">Prova Bågspår gratis</a> eller <a href="{{ route('contact') }}">kontakta oss</a>.</p>

        @include('partials.guide-cta')
    </div>
</main>
@endsection

@include('partials.article-schema', [
    'headline' => 'Reklamation efter fönsterrenovering',
    'description' => 'Vad konsumenttjänstlagen säger om reklamation av fönsterrenovering och glas, och vad verkstaden bör dokumentera per båge från mottagning till leverans.',
    'pageUrl' => route('guides.complaint'),
    'datePublished' => '2026-11-20',
    'dateModified' => '2026-12-17',
])
