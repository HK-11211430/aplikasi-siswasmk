@extends('siswa.layout')

@section('content')
    <div class="row">
        <div class="col-lg-12 margin-tb">
            <div class="pull-left">
                <h2>Manajemen Data Siswa - SMK AK Nusa Bangsa</h2>
            </div>
            <div class="pull-right mb-2">
                <a class="btn btn-success" href="{{ route('siswa.create') }}"> Buat Data Siswa Baru</a>
            </div>
        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <p>{{ $message }}</p>
        </div>
    @endif

    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>NIS</th>
            <th>Nama Lengkap</th>
            <th>Alamat</th>
            <th width="280px">Aksi</th>
        </tr>
        @foreach ($siswas as $siswa)
        <tr>
            <td>{{ ++$i }}</td>
            <td>{{ $siswa->nis }}</td>
            <td>{{ $siswa->nama_lengkap }}</td>
            <td>{{ $siswa->alamat }}</td>
            <td>
               {{-- PERUBAHAN DI SINI: Menambahkan konfirmasi hapus --}}
                <form action="{{ route('siswa.destroy',$siswa->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                    <a class="btn btn-primary" href="{{ route('siswa.edit',$siswa->id) }}">Edit</a>
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
    {{-- Ini untuk menampilkan Paginasi --}}
    {!! $siswas->links() !!}
@endsection