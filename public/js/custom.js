// =============  Data Table - (Start) ================= //

$(document).ready(function () {
    // Append search input fields to each header cell
    $("#example thead tr")
        .clone(true)
        .addClass("filters")
        .appendTo("#example thead");

    var table = $("#example").DataTable({
        order: [[11, "asc"]], // Default sorting by "Server Call Date" column (index 11)
        paging: true, // Enable pagination
        searching: true, // Enable global search
        lengthChange: true, // Allow length change
        scrollX: true, // Enable horizontal scrolling
        responsive: true, // Make the table responsive
        buttons: ["copy", "csv", "excel", "pdf", "print"],
        initComplete: function () {
            var api = this.api();

            // Apply column-wise search
            api.columns()
                .eq(0)
                .each(function (colIdx) {
                    var cell = $(".filters th").eq(colIdx);
                    var title = $(cell).text();

                    $(cell).html(
                        '<input type="text" class="form-control" placeholder="Search ' +
                            title +
                            '" />'
                    );

                    // Add event listener for input
                    $("input", cell).on("keyup change", function () {
                        if (api.column(colIdx).search() !== this.value) {
                            api.column(colIdx).search(this.value).draw();
                        }
                    });
                });
        },
    });

    table.buttons().container().appendTo("#example_wrapper .col-md-6:eq(0)");
});

// =============  Data Table - (End) ================= //
