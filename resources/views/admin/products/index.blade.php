@extends('admin.layouts.app')
@section('content')
    <div class="content-wrapper">
        <section class="content-header">
            <h1>Product Management</h1>
            <ol class="breadcrumb">
                <li><a href="/admin">Admin</a></li>
                <li class="active">Product</li>
            </ol>
        </section>
        <section class="content container-fluid">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Product List</h3>
                    <div class="box-tools pull-right">
                        <button type="button" class="btn bg-purple" data-toggle="modal" data-target="#addProductModal">
                            <i class="fa fa-plus"></i> Add Product
                        </button>
                    </div>
                </div>
                <div class="box-body">
                    <div class="table-responsive">
                        <table id="productTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Category</th>
                                    <th>Name</th>
                                    <th>Price</th>
                                    <th>Images</th>
                                    <th>Description</th>
                                    <th>Sizes</th>
                                    <th>Colors</th>
                                    <th>Status</th>
                                    <th>Created At</th>
                                    <th>Updated At</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($products as $i => $product)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>{{ $product->category->name }}</td>
                                        <td>{{ $product->name }}</td>
                                        <td><span class="badge bg-red">{{ $product->price }}$</span></td>
                                        <td>
                                            <img src="{{ asset($product->images) }}" alt="{{ $product->name }}"
                                                class="img-thumbnail" style="width: 90px; height: 90px;">
                                        </td>
                                        <td>{{ $product->description }}</td>
                                        @php
                                            $allSizes = $product->sizes->pluck('name')->join(', ');
                                        @endphp
                                        <td>
                                            <span class="badge bg-blue">{{ $product->sizes->count() }} sizes</span>
                                            <i class="fa fa-info-circle text-blue" data-toggle="tooltip"
                                                title="{{ $allSizes }}"></i>
                                        </td>
                                        @php
                                            $allColors = $product->colors->pluck('name')->join(', ');
                                        @endphp
                                        <td>
                                            <span class="badge bg-purple">{{ $product->colors->count() }} colors</span>
                                            <i class="fa fa-info-circle text-purple" data-toggle="tooltip"
                                                title="{{ $allColors }}"></i>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $product->status == 'active' ? 'green' : 'red' }}">
                                                {{ $product->status }}
                                            </span>
                                        </td>
                                        <td><span
                                                class="badge bg-green">{{ $product->created_at->format('d-m-Y H:i:s') }}</span>
                                        </td>
                                        <td><span
                                                class="badge bg-blue">{{ $product->updated_at->format('d-m-Y H:i:s') }}</span>
                                        </td>
                                        <td>
                                            <a href="#" class="btn btn-success btn-sm" data-toggle="modal"
                                                data-target="#editProductModal" data-id="{{ $product->id }}"
                                                data-name="{{ $product->name }}" data-price="{{ $product->price }}"
                                                data-description="{{ $product->description }}"
                                                data-status="{{ $product->status }}"
                                                data-category_id="{{ $product->category_id }}"
                                                data-long_description="{{ $product->long_description }}">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.products.destroy', $product->id) }}"
                                                method="POST" style="display:inline-block">
                                                @csrf @method('DELETE')
                                                <button onclick="return confirmDelete(event, this)"
                                                    class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                                @if ($products->isEmpty())
                                    <tr>
                                        <td colspan="12" class="text-center">No data found</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- Add Product Modal --}}
    <div class="modal fade" id="addProductModal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title"><i class="fa fa-plus"></i> Add New Product</h4>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Category</label>
                                    <select name="category_id" class="form-control" required>
                                        <option value="">-- Select Category --</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Name</label>
                                    <input name="name" type="text" class="form-control"
                                        placeholder="Enter product name" required>
                                </div>
                                <div class="form-group">
                                    <label>Price</label>
                                    <input name="price" type="number" step="0.01" class="form-control"
                                        placeholder="Enter product price" required>
                                </div>
                                <div class="form-group">
                                    <label>Images</label>
                                    <input type="file" name="images" class="form-control" accept="image/*" required>
                                </div>
                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="status" class="form-control">
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea name="description" rows="3" class="form-control" placeholder="Enter short description"></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Long Description (Rich Text)</label>
                                    <textarea name="long_description" id="add_long_description" rows="5" class="form-control"
                                        placeholder="Enter full product details"></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Sizes</label>
                                    <select name="sizes[]" id="sizes" class="form-control" multiple size="5">
                                        @foreach ($sizes as $size)
                                            <option value="{{ $size->id }}">{{ $size->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Colors</label>
                                    <select name="colors[]" id="colors" class="form-control" multiple size="5">
                                        @foreach ($colors as $color)
                                            <option value="{{ $color->id }}"
                                                style="background-color: {{ $color->hex_code }}; color: {{ $color->name == 'White' ? '#000' : '#fff' }}">
                                                {{ $color->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-default" data-dismiss="modal">Close</button>
                        <button class="btn bg-purple" type="submit"><i class="fa fa-plus"></i> Add</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Edit Product Modal --}}
    <div class="modal fade" id="editProductModal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="{{ route('admin.products.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="edit_product_id" name="product_id">
                    <div class="modal-header">
                        <h4 class="modal-title"><i class="fa fa-edit"></i> Edit Product</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Category</label>
                                    <select name="category_id" id="edit_category_id" class="form-control">
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Name</label>
                                    <input name="name" id="edit_name" type="text" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Price</label>
                                    <input name="price" id="edit_price" type="number" step="0.01"
                                        class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Replace Image</label>
                                    <input type="file" name="images" class="form-control" accept="image/*">
                                </div>
                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="status" id="edit_status" class="form-control">
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Description</label>
                                    <textarea name="description" id="edit_description" rows="3" class="form-control"></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Long Description (Rich Text)</label>
                                    <textarea name="long_description" id="edit_long_description" rows="5" class="form-control"></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Sizes</label>
                                    <select name="sizes[]" id="edit_sizes" class="form-control" multiple size="5">
                                        @foreach ($sizes as $size)
                                            <option value="{{ $size->id }}">{{ $size->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Colors</label>
                                    <select name="colors[]" id="edit_colors" class="form-control" multiple
                                        size="5">
                                        @foreach ($colors as $color)
                                            <option value="{{ $color->id }}"
                                                style="background-color: {{ $color->hex_code }}; color: {{ $color->name == 'White' ? '#000' : '#fff' }}">
                                                {{ $color->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-default" data-dismiss="modal">Close</button>
                        <button class="btn bg-purple" type="submit"><i class="fa fa-save"></i> Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @include('components.confirm-delete')

    {{-- Load CKEditor --}}
    <script src="https://cdn.ckeditor.com/ckeditor5/41.2.1/classic/ckeditor.js"></script>
    <style>
        .ck-editor__editable_inline {
            min-height: 200px;
        }
    </style>

    <script>
        $(document).ready(function() {
            // Tooltip
            $('[data-toggle="tooltip"]').tooltip();

            // Fill Edit modal fields
            $('#editProductModal').on('show.bs.modal', function(event) {
                const button = $(event.relatedTarget);
                $('#edit_product_id').val(button.data('id'));
                $('#edit_name').val(button.data('name'));
                $('#edit_price').val(button.data('price'));
                $('#edit_description').val(button.data('description'));
                $('#edit_status').val(button.data('status'));
                $('#edit_category_id').val(button.data('category_id'));

                const longDesc = button.data('long_description') || '';
                if (window.editProductEditor) {
                    window.editProductEditor.setData(longDesc);
                } else {
                    $('#edit_long_description').val(longDesc);
                }

                $.get(`/admin/products/${button.data('id')}/sizes`, function(sizes) {
                    $('#edit_sizes option').prop('selected', false);
                    sizes.forEach(id => {
                        $(`#edit_sizes option[value="${id}"]`).prop('selected', true);
                    });
                });
                $.get(`/admin/products/${button.data('id')}/colors`, function(colors) {
                    $('#edit_colors option').prop('selected', false);
                    colors.forEach(id => {
                        $(`#edit_colors option[value="${id}"]`).prop('selected', true);
                    });
                });
            });
        });

        // Initialize CKEditor
        document.addEventListener('DOMContentLoaded', () => {
            // For Add Product
            ClassicEditor
                .create(document.querySelector('#add_long_description'))
                .then(editor => {
                    window.addProductEditor = editor;
                })
                .catch(error => console.error(error));

            // For Edit Product
            $('#editProductModal').on('shown.bs.modal', function() {
                if (!window.editProductEditor) {
                    ClassicEditor
                        .create(document.querySelector('#edit_long_description'))
                        .then(editor => {
                            window.editProductEditor = editor;
                        })
                        .catch(error => console.error(error));
                }
            });

            $('#editProductModal').on('hidden.bs.modal', function() {
                if (window.editProductEditor) {
                    window.editProductEditor.destroy().then(() => {
                        window.editProductEditor = null;
                    });
                }
            });

            // Sync CKEditor data before form submit
            $('#editProductForm').on('submit', function() {
                if (window.editProductEditor) {
                    window.editProductEditor.updateSourceElement();
                }
            });

            $('#addProductForm').on('submit', function() {
                if (window.addProductEditor) {
                    window.addProductEditor.updateSourceElement();
                }
            });
        });
    </script>
@endpush
