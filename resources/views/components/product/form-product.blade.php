<div>
    @if ($errors->any())
       <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        </div> 
        
    @endif
    <form action="{{ $action }}" class="card" method="POST" enctype="multipart/form-data">
            @csrf
            @if ($product)
            @method('PUT')
            @endif
         {{-- card header --}}
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title">
                    Form {{ $product ? 'Edit' : 'Create' }} Product
                </h4>
                <div>
                    <a href="{{ route('data-product.index') }}" class="btn btn-outline-dark">Back</a>
                    <button type="submit" class="btn btn-dark">
                        <i class="ti ti-device-floppy"></i>Save
                    </button>
                </div>
            </div>
        {{-- card body --}}
        <div class="card-body">
        {{-- input Product --}}
        <div class="row">
        {{-- Upload gambar --}}
                <div class="col-3">
                    <div class="card">
                        <div class="card-body d-flex justify-content-center align-items-center" id="image-preview" style="height: 300px">
                            @if (isset($product) && $product->image)
                                <img src="{{ $product->image }}" alt="{{ $product->product_name }}" class="img-fluid" style="max-height:100% object-fit: contain">
                            @else
                            <span class="text-muted">No Image</span>
                            @endif
                        </div>
                    </div>
                    <div class="mt-2">
                        <label for="image" class="form-label">Image</label>
                        <input type="file" name="image" id="image" class="form-control">
                    </div>
                </div>
                <div class="col-9">
                    <div class="form-group mb-2">
                        <label for="product_name" class="form-label">Product Name</label>
                        <input type="text" name="product_name" id="product_name" class="form-control" value="{{ old('product_name', $product->product_name ?? '') }}">
                    </div>
                    <div class="form-group mb2">
                        <label for="category_id" class="form-label">Category</label>
                        <select name="category_id" id="category_id" class="form-control">
                            <option value="">Choose Product Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group mb-2">
                        <label for="description" class="form-label">Description</label>
                        <textarea name="description" id="description" cols="30" rows="5" class="form-control">{{ old('description', $product->description ?? '') }}</textarea>
                    </div>
                    <div class="form-group mb-2">
                        <label for="" class="form-check">
                            <input type="checkbox" name="is_active" class="form-check-input" value="1">{{ old('is_actived', $product->is_active ?? 'false') ? 'checked' : ''}}
                            <span class="form-check-label">Product Active</span>
                        </label>
                    </div>
                </div>
            </div>
        {{-- input varian --}}
        <div class="row mt-5">
            <div class="col-12">
                <h5>Product Varian</h5>
                <input type="hidden" name="variant_id" id="variant_id">
            </div>
            <div class="row g-2 mb-2">
                <div class="col-5">
                    <input type="text" name="variant_name" id="variant_name" class="form-control" placeholder="Varian Name">
                </div>
                <div class="col-3">
                    <input type="number" name="price" id="price" class="form-control" placeholder="Rp.">
                </div>
                <div class="col-2 d-flex align-items-center justify-content-center">
                <label for="" class="form-check">
                    <input type="checkbox" id="variant_is_active" class="form-check-input" value="1" {{ old('is_active', $product->is_active ?? 'false') ? 'checked' : '' }}>
                    <span class="form-check-label">Set Active ?</span>
                </label>
                </div>
                <div class="col-2">
                    <button type="button" class="btn btn-primary w-100" id="add-variant">Add</button>
                </div>
            </div>
            {{-- table variant --}}
            <table class="table table-bordered mt-3">
                <thead>
                    <tr>
                        <th style="width: 5%">No</th>
                        <th>Variant</th>
                        <th style="width: 20%">Price</th>
                        <th style="width: 15%">Status</th>
                        <th style="width: 15%">Options</th>
                    </tr>
                </thead>
                <tbody id="variant-table"></tbody>
            </table>
            {{-- funsinya kalau ada di mode edit --}}
            <input type="hidden" name="variants" id="variants" value="{{ old('variants') }}">
            {{-- <input type="hidden" id="initial-variants" value="@json(old('variants') ? json_decode(old('variants')): ($product->variants ?? []))"> --}}
            <input type="hidden" id="initial-variants" value='{!! json_encode(old('variants') ? json_decode(old('variants')) : ($product->variants ?? [])) !!}'>
        </div>

        </div>


    </form>
