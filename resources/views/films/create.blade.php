<h2>Tambah Film</h2>

<form action="{{ route('films.store') }}" method="POST">
    @csrf
    Judul: <input type="text" name="judul"><br>
    Genre: <input type="text" name="genre"><br>
    Tahun: <input type="text" name="tahun_rilis"><br>
    Sutradara: <input type="text" name="sutradara"><br>
    Deskripsi: <textarea name="deskripsi"></textarea><br>
    <button type="submit">Simpan</button>
</form>