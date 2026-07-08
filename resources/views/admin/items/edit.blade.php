```blade
@extends('layouts.admin')

@section('content')

<div class="container-fluid px-4">

    <div class="card shadow mb-4">

        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Edit Item</h4>

            <a href="{{ route('backend.items.index') }}" class="btn btn-danger">
                Cancel
            </a>
        </div>

        <div class="card-body">

            <form action="{{ route('backend.items.update',$item->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <!-- Code No -->
                <div class="mb-3">
                    <label class="form-label">Code No</label>

                    <input type="text"
                           name="code_no"
                           value="{{ old('code_no',$item->code_no) }}"
                           class="form-control @error('code_no') is-invalid @enderror">

                    @error('code_no')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Item Name -->
                <div class="mb-3">
                    <label class="form-label">Item Name</label>

                    <input type="text"
                           name="name"
                           value="{{ old('name',$item->name) }}"
                           class="form-control @error('name') is-invalid @enderror">

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Image -->
                <div class="mb-3">

                    <ul class="nav nav-tabs" id="imageTab" role="tablist">

                        <li class="nav-item">
                            <button class="nav-link active"
                                    data-bs-toggle="tab"
                                    data-bs-target="#current-image"
                                    type="button">
                                Current Image
                            </button>
                        </li>

                        <li class="nav-item">
                            <button class="nav-link"
                                    data-bs-toggle="tab"
                                    data-bs-target="#new-image"
                                    type="button">
                                Upload New Image
                            </button>
                        </li>

                    </ul>

                    <div class="tab-content border border-top-0 p-3">

                        <!-- Current Image -->
                        <div class="tab-pane fade show active"
                             id="current-image">

                            <img src="{{ asset($item->image) }}"
                                 class="img-fluid"
                                 alt="Current Image">
                            <input type="hidden" name="old_image" value="{{ $item->image }}">

                        </div>

                        <!-- New Image -->
                        <div class="tab-pane fade"
                             id="new-image">

                            <input type="file"
                                   name="image"
                                   accept="image/*"
                                   class="form-control @error('image') is-invalid @enderror">

                            @error('image')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>

                </div>

                <!-- Price -->
                <div class="mb-3">
                    <label class="form-label">Price</label>

                    <input type="number"
                           name="price"
                           value="{{ old('price',$item->price) }}"
                           class="form-control @error('price') is-invalid @enderror">

                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Discount -->
                <div class="mb-3">
                    <label class="form-label">Discount (%)</label>

                    <input type="number"
                           name="discount"
                           value="{{ old('discount',$item->discount) }}"
                           class="form-control">
                </div>

                <!-- Stock -->
                <div class="mb-3">
                    <label class="form-label">Stock Quantity</label>

                    <input type="number"
                           name="in_stock"
                           value="{{ old('in_stock',$item->in_stock) }}"
                           class="form-control @error('in_stock') is-invalid @enderror">

                    @error('in_stock')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Description -->
                <div class="mb-3">
                    <label class="form-label">Description</label>

                    <textarea name="description"
                              rows="4"
                              class="form-control @error('description') is-invalid @enderror">{{ old('description',$item->description) }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Category -->
                <div class="mb-3">
                    <label class="form-label">Category</label>

                    <select name="category_id"
                            class="form-select @error('category_id') is-invalid @enderror">

                        <option value="">Choose Category</option>

                        @foreach($categories as $category)

                            <option value="{{ $category->id }}"
                                {{ old('category_id',$item->category_id)==$category->id ? 'selected' : '' }}>

                                {{ $category->name }}

                            </option>

                        @endforeach

                    </select>

                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button class="btn btn-primary">
                    Update Item
                </button>

                <a href="{{ route('backend.items.index') }}"
                   class="btn btn-secondary">
                    Cancel
                </a>

            </form>

        </div>

    </div>

</div>

@endsection

