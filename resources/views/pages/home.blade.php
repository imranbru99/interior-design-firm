@extends('layouts.app')

@section('title', 'Lumenform Studio')
@section('meta_description', 'Charleston interior design with concept boards, space plans, FF&E procurement, and install days — samples, POs, and invoices tracked so rooms land as drawn.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Lumenform<br>Studio</h1>
        <p>Charleston interior design with concept boards, space plans, FF&E procurement, and install days — samples, POs, and invoices tracked so rooms land as drawn.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Start a design consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore design services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Lumenform Studio delivers concept design, space planning, material selection, FF&E procurement, lighting plans, and install coordination across the Charleston Lowcountry.</p>
        <div class="grid-3">
            @foreach([
                ['concept-design','Concept Design','Palettes that stick.','https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=1600&q=80'],
                ['ffe-procurement','FF&E Procurement','POs with lead times.','https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?auto=format&fit=crop&w=1600&q=80'],
                ['install-coordination','Install Coordination','Rooms that land complete.','https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Lowcountry homes choose Lumenform</h2>
        <p class="lede">A studio that treats concepts, vendor POs, and install crews as one project — not a Pinterest board and a hope.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Concepts with procurement links</h3>
                <p>Boards map to FF&E SKUs so budgets stay honest.</p>
            </div>
            <div class="panel">
                <h3>Install day choreography</h3>
                <p>Receiving, assembly, and punch lists share one timeline.</p>
            </div>
            <div class="panel">
                <h3>Client-visible ERP</h3>
                <p>Quotes, samples, and invoices sit in Filament for weekly reviews.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Lumenform ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>31</strong> Active rooms</div>
                    <div class="metric"><strong>$420k</strong> FF&E pipeline</div>
                    <div class="metric"><strong>6</strong> Installs week</div>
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
