@extends('layouts.app')

@section('title', 'Makeorder')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Colombo</p>
        <h1>Makeorder</h1>
        <p>Makeorder is an order to make something: the item, the quantity, and the due date.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Make orders</a>
        </div>
        <ul><li><strong>Item</strong> — stored on each Manufacturing Orders record.</li><li><strong>Quantity</strong> — stored on each Manufacturing Orders record.</li><li><strong>Due</strong> — stored on each Manufacturing Orders record.</li><li><strong>Released</strong> — stored on each Manufacturing Orders record.</li></ul>
    </div>
</section>
@endsection
