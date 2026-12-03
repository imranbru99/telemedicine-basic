@extends('layouts.app')
@section('title', 'Crownandco')
@section('meta_description', 'Telemedicine Basic is the operating desk Crownandco uses in Toronto for healthcare work: customers, stock, money, and the people on the clinic.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Toronto · Healthcare</p>
<h1>Telemedicine Basic</h1>
<p>Telemedicine Basic is the operating desk Crownandco uses in Toronto for healthcare work: customers, stock, money, and the people on the clinic.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Crownandco</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Crownandco keeps</h2>
<p class="lede">These six books are the operating record for Telemedicine Basic. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Telemedicine Basic</h3><p>Chart, Clinician, Fee, Priority</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Telemedicine Basic</h3><p>Patient, Chart, Visits, Next visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Crownandco</h3><p>Reference, Receipt sent, Issued, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Toronto</h3><p>Emergency contact, Language, Shift, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Telemedicine Basic</h3><p>Supplier SKU, Next delivery, Supplier contact, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Crownandco</h3><p>Next step, Time, What happened, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Crownandco Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@telemedicine-basic.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@telemedicine-basic.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
