@extends('layouts.app')

@section('title', 'Inkfold Copy Lab')
@section('meta_description', 'Denver print and copy with ticketed turnarounds, stocked paper grades, and ERP-tracked finish jobs — so offices get collated sets, not counter chaos.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Inkfold<br>Copy Lab</h1>
        <p>Denver print and copy with ticketed turnarounds, stocked paper grades, and ERP-tracked finish jobs — so offices get collated sets, not counter chaos.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a copy quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse print services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Inkfold offers black & white copies, digital color, spiral binding, large scans, self-serve kiosks, and rush packets across the Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['bw-copies','B&W Copies','Collated high-volume sets.','https://images.unsplash.com/photo-1586281380349-632531db7ed4?auto=format&fit=crop&w=1600&q=80'],
                ['digital-color','Digital Color','Soft-proofed short runs.','https://images.unsplash.com/photo-1562654501-a0ccc0fc3fb1?auto=format&fit=crop&w=1600&q=80'],
                ['rush-packet','Rush Packet','Same-day from archived files.','https://images.unsplash.com/photo-1452860606245-08befc0ff44b?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Denver offices choose Inkfold</h2>
        <p class="lede">A copy shop that treats file intake, paper lots, and bindery slots as one job ticket — not sticky notes on a copier.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Same-day clarity</h3>
                <p>Walk-in tickets show finish time before you leave.</p>
            </div>
            <div class="panel">
                <h3>Stock you can see</h3>
                <p>Paper grades and toner stay inventory-visible.</p>
            </div>
            <div class="panel">
                <h3>ERP-run counter</h3>
                <p>Quotes, copy jobs, and invoices share one record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Inkfold ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>34</strong> Open jobs</div>
                    <div class="metric"><strong>$18k</strong> Pipeline</div>
                    <div class="metric"><strong>90</strong> Paper lots</div>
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
