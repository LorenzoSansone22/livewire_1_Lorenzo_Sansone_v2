<div class="col-12">
   <h2>Valore: {{$value}}</h2>
   <div class="col-6">
    <button class="btn btn-primary" wire:click="increment">Aggiungi 1</button>
   </div>
     <div class="col-6">
    <button class="btn btn-primary" wire:click="decrement">Togli 1</button>
   </div>
    <div class="col-6">
    <button class="btn btn-warning" wire:click="incrementByNumber(5)">Aggiungi 5</button>
   </div>
   <div class="col-6">
    <button class="btn btn-warning" wire:click="decrementByNumber(4)">Togli4</button>
   </div>
</div>
