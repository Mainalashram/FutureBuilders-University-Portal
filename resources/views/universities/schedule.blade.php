<x-layout :title="__('site.schedule.title')">
    <div class="container">
        <h1 class="text-center">{{ __('site.schedule.title') }}</h1>

        @if ($universities->isEmpty())
            <p class="empty">{{ __('site.schedule.empty') }}</p>
        @else
            {{-- On a phone every row becomes a card. The roles keep it a table for screen readers. --}}
            {{-- يصبح كل صف بطاقة على الهاتف، وتبقى كلها جدولًا لقارئ الشاشة --}}
            <table class="table schedule" role="table">
                <thead role="rowgroup">
                    <tr role="row">
                        <th role="columnheader" scope="col">{{ __('site.schedule.university') }}</th>
                        @foreach (\App\Models\University::DATES as $date)
                            <th role="columnheader" scope="col">{{ __("site.university.$date") }}</th>
                        @endforeach
                        <th role="columnheader" scope="col">{{ __('site.university.status_label') }}</th>
                    </tr>
                </thead>
                <tbody role="rowgroup">
                    @foreach ($universities as $university)
                        <tr role="row">
                            <th role="rowheader" scope="row"><a href="{{ route('universities.show', $university) }}"><bdi lang="tr">{{ $university->name }}</bdi></a></th>
                            @foreach (\App\Models\University::DATES as $date)
                                <td role="cell" data-label="{{ __("site.university.$date") }}">
                                    @if ($university->$date)
                                        {{ $university->$date->format('d.m.Y') }}
                                    @else
                                        <span class="unknown">{{ __('site.schedule.unknown') }}</span>
                                    @endif
                                </td>
                            @endforeach
                            <td role="cell" data-label="{{ __('site.university.status_label') }}">
                                @if ($university->registrationStatus())
                                    <x-registration-status :university="$university" />
                                @else
                                    <span class="unknown">{{ __('site.schedule.unknown') }}</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</x-layout>
