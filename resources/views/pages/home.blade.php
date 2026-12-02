@extends('layouts.app')

@section('title', 'Vaultshelf')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Penang</p>
        <h1>Vaultshelf</h1>
        <p>Vaultshelf lists an important file, why it matters, and who else should be able to find it.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Vault</a>
        </div>
        <ul><li><strong>Item</strong> — stored on each Digital Vault record.</li><li><strong>Why it matters</strong> — stored on each Digital Vault record.</li><li><strong>Who else</strong> — stored on each Digital Vault record.</li><li><strong>Checked</strong> — stored on each Digital Vault record.</li></ul>
    </div>
</section>
@endsection
