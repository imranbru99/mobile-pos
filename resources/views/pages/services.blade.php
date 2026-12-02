@extends('layouts.app')
@section('title', 'Mobile POS')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Northworks keeps Mobile POS on one screen so a retail team in Colombo can see jobs, stock, and cash together.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Mobile POS</h3><p>Counter, SKU, Aisle, Taxable</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Mobile POS</h3><p>Shopper, Loyalty code, Visits, Last visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Northworks</h3><p>Money record, Issued, Due, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Colombo</h3><p>Person, Shift, Phone, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Mobile POS</h3><p>Supplier, Supplier SKU, Last cost, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Northworks</h3><p>Entry, Time, Follow up, Visible to the team</p></div></a></div>
</div></section>
@endsection
