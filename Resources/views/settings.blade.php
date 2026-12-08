<p class="block-help">{{ __('noreplyguard::messages.intro') }}</p>

<form class="form-inline margin-bottom" method="POST" action="{{ route('noreplyguard.add') }}">
    {{ csrf_field() }}
    <div class="form-group">
        <label class="sr-only" for="noreplyguard-email">{{ __('noreplyguard::messages.address') }}</label>
        <input type="email" class="form-control" id="noreplyguard-email" name="email" required placeholder="{{ __('noreplyguard::messages.placeholder') }}">
    </div>
    <button type="submit" class="btn btn-primary">{{ __('noreplyguard::messages.add') }}</button>
</form>

@php $blocked = \Modules\NoreplyGuard\Blocked::all(); @endphp

@if (!count($blocked))
    <p class="text-help">{{ __('noreplyguard::messages.empty') }}</p>
@else
    <table class="table">
        <tbody>
            @foreach ($blocked as $email)
                <tr>
                    <td>{{ $email }}</td>
                    <td class="text-right">
                        <form method="POST" action="{{ route('noreplyguard.remove') }}" style="display: inline;">
                            {{ csrf_field() }}
                            <input type="hidden" name="email" value="{{ $email }}">
                            <button type="submit" class="btn btn-default btn-sm">{{ __('noreplyguard::messages.remove') }}</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif

<h3 class="margin-top">{{ __('noreplyguard::messages.subjects') }}</h3>
<p class="block-help">{{ __('noreplyguard::messages.subjects_intro') }}</p>

<form class="form-inline margin-bottom" method="POST" action="{{ route('noreplyguard.subject.add') }}">
    {{ csrf_field() }}
    <div class="form-group">
        <label class="sr-only" for="noreplyguard-pattern">{{ __('noreplyguard::messages.pattern') }}</label>
        <input type="text" class="form-control" id="noreplyguard-pattern" name="pattern" required placeholder="{{ __('noreplyguard::messages.pattern_placeholder') }}" style="min-width: 320px;">
    </div>
    <button type="submit" class="btn btn-primary">{{ __('noreplyguard::messages.add') }}</button>
</form>

@php $patterns = \Modules\NoreplyGuard\Subjects::all(); @endphp

@if (!count($patterns))
    <p class="text-help">{{ __('noreplyguard::messages.subjects_empty') }}</p>
@else
    <table class="table">
        <tbody>
            @foreach ($patterns as $pattern)
                <tr>
                    <td><code>{{ $pattern }}</code></td>
                    <td class="text-right">
                        <form method="POST" action="{{ route('noreplyguard.subject.remove') }}" style="display: inline;">
                            {{ csrf_field() }}
                            <input type="hidden" name="pattern" value="{{ $pattern }}">
                            <button type="submit" class="btn btn-default btn-sm">{{ __('noreplyguard::messages.remove') }}</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
