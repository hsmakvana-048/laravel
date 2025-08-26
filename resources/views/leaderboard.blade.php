<!DOCTYPE html>
<html>
<head>
    <title>Leaderboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container">
    <h1>🏆 Leaderboard</h1>
    <table class="table">
        <thead>
            <tr>
                <th>Rank</th>
                <th>Player</th>
                <th>Score</th>
                <th>Level</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($scores as $i => $score)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $score->player }}</td>
                    <td>{{ $score->score }}</td>
                    <td>{{ $score->level }}</td>
                    <td>{{ $score->created_at }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
</body>
</html>
