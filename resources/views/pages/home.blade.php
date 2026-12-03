@extends('layouts.app')
@section('title', 'Harborforge')
@section('meta_description', 'In Lisbon, Harborforge runs Assembly Line Tracker as the daily book of the plant, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Lisbon · Manufacturing</p>
<h1>Assembly Line Tracker</h1>
<p>In Lisbon, Harborforge runs Assembly Line Tracker as the daily book of the plant, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Harborforge</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Harborforge keeps</h2>
<p class="lede">These six books are the operating record for Assembly Line Tracker. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Assembly Line Tracker</h3><p>Work order, Batch, Good quantity, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Assembly Line Tracker</h3><p>Account, Contact, City, Opened</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Harborforge</h3><p>Payer, Issued, Money state, Currency</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Lisbon</h3><p>Role title, Hourly rate, Phone, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Assembly Line Tracker</h3><p>Item, Pack quantity, Lead days, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Harborforge</h3><p>Owner, Closed, File reference, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Harborforge Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@assembly-line-tracker.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@assembly-line-tracker.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
