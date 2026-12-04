<x-layout>
  <div class="container">
    <div class="page-header">
      <h1>Public Events</h1>
      <p>Browse our available event galleries</p>
    </div>
    <div class="events-grid">
      @foreach($events as $event)
        <div class="event-card">
          <div class="event-image">
            <i class="fa fa-camera"></i>
          </div>
          <div class="event-content">
            <h3>{{$event->event_name}}</h3>
            <div class="event-meta">
              <span>
                <i class="fa fa-calendar"></i>
                {{date('F j, Y g:i A', strtotime($event->event_date . ' ' . $event->event_time))}}
              </span>
              <span>
                <i class="fa fa-map-marker-alt"></i>
                {{$event->event_city}}
              </span>
            </div>
            <div class="event-stats">
              <span>
                <i class="fa fa-images"></i>
                {{count($event->pictures)}}
              </span>
            </div>
            <a href="{{ route('events.show', ['event' => $event]) }}" class="btn-view">
              View Gallery
              <i class="fa fa-arrow-right"></i>
            </a>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</x-layout>