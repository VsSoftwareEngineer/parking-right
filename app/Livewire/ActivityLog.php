<?php

namespace App\Livewire;

use App\Models\ActivityLog as ModelsActivityLog;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ActivityLog extends Component
{
    public $datas;
    public $user;

    public function mount()
    {
        $this->user = User::find(Auth::user()->id);
        $this->fetchData();
    }

    public function fetchData()
    {
        if ($this->user->role == 'admin') {
            $this->datas = ModelsActivityLog::all();
        } else {
            $this->datas = ModelsActivityLog::where('user_id', $this->user->id)->get();
        }
    }

    public function render()
    {
        return view('livewire.activity-log');
    }
}
