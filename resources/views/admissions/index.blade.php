@extends('layouts.portal')

@section('title', 'Admissions - UCC IT Portal')

@section('content')
    <h1>IT Department Admissions</h1>

    <div class="card">
        <h2 style="margin-top: 0;">Program Pathways</h2>
        <p>Explore Information Technology programmes offered through the University of the Commonwealth Caribbean (UCC) and review core IT courses before applying.</p>
        <p style="margin-bottom: 0;">
            <a href="{{ route('courses.index') }}" class="btn">Browse IT Courses</a>
        </p>
    </div>

    <div class="card">
        <h2 style="margin-top: 0;">General Requirements &amp; Next Steps</h2>
        <ul style="margin: 0; padding-left: 1.2rem;">
            <li>Completed UCC admissions application and supporting academic transcripts/certificates.</li>
            <li>Foundational computer literacy and readiness for programming and database coursework.</li>
            <li>Questions about IT courses or prerequisites can be sent directly to the Head of Department.</li>
        </ul>
        <a href="https://ucc.edu.jm/apply/undergraduate/preform" target="_blank" rel="noopener noreferrer" class="btn">
    Apply Now
</a>
        <p style="margin: 1rem 0 0;">
            <a href="{{ route('messages.create') }}" class="btn">Contact the HOD</a>
        </p>
    </div>
@endsection



