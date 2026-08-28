@extends('app')

@section('content')
    <div class="card">
        <div class="card-header">
            {{ $title ?? '' }}
        </div>

        <div class="card-body">
            <div align="right" class="mb-3">
                <a href="{{ route('product.create') }}" class="btn btn-primary">
                    Tambah
                </a>
            </div>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>NAMA</th>
                        <th>KATEGORI</th>
                        <th>HARGA</th>
                        <th>DESKRIPSI</th>
                        <th>AKSI</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($products as $index => $value)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $value->name }}</td>
                            <td>{{ $value->category->name ?? '-' }}</td>
                            <td>{{ $value->price }}</td>
                            <td>{{ $value->description }}</td>
                            <td>
                                <a href="{{ route('product.edit', $value->id) }}"
                                   class="btn btn-success btn-sm">
                                    Edit
                                </a>

                                <form class="d-inline"
                                      action="{{ route('product.destroy', $value->id) }}"
                                      method="post">
                                    @csrf
                                    @method('delete')

                                    <button class="btn btn-warning btn-sm" type="submit">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
