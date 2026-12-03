@extends('layouts.app')
@section('title', 'Assembly Line Tracker')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>In Lisbon, Harborforge runs Assembly Line Tracker as the daily book of the plant, from the first quote to the paid invoice.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Assembly Line Tracker</h3><p>Work order, Batch, Good quantity, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Assembly Line Tracker</h3><p>Account, Contact, City, Opened</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Harborforge</h3><p>Payer, Issued, Money state, Currency</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Lisbon</h3><p>Role title, Hourly rate, Phone, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Assembly Line Tracker</h3><p>Item, Pack quantity, Lead days, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Harborforge</h3><p>Owner, Closed, File reference, Cost impact</p></div></a></div>
</div></section>
@endsection
