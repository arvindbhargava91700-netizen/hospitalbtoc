@php
  $exportSearch = $search ?? request('search', '');
  $queryParams = $exportSearch !== '' ? ['search' => $exportSearch] : [];
@endphp
<div class="btn-group btn-group-sm ms-1" role="group" aria-label="Export actions">
  <button type="button"
          class="btn btn-outline-secondary pharmacy-copy-btn"
          data-copy-url="{{ route('backoffice.pharmacy.export', array_merge(['type' => $type, 'format' => 'copy'], $queryParams)) }}"
          title="Copy to Clipboard">
    <i class="ri-file-copy-line"></i>
  </button>
  <a href="{{ route('backoffice.pharmacy.export', array_merge(['type' => $type, 'format' => 'excel'], $queryParams)) }}"
     class="btn btn-outline-secondary"
     title="Download Excel (.xls)">
    <i class="ri-file-excel-2-line"></i>
  </a>
  <a href="{{ route('backoffice.pharmacy.export', array_merge(['type' => $type, 'format' => 'csv'], $queryParams)) }}"
     class="btn btn-outline-secondary"
     title="Download CSV (.csv)">
    <i class="ri-file-text-line"></i>
  </a>
  <a href="{{ route('backoffice.pharmacy.export', array_merge(['type' => $type, 'format' => 'pdf'], $queryParams)) }}"
     class="btn btn-outline-secondary"
     title="Download PDF (.pdf)">
    <i class="ri-file-pdf-2-line"></i>
  </a>
  <a href="{{ route('backoffice.pharmacy.export', array_merge(['type' => $type, 'format' => 'print'], $queryParams)) }}"
     target="_blank"
     class="btn btn-outline-secondary"
     title="Print">
    <i class="ri-printer-line"></i>
  </a>
</div>