</div>

@push('js')
   <script>
    $(document).ready(function (){
        // 1. Preview Gambar
        $('#image').on("change", function(){
            const file = this.files[0];
            if(!file) return;

            const img = document.createElement("img");
            img.src = URL.createObjectURL(file);
            img.className = 'img-fluid rounded';
            img.style.maxHeight = '100%';
            img.style.objectFit = 'contain';

            $("#image-preview").html(img);
        });

        // 2. Inisialisasi Varian
        let variants = [];
        let editingIndex = null;

        const initialVariants = $("#initial-variants").val(); // fixed: spasi dihapus
        if(initialVariants){
            variants = JSON.parse(initialVariants).map(v => ({
                id : v.id ?? null,
                variant_name : v.variant_name,
                price : v.price,
                is_active : Number(v.is_active)
            }));
        }

        renderVariant();

        $("#add-variant").on("click", function (){
            const name = $("#variant_name").val().trim();
            const price = $("#price").val();
            const active = $("#variant_is_active").is(":checked") ? 1 : 0;

            //validasi di js
            if(!name || !price) {
                alert("Variant name and price must be filled");
                return
            }
            //mode buat edit
            if(editingIndex !== null) {
                variants[editingIndex]= {
                    ...variants[editingIndex],
                    variant_name: name,
                    price: price,
                    is_active: active
                };
            } else {
                //create varian baru ke table
                //cek update or create by variant_name
                const existingVariant = variants.find(v => v.variant_name === name);
                if(existingVariant){
                    //update data
                    existingVariant.price = price;
                    existingVariant.is_active = active;
                } else{
                variants.push({
                    id:null,
                    variant_name: name,
                    price: price,
                    is_active: active
                });
            }
            }
            renderVariant();
            resetVarianForm();
        });

        // 3. Fungsi Render Tabel Varian
        function renderVariant(){
            let html = "";

            if(variants.length === 0){
                html += `
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada data varian</td>
                </tr>
                `;
            } else {
                console.log(variants);
                // fixed: .foreach menjadi .forEach
                variants.forEach((v, i) => { 
                    html += ` 
                    <tr>
                        <td>${i + 1}</td>
                        <td>${v.variant_name}</td>
                        <td>Rp ${Number(v.price).toLocaleString('id-ID')}</td>
                        <td>
                            <span class="badge ${v.is_active ? 'bg-success' : 'bg-secondary'}">
                                ${v.is_active ? 'Active' : 'Inactive'}
                            </span>
                        </td>
                        <td class='text-center'>
                            <!-- fixed: menambahkan kurung tutup pada ${i} -->
                            <button type="button" class="btn btn-sm btn-warning me-1" onclick="editVariant(${i})"> 
                                <i class="ti ti-edit"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-danger" onclick="deleteVariant(${i})"> 
                                <i class="ti ti-trash"></i>
                            </button>
                        </td>
                    </tr>
                    `;
                });
            }
            
            $("#variant-table").html(html); // fixed: struktur kurung selector jQuery
            $("#variants").val(JSON.stringify(variants));
        }

        function resetVarianForm(){
            editingIndex = null;
            
            $("#variant_id").val('');
            $("#variant_name").val('');
            $("#price").val('');
            $("#variant_is_active").prop('checked', false);
            $("#variant_name").focus();
            $("#add-variant").text('Add');

        }

        // Catatan Penting: Karena Anda memanggil editVariant(i) dan deleteVariant(i) lewat atribut onclick HTML,
        // fungsi tersebut harus dipasang di object window agar bisa diakses global dari luar scope document.ready.
        window.editVariant = function(index) {
            // Logika edit A
            const v = variants[index];
            editingIndex = index;

            $("#variant_id").val(v.id ?? '');
            $("#variant_name").val(v.variant_name);
            $("#price").val(v.price);
            $("#variant_is_active").prop('checked', v.is_active === 1);
            $("#add-variant").text('Update');

        };

        window.deleteVariant = function(index) {
            if(confirm("Apakah Anda yakin ingin menghapus varian ini?")) {
                variants.splice(index, 1);
                renderVariant(); // Render ulang setelah dihapus
            }
        };
    }); // fixed: penutupan tag $(document).
</script>
@endpush