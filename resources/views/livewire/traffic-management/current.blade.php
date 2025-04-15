<div class="container-fluid px-4">
    <h1 class="pt-4">Traffic Management</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Dashboard</li>
    </ol>
    <div class="row g-4 pb-4">
        <div class="col-xl-4 col-md-6">
            <div class="card text-white border-0 shadow-sm"
                style="background: linear-gradient(135deg, #4e54c8, #8f94fb); border-radius: 15px;">
                <div class="card-body d-flex flex-column justify-content-between align-items-start">
                    <h5 class="fw-bold mb-3" style="color: whitesmoke">Total Parking</h5>
                    <h1 class="ms-auto fw-bold" style="color: whitesmoke">{{ $parkingCount }}</h1>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6">
            <div class="card text-white border-0 shadow-sm"
                style="background: linear-gradient(135deg, #43cea2, #185a9d); border-radius: 15px;">
                <div class="card-body d-flex flex-column justify-content-between align-items-start">
                    <h5 class="fw-bold mb-3" style="color: whitesmoke">Total Parking Today</h5>
                    <h1 class="ms-auto fw-bold" style="color: whitesmoke">{{ $parkingCountToday }}</h1>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-md-6">
            <div class="card text-white border-0 shadow-sm"
                style="background: linear-gradient(135deg, #fffd75, #adff7e); border-radius: 15px;">
                <div class="card-body d-flex flex-column justify-content-between align-items-start">
                    <h5 class="fw-bold mb-3">Total Using App</h5>
                    <h1 class="ms-auto fw-bold">{{ $appCount }}</h1>
                </div>
            </div>
        </div>

        {{-- <div class="col-xl-3 col-md-6">
            <div class="card bg-danger text-white mb-4">
                <div class="card-body">Danger Card</div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <a class="small text-white stretched-link" href="#">View Details</a>
                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                </div>
            </div>
        </div> --}}
    </div>

    @include('traffic_management.components.upload')

    <!-- =======  Data-Table  = Start  ========================== -->
    {{-- <div class="container"> --}}
        <div class="row pb-4">
            <div class="col-12">
                <div class="data_table table-responsive" style="overflow-x: auto; white-space: nowrap;">
                    <table id="example" class="table table-striped table-bordered display nowrap">
                        <thead class="table-dark">
                            @if (count($datas) > 0)
                            <tr>
                                <th>Plate&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;</th>
                                <th>Start Date</th>
                                <th>Start Time</th>
                                <th>End Date</th>
                                <th>End Time</th>
                                <th>Paid (RM)</th>
                                <th>Creation Date</th>
                                <th>Creation Time</th>
                                <th>PBT</th>
                                <th>Area&emsp;&emsp;&emsp;</th>
                                <th>Location</th>
                                <th>Terminal&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;</th>
                                <th>Transaction No</th>
                                <th>Server Call Date</th>
                                <th>Server Call Time</th>
                            </tr>
                            @endif
                        </thead>
                        <tbody>
                            @if (count($datas) > 0)
                            @foreach ($datas as $data)
                            <tr>
                                <td>{{ $data->plate_number }}&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;</td>
                                <td>{{ $data->start_date }}</td>
                                <td>{{ $data->start_time }}</td>
                                <td>{{ $data->end_date }}</td>
                                <td>{{ $data->end_time }}</td>
                                <td>{{ number_format($data->paid_amount, 2) }}</td>
                                <td>{{ $data->creation_date }}</td>
                                <td>{{ $data->creation_time }}</td>
                                <td>{{ $data->pbt }}</td>
                                <td>{{ $data->area }}</td>
                                <td>{{ $data->state }}</td>
                                <td>{{ $data->terminal }}&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;&emsp;</td>
                                <td>{{ $data->transaction_no }}</td>
                                <td>{{ $data->getServerDateAttribute() }}</td>
                                <td>{{ $data->getServerTimeAttribute() }}</td>
                            </tr>
                            @endforeach
                            @else
                            <tr>
                                <td colspan="13" style="text-align: center;">Data Not Found</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        {{--
    </div> --}}
    <!-- =======  Data-Table  = End  ===================== -->
</div>
