<x-layout>
  <div class="dashboard-layout">
    <x-sidebar events="active"></x-sidebar>

    <div id="content">
      <div class="page-header">
        <h2>Events</h2>
        <button class="btn-primary" onclick="openModal('createEventModal')">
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
                <a href="{{route('events.show', ['event' => $event])}}">{{ $event->event_name }}</a>
              </td>
              <td>{{ $event->category->cat_name }}</td>
              <td>{{ $event->event_type }}</td>
              <td>{{ $event->event_city }}</td>
              <td>{{ date('F j, Y g:i A', strtotime($event->event_date . ' ' . $event->event_time)) }}</td>
              <td class="hide-mobile">{{ $event->event_note }}</td>
              <td class="hide-mobile">{{$event->event_path}}</td>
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
                  <form action="{{route('events.destroy', ['event' => $event])}}" method="post">
                    @csrf
                    @method('DELETE')
                    <button class="btn-icon btn-delete" title="Delete event">
                      <i class="fa fa-trash"></i>
                    </button>
                  </form>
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

      <div id="createEventModal" class="modal">
        <div class="modal-content" style="max-width: 700px">
          <div class="modal-header">
            <h3>Create New Event</h3>
            <button
              type="button"
              class="modal-close"
              onclick="closeModal('createEventModal')"
              aria-label="Close modal">
              <i class="fa fa-times"></i>
            </button>
          </div>

          <form class="modal-form">
            <div class="form-field">
              <label for="event_name">Event Name</label>
              <input
                type="text"
                id="event_name"
                name="event_name"
                placeholder="Enter event name"
                required />
            </div>

            <div class="form-field">
              <label for="event_category">Category</label>
              <select name="cat_id" id="event_category" required>
                <option
                  value=""
                  disabled
                  selected
                  label="Select Category"></option>
                <option value="1">Graduation</option>
                <option value="2">Wedding</option>
                <option value="3">Corporate</option>
                <option value="4">Sports</option>
              </select>
            </div>

            <div class="form-field">
              <label for="event_type">Event Type</label>
              <select id="event_type" name="event_type" required>
                <option
                  value=""
                  disabled
                  selected
                  label="Select Type"></option>
                <option value="public">Public</option>
                <option value="private">Private</option>
              </select>
            </div>

            <div class="form-field">
              <label for="event_city">City</label>
              <input
                type="text"
                id="event_city"
                name="event_city"
                placeholder="Enter city"
                required />
            </div>

            <div class="form-field">
              <label for="event_date_time">Date & Time</label>
              <input
                type="datetime-local"
                id="event_date_time"
                name="event_date_time"
                required />
            </div>

            <div class="form-field">
              <label for="event_note">Note</label>
              <textarea
                id="event_note"
                name="event_note"
                rows="2"
                placeholder="Optional notes"></textarea>
            </div>

            <div class="form-field">
              <label for="event_folder_path">Folder Path</label>
              <input
                type="text"
                id="event_folder_path"
                name="event_folder_path"
                placeholder="Auto-generated if empty" />
              <small class="form-hint">Leave empty to auto-generate</small>
            </div>

            <div class="modal-actions">
              <button
                type="button"
                class="btn-secondary"
                onclick="closeModal('createEventModal')">
                <i class="fa fa-times"></i>
                Cancel
              </button>
              <button type="submit" class="btn-primary">
                <i class="fa fa-plus"></i>
                Create Event
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</x-layout>