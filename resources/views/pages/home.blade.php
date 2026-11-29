@extends('layouts.app')

@section('title', 'Peakledger Executive Health')
@section('meta_description', 'Boston full-day executive physicals, advanced labs, and imaging coordination with itinerary boards — so every leadership file ends with a clear physician summary.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Peakledger<br>Executive Health</h1>
        <p>Boston full-day executive physicals, advanced labs, and imaging coordination with itinerary boards — so every leadership file ends with a clear physician summary.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book an executive physical</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse exam pathways</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Peakledger runs comprehensive executive physicals, advanced cardiometabolic labs, stress-test coordination, imaging pathways, travel-medicine add-ons, and physician summary reviews across Metro Boston.</p>
        <div class="grid-3">
            @foreach([
                ['comprehensive-executive-physical','Comprehensive Executive Physical','Full-day itinerary with physician review.','https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1600&q=80'],
                ['advanced-cardiometabolic-labs','Advanced Cardiometabolic Labs','Extended panels with fasting windows.','https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=1600&q=80'],
                ['physician-summary-review','Physician Summary Review','Written summary with follow-up owners.','https://images.unsplash.com/photo-1581595220892-b871a6c2b3d0?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Metro West boards book Peakledger</h2>
        <p class="lede">An executive exam desk that treats stations, labs, and summary slots as one itinerary — not a day lost to waiting rooms.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Itineraries that stick</h3>
                <p>Station times live on the exam job with prep notes.</p>
            </div>
            <div class="panel">
                <h3>Advanced labs tracked</h3>
                <p>Panels and imaging ETAs share one file.</p>
            </div>
            <div class="panel">
                <h3>ERP-run executive days</h3>
                <p>Quotes, invoices, and summary PDFs stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Peakledger ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Physicals this month</div>
                    <div class="metric"><strong>$210k</strong> Pipeline</div>
                    <div class="metric"><strong>9</strong> Summaries pending</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
