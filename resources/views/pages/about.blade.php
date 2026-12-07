<x-layouts.shop title="About this project">
    <article class="container-shop max-w-3xl pt-14">
        <p class="eyebrow">About</p>
        <h1 class="mt-3 font-display text-5xl leading-tight">NUVORA is a concept store, built to show how an online shop works end to end.</h1>
        <div class="mt-8 space-y-5 text-[15px] leading-relaxed text-ink-soft">
            <p>NUVORA is a <strong>fictional brand</strong>. It was created by Rizkan Aziz as an independent portfolio project, developed with AI assistance (Claude Code) and reviewed, run and tested locally. It is not affiliated with any real company.</p>
            <p>Everything you can do here really works — catalogue search and filters, wishlist, bag, promo codes, checkout, order tracking, and an admin panel for products, stock, orders, customers, promos and sales reports — but payments, shipping and tracking are <strong>simulated</strong>. No payment gateway is connected and no card details are ever requested.</p>
            <p>Product images are generated illustrations, not photos of real items. Names, prices, customers and orders are synthetic demo data.</p>
        </div>
        <a href="{{ route('shop.index') }}" class="btn-primary mt-10">Explore the shop</a>
    </article>
</x-layouts.shop>
