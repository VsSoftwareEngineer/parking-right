<?php

namespace App\Livewire\HistoricalEvent;

use App\Models\ActivityLog;
use App\Models\HistoricalEvent;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Edit extends Component
{
    public $data;
    public $department_involved;
    public $date;
    public $title;
    public $description;
    public $staff_involved;
    public $user;

    public function mount()
    {
        $this->department_involved = $this->data->department_involved;
        // dd($this->data);
        $this->date = date('Y-m-d\TH:i', strtotime($this->data->event_date)); // Convert to datetime-local format
        $this->title = $this->data->title;
        $this->description = $this->data->description;
        $this->staff_involved = $this->data->staff_involved;

        $this->user = User::find(Auth::user()->id);
    }

    public function update()
    {
        // Logic to update the user data
        $validateData = $this->validate([
            'department_involved' => 'required|string|max:255',
            'date' => 'required|date',
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'staff_involved' => 'required|string|max:255',
        ]);

        if ($validateData) {
            $historicalEvent = HistoricalEvent::find($this->data->id);

            $historicalEvent->update([
                'department_involved' => $validateData['department_involved'],
                'event_date' => date('Y-m-d H:i:s', strtotime($validateData['date'])), // Convert back to DB format
                'title' => $validateData['title'],
                'description' => $validateData['description'],
                'staff_involved' => $validateData['staff_involved'],
            ]);

            ActivityLog::create([
                'user_id' => $this->user->id,
                'type' => 'Historical Event',
                'activity' => 'Create',
                'description' => $this->user->name . ' created a historical event for ' . $validateData['title'],
            ]);

            // Flash success message
            session()->flash('status', 'Event created successfully!');

            // Reset input fields
            $this->reset(['department_involved', 'date', 'title', 'description', 'staff_involved']);

            return redirect()->route('auth.historical_event.event_list');
        }
    }

    public function render()
    {

        // dd($this->data);

        return view('livewire.historical-event.edit');
    }
}
