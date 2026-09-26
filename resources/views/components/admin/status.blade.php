@props(['on', 'onLabel' => 'منشور', 'offLabel' => 'مخفي'])

<span @class(['a-badge', 'a-badge-green' => $on, 'a-badge-gray' => ! $on])>
    <span @class(['size-1.5 rounded-full', 'bg-emerald-500' => $on, 'bg-slate-400' => ! $on])></span>{{ $on ? $onLabel : $offLabel }}
</span>
