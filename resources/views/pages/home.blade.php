@extends('layouts.app')
@section('title', 'Beaconbarn')
@section('meta_description', 'In Bangkok, Beaconbarn runs Warranty Manager as the daily book of the garage, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Bangkok · Automotive</p>
<h1>Warranty Manager</h1>
<p>In Bangkok, Beaconbarn runs Warranty Manager as the daily book of the garage, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Beaconbarn</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Beaconbarn keeps</h2>
<p class="lede">These six books are the operating record for Warranty Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Warranty Manager</h3><p>Job card, Plate, Priority, Channel</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Warranty Manager</h3><p>Account, Contact, Priority, Quantity</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Beaconbarn</h3><p>Currency, Approved, Money note, Issued</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Bangkok</h3><p>Phone, Hired, Skill, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Warranty Manager</h3><p>Supplier SKU, Last cost, Preferred, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Beaconbarn</h3><p>Witness, Extra note, Time, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Beaconbarn Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@warranty-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@warranty-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
