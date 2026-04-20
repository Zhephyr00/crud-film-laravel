<h2>Data Film</h2>
<a href="{{ route('films.create') }}">Tambah Film</a>

<table border="1">
    <tr>
        <th>Judul</th>
        <th>Genre</th>
        <th>Tahun</th>
        <th>Aksi</th>
    </tr>
    @foreach($films as $film)
    <tr>
        <td>{{ $film->judul }}</td>
        <td>{{ $film->genre }}</td>
        <td>{{ $film->tahun_rilis }}</td>
        <td>
            <a href="{{ route('films.edit', $film->id) }}">Edit</a>
            <form action="{{ route('films.destroy', $film->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>