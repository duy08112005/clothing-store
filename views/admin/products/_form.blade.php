

<form method="post" action="{{ $action }}" enctype="multipart/form-data" class="border rounded-4 p-4 bg-light shadow-sm" style="max-width:520px;margin:0 auto;box-shadow:0 2px 16px #2193b022;">
    <div class="mb-3">
        <label class="form-label">Tên sản phẩm <span style="color:#e74c3c">*</span></label>
        <input type="text" name="name" class="form-control" value="{{ $product['name'] ?? '' }}" required maxlength="100" placeholder="Nhập tên sản phẩm...">
    </div>
    <div class="mb-3">
        <label class="form-label">Mô tả <span style="color:#e74c3c">*</span></label>
        <textarea name="description" class="form-control" required maxlength="300" placeholder="Mô tả ngắn gọn, tối đa 300 ký tự" oninput="document.getElementById('desc-count').innerText=this.value.length+'/300';">{{ $product['description'] ?? '' }}</textarea>
        <div style="font-size:0.98em;color:#888;margin-top:2px;text-align:right;">
            <span id="desc-count">{{ isset($product['description']) ? strlen($product['description']) : 0 }}/300</span>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label">Giá <span style="color:#e74c3c">*</span></label>
        <input type="text" name="price" class="form-control" value="{{ $product['price'] ?? '' }}" required pattern="^[0-9]+$" inputmode="numeric" placeholder="VD: 150000" oninput="validatePrice(this)">
        <div id="price-error" style="font-size:0.98em;color:#e74c3c;margin-top:2px;display:none;">Giá chỉ được nhập số, không chứa ký tự đặc biệt.</div>
        <div style="font-size:0.98em;color:#888;margin-top:2px;">Giá tính bằng <b>VNĐ</b>, không chứa ký tự đặc biệt</div>
    </div>
    <div class="mb-3">
        <label class="form-label">Ảnh <span style="color:#e74c3c">*</span></label>
        <div class="border rounded-3 p-3 bg-white" id="drop-area" style="text-align:center;cursor:pointer;transition:box-shadow .18s;min-height:110px;position:relative;">
            <input type="file" name="image_file" id="image_file" class="form-control" accept="image/jpeg,image/png,image/gif" style="display:none;">
            <span id="drop-text" style="color:#2193b0;font-weight:500;">Kéo thả hoặc bấm để chọn ảnh</span>
            <div id="img-preview-wrap" style="margin-top:10px;"></div>
            @if(!empty($product['image']))
                <div class="mt-2" id="current-img-wrap" style="position:relative;display:inline-block;">
                    <img src="/images/{{ $product['image'] }}" style="max-width:120px;border-radius:6px;box-shadow:0 2px 8px #2193b022;cursor:pointer;" onclick="showImgPopup('/images/{{ $product['image'] }}')">
                    <button type="button" class="btn btn-sm btn-danger" style="position:absolute;top:2px;right:2px;padding:2px 8px;font-size:0.98em;border-radius:6px;" onclick="removeCurrentImg(event)">Xóa ảnh</button>
                </div>
                <input type="hidden" name="image" value="{{ $product['image'] }}" id="hidden-image-input">
            @endif
        </div>
        <div style="font-size:0.98em;color:#888;margin-top:2px;">Chỉ nhận file ảnh JPG, PNG, GIF. Dung lượng &lt; 2MB.</div>
    </div>
    <div class="mb-3">
        <label class="form-label">Danh mục <span style="color:#e74c3c">*</span></label>
        <select name="category_id" class="form-select" required>
            @foreach($categories as $cat)
                <option value="{{ $cat['id'] }}" @if(isset($product['category_id']) && $product['category_id']==$cat['id']) selected @endif>{{ $cat['name'] }}</option>
            @endforeach
        </select>
    </div>
    <button class="btn btn-primary" style="margin-top:8px;font-size:1.08em;font-weight:600;border-radius:8px;"><span style="font-size:1.1em;">@if(isset($editMode) && $editMode)✏️@else➕@endif</span> {{ $buttonText }}</button>
</form>
<!-- Popup xem ảnh lớn -->
<div id="img-popup" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:#0007;z-index:9999;align-items:center;justify-content:center;">
    <img id="img-popup-img" src="" style="max-width:90vw;max-height:90vh;border-radius:12px;box-shadow:0 4px 32px #0008;">
</div>
<script>
// Drag & drop highlight, preview image, và UX improvements
const dropArea = document.getElementById('drop-area');
const fileInput = document.getElementById('image_file');
const dropText = document.getElementById('drop-text');
const imgPreviewWrap = document.getElementById('img-preview-wrap');
if(dropArea && fileInput) {
    dropArea.addEventListener('click', () => fileInput.click());
    dropArea.addEventListener('dragover', e => { e.preventDefault(); dropArea.style.boxShadow='0 0 0 3px #2193b088'; dropArea.style.background='#e3e9f7'; });
    dropArea.addEventListener('dragleave', e => { e.preventDefault(); dropArea.style.boxShadow=''; dropArea.style.background=''; });
    dropArea.addEventListener('drop', e => {
        e.preventDefault();
        dropArea.style.boxShadow=''; dropArea.style.background='';
        if(e.dataTransfer.files.length) {
            fileInput.files = e.dataTransfer.files;
            showPreview(fileInput.files[0]);
        }
    });
    fileInput.addEventListener('change', function() {
        if(this.files.length) showPreview(this.files[0]);
    });
}
function showPreview(file) {
    if(!file) return;
    dropText.innerText = file.name;
    if(!file.type.match(/^image\/(jpeg|png|gif)$/)) {
        dropText.innerText = 'Chỉ nhận file JPG, PNG, GIF!';
        imgPreviewWrap.innerHTML = '';
        return;
    }
    const reader = new FileReader();
    reader.onload = function(e) {
        imgPreviewWrap.innerHTML = `<img src="${e.target.result}" style="max-width:120px;border-radius:6px;box-shadow:0 2px 8px #2193b022;">`;
    };
    reader.readAsDataURL(file);
}
// Xóa ảnh hiện tại
function removeCurrentImg(e) {
    e.preventDefault();
    const wrap = document.getElementById('current-img-wrap');
    if(wrap) wrap.style.display = 'none';
    const hiddenInput = document.getElementById('hidden-image-input');
    if(hiddenInput) hiddenInput.value = '';
}
// Xem ảnh lớn
function showImgPopup(src) {
    const popup = document.getElementById('img-popup');
    const img = document.getElementById('img-popup-img');
    if(popup && img) {
        img.src = src;
        popup.style.display = 'flex';
        popup.onclick = function() { popup.style.display = 'none'; img.src = ''; };
    }
}
// Validate giá
function validatePrice(input) {
    let val = input.value;
    // Loại bỏ ký tự không phải số
    val = val.replace(/[^0-9]/g, '');
    input.value = val;
    const error = document.getElementById('price-error');
    if(/[^0-9]/.test(val) || val === '') {
        error.style.display = 'block';
    } else {
        error.style.display = 'none';
    }
}
</script>
