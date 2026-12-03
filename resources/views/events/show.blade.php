<x-layout>
  <div class="container">
    <div class="event-header">
      <div class="event-title-section">
        <div class="image-count-badge">156</div>
        <h1>{{$event->event_name}}</h1>
      </div>
      <div class="event-info">
        <span>
          <i class="fa fa-calendar"></i>
          {{date('F j, Y g:i A', strtotime($event->event_date . ' ' . $event->event_time))}}
        </span>
        <span>
          <i class="fa fa-map-marker-alt"></i>
          {{$event->event_city}}
        </span>
        <span>
          <i class="fa fa-tag"></i>
          {{$event->category->cat_name}}
        </span>
      </div>
    </div>

    <div class="pictures-grid">
      @foreach($event->pictures as $pic)
        <div class="picture-card">
          <div class="picture-placeholder">
            <i class="fa fa-image"></i>
          </div>
          <div class="picture-info">
            <span class="picture-name">{{ $pic->pic_name }}</span>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</x-layout>