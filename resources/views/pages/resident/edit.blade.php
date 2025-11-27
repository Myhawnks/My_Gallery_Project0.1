@extends('layout.app')

@section('content')
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Ubah Siswa</h1>
</div>

<div class="row">
    <div class="col">
        <form action="/resident/{{ $resident->id }}" method="POST">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-body">
                    <div class="form-group mb-3">
                        <label for="nisn">NISN</label>
                        <input type="number" inputmode="numeric" name="nisn" id="nisn" class="form-control 
                        @error('nisn') is-invalid @enderror" value="{{ old('nisn', $resident->nisn) }}">
                        @error('nisn')
                        <span class="invalid-feedback">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="name">Nama Lengkap</label>
                        <input type="text" name="name" id="name" class="form-control 
                         @error('name') is-invalid @enderror" value="{{ old('name', $resident->name) }}">
                        @error('name')
                        <span class="invalid-feedback">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>

                    {{-- JENIS KELAMIN --}}
                    <div class="form-group mb-3">
                        <label for="gender">Jenis Kelamin</label>
                        <select name="gender" id="gender" class="form-control @error('gender') is-invalid @enderror">
                            @foreach ([
                            ['label' => 'Laki Laki', 'value' => 'male'],
                            ['label' => 'Perempuan', 'value' => 'female'],
                            ] as $item)
                            <option value="{{ $item['value'] }}" @selected(old('gender', $resident->gender) ==
                                $item['value'])>
                                {{ $item['label'] }}
                            </option>
                            @endforeach
                        </select>
                        @error('gender')
                        <span class="invalid-feedback">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="birth_date">Tanggal Lahir</label>
                        <input type="date" name="birth_date" id="birth_date" class="form-control 
                         @error('birth_date') is-invalid @enderror" value="{{ old('birth_date', $resident->birth_date) }}">
                        @error('birth_date')
                        <span class="invalid-feedback">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>

                    
                    <div class="form-group mb-3">
                        <label for="birth_place">Tempat Lahir</label>
                        <input type="text" name="birth_place" id="birth_place" class="form-control 
                         @error('birth_place') is-invalid @enderror" value="{{ old('birth_place', $resident->birth_place) }}">
                        @error('birth_place')
                        <span class="invalid-feedback">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="address">Alamat</label>
                        <textarea name="address" id="address" cols="30" rows="10" class="form-control 
                         @error('address') is-invalid @enderror">{{ old('address', $resident->address) }}</textarea>
                        @error('address')
                        <span class="invalid-feedback">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="religion">Agama</label>
                        <input type="text" name="religion" id="religion" class="form-control 
                         @error('religion') is-invalid @enderror" value="{{ old('religion', $resident->religion) }}">
                        @error('religion')
                        <span class="invalid-feedback">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="phone">Telephone</label>
                        <input type="text" inputmode="numeric" name="phone" id="phone" class="form-control 
                         @error('phone') is-invalid @enderror" value="{{ old('phone', $resident->phone) }}">
                        @error('phone')
                        <span class="invalid-feedback">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>

                    {{-- STATUS --}}
                    <div class="form-group mb-3">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                            @foreach ([
                            ['label' => 'Aktif', 'value' => 'active'],
                            ['label' => 'Pindah', 'value' => 'moved'],
                            ['label' => 'Lulus', 'value' => 'passed'],
                            ] as $item)
                            <option value="{{ $item['value'] }}" @selected(old('status', $resident->status) == $item['value'])>
                                {{ $item['label'] }}
                            </option>
                            @endforeach
                        </select>
                        @error('status')
                        <span class="invalid-feedback">
                            {{ $message }}
                        </span>
                        @enderror
                    </div>

                    <div class="card-footer">
                        <div class="d-flex justify-content-end" style="gap: 10px;">
                            <a href="/resident" class="btn btn-outline-secondary">
                                Kembali
                            </a>
                            <button type="submit" class="btn btn-warning">
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection