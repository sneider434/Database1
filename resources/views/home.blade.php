@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="content-wrapper" style="background-color: #fafafa;">
    <div class="content-header pt-4 pb-2">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-uppercase text-muted" style="font-size: 0.72rem; letter-spacing: 0.18em; font-weight: 600;">
                        Overview
                    </span>
                    <h1 class="m-0 mt-1" style="font-size: 1.75rem; font-weight: 600; color: #18181b; letter-spacing: -0.02em;">
                        @yield('title')
                    </h1>
                </div>
                <span class="text-muted small d-none d-sm-inline">
                    {{ now()->format('M d, Y') }}
                </span>
            </div>
        </div>
    </div>

    @include('layouts.partials.msg')

    <section class="content pt-2">
        <div class="container-fluid">
            <div class="row">
                {{-- Active Events --}}
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card border-0 shadow-none h-100" style="background-color: #ffffff; border: 1px solid #e4e4e7 !important; border-radius: 12px;">
                        <div class="card-body p-4 d-flex flex-column justify-content-between">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="text-muted mb-1" style="font-size: 0.85rem; font-weight: 500;">Active Events</p>
                                    <h2 class="mb-0" style="font-size: 2.25rem; font-weight: 700; color: #18181b; letter-spacing: -0.03em;">
                                        {{ $activeEvents }}
                                    </h2>
                                </div>
                                <div class="d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; border-radius: 10px; background-color: #f4f4f5; color: #18181b;">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                            </div>
                            <div class="mt-4 pt-3 d-flex justify-content-between align-items-center" style="border-top: 1px solid #f4f4f5;">
                                <span class="text-muted" style="font-size: 0.78rem;">{{ $inactiveEvents }} inactive</span>
                                <a href="{{ route('events.index') }}" style="font-size: 0.82rem; font-weight: 600; color: #18181b; text-decoration: none;">
                                    Manage <i class="fas fa-arrow-right ml-1" style="font-size: 0.72rem;"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Active Attendees --}}
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card border-0 shadow-none h-100" style="background-color: #ffffff; border: 1px solid #e4e4e7 !important; border-radius: 12px;">
                        <div class="card-body p-4 d-flex flex-column justify-content-between">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="text-muted mb-1" style="font-size: 0.85rem; font-weight: 500;">Active Attendees</p>
                                    <h2 class="mb-0" style="font-size: 2.25rem; font-weight: 700; color: #18181b; letter-spacing: -0.03em;">
                                        {{ $activeAttendees }}
                                    </h2>
                                </div>
                                <div class="d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; border-radius: 10px; background-color: #f4f4f5; color: #18181b;">
                                    <i class="fas fa-users"></i>
                                </div>
                            </div>
                            <div class="mt-4 pt-3 d-flex justify-content-between align-items-center" style="border-top: 1px solid #f4f4f5;">
                                <span class="text-muted" style="font-size: 0.78rem;">{{ $inactiveAttendees }} inactive</span>
                                <a href="{{ route('attendees.index') }}" style="font-size: 0.82rem; font-weight: 600; color: #18181b; text-decoration: none;">
                                    Manage <i class="fas fa-arrow-right ml-1" style="font-size: 0.72rem;"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Active Registrations --}}
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card border-0 shadow-none h-100" style="background-color: #ffffff; border: 1px solid #e4e4e7 !important; border-radius: 12px;">
                        <div class="card-body p-4 d-flex flex-column justify-content-between">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="text-muted mb-1" style="font-size: 0.85rem; font-weight: 500;">Registrations</p>
                                    <h2 class="mb-0" style="font-size: 2.25rem; font-weight: 700; color: #18181b; letter-spacing: -0.03em;">
                                        {{ $totalRegistrations }}
                                    </h2>
                                </div>
                                <div class="d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; border-radius: 10px; background-color: #f4f4f5; color: #18181b;">
                                    <i class="fas fa-clipboard-check"></i>
                                </div>
                            </div>
                            <div class="mt-4 pt-3 d-flex justify-content-between align-items-center" style="border-top: 1px solid #f4f4f5;">
                                <span class="text-muted" style="font-size: 0.78rem;">Active links</span>
                                <a href="{{ route('events.index') }}" style="font-size: 0.82rem; font-weight: 600; color: #18181b; text-decoration: none;">
                                    Details <i class="fas fa-arrow-right ml-1" style="font-size: 0.72rem;"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Upcoming Events (Dark accent card) --}}
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card border-0 shadow-none h-100" style="background-color: #18181b; border: 1px solid #18181b !important; border-radius: 12px;">
                        <div class="card-body p-4 d-flex flex-column justify-content-between">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="mb-1" style="font-size: 0.85rem; font-weight: 500; color: #a1a1aa;">Upcoming Events</p>
                                    <h2 class="mb-0" style="font-size: 2.25rem; font-weight: 700; color: #ffffff; letter-spacing: -0.03em;">
                                        {{ $upcomingEvents }}
                                    </h2>
                                </div>
                                <div class="d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; border-radius: 10px; background-color: #27272a; color: #ffffff;">
                                    <i class="fas fa-hourglass-half"></i>
                                </div>
                            </div>
                            <div class="mt-4 pt-3 d-flex justify-content-between align-items-center" style="border-top: 1px solid #27272a;">
                                <span style="font-size: 0.78rem; color: #a1a1aa;">Scheduled</span>
                                <a href="{{ route('events.index') }}" style="font-size: 0.82rem; font-weight: 600; color: #ffffff; text-decoration: none;">
                                    View all <i class="fas fa-arrow-right ml-1" style="font-size: 0.72rem;"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
