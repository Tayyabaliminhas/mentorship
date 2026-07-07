@props(['url'])
<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">
<img src="{{ asset('images/logo-sm.png') }}" class="logo" alt="{{ config('app.name') }} Logo" onerror="this.onerror=null; this.src='{{ asset('images/logo.png') }}';">
</a>
</td>
</tr>
