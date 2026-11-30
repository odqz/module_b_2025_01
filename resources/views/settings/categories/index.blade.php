<x-layout>
  <div class="dashboard-layout">
    <x-sidebar settings="active"></x-sidebar>

    <div id="content">
      <div class="back-link">
        <a href="settings.html">
          <i class="fa fa-arrow-left"></i>
          Back to Settings
        </a>
      </div>

      <div class="page-header">
        <h2>Categories</h2>
        <button class="btn-primary">
          <i class="fa fa-plus"></i>
          Create Category
        </button>
      </div>

      <div class="table-responsive">
        <table class="themed-table">
          <thead>
            <tr>
              <th>#</th>
              <th>Category Name</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1</td>
              <td>Graduation</td>
              <td>
                <div class="actions">
                  <button class="btn-icon btn-edit" title="Edit category">
                    <i class="fa fa-edit"></i>
                  </button>
                  <button
                    class="btn-icon btn-delete"
                    title="Delete category">
                    <i class="fa fa-trash"></i>
                  </button>
                </div>
              </td>
            </tr>
            <tr>
              <td>2</td>
              <td>Pet Events</td>
              <td>
                <div class="actions">
                  <button class="btn-icon btn-edit" title="Edit category">
                    <i class="fa fa-edit"></i>
                  </button>
                  <button
                    class="btn-icon btn-delete"
                    title="Delete category">
                    <i class="fa fa-trash"></i>
                  </button>
                </div>
              </td>
            </tr>
            <tr>
              <td>3</td>
              <td>Sports</td>
              <td>
                <div class="actions">
                  <button class="btn-icon btn-edit" title="Edit category">
                    <i class="fa fa-edit"></i>
                  </button>
                  <button
                    class="btn-icon btn-delete"
                    title="Delete category">
                    <i class="fa fa-trash"></i>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</x-layout>