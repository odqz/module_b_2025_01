<x-layout>
  <div class="dashboard-layout">
    <x-sidebar events="active"></x-sidebar>

    <div id="content">
      <div class="page-header">
        <h2>Events</h2>
        <button class="btn-primary">
          <i class="fa fa-plus"></i>
          Create Event
        </button>
      </div>

      <div class="table-responsive">
        <table class="themed-table">
          <thead>
            <tr>
              <th>Name</th>
              <th>Category</th>
              <th>Type</th>
              <th>City</th>
              <th>Date & Time</th>
              <th class="hide-mobile">Note</th>
              <th class="hide-mobile">Path</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($events as $event)
              <tr>
                <td>
                  <a href="event-show.html">{{ $event->event_name }}</a>
                </td>
                <td>{{ $event->category->cat_name }}</td>
                <td>{{ $event->event_type }}</td>
                <td>{{ $event->event_city }}</td>
                <td>{{ date('F j, Y g:i A', strtotime($event->event_date . ' ' . $event->event_time)) }}</td>
                <td class="hide-mobile">{{ $event->event_note }}</td>
                <td class="hide-mobile"></td>
                <td>
                  <span class="status-active">
                    <i class="fa fa-check-circle"></i>
                    <span class="hide-mobile-text">Active</span>
                  </span>
                </td>
                <td>
                  <div class="actions">
                    <button class="btn-icon btn-edit" title="Edit event">
                      <i class="fa fa-edit"></i>
                    </button>
                    <button
                      class="btn-icon btn-cancel"
                      title="Deactivate event">
                      <i class="fa fa-eye-slash"></i>
                    </button>
                    <button class="btn-icon btn-delete" title="Delete event">
                      <i class="fa fa-trash"></i>
                    </button>
                    @if($event->event_type == 'private')
                      <a
                        href="event-access.html"
                        class="btn-icon btn-access"
                        title="Manage access codes">
                        <i class="fa fa-lock"></i>
                      </a>
                    @endif
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</x-layout>