@extends('layouts.app')
@section('title', 'Keelloft')
@section('meta_description', 'Auto CRM is the operating desk Keelloft uses in Dhaka for automotive work: customers, stock, money, and the people on the garage.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Dhaka · Automotive</p>
<h1>Auto CRM</h1>
<p>Auto CRM is the operating desk Keelloft uses in Dhaka for automotive work: customers, stock, money, and the people on the garage.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Keelloft</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Keelloft keeps</h2>
<p class="lede">These six books are the operating record for Auto CRM. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Auto CRM</h3><p>Job card, Plate, Opened, Window end</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Auto CRM</h3><p>Account, Contact, Due, Priority</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Keelloft</h3><p>Payer, Paid, Method, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dhaka</h3><p>Role title, Active, Station, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Auto CRM</h3><p>Supplier SKU, Pack quantity, Last cost, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Keelloft</h3><p>Owner, Location, File reference, Next step</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Keelloft Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@auto-crm.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@auto-crm.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
