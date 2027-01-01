  </div>
  </div>
</body>
</html>

<script>
    (function () {
        'use strict';
 
        // Get all forms with Bootstrap validation
        const forms = document.querySelectorAll('.needs-validation');
 
        // Apply validation to each form
        Array.from(forms).forEach(function (form) {
            form.addEventListener('submit', function (event) {
 
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
 
                form.classList.add('was-validated');
 
            }, false);
        });
 
    })();
</script>
 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script>
$(document).ready(function() {
    $('.datatable').DataTable({
       dom: "<'row mb-2'<'col-12 d-flex justify-content-end'B>>" +
             "<'row mb-3 align-items-center'<'col-sm-12 col-md-6 d-flex align-items-center'l><'col-sm-12 col-md-6 d-flex justify-content-end align-items-center'f>>" +
             "<'row'<'col-sm-12'<'table-responsive'tr>>>" +
             "<'row mt-3 align-items-center'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 d-flex justify-content-end'p>>",
        buttons: [
            {
                extend: 'excelHtml5',
                text: '<i class="bi bi-file-earmark-excel me-1"></i> Export to Excel',
                className: 'btn btn-success',
                exportOptions: {
                    columns: ':not(:last-child)'
                }
            }
        ],
        columnDefs: [
            { orderable: false, targets: -1 }
        ],
        language: {
            lengthMenu: "_MENU_ entries per page",
            search: "Search:"
        },
        pageLength: 10
    });
});
</script>