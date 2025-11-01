@extends('layouts.visitor.guest')

@section('title', 'Beranda')

@section('content')

@include('visitor/section/first-section')
@include('visitor/section/second-section')
@include('visitor/section/third-section')
<script>
    document.addEventListener("DOMContentLoaded", () => {
    let observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                startCounting();
                observer.disconnect();
            }
        });
    }, { threshold: 0.6 });

    observer.observe(document.querySelector("#transportasi-section"));

    function startCounting() {
        document.querySelectorAll(".count").forEach(counter => {
            let target = +counter.getAttribute("data-target");
            let current = 0;
            let increment = Math.ceil(target / 50);
            let interval = setInterval(() => {
                current += increment;
                if (current >= target) {
                    counter.innerText = target;
                    clearInterval(interval);
                } else {
                    counter.innerText = current;
                }
            }, 30);
        });
    }
});
</script>
@endsection
