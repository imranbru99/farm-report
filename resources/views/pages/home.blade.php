@extends('layouts.app')
@section('title', 'Primepost')
@section('meta_description', 'Open Primepost when the farm in Buenos Aires needs Farm Report handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Buenos Aires · Agriculture</p>
<h1>Farm Report</h1>
<p>Open Primepost when the farm in Buenos Aires needs Farm Report handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Primepost</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Primepost keeps</h2>
<p class="lede">These six books are the operating record for Farm Report. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Farm Report</h3><p>Field, Crop or herd, Irrigated, Amount</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Farm Report</h3><p>Account, Contact, Credit ok, Window end</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Primepost</h3><p>Money record, Issued, Due, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Buenos Aires</h3><p>Person, Shift, Hourly rate, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Farm Report</h3><p>Supplier, Supplier SKU, Last cost, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Primepost</h3><p>Entry, Time, Follow up, Closed</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Primepost Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@farm-report.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@farm-report.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
