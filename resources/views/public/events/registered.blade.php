@use('TypiCMS\Modules\Core\Support\ModuleUrl')
<x-core::layouts.page
    :page="$page"
    :body-class="'body-registrations body-registration-sent body-page body-page-'.$page->id"
>
    <article class="event">
        <header class="event-header">
            <div class="event-header-container">
                <div class="event-header-navigator">
                    <div class="items-navigator">
                        <a class="btn btn-sm btn-solid theme-secondary items-navigator-back" href="{{ $event->url() }}">
                            ←
                            @lang('Back')
                        </a>
                    </div>
                </div>
                <h1 class="event-title">{{ $event->title }}</h1>
                <div class="event-date">
                    <x-core::date-range :start="$event->start_date" :end="$event->end_date" />
                    <a class="event-add-to-calendar" href="{{ ModuleUrl::to('events', [$event->slug, 'ics']) }}">
                        <span class="visually-hidden">@lang('Add to calendar')</span>
                        <img class="ms-3" src="/img/calendar-add.svg" alt="" />
                    </a>
                </div>
                <div class="event-location">
                    <span class="event-venue">{{ $event->venue }}</span>
                    <div class="event-address">{!! nl2br(e($event->address)) !!}</div>
                </div>
            </div>
        </header>

        <div class="event-body">
            <p class="alert theme-success">@lang('event registration message')</p>
            <a class="btn-sm btn-solid theme-primary" href="{{ $event->url() }}">
                ←
                @lang('Back')
            </a>
        </div>
    </article>
</x-core::layouts.page>
