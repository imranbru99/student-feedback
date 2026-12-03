@extends('layouts.app')
@section('title', 'Copperroom')
@section('meta_description', 'Open Copperroom when the campus in Osaka needs Student Feedback handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Osaka · Education</p>
<h1>Student Feedback</h1>
<p>Open Copperroom when the campus in Osaka needs Student Feedback handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Copperroom</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Copperroom keeps</h2>
<p class="lede">These six books are the operating record for Student Feedback. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Student Feedback</h3><p>Student code, Course, Enrolled, Session date</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Student Feedback</h3><p>Learner, Guardian, Attendance, Enrolled</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Copperroom</h3><p>Currency, Due, Net, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Osaka</h3><p>Phone, Hours this week, Station, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Student Feedback</h3><p>Supplier contact, Contract until, Tax number, Currency</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Copperroom</h3><p>Owner, Follow up, What happened, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Copperroom Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@student-feedback.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@student-feedback.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
