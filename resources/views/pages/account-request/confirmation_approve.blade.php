<!-- Modal -->
<div class="modal fade" id="confirmationApprove-{{ $item->id }}" tabindex="-1" aria-labelledby="confirmationApproveLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <form action="/account-request/approval/{{ $item->id }}" method="POST">
            @csrf 
            @method('POST')
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title fs-5" id="confirmationApproveLabel">Konfirmasi Setujui</h4>
                    <button type="button" class="btn btn-default" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="for" value="approve">
                    <span>Apakah anda yakin akan menyutujui akun ini?</span>
                </div>
                <div class="form-group mt-3">
    <label for="nisn">Pilih NISN</label>
    <select name="nisn" id="nisn" class="form-control" required>
        <option value="">Tidak ada</option>
        @foreach ($residents as $resident)
            @if($resident->nisn) <!-- Pastikan ada NISN -->
                <option value="{{ $resident->id }}">{{ $resident->nisn }}</option>
            @endif
        @endforeach
    </select>
</div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-success">Ya, Setujui</button>
                </div>
            </div>
        </form>
    </div>
</div>