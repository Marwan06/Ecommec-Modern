<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pixel Commerce</title>
    <style>
        .button {
  all: unset;
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  padding: 0.5em 1.5em; /* أصغر */
  border: #08BDAA solid 0.15em;
  border-radius: 12px;
  color: #08BDAA;
  font-size: 1.1em; /* أصغر */
  font-weight: 600;
  cursor: pointer;
  overflow: hidden;
  transition: border 300ms, color 300ms;
  user-select: none;
  width: 120px; /* عرض أصغر */
}

.button p {
  z-index: 1;
  margin: 0;
}

.button:hover {
  color: #212121;
}

.button:active {
  border-color: #069989;
}

.button::after,
.button::before {
  content: "";
  position: absolute;
  width: 7em; /* أصغر */
  aspect-ratio: 1;
  background: #08BDAA;
  opacity: 0.5;
  border-radius: 50%;
  transition: transform 500ms, background 300ms;
}

.button::before {
  left: 0;
  transform: translateX(-6em);
}

.button::after {
  right: 0;
  transform: translateX(6em);
}

.button:hover:before {
  transform: translateX(-1em);
}

.button:hover:after {
  transform: translateX(1em);
}

.button:active:before,
.button:active:after {
  background: #069989;
}

.btn {
  transition: all 0.3s ease-in-out;
  font-family: "Dosis", sans-serif;
}

.btn {
  transition: all 0.3s ease-in-out;
  font-family: "Dosis", sans-serif;

  width: 110px;
  height: 60px;
  border-radius: 50px;
  background-image: linear-gradient(135deg, #feb692 0%, #ea5455 100%);
  box-shadow: 0 20px 30px -6px rgba(238, 103, 97, 0.5);

  border: none;
  outline: none;
  cursor: pointer;

  font-size: 24px;
  font-weight: 600;
  color: white;

  display: flex;
  align-items: center;
  justify-content: center;

  text-align: center;
}

.btn:hover {
  transform: translateY(3px);
  box-shadow: none;
}

.btn:active {
  opacity: 0.5;
}


    </style>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<script>
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.toggle-password');
        if (!btn) return;

        const cell = btn.closest('td');
        if (!cell) return;

        const maskSpan = cell.querySelector('.password-mask');
        if (!maskSpan) return;

        const password = btn.getAttribute('data-password') || '';
        const isHidden = maskSpan.textContent.includes('•');

        // Toggle visibility (still not recommended to expose password hashes)
        maskSpan.textContent = isHidden ? password : '••••••••••';
    });
</script>

@php
    $theme = session('theme') ?? (auth()->user()->theme ?? 'Light');
    $isDark = strtolower($theme) === 'dark';
@endphp

<body class="{{ $isDark ? 'bg-slate-900 text-slate-100' : 'bg-slate-100 text-slate-900' }} overflow-x-hidden">
    @if($isDark)
        <style>
            /* Dark mode palette (more professional) */
            body{background: rgb(15 23 42) !important; color: rgb(226 232 240) !important;}

            /* surfaces */
            body .bg-white,
            body .bg-slate-50,
            body .bg-slate-100{background-color: rgb(17 24 39) !important;}

            body .bg-slate-200{background-color: rgb(31 41 55) !important;}
            body .bg-slate-300{background-color: rgb(55 65 81) !important;}

            /* borders */
            body .border-slate-200{border-color: rgb(55 65 81) !important;}
            body .border-slate-100{border-color: rgb(75 85 99) !important;}

            /* text */
            body .text-slate-900,
            body .text-slate-700,
            body .text-slate-600{color: rgb(226 232 240) !important;}

            body .text-slate-500,
            body .text-gray-500,
            body .text-gray-700{color: rgb(148 163 184) !important;}

            /* links/badges */
            body a{color: inherit;}

            /* inputs */
            body input, body select{background-color: rgb(17 24 39) !important; border-color: rgb(55 65 81) !important; color: rgb(226 232 240) !important;}

            body input::placeholder{color: rgb(148 163 184) !important;}
        </style>
    @endif

<!-- Sidebar Fixed -->
@include('partials.sidebar')

<!-- Main Content -->
<div class="ml-72">

    @include('partials.header')

    <main class="p-6">
        @yield('content')
    </main>

</div>

</body>
</html>