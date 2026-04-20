<h2>Edit Film</h2>

<form action="{{ route('films.update', $film->id) }}" method="POST">
    @csrf
    @method('PUT')

    Judul: <input type="text" name="judul" value="{{ $film->judul }}"><br>
    Genre: <input type="text" name="genre" value="{{ $film->genre }}"><br>
    Tahun: <input type="text" name="tahun_rilis" value="{{ $film->tahun_rilis }}"><br>
    Sutradara: <input type="text" name="sutradara" value="{{ $film->sutradara }}"><br>
    Deskripsi: <textarea name="deskripsi">{{ $film->deskripsi }}</textarea><br>

    <button type="submit">Update</button>
</form>