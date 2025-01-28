<div id="layoutSidenav">
    <!-- Include the Sidebar -->
    @include('layouts.sidebar')

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <h1 class="mt-4">Activity Log</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">City Car Park</li>
                </ol>
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-table me-1"></i>
                        Activity Log Staff Records
                    </div>
                    <!-- =======  Data-Table  = Start  ========================== -->
                    <div class="row pb-4">
                        <div class="col-12">
                            <div class="data_table table-responsive">
                                <table id="example" class="table table-striped table-bordered">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Name</th>
                                            <th>Type</th>
                                            <th>Activity</th>
                                            <th>Description</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if (count($datas) > 0)
                                        @foreach ($datas as $data)
                                        <tr>
                                            <td>{{ $data->user->name }}</td>
                                            <td>{{ $data->type }}</td>
                                            <td>{{ $data->activity }}</td>
                                            <td>{{ $data->description }}</td>
                                            <td>{{ $data->created_at }}</td>
                                        </tr>
                                        @endforeach
                                        @else
                                        <tr>
                                            <td colspan="8">No data found</td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- =======  Data-Table  = End  ===================== -->
                </div>
            </div>
        </main>
        @include('layouts.footer')
    </div>
</div>