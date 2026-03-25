@extends('layouts.shop')

@section('content')
    <section id="contact" class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-6">

            <h2 class="text-3xl font-bold mb-10 text-center">Contact Us</h2>

            <form class="space-y-6">

                <input type="text" placeholder="Your Name" class="w-full border rounded-xl px-4 py-3">

                <input type="email" placeholder="Your Email" class="w-full border rounded-xl px-4 py-3">

                <textarea rows="5" placeholder="Your Message" class="w-full border rounded-xl px-4 py-3"></textarea>

                <button class="w-full bg-black text-white py-3 rounded-xl">
                    Send Message
                </button>

            </form>

        </div>
    </section>
@endsection
