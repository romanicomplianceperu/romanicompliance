@php($dv = $a->device())
<span class="dvb dvb-{{ $dv['kind'] }}" title="{{ $a->user_agent }}">{{ $dv['label'] }}</span>
@once
<style>
.dvb { display: inline-block; vertical-align: middle; margin-left: 8px; padding: 3px 10px; border-radius: 999px; font-size: .74rem; font-weight: 800; line-height: 1.4; letter-spacing: 0; white-space: nowrap; }
.dvb-movil { background: #E4ECFF; color: #1F4FD8; } .dvb-tablet { background: #EDE6FB; color: #5B34B8; } .dvb-pc { background: #E8ECF2; color: #35415C; } .dvb-desconocido { background: #F2F2F2; color: #777; }
</style>
@endonce
