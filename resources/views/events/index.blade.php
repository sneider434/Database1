@extends('layouts.app')

@section('title', 'Event List')

@section('content')
<style>
    .bold-minimal-card {
        background: #ffffff;
        border: 1px solid #e4e4e7;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 12px 32px -12px rgba(24, 24, 27, 0.08);
    }
    .bold-minimal-header {
        background-color: #18181b;
        color: #ffffff;
        padding: 1.5rem 1.75rem;
        border-bottom: 1px solid #27272a;
    }
    .bold-minimal-kicker {
        display: block;
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.22em;
        color: #a1a1aa;
        margin-bottom: 0.25rem;
    }
    .bold-minimal-title {
        margin: 0;
        font-size: 1.65rem;
        font-weight: 700;
        letter-spacing: -0.025em;
        color: #ffffff;
        line-height: 1.15;
    }
    .btn-minimal-outline-dark {
        background-color: transparent;
        color: #f4f4f5;
        border: 1px solid #3f3f46;
        border-radius: 10px;
        padding: 0.5rem 1rem;
        font-size: 0.82rem;
        font-weight: 600;
        transition: all 0.15s ease;
    }
    .btn-minimal-outline-dark:hover {
        background-color: #27272a;
        border-color: #71717a;
        color: #ffffff;
    }
    .btn-minimal-solid-light {
        background-color: #ffffff;
        color: #18181b;
        border: 1px solid #ffffff;
        border-radius: 10px;
        padding: 0.5rem 1.1rem;
        font-size: 0.82rem;
        font-weight: 700;
        transition: all 0.15s ease;
    }
    .btn-minimal-solid-light:hover {
        background-color: #e4e4e7;
        border-color: #e4e4e7;
        color: #18181b;
    }
    .minimal-table {
        border-collapse: collapse !important;
        border: none !important;
    }
    .minimal-table thead th {
        background-color: #fafafa !important;
        color: #71717a !important;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        border-top: none !important;
        border-left: none !important;
        border-right: none !important;
        border-bottom: 2px solid #18181b !important;
        padding: 0.9rem 0.85rem;
        vertical-align: middle;
    }
    .minimal-table tbody td {
        border-left: none !important;
        border-right: none !important;
        border-top: none !important;
        border-bottom: 1px solid #f4f4f5 !important;
        padding: 0.9rem 0.85rem;
        vertical-align: middle;
        color: #27272a;
        font-size: 0.9rem;
    }
    .minimal-table tbody tr:hover {
        background-color: #fafafa !important;
    }
    .id-badge {
        display: inline-block;
        font-family: monospace;
        font-size: 0.8rem;
        font-weight: 700;
        color: #52525b;
        background: #f4f4f5;
        padding: 0.2rem 0.5rem;
        border-radius: 6px;
    }
    .count-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 28px;
        padding: 0.2rem 0.6rem;
        border-radius: 999px;
        background-color: #18181b;
        color: #ffffff;
        font-size: 0.78rem;
        font-weight: 700;
    }
</style>

<div class="content-wrapper" style="background-color: #f5f5f4;">
    <section class="content-header pt-4 pb-1">
        <div class="container-fluid"></div>
    </section>

    @include('layouts.partials.msg')

    <section class="content pb-4">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card bold-minimal-card border-0">
                        <div class="bold-minimal-header">
                            <div class="d-flex flex-wrap justify-content-between align-items-center" style="gap: 1rem;">
                                <div>
                                    <span class="bold-minimal-kicker">Management &amp; Schedule</span>
                                    <h1 class="bold-minimal-title">@yield('title')</h1>
                                </div>
                                <div class="d-flex align-items-center" style="gap: 0.6rem;">
                                    <a href="{{ route('events.generar') }}"
                                       class="btn btn-minimal-outline-dark"
                                       target="_blank">
                                        <i class="fas fa-file-pdf mr-1"></i> Generate Report
                                    </a>
                                    <a href="{{ route('events.create') }}" class="btn btn-minimal-solid-light">
                                        + New Event
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-4">
                            <div class="table-responsive">
                                <table id="example1" class="table table-hover minimal-table" style="width:100%">
                                    <thead>
                                    <tr>
                                        <th style="width: 55px;">ID</th>
                                        <th>Event Name</th>
                                        <th>Description</th>
                                        <th>Start Date</th>
                                        <th>Location</th>
                                        <th class="text-center">Attendees</th>
                                        <th>Status</th>
                                        <th class="text-right">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($events as $event)
                                    <tr>
                                        <td><span class="id-badge">#{{ $event->id }}</span></td>
                                        <td style="font-weight: 600; color: #18181b;">{{ $event->name }}</td>
                                        <td style="color: #71717a; max-width: 260px;">{{ $event->description }}</td>
                                        <td style="font-weight: 500; white-space: nowrap;">
                                            {{ \Carbon\Carbon::parse($event->start_date)->format('Y-m-d') }}
                                        </td>
                                        <td>{{ $event->location }}</td>
                                        <td class="text-center">
                                            <span class="count-pill">{{ $event->registration_count }}</span>
                                        </td>
                                        <td>
                                            <input class="toggle-class" type="checkbox"
                                                   data-id="{{ $event->id }}"
                                                   data-type="event"
                                                   data-url="{{ route('events.changestate') }}"
                                                   data-toggle="toggle" data-onstyle="success" data-offstyle="danger"
                                                   data-on="Active" data-off="Inactive"
                                                   @checked($event->status)>
                                        </td>
                                        <td class="text-right" style="white-space: nowrap;">
                                            <a href="{{ route('events.show', $event) }}" class="btn btn-warning btn-sm" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('events.edit', $event) }}" class="btn btn-info btn-sm" title="Edit">
                                                <i class="fas fa-pencil-alt"></i>
                                            </a>
                                            <form class="d-inline delete-form" action="{{ route('events.destroy', $event) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
