<div class="container-fluid px-4">
    <h1 class="pt-4">Edit Historical Event</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">
            <a href="{{route('auth.historical_event.event_list')}}" class="breadcrumb-item active">Historical Event</a>
            <label style="user-select: none;">></label>
            <label style="user-select: none;">Edit Historical Event</label>
        </li>
    </ol>
    {{-- Body Below --}}
    <form wire:submit.prevent="update">
        <div class="form-floating mb-3">
            <input class="form-control @error('department_involved') is-invalid @enderror" id="inputDepartment"
                type="text" placeholder="Key-in Department Involve" wire:model="department_involved" />
            <label for="inputDepartment">Department Involve</label>
            <div class="text-danger">
                @error('department_involved') {{ $message }} @enderror
            </div>
        </div>
        <div class="form-floating mb-3">
            <input wire:model="date" type="datetime-local" class="form-control @error('date') is-invalid @enderror"
                id="inputDate" placeholder="Select Date">
            <label for="inputDate">Date</label>
            <div class="text-danger">
                @error('date') {{ $message }} @enderror
            </div>
        </div>
        <div class="form-floating mb-3">
            <input class="form-control @error('title') is-invalid @enderror" id="inputTitle" type="text"
                wire:model="title" placeholder="Key-in Title Event" />
            <label for="inputTitle">Title Event</label>
            <div class="text-danger">
                @error('title') {{ $message }} @enderror
            </div>
        </div>
        <div class="form-floating mb-3">
            <input class="form-control @error('description') is-invalid @enderror" id="inputDescription" type="text"
                wire:model="description" placeholder="Key-in Description Event" />
            <label for="inputDescription">Description Event</label>
            <div class="text-danger">
                @error('description') {{ $message }} @enderror
            </div>
        </div>
        <div class="form-floating mb-3">
            <input class="form-control @error('staff_involved') is-invalid @enderror" id="inputStaff" type="text"
                wire:model="staff_involved" placeholder="Key-in Staff Name" />
            <label for="inputStaff">Staff Involve</label>
            <div class="text-danger">
                @error('staff_involved') {{ $message }} @enderror
            </div>
        </div>
        <button type="submit" class="btn btn-primary px-4 py-3" style="float: right;">Update</button>
    </form>
</div>