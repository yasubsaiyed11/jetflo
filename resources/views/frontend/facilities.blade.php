
@extends('layouts.public')

@section('title', 'Facilities')

@section('content')

<div class="pagehead">
    <div class="wrap">
        <h1>Our Facilities</h1>
        <p>Manufacturing, testing and quality</p>
    </div>
</div>

<section class="sec">
    <div class="wrap grid g3">

        @foreach([
            [
                't' => 'Machining',
                'd' => 'CNC and conventional machining for precision valve components.',
                'i' => 'https://tse4.mm.bing.net/th/id/OIP.17itUAaFguphLP8gMeBLLQHaFj?r=0&pid=Api&h=220&P=0'
            ],
            [
                't' => 'Foundry',
                'd' => 'Metal casting and material control for industrial valve production.',
                'i' => 'https://tse4.mm.bing.net/th/id/OIP.8qNFbBa3eF9X1S8-2tlrKQHaDt?r=0&pid=Api&h=220&P=0'
            ],
            [
                't' => 'Assembly',
                'd' => 'Skilled assembly of reliable industrial water valves.',
                'i' => 'https://tse2.mm.bing.net/th/id/OIP.QHu6qq4C57nPfhYJMGmYVQHaD_?r=0&pid=Api&h=220&P=0'
            ],
            [
                't' => 'Pressure Testing',
                'd' => 'Pressure and leakage testing to verify valve performance.',
                'i' => 'https://tse1.mm.bing.net/th/id/OIP.GpTcy9O1DzeoRvrQLtjmNAHaDt?r=0&pid=Api&h=220&P=0'
            ],
            [
                't' => 'Quality Lab',
                'd' => 'Dimensional inspection and quality control of valve components.',
                'i' => 'https://tse2.mm.bing.net/th/id/OIP.jmE55p6XoTfvz6pMxpsy5AHaEK?r=0&pid=Api&h=220&P=0'
            ],
            [
                't' => 'Dispatch',
                'd' => 'Secure packing, storage and dispatch of industrial products.',
                'i' => 'https://tse2.mm.bing.net/th/id/OIP.OnyW8Na0MTk2JUFB4JRfwAHaE6?r=0&pid=Api&h=220&P=0'
            ],
        ] as $facility)

        <div class="card hover facility-card">
            <div class="pimg">
                <img
                    src="{{ $facility['i'] }}"
                    alt="{{ $facility['t'] }} - Jetflo Valve Engineering"
                    loading="lazy"
                >
            </div>

            <div class="facility-info">
                <h3>{{ $facility['t'] }}</h3>
                <p class="mute">{{ $facility['d'] }}</p>
            </div>
        </div>

        @endforeach

    </div>
</section>

<style>
    .facility-card {
        overflow: hidden;
        height: 100%;
        border-radius: 12px;
        background: #fff;
    }

    .facility-card .pimg {
        width: 100%;
        height: 230px;
        overflow: hidden;
        background: #f1f3f5;
    }

    .facility-card .pimg img {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
        transition: transform .4s ease;
    }

    .facility-card:hover .pimg img {
        transform: scale(1.06);
    }

    .facility-info {
        padding: 18px;
    }

    .facility-info h3 {
        margin: 0 0 10px;
    }

    .facility-info p {
        line-height: 1.7;
        margin: 0;
    }
</style>

@endsection
