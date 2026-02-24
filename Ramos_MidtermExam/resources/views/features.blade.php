<div class="container mt-4">
    <h1>Laravel Features</h1>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Feature Name</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($features as $feature)
                <tr>
                    <td>{{ $feature->id }}</td>
                    <td>{{ $feature->FeatureName }}</td>
                    <td>{{ $feature->Description }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
