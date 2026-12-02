<x-layout>
  <div class="dashboard-layout">
    <x-sidebar settings="active"></x-sidebar>

    <div id="content">
      <div class="back-link">
        <a href="{{ route('settings.index') }}">
          <i class="fa fa-arrow-left"></i>
          Back to Settings
        </a>
      </div>

      <div class="page-header">
        <h2>Picture Sizes</h2>
        <button class="btn-primary" onclick="openModal('createSizeModal')">
          <i class="fa fa-plus"></i>
          Create Size
        </button>
      </div>

      <div class="table-responsive">
        <table class="themed-table">
          <thead>
            <tr>
              <th>ID #</th>
              <th>Size Name</th>
              <th>Width (inches)</th>
              <th>Height (inches)</th>
              <th>Price</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($picture_sizes as $picture_size)
            <tr>
              <form
                action="{{ route('picture-sizes.update', ['picture_size' => $picture_size]) }}"
                method="post"
                id="edit-picture-size-form-{{ $picture_size->pic_size_id }}">
                @csrf
                @method('PATCH')
                <td>{{ $picture_size->pic_size_id }}</td>
                <td>
                  <label for="pic_size_label" hidden>Picture size name</label>
                  <input type="text" name="pic_size_label" value="{{ $picture_size->pic_size_label }}" required>
                </td>
                <td>
                  <label for="pic_size_width" hidden>Picture size width</label>
                  <input type="text" name="pic_size_width" value="{{ $picture_size->pic_size_width }}" required>
                </td>
                <td>
                  <label for="pic_size_height" hidden>Picture size height</label>
                  <input type="text" name="pic_size_height" value="{{ $picture_size->pic_size_height }}" required>
                </td>
                <td>
                  <label for="pic_size_price" hidden>Picture size price</label>
                  <span>£</span>
                  <input type="text" name="pic_size_price" value="{{ $picture_size->pic_size_price }}" require>
                </td>
              </form>
              <td>
                <div class="actions">
                  <button class="btn-icon btn-edit" form="edit-picture-size-form-{{ $picture_size->pic_size_id }}" title="Edit size">
                    <i class="fa fa-edit"></i>
                  </button>
                  <form action="{{ route('picture-sizes.destroy', ['picture_size' => $picture_size]) }}" method="post">
                    @csrf
                    @method('DELETE')
                    <button class="btn-icon btn-delete" title="Delete size">
                      <i class="fa fa-trash"></i>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div id="createSizeModal" class="modal">
        <div class="modal-content">
          <div class="modal-header">
            <h3>Add New Picture Size</h3>
            <button
              type="button"
              class="modal-close"
              onclick="closeModal('createSizeModal')"
              aria-label="Close modal">
              <i class="fa fa-times"></i>
            </button>
          </div>

          <form class="modal-form" action="{{ route('picture-sizes.store') }}" method="post">
            <div class="form-field">
              <label for="pic_size_label">Label</label>
              <input
                type="text"
                name="pic_size_label"
                id="pic_size_label"
                placeholder="e.g. 4x6, 8x10"
                required />
            </div>

            <div class="form-field">
              <label for="pic_size_width">Width (inches)</label>
              <input
                type="number"
                name="pic_size_width"
                id="pic_size_width"
                placeholder="Width"
                min="0.1"
                step="0.1"
                required />
            </div>

            <div class="form-field">
              <label for="pic_size_height">Height (inches)</label>
              <input
                type="number"
                name="pic_size_height"
                id="pic_size_height"
                placeholder="Height"
                min="0.1"
                step="0.1"
                required />
            </div>

            <div class="form-field">
              <label for="pic_size_price">Price</label>
              <input
                type="number"
                name="pic_size_price"
                id="pic_size_price"
                value="0.01"
                min="0.01"
                step="0.01"
                placeholder="0.00"
                required />
            </div>

            <div class="modal-actions">
              <button
                type="button"
                class="btn-secondary"
                onclick="closeModal('createSizeModal')">
                <i class="fa fa-times"></i>
                Cancel
              </button>
              <button type="submit" class="btn-primary">
                <i class="fa fa-plus"></i>
                Create Size
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</x-layout>