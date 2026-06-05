<!DOCTYPE html>
<html>
<head><title>Data Buku</title></head>
<body>
    <h1>Data Buku</h1>
    <a href="{{ route('buku.create') }}">TAMBAH BUKU</a>
    <table border=1>
        <tr>
            <th>judul</th>
            <th>deskripsi</th>
            <th>edit / delete</th>
        </tr>

    @forelse($buku as $item)
        <tr>
            <td>{{ $item->judul }}</td>
            <td>{{ $item->deskripsi }}</td>
            <td>
                <a href="{{ route('buku.edit', $item->id) }}">edit</a>
                /
                <form action="{{ route('buku.destroy', $item->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="3">Data buku Belum Tersedia</td>
        </tr>
    @endforelse
    </table>

    {{ $buku->links() }}
</body>
</html>