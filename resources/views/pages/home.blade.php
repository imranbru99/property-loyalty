@extends('layouts.app')
@section('title', 'Umbertable')
@section('meta_description', 'Umbertable\'s Property Loyalty is the real estate record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Johannesburg · Real estate</p>
<h1>Property Loyalty</h1>
<p>Umbertable\'s Property Loyalty is the real estate record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Umbertable</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Umbertable keeps</h2>
<p class="lede">These six books are the operating record for Property Loyalty. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Property Loyalty</h3><p>Member code, Points, Tier, Amount</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Property Loyalty</h3><p>Account, Contact, Credit ok, Account note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Umbertable</h3><p>Reference, Receipt sent, Currency, Approved</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Johannesburg</h3><p>Badge, Crew note, Language, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Property Loyalty</h3><p>Supplier, Item, Supplier SKU, Last cost</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Umbertable</h3><p>Entry, Happened, Time, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Umbertable Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@property-loyalty.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@property-loyalty.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
