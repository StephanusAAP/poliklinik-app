<style>
    @@page {
        size: A4 {{ $orientation ?? 'portrait' }};
        margin: 15mm;
    }

    body {
        font-family: Arial, sans-serif;
        font-size: 11px;
        color: #000;
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th, td {
        border: 1px solid #000;
        padding: 8px;
        text-align: left;
        overflow-wrap: anywhere;
    }

    th {
        background-color: #e2e8f0;
    }

    thead {
        display: table-header-group;
    }

    tr {
        break-inside: avoid;
    }

    @@media print {
        body {
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }
    }
</style>
