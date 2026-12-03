@extends('layouts.app')
@section('title', 'Timberline')
@section('meta_description', 'Timberline in Busan: For transport in Busan, Timberline uses Transport Loyalty instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Busan · Transport</p>
<h1>Transport Loyalty</h1>
<p>Timberline in Busan: For transport in Busan, Timberline uses Transport Loyalty instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Timberline</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Timberline keeps</h2>
<p class="lede">These six books are the operating record for Transport Loyalty. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Transport Loyalty</h3><p>Member code, Points, Joined, Trip cost</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Transport Loyalty</h3><p>Account, Contact, Credit ok, Channel</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Timberline</h3><p>Money record, Payer, Net, Currency</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Busan</h3><p>Person, Role title, Hours this week, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Transport Loyalty</h3><p>Supplier, Item, Supplier contact, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Timberline</h3><p>Entry, Time, Owner, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Timberline Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@transport-loyalty.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@transport-loyalty.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
