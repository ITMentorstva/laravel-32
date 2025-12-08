<div>
    <p>Clicked times: {{ $count }}</p>

    <!-- document.addEventListener('click') -->
    <button wire:click="increment">Povecaj</button>
    <button wire:click="decrement">Smanji</button>

    <p>{{ $errorMessage }}</p>

    <input type="number" min="1" wire:model.live.debounce="amount" />
    <p>Amount is {{ $amount }}</p>
</div>
