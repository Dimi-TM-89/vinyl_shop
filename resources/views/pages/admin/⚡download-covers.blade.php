<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use Illuminate\Support\Facades\Http;

new class extends Component {
    public ?string $status = null;
    public string $variant = 'success';
    public string $icon = 'check-circle';
    public bool $downloading = false;

    private function setStatus(string $message, bool $error = false): void
    {
        $this->status   = $message;
        $this->variant  = $error ? 'error' : 'success';
        $this->icon     = $error ? 'exclamation-triangle' : 'check-circle';
    }

    public function downloadCovers(): void
    {
        $this->downloading = true;
        $coversPath        = storage_path('app/public/covers');
        $tmpZip            = tempnam(sys_get_temp_dir(), 'covers_') . '.zip';

        try {
            $response = Http::timeout(60)->get('https://pverhaert.sinners.be/covers_vinylshop.zip');

            if (!$response->successful()) {
                $this->setStatus('Failed to download the zip file.', true);
                return;
            }

            file_put_contents($tmpZip, $response->body());
            is_dir($coversPath) || mkdir($coversPath, 0755, true);

            $zip = new ZipArchive();
            if ($zip->open($tmpZip) !== true) {
                $this->setStatus('Failed to open the zip file.', true);
                return;
            }

            for ($i = 0; $i < $zip->numFiles; $i++) {
                $filename = $zip->getNameIndex($i);
                if (in_array(strtolower(pathinfo($filename, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                    file_put_contents($coversPath . '/' . basename($filename), $zip->getFromIndex($i));
                }
            }

            $zip->close();
            $this->setStatus('Done! Covers downloaded and extracted successfully.');
        } catch (\Exception $e) {
            $this->setStatus('Error: ' . $e->getMessage(), true);
        } finally {
            file_exists($tmpZip) && unlink($tmpZip);
            $this->downloading = false;
        }
    }

    #[Computed]
    public function covers(): array
    {
        $coversPath = storage_path('app/public/covers');
        if (!is_dir($coversPath)) return [];
        $files = glob($coversPath . '/*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE) ?: [];
        sort($files);
        return $files;
    }
};
?>

<div class="space-y-6">
    <x-slot:title>Download Covers</x-slot:title>

    <div>
        <flux:button wire:click="downloadCovers" wire:loading.attr="disabled" icon="arrow-down-tray" variant="primary">
            <span wire:loading.remove wire:target="downloadCovers">Download Covers</span>
            <span wire:loading wire:target="downloadCovers">Downloading...</span>
        </flux:button>
    </div>

    @if($status)
        <x-itf.alert :variant="$variant" :icon="$icon" wire:loading.class="hidden">
            {{ $status }}
        </x-itf.alert>
    @endif

    @if(count($this->covers) > 0)
        <div wire:transition class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 xl:grid-cols-8 gap-4">
            @foreach($this->covers as $cover)
                @php $basename = basename($cover) @endphp
                <div class="group relative overflow-hidden rounded-xl shadow-md aspect-square bg-zinc-100 dark:bg-zinc-800">
                    <img
                        src="{{ asset('storage/covers/' . $basename) }}"
                        alt="{{ $basename }}"
                        class="w-full h-full object-cover rounded-xl transition-transform duration-300 group-hover:scale-105"
                    />
                    <div class="absolute inset-0 flex items-end rounded-xl bg-linear-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 p-2">
                        <span class="text-white text-xs font-medium leading-tight break-all">{{ $basename }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    @elseif($status === '')
        <p class="text-zinc-500 dark:text-zinc-400 text-sm">No covers yet. Click the button above to download them.</p>
    @endif
</div>
