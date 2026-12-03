@extends('layouts.app')
@section('title', 'Pioneerline')
@section('meta_description', 'Medellin is where Pioneerline put Supplier Manager Transport. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Medellin · Transport</p>
<h1>Supplier Manager Transport</h1>
<p>Medellin is where Pioneerline put Supplier Manager Transport. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Pioneerline</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Pioneerline keeps</h2>
<p class="lede">These six books are the operating record for Supplier Manager Transport. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Supplier Manager Transport</h3><p>Unit, Plate, Delivered, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Supplier Manager Transport</h3><p>Account, Contact, Credit ok, Owner</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Pioneerline</h3><p>Money record, Payer, Issued, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Medellin</h3><p>Person, Role title, Hourly rate, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Supplier Manager Transport</h3><p>Supplier, Item, Pack quantity, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Pioneerline</h3><p>Entry, Happened, Location, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Pioneerline Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@supplier-manager-transport.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@supplier-manager-transport.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
