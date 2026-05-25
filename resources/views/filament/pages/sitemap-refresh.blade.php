<x-filament-panels::page>
    <div class="space-y-4">
        <x-filament::button wire:click="refreshAll">刷新全部站点 Sitemap</x-filament::button>

        @if (count($urls))
            <div class="rounded-lg border bg-white p-4">
                <h3 class="font-semibold">已刷新 Sitemap 列表</h3>
                <ul class="mt-3 list-disc pl-5 text-sm">
                    @foreach ($urls as $url)
                        <li><a class="text-primary-600" href="{{ $url }}" target="_blank">{{ $url }}</a></li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</x-filament-panels::page>
