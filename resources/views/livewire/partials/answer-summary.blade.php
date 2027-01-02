<dl class="divide-y divide-slate-200 border-y border-slate-200">
    @foreach ($this->criteria as $criterion)
        <div wire:key="answer-{{ $criterion->id }}" class="flex flex-wrap justify-between gap-x-6 gap-y-1 py-3">
            <dt>{{ $criterion->name }}</dt>
            <dd class="font-semibold">{{ $this->options->find($answers[$criterion->id] ?? null)?->label }}</dd>
        </div>
    @endforeach
</dl>
