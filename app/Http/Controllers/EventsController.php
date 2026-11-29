<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Http\Requests\EventRequest;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Requests\ChangeStateEventRequest;


class EventsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $events = Event::withCount('registration')->get();
        return view('events.index', compact('events'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('events.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EventRequest $request)
    {
        $data = $request->validated();

        $data['status']        = 1;
        $data['registered_by'] = $request->user()->id;
        Event::create($data);
        return redirect()->route('events.index')->with('success', 'Event created successfully');
    }

    public function show(Event $event)
    {
        $event->load('registration.attendee');
        return view('events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        return view('events.edit', compact('event'));
    }

    public function update(EventRequest $request, Event $event)
    {
        $data = $request->validated();
        $event->update($data);
        return redirect()->route('events.index')->with('success', 'Event updated successfully');
    }
    public function changestateevent(ChangeStateEventRequest $request)
    {
        $data = $request->validated();

        try {
            $event = Event::findOrFail($data['id']);
            $event->status = $data['status'];
            $event->save();

            return response()->json(['success' => 'Status changed successfully']);
        } catch (QueryException $e) {
            Log::error('Error changing event status: ' . $e->getMessage());
            return response()->json(['error' => 'The status could not be changed. Please contact the Administrator.'], 500);
        } catch (Exception $e) {
            Log::error('Unexpected error changing event status: ' . $e->getMessage());
            return response()->json(['error' => 'An unexpected error occurred. Please contact the Administrator.'], 500);
        }
    }

    public function destroy(Event $event)
    {
        try {
            $event->delete();
            return redirect()->route('events.index')->with('success', 'Event deleted successfully');
        } catch (QueryException $e) {
            // Violación de clave foránea (el evento tiene registros relacionados)
            Log::error('Error deleting the event: ' . $e->getMessage());
            return redirect()->route('events.index')->withErrors('The record you wish to delete has related information. Please contact the administrator.');
        } catch (Exception $e) {
            Log::error('Unexpected error while deleting the event: ' . $e->getMessage());
            return redirect()->route('events.index')->withErrors('An unexpected error occurred while deleting the record. Please contact the administrator.');
        }
    }
    public function generar()
    {
        $events = Event::withCount('registration')
            ->with('registration.attendee')
            ->orderBy('id')
            ->get();

        $pdf = Pdf::loadView('events.reporte', [
            'title'  => 'General Events Report',
            'date'   => now()->format('Y-m-d H:i'),
            'events' => $events,
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('general-events-report.pdf');
    }

}
