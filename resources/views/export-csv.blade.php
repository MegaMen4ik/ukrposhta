<style>
    .btn-primary {
        display: block;
        width: fit-content;
        margin-top: 10px;
        background-color: #007bff;
        color: #fff;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: 5px;
        font-size: 16px;
    }

    .btn-primary:hover {
        background-color: #0056b3;
    }
</style>
<a href="{{ route('export-csv.download') }}" target="_blank" class="btn btn-primary">Завантажити CSV</a>
