@extends('layouts.app')
@section('title', 'Atlastable')
@section('meta_description', 'Open Atlastable when the portfolio in Shanghai needs Real Estate CRM handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Shanghai · Real estate</p>
<h1>Real Estate CRM</h1>
<p>Open Atlastable when the portfolio in Shanghai needs Real Estate CRM handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Atlastable</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Atlastable keeps</h2>
<p class="lede">These six books are the operating record for Real Estate CRM. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Real Estate CRM</h3><p>Property, Address, Agent, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Real Estate CRM</h3><p>Account, Contact, Customer since, Due</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Atlastable</h3><p>Reference, Chase on, Money note, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Shanghai</h3><p>Phone, Hired, Skill, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Real Estate CRM</h3><p>Tax number, Last cost, Next delivery, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Atlastable</h3><p>Location, Severity, Minutes, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Atlastable Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@real-estate-crm.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@real-estate-crm.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
